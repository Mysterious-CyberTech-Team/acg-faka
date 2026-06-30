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
$devPass = $_REQUEST['pass'] ?? '';
$appid = $_REQUEST['appid'] ?? '';
$target_user = $_REQUEST['target_user'] ?? '';
$coin = $_REQUEST['coin'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '' || $coin === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
$con = $db['conn'];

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

if (!is_numeric($coin) || intval($coin) < 0) {
    jsonReturn(-1, '金币数量必须为非负数');
    exit;
}
$coin = intval($coin);

$usersj = safeFilter($appid) . 'user';

// 查找目标用户
$stmt = $con->prepare("SELECT `user` FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $target_user);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    jsonReturn(-1, '用户不存在');
    exit;
}
$stmt->close();

// 直接设置金币
$stmt = $con->prepare("UPDATE `$usersj` SET `jb` = ? WHERE `user` = ?");
$stmt->bind_param('is', $coin, $target_user);
$stmt->execute();
$stmt->close();

addLog($appid, 'set_coin_direct', "开发者 $devUser 直接设置用户 $target_user 金币为 {$coin}");
jsonReturn(1, '用户金币已设置为' . $coin);
