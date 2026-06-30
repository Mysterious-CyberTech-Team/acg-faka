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
$imei = safeFilter($_POST['imei'] ?? $_GET['imei'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($imei)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

// 验证API归属
$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();

// 检查IMEI是否已存在
$stmt = $db->prepare("SELECT * FROM api_imei WHERE appid = ? AND imei = ? LIMIT 1");
$stmt->execute([$appid, $imei]);
if ($stmt->fetch()) {
    jsonReturn(400, '该IMEI已存在');
}

// 添加IMEI
$time = time();
$stmt = $db->prepare("INSERT INTO api_imei (appid, imei, create_time) VALUES (?, ?, ?)");
$stmt->execute([$appid, $imei, $time]);

addLog($user, 'imei_add', "添加IMEI: {$imei}");
jsonReturn(200, '添加成功');
