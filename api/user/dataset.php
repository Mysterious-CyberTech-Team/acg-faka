<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$mods = safeFilter($_POST['mods'] ?? $_GET['mods'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($mods)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 获取当前qm字段(JSON格式的隐私设置)
$qm = $apiUser['qm'] ?? '';
$settings = [];
if (!empty($qm) && $qm !== '这个人很懒，还没有签名') {
    $decoded = json_decode($qm, true);
    if (is_array($decoded)) {
        $settings = $decoded;
    }
}

// 允许的隐私字段
$allowedMods = ['user', 'QQ', 'name', 'grade', 'email', 'coin', 'exp', 'portrait', 'autograph'];
if (!in_array($mods, $allowedMods)) {
    jsonReturn(400, '无效的设置项');
}

// 切换显示/隐藏状态
if (isset($settings[$mods]) && $settings[$mods] === 'hidden') {
    $settings[$mods] = 'visible';
} else {
    $settings[$mods] = 'hidden';
}

// 保存回qm字段
$newQm = json_encode($settings, JSON_UNESCAPED_UNICODE);
$stmt = $db->prepare("UPDATE api_users SET qm = ? WHERE appid = ? AND user = ?");
$stmt->bind_param('sss', $newQm, $appid, $user);
$stmt->execute();
$stmt->close();

jsonReturn(200, '设置已更新', ['mods' => $mods, 'status' => $settings[$mods]]);
