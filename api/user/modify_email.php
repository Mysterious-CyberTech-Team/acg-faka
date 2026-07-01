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
$pass = $_POST['pass'] ?? $_GET['pass'] ?? '';
$email = $_REQUEST['email'] ?? '';
$code = $_REQUEST['code'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $email === '' || $code === '') {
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

$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$user]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '账号不存在');
    exit;
}
$userRow = $stmt->fetch(\PDO::FETCH_ASSOC);
// 验证密码
if (!verifyPassHash($pass, $userRow['pass'])) {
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
// 检查邮箱是否已被其他用户使用
$stmt = $db->prepare("SELECT `id` FROM `$usersj` WHERE `email` = ? AND `user` != ?");
$stmt->execute([$email, $user]);
if ($stmt->rowCount() > 0) {
    jsonReturn(-1, '该邮箱已被其他账号使用');
    exit;
}
// 更新邮箱
$stmt = $db->prepare("UPDATE `$usersj` SET `email` = ? WHERE `user` = ?");
$stmt->execute([$email, $user]);
addLog($appid, 'modify_email', "用户 $user 修改了邮箱为 $email");
jsonReturn(1, '邮箱修改成功');
