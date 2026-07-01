<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$appid = $_REQUEST['appid'] ?? '';
$email = $_REQUEST['email'] ?? '';
$code = $_REQUEST['code'] ?? '';
$new_pass = $_REQUEST['new_pass'] ?? '';

if ($appid === '' || $email === '' || $code === '' || $new_pass === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
// 检查API是否存在
$stmt = $db->prepare("SELECT * FROM `api_list` WHERE appid = ?");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
// 验证邮箱格式
if (!checkEmail($email)) {
    jsonReturn(-1, '邮箱格式错误');
    exit;
}

// 验证新密码格式
if (!checkPassword($new_pass)) {
    jsonReturn(-1, '新密码格式不正确，长度6-30位，只能包含数字、字母、点、下划线');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `email` = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '该邮箱未注册账号');
    exit;
}
$userRow = $stmt->fetch(\PDO::FETCH_ASSOC);
// 验证验证码
$yzmsj = safeFilter($appid) . 'YZM';
$stmt = $db->prepare("SELECT * FROM `$yzmsj` WHERE `email` = ? AND `yzm` = ? ORDER BY `id` DESC LIMIT 1");
$stmt->execute([$email, $code]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '验证码错误');
    exit;
}
$yzmRow = $stmt->fetch(\PDO::FETCH_ASSOC);
$now = time() - 300;
if ($yzmRow['time'] < $now) {
    jsonReturn(-1, '验证码已超时，请重新获取');
    exit;
}
if ($yzmRow['zt'] === 'true') {
    jsonReturn(-1, '验证码已被使用');
    exit;
}

// 标记验证码已使用
$stmt = $db->prepare("UPDATE `$yzmsj` SET `zt` = 'true' WHERE `email` = ? AND `yzm` = ?");
$stmt->execute([$email, $code]);
// 更新密码(bcrypt哈希)
$hash = password_hash($new_pass, PASSWORD_DEFAULT);
$stmt = $db->prepare("UPDATE `$usersj` SET `pass` = ? WHERE `email` = ?");
$stmt->execute([$hash, $email]);
addLog($appid, 'retrieve', "用户 {$userRow['user']} 通过邮箱找回密码");
jsonReturn(1, '密码重置成功');
