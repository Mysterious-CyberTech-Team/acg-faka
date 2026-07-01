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
$num = $_POST['num'] ?? $_GET['num'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $num === '') {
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
    jsonReturn(-1, '消费金额必须为正数');
    exit;
}
$num = intval($num);

$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$user]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '账号不存在');
    exit;
}
$userRow = $stmt->fetch(\PDO::FETCH_ASSOC);
// 验证密码
if (!verifyPassHash($pass, $userRow['pass'])) {
    jsonReturn(-1, '密码错误');
    exit;
}

// 检查封禁状态
if ($userRow['fjtime'] > time()) {
    $banTime = date('Y-m-d H:i:s', $userRow['fjtime']);
    jsonReturn(-2, '你的账号已被封禁，将于' . $banTime . '解除封禁');
    exit;
}

// 检查余额
if (intval($userRow['jb']) < $num) {
    jsonReturn(-1, '金币不足，当前金币：' . $userRow['jb']);
    exit;
}

// 扣除金币
$newCoin = intval($userRow['jb']) - $num;
$stmt = $db->prepare("UPDATE `$usersj` SET `jb` = ? WHERE `user` = ?");
$stmt->execute([$newCoin, $user]);
addLog($appid, 'coin_spend', "用户 $user 消费了 {$num} 金币，剩余 {$newCoin} 金币");
jsonReturn(1, '消费成功，扣除' . $num . '金币，剩余' . $newCoin . '金币');
