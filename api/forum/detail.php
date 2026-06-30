<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($appid) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 获取帖子详情
$stmt = $db->prepare("SELECT * FROM api_forum WHERE appid = ? AND id = ? LIMIT 1");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '帖子不存在');
}
$forum = $result->fetch_assoc();
$stmt->close();

// 获取评论列表
$stmt = $db->prepare("SELECT * FROM api_forum_comment WHERE appid = ? AND forum_id = ? ORDER BY create_time ASC");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}
$stmt->close();

jsonReturn(200, '获取成功', [
    'forum' => $forum,
    'comments' => $comments
]);
