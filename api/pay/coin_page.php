<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 金币购买页面
 * 参数: appid, user, pass
 * 生成金币购买页面(HTML，含不同金额的支付链接)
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

// 金币套餐配置 (1元=10金币)
$packages = array(
    array(
        'name'  => '基础包',
        'price' => 5,
        'coins' => 50,
        'bonus' => 0,
        'color' => '#36d1dc',
        'desc'  => '体验金币功能',
        'badge' => '',
    ),
    array(
        'name'  => '超值包',
        'price' => 20,
        'coins' => 200,
        'bonus' => 20,
        'color' => '#5b86e5',
        'desc'  => '额外赠送20金币',
        'badge' => '推荐',
    ),
    array(
        'name'  => '豪华包',
        'price' => 50,
        'coins' => 500,
        'bonus' => 80,
        'color' => '#c471f5',
        'desc'  => '额外赠送80金币',
        'badge' => '超值',
    ),
    array(
        'name'  => '至尊包',
        'price' => 100,
        'coins' => 1000,
        'bonus' => 200,
        'color' => '#f64f59',
        'desc'  => '额外赠送200金币',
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
        'name'         => '金币充值-' . $pkg['name'],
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
    <title>金币充值 - <?php echo SITE_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container { max-width: 1100px; margin: 0 auto; }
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
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }
        .package {
            background: #fff;
            border-radius: 16px;
            padding: 28px 24px;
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
            right: 16px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .pkg-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 26px;
            color: #fff;
        }
        .pkg-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
        }
        .pkg-desc {
            font-size: 12px;
            color: #999;
            margin-bottom: 16px;
        }
        .coin-amount {
            font-size: 36px;
            font-weight: 700;
            color: #f5a623;
            margin-bottom: 4px;
        }
        .coin-amount span { font-size: 16px; }
        .coin-bonus {
            font-size: 13px;
            color: #f5222d;
            font-weight: 500;
            margin-bottom: 16px;
            min-height: 20px;
        }
        .pkg-price {
            margin-bottom: 20px;
        }
        .pkg-price .currency { font-size: 16px; font-weight: 600; }
        .pkg-price .amount { font-size: 32px; font-weight: 700; }
        .buy-btn {
            display: block;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        .buy-btn:hover { opacity: 0.9; }
        .rate-info {
            text-align: center;
            margin-top: 30px;
            padding: 16px 24px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            color: #fff;
            font-size: 14px;
        }
        .footer-note {
            text-align: center;
            color: rgba(255,255,255,0.7);
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1>金币充值中心</h1>
            <p>充值金币，畅享更多功能</p>
        </div>
        <div class="packages">
            <?php foreach ($packages as $pkg): ?>
            <div class="package">
                <?php if (!empty($pkg['badge'])): ?>
                <span class="badge"><?php echo htmlspecialchars($pkg['badge']); ?></span>
                <?php endif; ?>
                <div class="pkg-icon" style="background: <?php echo $pkg['color']; ?>;">&#9679;</div>
                <div class="pkg-name"><?php echo htmlspecialchars($pkg['name']); ?></div>
                <div class="pkg-desc"><?php echo htmlspecialchars($pkg['desc']); ?></div>
                <div class="coin-amount"><?php echo $pkg['coins']; ?> <span>金币</span></div>
                <?php if ($pkg['bonus'] > 0): ?>
                <div class="coin-bonus">赠送 <?php echo $pkg['bonus']; ?> 金币</div>
                <?php else: ?>
                <div class="coin-bonus">&nbsp;</div>
                <?php endif; ?>
                <div class="pkg-price">
                    <span class="currency">&yen;</span>
                    <span class="amount"><?php echo $pkg['price']; ?></span>
                </div>
                <a href="<?php echo htmlspecialchars($pkg['pay_url']); ?>" class="buy-btn" style="background: <?php echo $pkg['color']; ?>;">立即充值</a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="rate-info">兑换比例: 1元 = 10金币</div>
        <p class="footer-note">充值即表示同意《金币服务协议》 | 如有疑问请联系客服</p>
    </div>
</body>
</html>
