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
$email = safeFilter($_POST['email'] ?? $_GET['email'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

// 如果未提供新邮箱，使用当前数据库中的邮箱
if (empty($email)) {
    $stmt = $db->prepare('SELECT email FROM developers WHERE user = ?');
    $stmt->execute([$user]);
    $row = $stmt->fetch();
    $email = $row['email'] ?? '';
}

if (empty($email)) {
    jsonReturn(400, '当前账号未绑定邮箱');
}

// 生成验证码
$yzm = randomStr(6);

// 删除旧的未使用验证码
$stmt = $db->prepare('UPDATE api_yzm SET status = 1 WHERE email = ? AND type = ? AND status = 0');
$stmt->execute([$email, 'modify']);

// 插入新验证码
$stmt = $db->prepare('INSERT INTO api_yzm (email, yzm, type, status, create_time) VALUES (?, ?, ?, 0, ?)');
$stmt->execute([$email, $yzm, 'modify', time()]);

// 发送邮件
$subject = '修改邮箱验证码';
$body = "您正在修改邮箱，验证码为：{$yzm}，10分钟内有效。如非本人操作，请忽略。";
$result = sendMail($email, $subject, $body);

if ($result) {
    jsonReturn(200, '验证码已发送');
} else {
    jsonReturn(500, '验证码发送失败，请稍后重试');
}
