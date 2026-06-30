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
$email = safeFilter($_POST['email'] ?? $_GET['email'] ?? '');
$code = safeFilter($_POST['code'] ?? $_GET['code'] ?? '');

if (empty($user) || empty($pass) || empty($email) || empty($code)) {
    jsonReturn(400, '请填写完整信息');
}

if (!checkEmail($email)) {
    jsonReturn(400, '邮箱格式不正确');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

// 验证验证码
$stmt = $db->prepare('SELECT id, yzm FROM api_yzm WHERE email = ? AND type = ? AND status = 0 AND create_time > ? ORDER BY id DESC LIMIT 1');
$stmt->execute([$email, 'modify', time() - 600]);
$row = $stmt->fetch();
if (!$row) {
    jsonReturn(400, '请先获取验证码');
}
if ($row['yzm'] !== $code) {
    jsonReturn(400, '验证码错误');
}

// 标记验证码已使用
$stmt = $db->prepare('UPDATE api_yzm SET status = 1 WHERE id = ?');
$stmt->execute([$row['id']]);

// 检查邮箱是否已被其他人使用
$stmt = $db->prepare('SELECT id FROM developers WHERE email = ? AND user != ?');
$stmt->execute([$email, $user]);
if ($stmt->fetch()) {
    jsonReturn(400, '该邮箱已被其他账号使用');
}

// 更新邮箱
$stmt = $db->prepare('UPDATE developers SET email = ? WHERE user = ?');
$stmt->execute([$email, $user]);

addLog('修改邮箱', "开发者 {$user} 修改邮箱为 {$email}");
jsonReturn(200, '邮箱修改成功');
