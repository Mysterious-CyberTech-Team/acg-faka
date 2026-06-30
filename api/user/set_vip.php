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
$time = $_REQUEST['time'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '' || $time === '') {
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

// 验证API归属
$ownerInfo = verifyApiOwner($appid, $devUser);
if (!$ownerInfo) {
    jsonReturn(-1, 'API不存在或无权操作');
    exit;
}

$timestamp = strtotime($time);
if ($timestamp === false) {
    jsonReturn(-1, '时间格式错误');
    exit;
}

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

// 更新VIP时间
$stmt = $con->prepare("UPDATE `$usersj` SET `viptime` = ? WHERE `user` = ?");
$stmt->bind_param('is', $timestamp, $target_user);
$stmt->execute();
$stmt->close();

addLog($appid, 'set_vip', "开发者 $devUser 设置用户 $target_user VIP到期时间为 $time");
jsonReturn(1, '用户VIP时间修改成功，到期时间：' . $time);
