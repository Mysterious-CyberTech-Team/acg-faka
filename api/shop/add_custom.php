<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$shopname = safeFilter($_POST['shopname'] ?? $_GET['shopname'] ?? '');
$price = intval($_POST['price'] ?? $_GET['price'] ?? 0);

if (empty($user) || empty($pass) || empty($appid) || empty($shopname) || empty($price)) {
    jsonReturn(400, '请填写完整信息');
}

if ($price <= 0) {
    jsonReturn(400, '价格必须大于0');
}

// 验证开发者
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();
$time = date('Y-m-d H:i:s');

// 添加自定义类型商品，库存默认为-1表示无限
$stmt = $db->prepare("INSERT INTO api_shop (appid, name, price, stock, type, tips, discount, introduce, img, create_time) VALUES (?, ?, ?, -1, 'custom', '', 1.00, '', '', ?)");
$stmt->bind_param('ssis', $appid, $shopname, $price, $time);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, '添加自定义商品', "开发者 {$user} 在API {$appid} 添加自定义商品: {$shopname}");
    jsonReturn(200, '自定义商品添加成功');
} else {
    jsonReturn(500, '自定义商品添加失败');
}
