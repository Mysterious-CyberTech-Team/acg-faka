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
$stmt->execute([$appid]);
$list = [];
while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
    // 获取每个帖子的评论数
    $stmt2 = $db->prepare("SELECT COUNT(*) AS cnt FROM api_forum_comment WHERE forum_id = ?");
    $stmt2->execute([$row['id']]);
    $cntRow = $stmt->fetch(\PDO::FETCH_ASSOC);
    $row['comment_count'] = intval($cntRow['cnt']);
    $list[] = $row;
}
jsonReturn(200, '获取成功', $list);
