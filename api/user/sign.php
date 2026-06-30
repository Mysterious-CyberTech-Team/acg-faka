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

// 检查签到开关
if ($api['qd'] !== 'true') {
    jsonReturn(0, $api['qdxx']);
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 验证用户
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

// 检查今日是否已签到
$today = date('Y-m-d');
if ($userRow['sign_date'] === $today) {
    jsonReturn(-1, '今天你已签到过了');
    exit;
}

// 计算签到奖励
$reward = intval($api['qb']);
$isVip = ($userRow['viptime'] > time());
if ($isVip) {
    // VIP签到倍数
    $vipBs = isset($api['vip_sign_bs']) ? intval($api['vip_sign_bs']) : 1;
    $reward = $reward * $vipBs;
}

// 更新金币和签到日期
$newCoin = intval($userRow['jb']) + $reward;
$stmt = $con->prepare("UPDATE `$usersj` SET `jb` = ?, `sign_date` = ? WHERE `user` = ?");
$stmt->bind_param('iss', $newCoin, $today, $user);
$stmt->execute();
$stmt->close();

addLog($appid, 'sign', "用户 $user 签到，获得 {$reward} 金币");
jsonReturn(1, '签到成功，获得了' . $reward . '个金币奖励');
