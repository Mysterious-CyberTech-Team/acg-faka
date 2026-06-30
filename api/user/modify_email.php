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
$user = $_REQUEST['user'] ?? '';
$pass = $_REQUEST['pass'] ?? '';
$email = $_REQUEST['email'] ?? '';
$code = $_REQUEST['code'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $email === '' || $code === '') {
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

$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $con->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, '账号不存在');
    exit;
}
$userRow = $result->fetch_assoc();
$stmt->close();

// 验证密码
if ($pass !== $userRow['pass']) {
    jsonReturn(-1, '密码错误');
    exit;
}

// 检查封禁状态
if ($userRow['fjtime'] > time()) {
    $banTime = date('Y-m-d H:i:s', $userRow['fjtime']);
    jsonReturn(-2, '你的账号已被封禁，将于' . $banTime . '解除封禁');
    exit;
}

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

// 检查邮箱是否已被其他用户使用
$stmt = $con->prepare("SELECT `id` FROM `$usersj` WHERE `email` = ? AND `user` != ?");
$stmt->bind_param('ss', $email, $user);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    jsonReturn(-1, '该邮箱已被其他账号使用');
    exit;
}
$stmt->close();

// 更新邮箱
$stmt = $con->prepare("UPDATE `$usersj` SET `email` = ? WHERE `user` = ?");
$stmt->bind_param('ss', $email, $user);
$stmt->execute();
$stmt->close();

addLog($appid, 'modify_email', "用户 $user 修改了邮箱为 $email");
jsonReturn(1, '邮箱修改成功');
