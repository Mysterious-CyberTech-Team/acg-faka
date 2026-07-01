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

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '') {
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

$usersj = safeFilter($appid) . 'user';

// 查找目标用户
$stmt = $db->prepare("SELECT `user` FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$target_user]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '用户不存在');
    exit;
}
// 解封用户（将封禁时间设为当前时间之前）
$stmt = $db->prepare("UPDATE `$usersj` SET `fjtime` = ? WHERE `user` = ?");
$stmt->execute([time() - 1, $target_user]);
addLog($appid, 'unban', "开发者 $devUser 解封了用户 $target_user");
jsonReturn(1, '用户已解封');
