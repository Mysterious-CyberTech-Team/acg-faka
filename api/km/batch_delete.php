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

if (empty($user) || empty($pass) || empty($appid) || empty($key)) {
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

// 删除该API下所有卡密
$stmt = $db->prepare("DELETE FROM api_km WHERE appid = ?");
$stmt->bind_param('s', $appid);
$stmt->execute();

$deletedCount = $stmt->affected_rows;

addLog($user, '批量删除卡密', "开发者 {$user} 批量删除API {$appid} 下所有卡密，共 {$deletedCount} 张");
jsonReturn(200, '批量删除成功', ['count' => $deletedCount]);
