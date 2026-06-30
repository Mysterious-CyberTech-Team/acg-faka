<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$key = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? '');

if (empty($user) || empty($appid) || empty($key)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者（只需验证身份，不需要密码，用key验证）
$dev = verifyDeveloper($user, '');
// 这里用key做验证，需要先查API归属
$db = getDB();
$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(400, 'API不存在或无权操作');
}

// 验证secret_key
if ($api['secret_key'] !== $key) {
    jsonReturn(400, '密钥错误');
}

// 构建查询条件
if (!empty($type) && in_array($type, ['vip', 'coin'])) {
    $stmt = $db->prepare("SELECT km, type, value FROM api_km WHERE appid = ? AND type = ? AND status = 0 ORDER BY RAND() LIMIT 1");
    $stmt->bind_param('ss', $appid, $type);
} else {
    $stmt = $db->prepare("SELECT km, type, value FROM api_km WHERE appid = ? AND status = 0 ORDER BY RAND() LIMIT 1");
    $stmt->bind_param('s', $appid);
}
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    jsonReturn(400, '没有可用的卡密');
}

$row = $result->fetch_assoc();

jsonReturn(200, '获取成功', [
    'km' => $row['km'],
    'type' => $row['type'],
    'value' => $row['value']
]);
