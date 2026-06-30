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
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
// 旧密码: 优先取用户输入的 oldpass, 兼容会话注入的 pass
$oldpass = safeFilter($_POST['oldpass'] ?? $pass);
// 新密码: 兼容前端字段名 newpass / password
$newpass = safeFilter($_POST['newpass'] ?? $_POST['password'] ?? $_GET['newpass'] ?? $_GET['password'] ?? '');

if (empty($user) || empty($oldpass) || empty($newpass)) {
    jsonReturn(400, '请填写完整信息');
}

if (!checkPassword($newpass)) {
    jsonReturn(400, '新密码格式不正确(6-30位)');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

// 验证旧密码
$stmt = $db->prepare('SELECT pass FROM developers WHERE user = ?');
$stmt->execute([$user]);
$row = $stmt->fetch();

if (!$row || !password_verify($oldpass, $row['pass'])) {
    jsonReturn(400, '旧密码错误');
}

// 更新密码
$hashedPass = password_hash($newpass, PASSWORD_DEFAULT);
$stmt = $db->prepare('UPDATE developers SET pass = ? WHERE user = ?');
$stmt->execute([$hashedPass, $user]);

addLog('修改密码', "开发者 {$user} 修改了密码");
jsonReturn(200, '密码修改成功');
