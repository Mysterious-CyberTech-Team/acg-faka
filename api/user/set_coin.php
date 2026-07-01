<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$devUser = $_REQUEST['user'] ?? '';
$devPass = $_POST['pass'] ?? $_GET['pass'] ?? '';
$appid = $_REQUEST['appid'] ?? '';
$target_user = $_REQUEST['target_user'] ?? '';
$type = $_REQUEST['type'] ?? '';
$value = $_REQUEST['value'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '' || $type === '' || $value === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
// 验证开发者身份
$devInfo = verifyDeveloper($devUser, $devPass);
if (!$devInfo) {
    jsonReturn(-1, '开发者账号或密码错误');
    exit;
}

$ownerInfo = verifyApiOwner($appid, $devUser);
if (!$ownerInfo) {
    jsonReturn(-1, 'API不存在或无权操作');
    exit;
}

if (!is_numeric($value) || intval($value) <= 0) {
    jsonReturn(-1, '金币数量必须为正数');
    exit;
}
$value = intval($value);

$usersj = safeFilter($appid) . 'user';

// 查找目标用户
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$target_user]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '用户不存在');
    exit;
}
$userRow = $stmt->fetch(\PDO::FETCH_ASSOC);
$currentCoin = intval($userRow['jb']);

if ($type === 'plus') {
    $newCoin = $currentCoin + $value;
    $stmt = $db->prepare("UPDATE `$usersj` SET `jb` = ? WHERE `user` = ?");
    $stmt->execute([$newCoin, $target_user]);
    addLog($appid, 'set_coin', "开发者 $devUser 为用户 $target_user 增加了 {$value} 金币");
    jsonReturn(1, '已为用户添加了' . $value . '个金币，当前金币：' . $newCoin);
} elseif ($type === 'reduce') {
    if ($currentCoin < $value) {
        jsonReturn(-1, '用户金币不足，当前金币：' . $currentCoin);
        exit;
    }
    $newCoin = $currentCoin - $value;
    $stmt = $db->prepare("UPDATE `$usersj` SET `jb` = ? WHERE `user` = ?");
    $stmt->execute([$newCoin, $target_user]);
    addLog($appid, 'set_coin', "开发者 $devUser 为用户 $target_user 减少了 {$value} 金币");
    jsonReturn(1, '已为用户扣除了' . $value . '个金币，剩余金币：' . $newCoin);
} else {
    jsonReturn(-1, '类型参数错误，只支持plus(增加)和reduce(减少)');
}
