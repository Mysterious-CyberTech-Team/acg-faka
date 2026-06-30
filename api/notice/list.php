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

// 获取通知列表
// 如果指定了user，则返回全部通知+该用户的私信；否则返回全部通知
if (!empty($user)) {
    // 返回全部通知(user为空或匹配的) + 该用户的私信
    $stmt = $db->prepare("SELECT `id`, `title`, `content`, `user`, `create_time` FROM `api_notification` WHERE `appid` = ? AND (`user` = '' OR `user` = ?) ORDER BY `id` DESC");
    $stmt->bind_param('ss', $appid, $user);
} else {
    // 只返回全部通知
    $stmt = $db->prepare("SELECT `id`, `title`, `content`, `user`, `create_time` FROM `api_notification` WHERE `appid` = ? AND `user` = '' ORDER BY `id` DESC");
    $stmt->bind_param('s', $appid);
}
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = [
        'id'      => $row['id'],
        'title'   => $row['title'],
        'content' => $row['content'],
        'user'    => $row['user'],
        'time'    => date('Y-m-d H:i:s', $row['create_time']),
    ];
}
$stmt->close();

jsonReturn(200, '获取成功', ['list' => $list]);
