<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取全局统计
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

// 开发者总数
$dev_total = $db->query("SELECT COUNT(*) AS total FROM developers")->fetch()['total'];

// 今日注册
$today = date('Y-m-d');
$stmt = $db->prepare("SELECT COUNT(*) AS total FROM developers WHERE DATE(zctime) = ?");
$stmt->execute([$today]);
$dev_today = $stmt->fetch()['total'];

// API总数
$api_total = $db->query("SELECT COUNT(*) AS total FROM api_list")->fetch()['total'];

// 用户总数
$user_total = $db->query("SELECT COUNT(*) AS total FROM api_users")->fetch()['total'];

// 今日活跃
$stmt = $db->prepare("SELECT COUNT(*) AS total FROM api_users WHERE DATE(last_login) = ?");
$stmt->execute([$today]);
$user_today = $stmt->fetch()['total'];

// 卡密总数
$card_total = $db->query("SELECT COUNT(*) AS total FROM api_km")->fetch()['total'];

// 订单总数
$order_total = $db->query("SELECT COUNT(*) AS total FROM pay_order")->fetch()['total'];

// 总收入
$total_income = $db->query("SELECT COALESCE(SUM(money), 0) AS total FROM pay_order WHERE `status` = 1")->fetch()['total'];

addLog($user, '获取全局统计', '管理员 ' . $user . ' 查看了全局统计数据');

jsonReturn(200, '获取成功', array(
    'dev_total'    => intval($dev_total),
    'dev_today'    => intval($dev_today),
    'api_total'    => intval($api_total),
    'user_total'   => intval($user_total),
    'user_today'   => intval($user_today),
    'card_total'   => intval($card_total),
    'order_total'  => intval($order_total),
    'total_income' => floatval($total_income),
));
