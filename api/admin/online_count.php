<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取全局在线人数
 * 参数: user, pass
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

// 统计最近5分钟内有活跃记录的用户
$five_min_ago = date('Y-m-d H:i:s', time() - 300);

// 开发者在线数
$stmt = $db->prepare("SELECT COUNT(*) AS total FROM developers WHERE last_login >= ?");
$stmt->execute([$five_min_ago]);
$dev_online = $stmt->fetch()['total'];

// API用户在线数
$stmt = $db->prepare("SELECT COUNT(*) AS total FROM api_users WHERE last_login >= ?");
$stmt->execute([$five_min_ago]);
$user_online = $stmt->fetch()['total'];

$total_online = intval($dev_online) + intval($user_online);

jsonReturn(200, '获取成功', array(
    'dev_online'   => intval($dev_online),
    'user_online'  => intval($user_online),
    'total_online' => $total_online,
));
