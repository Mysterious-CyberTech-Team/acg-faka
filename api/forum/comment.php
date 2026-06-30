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
$forum_id = intval($_POST['forum_id'] ?? $_GET['forum_id'] ?? 0);
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($forum_id) || empty($content)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 检查帖子是否存在
$stmt = $db->prepare("SELECT id FROM api_forum WHERE appid = ? AND id = ? LIMIT 1");
$stmt->bind_param('si', $appid, $forum_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '帖子不存在');
}
$stmt->close();

// 评论帖子
$time = time();
$stmt = $db->prepare("INSERT INTO api_forum_comment (appid, forum_id, user, content, create_time) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('sissi', $appid, $forum_id, $user, $content, $time);
$stmt->execute();
$stmt->close();

jsonReturn(200, '评论成功');
