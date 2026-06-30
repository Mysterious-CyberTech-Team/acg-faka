<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 创建支付订单
 * 参数: user, appid, money, type(vip/coin), remark(可选)
 */
require '../../config.php';

$user   = isset($_POST['user']) ? safeFilter($_POST['user']) : '';
$appid  = isset($_POST['appid']) ? safeFilter($_POST['appid']) : '';
$money  = isset($_POST['money']) ? floatval($_POST['money']) : 0;
$type   = isset($_POST['type']) ? safeFilter($_POST['type']) : '';
$remark = isset($_POST['remark']) ? safeFilter($_POST['remark']) : '';

// 参数校验
if (empty($user) || empty($appid) || empty($money) || empty($type)) {
    jsonReturn(-1, '缺少必要参数');
}

if (!in_array($type, array('vip', 'coin'))) {
    jsonReturn(-1, 'type参数错误，仅支持vip/coin');
}

if ($money <= 0) {
    jsonReturn(-1, '金额必须大于0');
}

// 验证开发者身份
$dev = verifyDeveloper($user, '');
if (!$dev) {
    $pass = isset($_POST['pass']) ? safeFilter($_POST['pass']) : '';
    if (empty($pass)) {
        jsonReturn(-1, '用户验证失败');
    }
    $dev = verifyDeveloper($user, $pass);
    if (!$dev) {
        jsonReturn(-1, '用户名或密码错误');
    }
}

$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(-1, 'API不存在或不属于该用户');
}

// 生成订单号
$orderNo = date('YmdHis') . mt_rand(100000, 999999);

// 构建支付参数
$payType = 'alipay'; // 默认支付宝，可扩展
$notifyUrl = SITE_URL . '/api/pay/notify_url.php';
$returnUrl = SITE_URL . '/api/pay/return_url.php';

// 构建签名参数
$params = array(
    'pid'          => PAY_ID,
    'type'         => $payType,
    'out_trade_no' => $orderNo,
    'notify_url'   => $notifyUrl,
    'return_url'   => $returnUrl,
    'name'         => ($type === 'vip' ? 'VIP会员' : '金币充值'),
    'money'        => number_format($money, 2, '.', ''),
);

// 按key排序生成签名
ksort($params);
$signStr = '';
foreach ($params as $key => $val) {
    $signStr .= $key . '=' . $val . '&';
}
$signStr = rtrim($signStr, '&');
$sign = md5($signStr . PAY_KEY);
$params['sign'] = $sign;
$params['sign_type'] = 'MD5';

// 生成支付URL
$payUrl = PAY_URL . '?' . http_build_query($params);

// 写入订单到数据库
$db   = getDB();
$ip   = getRealIp();
$time = date('Y-m-d H:i:s');

$stmt = $db->prepare("INSERT INTO pay_orders (order_no, appid, user, money, type, remark, pay_url, ip, create_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
$stmt->bind_param('sssddssss', $orderNo, $appid, $user, $money, $type, $remark, $payUrl, $ip, $time);
$stmt->execute();

if ($stmt->affected_rows <= 0) {
    jsonReturn(500, '订单创建失败，请稍后重试');
}

jsonReturn(0, '订单创建成功', array(
    'order_no' => $orderNo,
    'pay_url'  => $payUrl,
    'money'    => number_format($money, 2, '.', ''),
    'type'     => $type,
));
