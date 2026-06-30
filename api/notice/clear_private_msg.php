<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_REQUEST['user'] ?? '');
$pass = safeFilter($_REQUEST['pass'] ?? '');
$appid = safeFilter($_REQUEST['appid'] ?? '');
$target_user = safeFilter($_REQUEST['target_user'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($target_user)) {
    jsonReturn(400, '参数不完整');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();

// 清空指定用户的所有私信
$stmt = $db->prepare("DELETE FROM `api_private_msg` WHERE `appid` = ? AND `user_to` = ?");
$stmt->bind_param('ss', $appid, $target_user);
$stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();

addLog($user, 'clear_private_msg', "开发者 {$user} 清空了API {$appid} 用户 {$target_user} 的所有私信，共 {$affected} 条");
jsonReturn(200, '已清空该用户的所有私信，共' . $affected . '条');
