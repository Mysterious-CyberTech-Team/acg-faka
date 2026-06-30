<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_REQUEST['user'] ?? '');
$pass = safeFilter($_REQUEST['pass'] ?? '');
$appid = safeFilter($_REQUEST['appid'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '参数不完整');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();

// 获取反馈列表
$stmt = $db->prepare("SELECT `id`, `user`, `content`, `reply`, `status`, `create_time`, `reply_time` FROM `api_feedback` WHERE `appid` = ? ORDER BY `id` DESC");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = [
        'id'      => $row['id'],
        'user'    => $row['user'],
        'content' => $row['content'],
        'reply'   => $row['reply'],
        'status'  => $row['status'],
        'time'    => $row['create_time'],
    ];
}
$stmt->close();

jsonReturn(200, '获取成功', ['list' => $list]);
