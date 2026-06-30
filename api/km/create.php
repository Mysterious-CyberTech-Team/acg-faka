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
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? '');
$value = intval($_POST['value'] ?? $_GET['value'] ?? 0);
$number = intval($_POST['number'] ?? $_GET['number'] ?? 1);
$key = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($type) || empty($value) || empty($number) || empty($key)) {
    jsonReturn(400, '请填写完整信息');
}

if (!in_array($type, ['vip', 'coin'])) {
    jsonReturn(400, '卡密类型不正确，支持vip/coin');
}

if ($value <= 0) {
    jsonReturn(400, '额度必须大于0');
}

if ($number <= 0 || $number > 50) {
    jsonReturn(400, '生成数量范围为1-50');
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
$time = date('Y-m-d H:i:s');
$kmList = [];

// 生成卡密
for ($i = 0; $i < $number; $i++) {
    $km = randomStr(16);
    $stmt = $db->prepare("INSERT INTO api_km (appid, km, type, value, status, create_time) VALUES (?, ?, ?, ?, 0, ?)");
    $stmt->bind_param('sssis', $appid, $km, $type, $value, $time);
    $stmt->execute();
    $kmList[] = $km;
}

addLog($user, '生成卡密', "开发者 {$user} 在API {$appid} 生成 {$number} 张 {$type} 卡密，额度 {$value}");
jsonReturn(200, '卡密生成成功', ['list' => $kmList, 'count' => count($kmList)]);
