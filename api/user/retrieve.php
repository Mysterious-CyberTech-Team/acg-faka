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
$con = $db['conn'];

// 检查API是否存在
$stmt = $con->prepare("SELECT * FROM `api` WHERE appid = ?");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
$stmt->close();

// 验证邮箱格式
if (!checkEmail($email)) {
    jsonReturn(-1, '邮箱格式错误');
    exit;
}

// 验证新密码格式
if (!checkPassword($new_pass)) {
    jsonReturn(-1, '新密码格式不正确，长度8-20位，只能包含数字、字母、点、下划线');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $con->prepare("SELECT * FROM `$usersj` WHERE `email` = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, '该邮箱未注册账号');
    exit;
}
$userRow = $result->fetch_assoc();
$stmt->close();

// 验证验证码
$yzmsj = safeFilter($appid) . 'YZM';
$stmt = $con->prepare("SELECT * FROM `$yzmsj` WHERE `email` = ? AND `yzm` = ? ORDER BY `id` DESC LIMIT 1");
$stmt->bind_param('ss', $email, $code);
$stmt->execute();
$yzmResult = $stmt->get_result();
if ($yzmResult->num_rows === 0) {
    jsonReturn(-1, '验证码错误');
    exit;
}
$yzmRow = $yzmResult->fetch_assoc();
$stmt->close();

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
$stmt = $con->prepare("UPDATE `$yzmsj` SET `zt` = 'true' WHERE `email` = ? AND `yzm` = ?");
$stmt->bind_param('ss', $email, $code);
$stmt->execute();
$stmt->close();

// 更新密码
$stmt = $con->prepare("UPDATE `$usersj` SET `pass` = ? WHERE `email` = ?");
$stmt->bind_param('ss', $new_pass, $email);
$stmt->execute();
$stmt->close();

addLog($appid, 'retrieve', "用户 {$userRow['user']} 通过邮箱找回密码");
jsonReturn(1, '密码重置成功');
