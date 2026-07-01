<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$regOpen = getConfig('reg_open');
if ($regOpen === '0') {
    jsonReturn(400, '当前未开放注册');
}

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$email = safeFilter($_POST['email'] ?? $_GET['email'] ?? '');
$qq = safeFilter($_POST['QQ'] ?? $_GET['QQ'] ?? '');
$nickname = safeFilter($_POST['nickname'] ?? $_GET['nickname'] ?? '');
$code = safeFilter($_POST['code'] ?? $_GET['code'] ?? '');

$yzmOpen = getConfig('yzm_open');
$yzmRequired = ($yzmOpen !== '0');

if (empty($user) || empty($pass) || empty($email) || ($yzmRequired && empty($code))) {
    jsonReturn(400, '请填写完整信息');
}

if (!checkUsername($user)) {
    jsonReturn(400, '账号格式不正确(3-20位字母数字)');
}

if (!checkPassword($pass)) {
    jsonReturn(400, '密码格式不正确(6-30位)');
}

if (!checkEmail($email)) {
    jsonReturn(400, '邮箱格式不正确');
}

$db = getDB();

// 检查账号是否已存在
$stmt = $db->prepare('SELECT id FROM developers WHERE user = ?');
$stmt->execute([$user]);
if ($stmt->fetch()) {
    jsonReturn(400, '该账号已被注册');
}

// 检查邮箱是否已存在
$stmt = $db->prepare('SELECT id FROM developers WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonReturn(400, '该邮箱已被注册');
}

// 验证验证码(仅验证码开启时)
if ($yzmRequired) {
    $stmt = $db->prepare('SELECT id, yzm FROM api_yzm WHERE email = ? AND type = ? AND status = 0 AND create_time > ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$email, 'reg', time() - 600]);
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
}

// 获取默认VIP天数
$defaultVipDaysRaw = getConfig('default_reg_vip');
$defaultVipDays = ($defaultVipDaysRaw !== null && $defaultVipDaysRaw !== '') ? intval($defaultVipDaysRaw) : 1;
$viptime = time() + $defaultVipDays * 86400;

// 创建账号
$hashedPass = password_hash($pass, PASSWORD_DEFAULT);
$regIp = getRealIp();
$now = date('Y-m-d H:i:s');

$stmt = $db->prepare('INSERT INTO developers (user, pass, email, QQ, nickname, viptime, zctime, reg_ip, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)');
$stmt->execute([$user, $hashedPass, $email, $qq, $nickname, $viptime, $now, $regIp]);

if ($result) {
    addLog('开发者注册', "新开发者注册: {$user}");
    jsonReturn(200, '注册成功', [
        'user' => $user,
        'email' => $email,
        'viptime' => $viptime
    ]);
} else {
    jsonReturn(500, '注册失败，请稍后重试');
}
