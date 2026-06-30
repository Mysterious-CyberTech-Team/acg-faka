<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$email = safeFilter($_POST['email'] ?? $_GET['email'] ?? '');
$code = safeFilter($_POST['code'] ?? $_GET['code'] ?? '');
// 兼容前端字段名 newpass / new_pass
$new_pass = safeFilter($_POST['newpass'] ?? $_POST['new_pass'] ?? $_GET['newpass'] ?? $_GET['new_pass'] ?? '');

if (empty($email) || empty($code) || empty($new_pass)) {
    jsonReturn(400, '请填写完整信息');
}

if (!checkEmail($email)) {
    jsonReturn(400, '邮箱格式不正确');
}

if (!checkPassword($new_pass)) {
    jsonReturn(400, '密码格式不正确(6-30位)');
}

$db = getDB();

// 验证验证码
$stmt = $db->prepare('SELECT id, yzm FROM api_yzm WHERE email = ? AND type = ? AND status = 0 AND create_time > ? ORDER BY id DESC LIMIT 1');
$stmt->execute([$email, 'reset', time() - 600]);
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

// 查找用户
$stmt = $db->prepare('SELECT id FROM developers WHERE email = ?');
$stmt->execute([$email]);
$userRow = $stmt->fetch();
if (!$userRow) {
    jsonReturn(400, '该邮箱未注册');
}

// 重置密码
$hashedPass = password_hash($new_pass, PASSWORD_DEFAULT);
$stmt = $db->prepare('UPDATE developers SET pass = ? WHERE id = ?');
$stmt->execute([$hashedPass, $userRow['id']]);

addLog('密码找回', "通过邮箱 {$email} 重置了密码");
jsonReturn(200, '密码重置成功');
