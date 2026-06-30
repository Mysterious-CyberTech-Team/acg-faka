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
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? '');

if (empty($user) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者身份（只需验证user和appid归属关系）
$db = getDB();
$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(400, 'API不存在或无权操作');
}

// 构建查询条件
if (!empty($type) && in_array($type, ['vip', 'coin'])) {
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM api_km WHERE appid = ? AND type = ? AND status = 0");
    $stmt->bind_param('ss', $appid, $type);
} else {
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM api_km WHERE appid = ? AND status = 0");
    $stmt->bind_param('s', $appid);
}
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$count = intval($row['total']);

if ($count > 0) {
    jsonReturn(200, '卡密库存充足', ['count' => $count, 'sufficient' => true]);
} else {
    jsonReturn(200, '卡密库存不足', ['count' => 0, 'sufficient' => false]);
}
