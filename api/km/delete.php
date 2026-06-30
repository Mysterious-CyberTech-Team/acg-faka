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
$dense = safeFilter($_POST['dense'] ?? $_GET['dense'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($key) || empty($dense)) {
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

// 检查卡密是否存在且属于该API
$stmt = $db->prepare("SELECT id FROM api_km WHERE appid = ? AND km = ? LIMIT 1");
$stmt->bind_param('ss', $appid, $dense);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '卡密不存在');
}

// 删除卡密
$stmt = $db->prepare("DELETE FROM api_km WHERE appid = ? AND km = ?");
$stmt->bind_param('ss', $appid, $dense);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, '删除卡密', "开发者 {$user} 删除API {$appid} 卡密: {$dense}");
    jsonReturn(200, '卡密删除成功');
} else {
    jsonReturn(500, '卡密删除失败');
}
