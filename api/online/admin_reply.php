<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$target_user = safeFilter($_POST['target_user'] ?? $_GET['target_user'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($target_user) || empty($content)) {
    jsonReturn(400, '请填写完整信息');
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

// 管理员回复消息
$time = time();
$stmt = $db->prepare("INSERT INTO api_online_msg (appid, user, content, is_admin, create_time) VALUES (?, ?, ?, 1, ?)");
$stmt->bind_param('sssi', $appid, $target_user, $content, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'online_reply', "回复用户 {$target_user}: {$content}");
jsonReturn(200, '回复成功');
