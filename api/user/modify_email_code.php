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

if ($appid === '' || $user === '' || $pass === '') {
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

$email = $userRow['email'];

// 检查发送频率（3分钟内只能发一次）
$yzmsj = safeFilter($appid) . 'YZM';
$stmt = $con->prepare("SELECT * FROM `$yzmsj` WHERE `email` = ? ORDER BY `id` DESC LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$yzmResult = $stmt->get_result();
if ($yzmResult->num_rows > 0) {
    $lastRow = $yzmResult->fetch_assoc();
    if ($lastRow['time'] > time() - 180) {
        jsonReturn(-1, '三分钟内只能获取一次验证码');
        exit;
    }
}
$stmt->close();

// 生成验证码
$yzm = randomStr(5);
$date = time();

// 写入验证码
$stmt = $con->prepare("INSERT INTO `$yzmsj` (`email`,`yzm`,`time`,`zt`) VALUES (?,?,?,'false')");
$stmt->bind_param('ssi', $email, $yzm, $date);
$stmt->execute();
$stmt->close();

// 发送邮件
$content = '你的验证码：' . $yzm . '<br>五分钟内有效';
$result = sendMail($email, '修改邮箱验证码', $content);

if ($result) {
    jsonReturn(1, '验证码已发送到你的邮箱，可能在垃圾邮箱中');
} else {
    jsonReturn(-1, '邮件发送失败');
}
