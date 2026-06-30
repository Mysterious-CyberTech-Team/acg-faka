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
$user2 = safeFilter($_POST['user2'] ?? $_GET['user2'] ?? '');

if (empty($appid) || empty($user) || empty($user2)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 获取两个用户之间的私聊记录
$stmt = $db->prepare("SELECT * FROM api_private_msg WHERE appid = ? AND ((user_from = ? AND user_to = ?) OR (user_from = ? AND user_to = ?)) ORDER BY create_time ASC");
$stmt->bind_param('ssssss', $appid, $user, $user2, $user2, $user);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = $row;
}
$stmt->close();

jsonReturn(200, '获取成功', $list);
