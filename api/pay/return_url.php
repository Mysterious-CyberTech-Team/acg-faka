<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 支付同步跳转回调
 * 接收GET参数: pid, trade_no, out_trade_no, type, pay_money, trade_status, param, sign, sign_type
 * 显示支付结果页面(HTML)
 */
require '../../config.php';

// 获取GET参数
$tradeStatus = isset($_GET['trade_status']) ? $_GET['trade_status'] : '';
$outTradeNo  = isset($_GET['out_trade_no']) ? safeFilter($_GET['out_trade_no']) : '';
$payMoney    = isset($_GET['pay_money']) ? safeFilter($_GET['pay_money']) : '';
$tradeNo     = isset($_GET['trade_no']) ? safeFilter($_GET['trade_no']) : '';
$payType     = isset($_GET['type']) ? safeFilter($_GET['type']) : '';

// 查询订单信息
$db   = getDB();
$stmt = $db->prepare("SELECT * FROM pay_orders WHERE order_no = ? LIMIT 1");
$stmt->bind_param('s', $outTradeNo);
$stmt->execute();
$result = $stmt->get_result();
$order  = $result->fetch_assoc();

$isSuccess = ($tradeStatus === 'TRADE_SUCCESS' || ($order && $order['status'] === 'paid'));
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>支付结果 - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            max-width: 480px;
            width: 100%;
            overflow: hidden;
        }
        .header {
            background: <?php echo $isSuccess ? 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)' : 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'; ?>;
            padding: 40px 30px;
            text-align: center;
        }
        .icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }
        .header h1 {
            color: #fff;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            margin-top: 8px;
        }
        .content {
            padding: 30px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .info-item:last-child { border-bottom: none; }
        .info-label { color: #999; }
        .info-value { color: #333; font-weight: 500; }
        .status-success { color: #52c41a; }
        .status-fail { color: #f5222d; }
        .footer {
            padding: 20px 30px 30px;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 12px 40px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .tip {
            margin-top: 15px;
            font-size: 12px;
            color: #bbb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon"><?php echo $isSuccess ? '&#10003;' : '&#10007;'; ?></div>
            <h1><?php echo $isSuccess ? '支付成功' : '支付失败'; ?></h1>
            <p><?php echo $isSuccess ? '您的订单已支付完成，感谢您的支持！' : '支付未完成，请重试或联系客服。'; ?></p>
        </div>
        <div class="content">
            <div class="info-item">
                <span class="info-label">订单号</span>
                <span class="info-value"><?php echo htmlspecialchars($outTradeNo); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">支付金额</span>
                <span class="info-value">&yen; <?php echo htmlspecialchars($payMoney); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">支付方式</span>
                <span class="info-value"><?php echo $payType === 'alipay' ? '支付宝' : ($payType === 'wxpay' ? '微信支付' : $payType); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">交易流水号</span>
                <span class="info-value"><?php echo htmlspecialchars($tradeNo); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">支付状态</span>
                <span class="info-value <?php echo $isSuccess ? 'status-success' : 'status-fail'; ?>">
                    <?php echo $isSuccess ? '已支付' : '未支付'; ?>
                </span>
            </div>
        </div>
        <div class="footer">
            <a href="<?php echo SITE_URL; ?>" class="btn btn-primary">返回首页</a>
            <p class="tip">如有问题请联系客服</p>
        </div>
    </div>
</body>
</html>
