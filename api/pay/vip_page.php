<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * VIP购买页面
 * 参数: appid, user, pass
 * 生成VIP购买页面(HTML，含不同套餐的支付链接)
 */
require '../../config.php';

header('Content-Type: text/html; charset=utf-8');

$appid = isset($_GET['appid']) ? safeFilter($_GET['appid']) : '';
$user  = isset($_GET['user']) ? safeFilter($_GET['user']) : '';
$pass  = isset($_GET['pass']) ? safeFilter($_GET['pass']) : '';

// 参数校验
if (empty($appid) || empty($user) || empty($pass)) {
    echo '<script>alert("缺少必要参数");history.back();</script>';
    exit;
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    echo '<script>alert("用户验证失败");history.back();</script>';
    exit;
}

// VIP套餐配置
$packages = array(
    array(
        'name'  => '月度VIP',
        'price' => 10,
        'days'  => 30,
        'color' => '#667eea',
        'desc'  => '适合短期使用',
        'badge' => '',
    ),
    array(
        'name'  => '季度VIP',
        'price' => 30,
        'days'  => 90,
        'color' => '#764ba2',
        'desc'  => '最受欢迎',
        'badge' => '推荐',
    ),
    array(
        'name'  => '年度VIP',
        'price' => 99,
        'days'  => 365,
        'color' => '#f093fb',
        'desc'  => '超值之选，省63元',
        'badge' => '最划算',
    ),
);

// 生成各套餐的支付链接
foreach ($packages as &$pkg) {
    $params = array(
        'pid'          => PAY_ID,
        'type'         => 'alipay',
        'out_trade_no' => date('YmdHis') . mt_rand(100000, 999999),
        'notify_url'   => SITE_URL . '/api/pay/notify_url.php',
        'return_url'   => SITE_URL . '/api/pay/return_url.php',
        'name'         => 'VIP会员-' . $pkg['name'],
        'money'        => number_format($pkg['price'], 2, '.', ''),
    );
    ksort($params);
    $signStr = '';
    foreach ($params as $key => $val) {
        $signStr .= $key . '=' . $val . '&';
    }
    $signStr = rtrim($signStr, '&');
    $params['sign'] = md5($signStr . PAY_KEY);
    $params['sign_type'] = 'MD5';
    $pkg['pay_url'] = PAY_URL . '?' . http_build_query($params);
    $pkg['order_no'] = $params['out_trade_no'];
}
unset($pkg);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP会员购买 - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        .page-header {
            text-align: center;
            color: #fff;
            margin-bottom: 40px;
        }
        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .page-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        .packages {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        .package {
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .package:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .badge {
            position: absolute;
            top: -12px;
            right: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
            padding: 4px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .pkg-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 28px;
            color: #fff;
        }
        .pkg-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .pkg-desc {
            font-size: 13px;
            color: #999;
            margin-bottom: 20px;
        }
        .pkg-price {
            margin-bottom: 25px;
        }
        .pkg-price .currency {
            font-size: 18px;
            font-weight: 600;
            vertical-align: top;
            line-height: 2;
        }
        .pkg-price .amount {
            font-size: 48px;
            font-weight: 700;
        }
        .pkg-price .unit {
            font-size: 14px;
            color: #999;
            display: block;
            margin-top: 5px;
        }
        .pkg-features {
            list-style: none;
            margin-bottom: 25px;
            text-align: left;
        }
        .pkg-features li {
            padding: 8px 0;
            font-size: 14px;
            color: #666;
            border-bottom: 1px solid #f5f5f5;
        }
        .pkg-features li:last-child { border-bottom: none; }
        .pkg-features li::before {
            content: '\2713';
            color: #52c41a;
            margin-right: 8px;
            font-weight: bold;
        }
        .buy-btn {
            display: block;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        .buy-btn:hover { opacity: 0.9; }
        .footer-note {
            text-align: center;
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>VIP会员购买</h1>
            <p>开通VIP会员，享受更多专属特权</p>
        </div>
        <div class="packages">
            <?php foreach ($packages as $pkg): ?>
            <div class="package">
                <?php if (!empty($pkg['badge'])): ?>
                <span class="badge"><?php echo htmlspecialchars($pkg['badge']); ?></span>
                <?php endif; ?>
                <div class="pkg-icon" style="background: <?php echo $pkg['color']; ?>;">&#9733;</div>
                <div class="pkg-name"><?php echo htmlspecialchars($pkg['name']); ?></div>
                <div class="pkg-desc"><?php echo htmlspecialchars($pkg['desc']); ?></div>
                <div class="pkg-price">
                    <span class="currency">&yen;</span>
                    <span class="amount"><?php echo $pkg['price']; ?></span>
                    <span class="unit"><?php echo $pkg['days']; ?>天</span>
                </div>
                <ul class="pkg-features">
                    <li>VIP专属标识</li>
                    <li>优先技术支持</li>
                    <li>无限制API调用</li>
                    <li>专属功能解锁</li>
                    <li>有效期<?php echo $pkg['days']; ?>天</li>
                </ul>
                <a href="<?php echo htmlspecialchars($pkg['pay_url']); ?>" class="buy-btn" style="background: <?php echo $pkg['color']; ?>;">立即购买</a>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="footer-note">支付即表示同意《VIP服务协议》 | 如有疑问请联系客服</p>
    </div>
</body>
</html>
