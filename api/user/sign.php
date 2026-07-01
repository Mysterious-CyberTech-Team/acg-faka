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

if ($appid === '' || $user === '' || $pass === '') {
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
$api = $stmt->fetch(\PDO::FETCH_ASSOC);
// 检查签到开关
if ($api['sign_open'] != 1) {
    jsonReturn(0, $api['sign_msg']);
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 验证用户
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

// 检查今日是否已签到
$today = date('Y-m-d');
if ($userRow['sign_date'] === $today) {
    jsonReturn(-1, '今天你已签到过了');
    exit;
}

// 计算签到奖励
$reward = intval($api['sign_coin']);

// 更新金币和签到日期
$newCoin = intval($userRow['jb']) + $reward;
$stmt = $db->prepare("UPDATE `$usersj` SET `jb` = ?, `sign_date` = ? WHERE `user` = ?");
$stmt->execute([$newCoin, $today, $user]);
addLog($appid, 'sign', "用户 $user 签到，获得 {$reward} 金币");
jsonReturn(1, '签到成功，获得了' . $reward . '个金币奖励');
