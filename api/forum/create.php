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
$title = safeFilter($_POST['title'] ?? $_GET['title'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($title) || empty($content)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 检查论坛开关
$stmt = $db->prepare("SELECT forum_open FROM api_list WHERE appid = ? LIMIT 1");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, 'API不存在');
}
$api = $result->fetch_assoc();
$stmt->close();

if ($api['forum_open'] != 1) {
    jsonReturn(400, '论坛功能已关闭');
}

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 发帖
$time = time();
$stmt = $db->prepare("INSERT INTO api_forum (appid, user, title, content, create_time) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('ssssi', $appid, $user, $title, $content, $time);
$stmt->execute();
$stmt->close();

jsonReturn(200, '发帖成功');
