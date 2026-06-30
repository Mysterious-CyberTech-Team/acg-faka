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
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($appid) || empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 获取用户与管理员的对话记录
$stmt = $db->prepare("SELECT * FROM api_online_msg WHERE appid = ? AND user = ? ORDER BY create_time ASC");
$stmt->bind_param('ss', $appid, $user);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = $row;
}
$stmt->close();

jsonReturn(200, '获取成功', $list);
