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
$key = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');
$coin = intval($_POST['coin'] ?? $_GET['coin'] ?? 0);
$stock = intval($_POST['stock'] ?? $_GET['stock'] ?? 0);
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? '');
$tips = safeFilter($_POST['tips'] ?? $_GET['tips'] ?? '');
$fracture = floatval($_POST['fracture'] ?? $_GET['fracture'] ?? 1.00);
$introduce = safeFilter($_POST['introduce'] ?? $_GET['introduce'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($key) || empty($name) || empty($coin) || empty($type)) {
    jsonReturn(400, '请填写完整信息');
}

if (!in_array($type, ['vip', 'text', 'custom'])) {
    jsonReturn(400, '商品类型不正确，支持vip/text/custom');
}

if ($coin <= 0) {
    jsonReturn(400, '价格必须大于0');
}

if ($stock < 0) {
    jsonReturn(400, '库存不能为负数');
}

if ($fracture <= 0 || $fracture > 1) {
    jsonReturn(400, '折扣范围应在0-1之间');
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

// 验证secret_key
if ($api['secret_key'] !== $key) {
    jsonReturn(400, '密钥错误');
}

// 检查开发者VIP
if ($dev['viptime'] < time()) {
    jsonReturn(400, '开发者VIP已过期，无法创建商品');
}

// 处理图片上传
$img = '';
if (!empty($_FILES['file']['name'])) {
    $uploadDir = UPLOAD_PATH . 'shop/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed)) {
        jsonReturn(400, '图片格式不支持，仅支持jpg/png/gif/webp');
    }
    if ($_FILES['file']['size'] > UPLOAD_MAX_SIZE) {
        jsonReturn(400, '图片大小不能超过10MB');
    }
    $newName = $appid . '_' . time() . '_' . randomStr(8) . '.' . $ext;
    $uploadPath = $uploadDir . $newName;
    if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
        jsonReturn(500, '图片上传失败');
    }
    $img = 'uploads/shop/' . $newName;
}

$db = getDB();
$time = date('Y-m-d H:i:s');

$stmt = $db->prepare("INSERT INTO api_shop (appid, name, price, stock, type, tips, discount, introduce, img, create_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('ssisssdsss', $appid, $name, $coin, $stock, $type, $tips, $fracture, $introduce, $img, $time);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, '创建商品', "开发者 {$user} 在API {$appid} 创建商品: {$name}");
    jsonReturn(200, '商品创建成功');
} else {
    jsonReturn(500, '商品创建失败');
}
