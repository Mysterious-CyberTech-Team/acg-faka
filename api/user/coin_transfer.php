<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$appid = $_REQUEST['appid'] ?? '';
$user = $_REQUEST['user'] ?? '';
$pass = $_POST['pass'] ?? $_GET['pass'] ?? '';
$user2 = $_REQUEST['user2'] ?? '';
$num = $_POST['num'] ?? $_GET['num'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $user2 === '' || $num === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
// 检查API是否存在
$stmt = $db->prepare("SELECT * FROM `api_list` WHERE appid = ?");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
if (!is_numeric($num) || intval($num) <= 0) {
    jsonReturn(-1, '转账金额必须为正数');
    exit;
}
$num = intval($num);

if ($user === $user2) {
    jsonReturn(-1, '不能给自己转账');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 查找转出用户
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$user]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '账号不存在');
    exit;
}
$fromUser = $stmt->fetch(\PDO::FETCH_ASSOC);
// 验证密码
if (!verifyPassHash($pass, $fromUser['pass'])) {
    jsonReturn(-1, '密码错误');
    exit;
}

// 检查封禁状态
if ($fromUser['fjtime'] > time()) {
    $banTime = date('Y-m-d H:i:s', $fromUser['fjtime']);
    jsonReturn(-2, '你的账号已被封禁，将于' . $banTime . '解除封禁');
    exit;
}

// 查找转入用户
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$user2]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '目标用户不存在');
    exit;
}
$toUser = $stmt->fetch(\PDO::FETCH_ASSOC);
// 检查余额
$fee = max(1, intval($num * 0.05)); // 5%手续费，最低1金币
$totalDeduct = $num + $fee;

if (intval($fromUser['jb']) < $totalDeduct) {
    jsonReturn(-1, '金币不足，转账' . $num . '金币需要扣除手续费' . $fee . '金币，共需' . $totalDeduct . '金币');
    exit;
}

// 扣除转出用户金币
$db->beginTransaction();
try {
    $newFromCoin = intval($fromUser['jb']) - $totalDeduct;
    $stmt = $db->prepare("UPDATE `$usersj` SET `jb` = ? WHERE `user` = ?");
    $stmt->execute([$newFromCoin, $user]);
    // 增加转入用户金币
    $newToCoin = intval($toUser['jb']) + $num;
    $stmt = $db->prepare("UPDATE `$usersj` SET `jb` = ? WHERE `user` = ?");
    $stmt->execute([$newToCoin, $user2]);
    $db->commit();

    addLog($appid, 'coin_transfer', "用户 $user 向 $user2 转账 {$num} 金币，手续费 {$fee} 金币");
    jsonReturn(1, '转账成功，向用户' . $user2 . '转账' . $num . '金币，手续费' . $fee . '金币');
} catch (Exception $e) {
    $db->rollback();
    jsonReturn(-1, '转账失败');
}
