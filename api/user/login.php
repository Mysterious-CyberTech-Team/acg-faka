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
$api = $result->fetch_assoc();
$stmt->close();

// 检查登录开关
if ($api['dl'] !== 'true') {
    jsonReturn(0, $api['dlxx']);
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

// 判断VIP状态
$vip = ($userRow['viptime'] > time()) ? 'true' : 'false';
$viptime = date('Y-m-d H:i:s', $userRow['viptime']);

// 判断今日是否签到
$sign = 'false';
$today = date('Y-m-d');
if ($userRow['sign_date'] === $today) {
    $sign = 'true';
}

// 计算等级
$level = calcLevel($userRow['exp'] ?? 0);

$data = [
    'user' => $userRow['user'],
    'name' => $userRow['name'],
    'email' => $userRow['email'],
    'QQ' => $userRow['QQ'],
    'coin' => $userRow['jb'],
    'exp' => $userRow['exp'] ?? 0,
    'level' => $level,
    'vip' => $vip,
    'viptime' => $viptime,
    'sign' => $sign,
    'autograph' => $userRow['qm'],
    'zctime' => $userRow['zctime'],
];
jsonReturn(1, '登录成功，欢迎你回来', $data);
