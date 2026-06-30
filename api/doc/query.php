<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_REQUEST['user'] ?? '');
$appid = safeFilter($_REQUEST['appid'] ?? '');
$id = intval($_REQUEST['id'] ?? 0);

if (empty($appid) || $id <= 0) {
    jsonReturn(400, '参数不完整');
}

$db = getDB();

// 获取文档详情
$stmt = $db->prepare("SELECT `id`, `title`, `content`, `create_time`, `update_time` FROM `api_doc` WHERE `appid` = ? AND `id` = ? LIMIT 1");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $stmt->close();
    jsonReturn(200, '获取成功', [
        'id'      => $row['id'],
        'title'   => $row['title'],
        'content' => $row['content'],
        'time'    => $row['create_time'],
        'modify'  => $row['update_time'],
    ]);
} else {
    $stmt->close();
    jsonReturn(400, '文档不存在');
}
