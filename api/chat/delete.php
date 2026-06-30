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
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');
$time = safeFilter($_POST['time'] ?? $_GET['time'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

// 验证API归属
$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();

// 如果提供了id，直接按id删除
if ($id > 0) {
    $stmt = $db->prepare("DELETE FROM api_chat WHERE id = ? AND appid = ?");
    $stmt->bind_param('is', $id, $appid);
    $stmt->execute();
    $stmt->close();
    jsonReturn(200, '删除成功');
}

// 否则按条件匹配删除
if (empty($name) || empty($content) || empty($time)) {
    jsonReturn(400, '请提供完整的删除条件');
}

$stmt = $db->prepare("DELETE FROM api_chat WHERE appid = ? AND user = ? AND content = ? AND create_time = ?");
$stmt->bind_param('ssss', $appid, $name, $content, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'delete_chat', "删除聊天消息: {$name} 在 {$time} 的发言");
jsonReturn(200, '删除成功');
