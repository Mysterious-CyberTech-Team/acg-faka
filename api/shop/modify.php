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
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');
$coin = intval($_POST['coin'] ?? $_GET['coin'] ?? 0);
$stock = intval($_POST['stock'] ?? $_GET['stock'] ?? 0);
$fracture = floatval($_POST['fracture'] ?? $_GET['fracture'] ?? 0);
$introduce = safeFilter($_POST['introduce'] ?? $_GET['introduce'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($key) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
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

$db = getDB();

// 检查商品是否存在且属于该API
$stmt = $db->prepare("SELECT id FROM api_shop WHERE id = ? AND appid = ? LIMIT 1");
$stmt->bind_param('is', $id, $appid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '商品不存在或无权操作');
}

// 构建更新语句
$updateFields = [];
$params = [];
$types = '';

if (!empty($name)) {
    $updateFields[] = "`name` = ?";
    $params[] = $name;
    $types .= 's';
}
if ($coin > 0) {
    $updateFields[] = "`price` = ?";
    $params[] = $coin;
    $types .= 'i';
}
if ($stock >= 0) {
    $updateFields[] = "`stock` = ?";
    $params[] = $stock;
    $types .= 'i';
}
if ($fracture > 0 && $fracture <= 1) {
    $updateFields[] = "`discount` = ?";
    $params[] = $fracture;
    $types .= 'd';
}
if ($introduce !== '') {
    $updateFields[] = "`introduce` = ?";
    $params[] = $introduce;
    $types .= 's';
}

if (empty($updateFields)) {
    jsonReturn(400, '没有需要修改的内容');
}

$params[] = $id;
$types .= 'i';

$sql = "UPDATE api_shop SET " . implode(', ', $updateFields) . " WHERE id = ?";
$stmt = $db->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, '修改商品', "开发者 {$user} 修改API {$appid} 商品ID: {$id}");
    jsonReturn(200, '商品修改成功');
} else {
    jsonReturn(200, '商品信息未变更');
}
