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
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(401, "开发者账号或密码错误");
}
$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(403, "该API不属于当前开发者");
}

$db = getDB();

$today = date('Y-m-d');

// 启动数
$stmt = $db->prepare('SELECT COALESCE(SUM(count), 0) as total FROM api_statistics WHERE appid = ? AND type = ?');
$stmt->execute([$appid, 'startup']);
$startupTotal = $stmt->fetch()['total'];

// 今日启动数
$stmt = $db->prepare('SELECT COALESCE(SUM(count), 0) as total FROM api_statistics WHERE appid = ? AND type = ? AND date = ?');
$stmt->execute([$appid, 'startup', $today]);
$todayStartup = $stmt->fetch()['total'];

// 用户数
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_users WHERE appid = ?');
$stmt->execute([$appid]);
$userCount = $stmt->fetch()['cnt'];

// 今日注册
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_users WHERE appid = ? AND DATE(zctime) = ?');
$stmt->execute([$appid, $today]);
$todayReg = $stmt->fetch()['cnt'];

// 卡密数
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_km WHERE appid = ?');
$stmt->execute([$appid]);
$kmCount = $stmt->fetch()['cnt'];

// 文档数
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_doc WHERE appid = ?');
$stmt->execute([$appid]);
$docCount = $stmt->fetch()['cnt'];

// 反馈数
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_feedback WHERE appid = ?');
$stmt->execute([$appid]);
$feedbackCount = $stmt->fetch()['cnt'];

// 商城数
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_shop WHERE appid = ?');
$stmt->execute([$appid]);
$shopCount = $stmt->fetch()['cnt'];

// 今日签到
$stmt = $db->prepare('SELECT COUNT(*) as cnt FROM api_sign_log WHERE appid = ? AND sign_date = ?');
$stmt->execute([$appid, $today]);
$todaySign = $stmt->fetch()['cnt'];

jsonReturn(200, '获取成功', [
    'startup_total' => (int)$startupTotal,
    'startup_today' => (int)$todayStartup,
    'user_count' => (int)$userCount,
    'today_reg' => (int)$todayReg,
    'km_count' => (int)$kmCount,
    'doc_count' => (int)$docCount,
    'feedback_count' => (int)$feedbackCount,
    'shop_count' => (int)$shopCount,
    'today_sign' => (int)$todaySign
]);
