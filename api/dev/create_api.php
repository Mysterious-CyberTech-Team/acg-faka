<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');

if (empty($user) || empty($pass) || empty($name)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

// 检查VIP状态
$stmt = $db->prepare('SELECT viptime FROM developers WHERE user = ?');
$stmt->execute([$user]);
$row = $stmt->fetch();
if ($row['viptime'] < time()) {
    jsonReturn(400, 'VIP已过期，无法创建API');
}

// 检查API数量限制
$maxApi = getConfig('max_api_per_user') ?: 10;
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_list WHERE user = ?');
$stmt->execute([$user]);
$countRow = $stmt->fetch();
if ($countRow['cnt'] >= $maxApi) {
    jsonReturn(400, "已达到API数量上限({$maxApi}个)");
}

// 生成appid和secret_key
$appid = generateAppId();
$secretKey = generateSecretKey();
$now = date('Y-m-d H:i:s');

// 创建API
$stmt = $db->prepare('INSERT INTO api_list (appid, user, name, secret_key, time, status) VALUES (?, ?, ?, ?, ?, 1)');
$result = $stmt->execute([$appid, $user, $name, $secretKey, $now]);

if ($result) {
    // 确保用户表存在
    ensureUserTables($appid);

    // 更新开发者API数量
    $stmt = $db->prepare('UPDATE developers SET api_count = api_count + 1 WHERE user = ?');
    $stmt->execute([$user]);

    addLog('创建API', "开发者 {$user} 创建了API: {$name} ({$appid})");
    jsonReturn(200, 'API创建成功', [
        'appid' => $appid,
        'secret_key' => $secretKey,
        'name' => $name
    ]);
} else {
    jsonReturn(500, 'API创建失败，请稍后重试');
}
