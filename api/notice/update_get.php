<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_REQUEST['appid'] ?? '');
$user = safeFilter($_REQUEST['user'] ?? '');

if (empty($appid)) {
    jsonReturn(400, '参数不完整');
}

$db = getDB();

// 获取最新更新信息
$stmt = $db->prepare("SELECT `edition`, `link`, `content`, `create_time` FROM `api_update` WHERE `appid` = ? ORDER BY `id` DESC LIMIT 1");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $stmt->close();
    jsonReturn(200, '获取成功', [
        'edition' => $row['edition'],
        'link'    => $row['link'],
        'content' => $row['content'],
        'time'    => date('Y-m-d H:i:s', $row['create_time']),
    ]);
} else {
    $stmt->close();
    jsonReturn(400, '暂无更新信息');
}
