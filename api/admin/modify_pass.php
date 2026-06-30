<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 管理员修改自己的密码
 * 参数: user, pass, newpass
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$user    = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass    = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$newpass = safeFilter($_POST['newpass'] ?? $_GET['newpass'] ?? '');

if (empty($user) || empty($pass) || empty($newpass)) {
    jsonReturn(400, '缺少必要参数');
}

if (!checkPassword($newpass)) {
    jsonReturn(400, '新密码格式不正确(6-30位)');
}

// 验证管理员身份
$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

// 新密码不能与旧密码相同
if ($pass === $newpass) {
    jsonReturn(400, '新密码不能与旧密码相同');
}

$db = getDB();
$hashed = password_hash($newpass, PASSWORD_DEFAULT);
$updated = false;

// 1. 更新 admin 表(如果存在该管理员)
try {
    $stmt = $db->prepare("UPDATE admin SET pass = ? WHERE user = ?");
    $stmt->execute([$hashed, $user]);
    if ($stmt->rowCount() > 0) $updated = true;
} catch (Throwable $e) {
    // admin 表可能不存在
}

// 2. 更新 developers 表(如果该管理员也在 developers 表)
try {
    $stmt = $db->prepare("UPDATE developers SET pass = ? WHERE user = ? AND is_admin >= 1");
    $stmt->execute([$hashed, $user]);
    if ($stmt->rowCount() > 0) $updated = true;
} catch (Throwable $e) {
    // 忽略
}

if ($updated) {
    addLog($user, '修改密码', '管理员 ' . $user . ' 修改了密码');
    jsonReturn(200, '密码修改成功');
} else {
    jsonReturn(500, '密码修改失败，请稍后重试');
}
