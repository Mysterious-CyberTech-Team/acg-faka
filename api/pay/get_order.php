<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 查询订单状态
 * 参数: user, pass, order_no
 */
require '../../config.php';

$user    = isset($_POST['user']) ? safeFilter($_POST['user']) : '';
$pass    = isset($_POST['pass']) ? safeFilter($_POST['pass']) : '';
$orderNo = isset($_POST['order_no']) ? safeFilter($_POST['order_no']) : '';

// 参数校验
if (empty($user) || empty($pass) || empty($orderNo)) {
    jsonReturn(-1, '缺少必要参数');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(-1, '用户名或密码错误');
}

// 查询订单
$db   = getDB();
$stmt = $db->prepare("SELECT * FROM pay_orders WHERE order_no = ? AND user = ? LIMIT 1");
$stmt->bind_param('ss', $orderNo, $user);
$stmt->execute();
$result = $stmt->get_result();

if (!$order = $result->fetch_assoc()) {
    jsonReturn(-1, '订单不存在');
}

// 状态映射
$statusMap = array(
    'pending' => '待支付',
    'paid'    => '已支付',
    'expired' => '已过期',
    'closed'  => '已关闭',
);

jsonReturn(0, '查询成功', array(
    'order_no'   => $order['order_no'],
    'appid'      => $order['appid'],
    'money'      => number_format(floatval($order['money']), 2, '.', ''),
    'type'       => $order['type'],
    'remark'     => $order['remark'],
    'status'     => $order['status'],
    'status_text'=> isset($statusMap[$order['status']]) ? $statusMap[$order['status']] : '未知',
    'trade_no'   => $order['trade_no'],
    'pay_type'   => $order['pay_type'],
    'pay_money'  => $order['pay_money'] ? number_format(floatval($order['pay_money']), 2, '.', '') : null,
    'create_time'=> $order['create_time'],
    'pay_time'   => $order['pay_time'],
));
