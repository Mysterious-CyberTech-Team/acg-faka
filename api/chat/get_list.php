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

// 获取聊天室最近消息列表
$stmt = $db->prepare("SELECT * FROM api_chat WHERE appid = ? ORDER BY create_time DESC LIMIT 100");
$stmt->execute([$appid]);
$list = [];
while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
    $list[] = $row;
}
$list = array_reverse($list);

jsonReturn(200, '获取成功', $list);
