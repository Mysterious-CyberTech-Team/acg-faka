<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');

if (empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 获取帖子列表
$stmt = $db->prepare("SELECT * FROM api_forum WHERE appid = ? ORDER BY create_time DESC");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    // 获取每个帖子的评论数
    $stmt2 = $db->prepare("SELECT COUNT(*) AS cnt FROM api_forum_comment WHERE forum_id = ?");
    $stmt2->bind_param('i', $row['id']);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    $cntRow = $res2->fetch_assoc();
    $stmt2->close();
    $row['comment_count'] = intval($cntRow['cnt']);
    $list[] = $row;
}
$stmt->close();

jsonReturn(200, '获取成功', $list);
