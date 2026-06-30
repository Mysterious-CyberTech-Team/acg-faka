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
$moderator_user = safeFilter($_POST['moderator_user'] ?? $_GET['moderator_user'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($moderator_user)) {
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

// 检查是否已经是版主
$stmt = $db->prepare("SELECT * FROM api_moderator WHERE appid = ? AND user = ? LIMIT 1");
$stmt->bind_param('ss', $appid, $moderator_user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    jsonReturn(400, '该用户已经是版主');
}
$stmt->close();

// 添加版主
$stmt = $db->prepare("INSERT INTO api_moderator (appid, user) VALUES (?, ?)");
$stmt->bind_param('ss', $appid, $moderator_user);
$stmt->execute();
$stmt->close();

addLog($user, 'moderator_add', "添加版主: {$moderator_user}");
jsonReturn(200, '添加版主成功');
