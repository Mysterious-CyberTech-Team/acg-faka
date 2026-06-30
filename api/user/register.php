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
$QQ = $_REQUEST['QQ'] ?? '';
$name = $_REQUEST['name'] ?? '';
$code = $_REQUEST['code'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $email === '' || $QQ === '' || $name === '' || $code === '') {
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
$api = $result->fetch_assoc();
$stmt->close();

// 检查注册开关
if ($api['zc'] !== 'true') {
    jsonReturn(0, $api['zcxx']);
    exit;
}

// 验证邮箱格式
if (!checkEmail($email)) {
    jsonReturn(-1, '邮箱格式错误');
    exit;
}

// 验证用户名格式
if (!checkUsername($user)) {
    jsonReturn(-1, '账号格式不正确，只能包含数字、字母、下划线、点');
    exit;
}

// 验证密码格式
if (!checkPassword($pass)) {
    jsonReturn(-1, '密码格式不正确，长度8-20位，只能包含数字、字母、点、下划线');
    exit;
}

// 验证QQ格式
if (!is_numeric($QQ) || strlen($QQ) < 5 || strlen($QQ) > 12) {
    jsonReturn(-1, 'QQ号格式不正确，长度5-12位数字');
    exit;
}

// 验证昵称长度
if (mb_strlen($name) < 1 || mb_strlen($name) > 20) {
    jsonReturn(-1, '昵称长度为1-20个字符');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 检查用户名是否已存在
$stmt = $con->prepare("SELECT `id` FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $user);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    jsonReturn(-1, '账号已存在');
    exit;
}
$stmt->close();

// 检查邮箱是否已注册
$stmt = $con->prepare("SELECT `id` FROM `$usersj` WHERE `email` = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    jsonReturn(-1, '邮箱已被注册，如忘记密码请点击找回密码');
    exit;
}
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

$now = time() - 300; // 5分钟有效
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

// 计算注册赠送
$jb = ($api['zcjb'] === 'true') ? intval($api['jb']) : 0;
$vipts = ($api['zcvip'] === 'true') ? 86400 * intval($api['vip']) : 0;
$vip = time() + $vipts;
$date = date("Y-m-d H:i:s");
$fj = time();

// 插入用户
$stmt = $con->prepare("INSERT INTO `$usersj` (`user`,`pass`,`email`,`zctime`,`viptime`,`QQ`,`name`,`jb`,`qm`,`fjtime`) VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param('ssssississi', $user, $pass, $email, $date, $vip, $QQ, $name, $jb, '这个人很懒，还没有签名', $fj);
$result = $stmt->execute();
$stmt->close();

if ($result) {
    addLog($appid, 'register', "用户 $user 注册成功");
    jsonReturn(1, '注册成功，欢迎您的加入');
} else {
    jsonReturn(-1, '注册失败，写入数据库失败');
}
