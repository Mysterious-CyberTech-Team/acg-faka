<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$sex = intval($_POST['sex'] ?? $_GET['sex'] ?? 0);
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');
$portrait = safeFilter($_POST['portrait'] ?? $_GET['portrait'] ?? '');
$introduce = safeFilter($_POST['introduce'] ?? $_GET['introduce'] ?? '');
$contact = safeFilter($_POST['contact'] ?? $_GET['contact'] ?? '');

if (empty($appid) || empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 检查盲盒开关
$stmt = $db->prepare("SELECT blindbox_open FROM api_list WHERE appid = ? LIMIT 1");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(400, 'API不存在');
}
$api = $stmt->fetch(\PDO::FETCH_ASSOC);
if ($api['blindbox_open'] != 1) {
    jsonReturn(400, '盲盒功能已关闭');
}

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

$coin = intval($apiUser['coin']);
if ($coin < 100) {
    jsonReturn(400, '金币不足，投放盲盒需要100金币');
}

$newCoin = $coin - 100;
$usersj = safeFilter($appid) . 'user';
$stmt = $db->prepare("UPDATE `{$usersj}` SET `jb` = ? WHERE `user` = ?");
$stmt->execute([$newCoin, $user]);
$time = time();
$stmt = $db->prepare("INSERT INTO api_blindbox (appid, user, sex, name, portrait, introduce, contact, status, create_time) VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)");
$stmt->execute([$appid, $user, $sex, $name, $portrait, $introduce, $contact, $time]);
jsonReturn(200, '投放盲盒成功，花费100金币');
