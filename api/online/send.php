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
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($content)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 检查在线客服开关
$stmt = $db->prepare("SELECT online_open FROM api_list WHERE appid = ? LIMIT 1");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, 'API不存在');
}
$api = $result->fetch_assoc();
$stmt->close();

if ($api['online_open'] != 1) {
    jsonReturn(400, '在线客服功能已关闭');
}

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 发送消息
$time = time();
$stmt = $db->prepare("INSERT INTO api_online_msg (appid, user, content, is_admin, create_time) VALUES (?, ?, ?, 0, ?)");
$stmt->bind_param('sssi', $appid, $user, $content, $time);
$stmt->execute();
$stmt->close();

jsonReturn(200, '消息发送成功');
