<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 支付异步通知回调
 * 接收易支付POST回调: pay_type, trade_no, out_trade_no, trade_status, pay_money, param, sign, sign_type
 * 验证签名 -> 更新订单状态 -> 执行业务(vip加时间/coin加金币) -> 返回success
 */
require '../../config.php';

// 获取POST参数
$payType      = isset($_POST['pay_type']) ? $_POST['pay_type'] : '';
$tradeNo     = isset($_POST['trade_no']) ? $_POST['trade_no'] : '';
$outTradeNo  = isset($_POST['out_trade_no']) ? $_POST['out_trade_no'] : '';
$tradeStatus = isset($_POST['trade_status']) ? $_POST['trade_status'] : '';
$payMoney    = isset($_POST['pay_money']) ? $_POST['pay_money'] : '';
$param       = isset($_POST['param']) ? $_POST['param'] : '';
$sign        = isset($_POST['sign']) ? $_POST['sign'] : '';
$signType    = isset($_POST['sign_type']) ? $_POST['sign_type'] : '';

// 记录回调日志（调试用）
$logContent = json_encode($_POST, JSON_UNESCAPED_UNICODE);
addLog('system', 'pay_notify', '收到支付回调: ' . $logContent);

// 验证签名
$signParams = array(
    'pay_type'      => $payType,
    'trade_no'      => $tradeNo,
    'out_trade_no'  => $outTradeNo,
    'trade_status'  => $tradeStatus,
    'pay_money'     => $payMoney,
);

if (!empty($param)) {
    $signParams['param'] = $param;
}

ksort($signParams);
$signStr = '';
foreach ($signParams as $key => $val) {
    $signStr .= $key . '=' . $val . '&';
}
$signStr = rtrim($signStr, '&');
$mySign  = md5($signStr . PAY_KEY);

if ($mySign !== $sign) {
    addLog('system', 'pay_notify_fail', '签名验证失败: 订单' . $outTradeNo);
    echo 'sign error';
    exit;
}

// 验证订单是否存在
$db   = getDB();
$stmt = $db->prepare("SELECT * FROM pay_orders WHERE order_no = ? LIMIT 1");
$stmt->bind_param('s', $outTradeNo);
$stmt->execute();
$result = $stmt->get_result();

if (!$order = $result->fetch_assoc()) {
    addLog('system', 'pay_notify_fail', '订单不存在: ' . $outTradeNo);
    echo 'order not found';
    exit;
}

// 检查订单是否已处理
if ($order['status'] === 'paid') {
    echo 'success';
    exit;
}

// 验证支付状态
if ($tradeStatus !== 'TRADE_SUCCESS') {
    addLog('system', 'pay_notify_fail', '支付状态异常: ' . $tradeStatus . ' 订单: ' . $outTradeNo);
    echo 'trade status error';
    exit;
}

// 验证金额
$orderMoney = number_format(floatval($order['money']), 2, '.', '');
$payMoneyF  = number_format(floatval($payMoney), 2, '.', '');

if ($orderMoney !== $payMoneyF) {
    addLog('system', 'pay_notify_fail', '金额不匹配: 订单' . $orderMoney . ' 实付' . $payMoneyF);
    echo 'money mismatch';
    exit;
}

$db->autocommit(false);

try {
    // 更新订单状态
    $now = date('Y-m-d H:i:s');
    $stmt = $db->prepare("UPDATE pay_orders SET status = 'paid', trade_no = ?, pay_type = ?, pay_money = ?, pay_time = ? WHERE order_no = ? AND status = 'pending'");
    $stmt->bind_param('ssdss', $tradeNo, $payType, $payMoney, $now, $outTradeNo);
    $stmt->execute();

    if ($stmt->affected_rows <= 0) {
        throw new Exception('订单状态更新失败');
    }

    $appid = $order['appid'];
    $type  = $order['type'];
    $money = floatval($order['money']);

    if ($type === 'vip') {
        // VIP加时间：根据金额计算天数
        $days = 0;
        if ($money >= 99) {
            $days = 365;   // 年费
        } elseif ($money >= 30) {
            $days = 90;    // 季费
        } elseif ($money >= 10) {
            $days = 30;    // 月费
        }

        if ($days > 0) {
            // 查询API配置中的VIP到期时间
            $stmt = $db->prepare("SELECT * FROM apis WHERE appid = ? LIMIT 1");
            $stmt->bind_param('s', $appid);
            $stmt->execute();
            $apiInfo = $stmt->get_result()->fetch_assoc();

            $currentVip = $apiInfo ? $apiInfo['vip_expire'] : null;
            $baseTime = ($currentVip && strtotime($currentVip) > time()) ? strtotime($currentVip) : time();
            $newExpire = date('Y-m-d H:i:s', $baseTime + $days * 86400);

            $stmt = $db->prepare("UPDATE apis SET vip_expire = ? WHERE appid = ?");
            $stmt->bind_param('ss', $newExpire, $appid);
            $stmt->execute();

            addLog('system', 'pay_vip', 'VIP充值成功: ' . $appid . ' +' . $days . '天, 订单: ' . $outTradeNo);
        }
    } elseif ($type === 'coin') {
        // 金币充值：1元=10金币
        $coins = intval($money * 10);

        if ($coins > 0) {
            // 获取当前金币配置
            $stmt = $db->prepare("SELECT * FROM apis WHERE appid = ? LIMIT 1");
            $stmt->bind_param('s', $appid);
            $stmt->execute();
            $apiInfo = $stmt->get_result()->fetch_assoc();

            $currentCoins = $apiInfo ? intval($apiInfo['reg_coin']) : 0;
            $newCoins = $currentCoins + $coins;

            $stmt = $db->prepare("UPDATE apis SET reg_coin = ? WHERE appid = ?");
            $stmt->bind_param('is', $newCoins, $appid);
            $stmt->execute();

            addLog('system', 'pay_coin', '金币充值成功: ' . $appid . ' +' . $coins . '金币, 订单: ' . $outTradeNo);
        }
    }

    $db->commit();
    $db->autocommit(true);

    echo 'success';
    exit;

} catch (Exception $e) {
    $db->rollback();
    $db->autocommit(true);
    addLog('system', 'pay_notify_error', '处理失败: ' . $e->getMessage() . ' 订单: ' . $outTradeNo);
    echo 'fail';
    exit;
}
