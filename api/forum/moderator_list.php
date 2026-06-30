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

// 获取版主列表
$stmt = $db->prepare("SELECT * FROM api_moderator WHERE appid = ? ORDER BY id ASC");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = $row;
}
$stmt->close();

jsonReturn(200, '获取成功', $list);
