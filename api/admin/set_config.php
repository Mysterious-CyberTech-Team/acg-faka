<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 设置系统配置
 * 参数: user, pass, key, value
 */
require '../../config.php';

$user  = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass  = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$key   = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');
$value = safeFilter($_POST['value'] ?? $_GET['value'] ?? '');

if (empty($user) || empty($pass) || empty($key)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

// 检查key是否已存在
$stmt = $db->prepare("SELECT id FROM system_config WHERE `key` = ? LIMIT 1");
$stmt->execute([$key]);

if ($stmt->fetch()) {
    // 更新
    $stmt = $db->prepare("UPDATE system_config SET `value` = ? WHERE `key` = ?");
    $stmt->execute([$value, $key]);
} else {
    // 插入
    $stmt = $db->prepare("INSERT INTO system_config (`key`, `value`) VALUES (?, ?)");
    $stmt->execute([$key, $value]);
}

addLog($user, '设置系统配置', '管理员 ' . $user . ' 设置了配置项: ' . $key . ' = ' . $value);

jsonReturn(200, '设置成功');
