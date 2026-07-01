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
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($appid) || empty($user) || empty($pass) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 检查商城开关
$stmt = $db->prepare("SELECT shop_open, shop_msg FROM api_list WHERE appid = ? LIMIT 1");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(400, 'API不存在');
}
$apiInfo = $stmt->fetch(\PDO::FETCH_ASSOC);
if ($apiInfo['shop_open'] != 1) {
    jsonReturn(400, $apiInfo['shop_msg']);
}

// 验证用户
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 检查用户是否被封禁
if ($apiUser['status'] != 1) {
    jsonReturn(400, '账号已被封禁');
}

// 获取商品信息
$stmt = $db->prepare("SELECT * FROM api_shop WHERE id = ? AND appid = ? AND status = 1 LIMIT 1");
$stmt->execute([$id, $appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(400, '商品不存在或已下架');
}
$shop = $stmt->fetch(\PDO::FETCH_ASSOC);

// 检查库存
if ($shop['stock'] <= 0) {
    jsonReturn(400, '商品库存不足');
}

// 计算价格（VIP折扣）
$price = $shop['price'];
$isVip = ($apiUser['viptime'] > time());
if ($isVip && $shop['discount'] > 0 && $shop['discount'] < 1) {
    $price = intval(ceil($price * $shop['discount']));
}

// 检查用户金币是否足够
if ($apiUser['coin'] < $price) {
    jsonReturn(400, '金币不足，需要' . $price . '金币');
}

$usersj = safeFilter($appid) . 'user';

// 开始事务
$db->beginTransaction();

try {
    // 扣除用户金币
    $newCoin = $apiUser['coin'] - $price;
    $stmt = $db->prepare("UPDATE `{$usersj}` SET `jb` = ? WHERE `user` = ?");
    $stmt->execute([$newCoin, $user]);

    // 减少库存，增加销量
    $newStock = $shop['stock'] - 1;
    $newSold = $shop['sold'] + 1;
    $stmt = $db->prepare("UPDATE api_shop SET stock = ?, sold = ? WHERE id = ? AND appid = ?");
    $stmt->execute([$newStock, $newSold, $id, $appid]);

    // 发货处理
    $deliverContent = '';
    $deliverLink = '';
    switch ($shop['type']) {
        case 'vip':
            // VIP类型：增加VIP时间
            $vipDays = intval($shop['tips']);
            if ($vipDays <= 0) {
                $db->rollback();
                jsonReturn(400, '商品VIP天数配置错误');
            }
            $currentVip = intval($apiUser['viptime']);
            $baseTime = ($currentVip > time()) ? $currentVip : time();
            $newVipTime = $baseTime + $vipDays * 86400;
            $stmt = $db->prepare("UPDATE `{$usersj}` SET `viptime` = ? WHERE `user` = ?");
            $stmt->execute([$newVipTime, $user]);
            $deliverContent = "VIP {$vipDays}天，到期时间：" . date('Y-m-d H:i:s', $newVipTime);
            break;

        case 'text':
            // 文本类型：发送邮件
            if (!empty($apiUser['email'])) {
                $mailTitle = '商品发货通知 - ' . $shop['name'];
                $mailContent = "<h3>购买成功</h3><p>您购买的商品：{$shop['name']}</p><p>发货内容：{$shop['tips']}</p>";
                sendMail($apiUser['email'], $mailTitle, $mailContent);
            }
            $deliverContent = $shop['tips'];
            $deliverLink = $shop['link'] ?? '';
            break;

        case 'custom':
            // 自定义类型：记录购买
            $deliverContent = $shop['tips'];
            break;

        default:
            $db->rollback();
            jsonReturn(400, '未知商品类型');
    }

    // 记录购买
    $time = date('Y-m-d H:i:s');
    $stmt = $db->prepare("INSERT INTO api_purchase (appid, user, shop_id, title, content, img, coin, link, create_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$appid, $user, $id, $shop['name'], $deliverContent, $shop['img'], $price, $deliverLink, $time]);

    $db->commit();
    jsonReturn(200, '购买成功', ['content' => $deliverContent, 'link' => $deliverLink, 'coin' => $price]);

} catch (Exception $e) {
    $db->rollback();
    jsonReturn(500, '购买失败：' . $e->getMessage());
}
