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
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? 'reg');

if (empty($email)) {
    jsonReturn(400, '请填写邮箱');
}

if (!checkEmail($email)) {
    jsonReturn(400, '邮箱格式不正确');
}

// 验证type
$allowedTypes = ['reg', 'reset', 'modify'];
if (!in_array($type, $allowedTypes)) {
    jsonReturn(400, '验证码类型不正确');
}

$db = getDB();

// 生成验证码
$yzm = randomStr(6);

// 删除旧的未使用验证码
$stmt = $db->prepare('UPDATE api_yzm SET status = 1 WHERE email = ? AND type = ? AND status = 0');
$stmt->execute([$email, $type]);

// 插入新验证码
$stmt = $db->prepare('INSERT INTO api_yzm (email, yzm, type, status, create_time) VALUES (?, ?, ?, 0, ?)');
$stmt->execute([$email, $yzm, $type, time()]);

// 发送邮件
$subjects = [
    'reg' => '注册验证码',
    'reset' => '密码重置验证码',
    'modify' => '修改邮箱验证码'
];
$bodies = [
    'reg' => "您正在注册账号，验证码为：{$yzm}，10分钟内有效。如非本人操作，请忽略。",
    'reset' => "您正在重置密码，验证码为：{$yzm}，10分钟内有效。如非本人操作，请忽略。",
    'modify' => "您正在修改邮箱，验证码为：{$yzm}，10分钟内有效。如非本人操作，请忽略。"
];

$result = sendMail($email, $subjects[$type], $bodies[$type]);

if ($result) {
    jsonReturn(200, '验证码已发送');
} else {
    jsonReturn(500, '验证码发送失败，请稍后重试');
}
