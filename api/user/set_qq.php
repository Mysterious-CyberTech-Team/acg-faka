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
$QQ = $_REQUEST['QQ'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '' || $QQ === '') {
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

// 验证QQ格式
if (!is_numeric($QQ) || strlen($QQ) < 5 || strlen($QQ) > 12) {
    jsonReturn(-1, 'QQ号格式不正确，长度5-12位数字');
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

// 更新QQ
$stmt = $con->prepare("UPDATE `$usersj` SET `QQ` = ? WHERE `user` = ?");
$stmt->bind_param('ss', $QQ, $target_user);
$stmt->execute();
$stmt->close();

addLog($appid, 'set_qq', "开发者 $devUser 修改了用户 $target_user 的QQ为 $QQ");
jsonReturn(1, '用户QQ修改成功');
