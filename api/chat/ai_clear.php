<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($appid) || empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

$stmt = $db->prepare("DELETE FROM api_private_msg WHERE appid = ? AND ((user_from = ? AND user_to = 'AI机器人') OR (user_from = 'AI机器人' AND user_to = ?))");
$stmt->bind_param('sss', $appid, $user, $user);
$stmt->execute();
$stmt->close();

jsonReturn(200, 'AI对话记录已清空');
