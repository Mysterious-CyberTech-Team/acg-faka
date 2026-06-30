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
$title_name = $_REQUEST['title_name'] ?? '';
$title_price = $_REQUEST['title_price'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $title_name === '' || $title_price === '') {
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

// 检查用户是否拥有该称号
$titleTable = safeFilter($appid) . 'title';
$stmt = $con->prepare("SELECT * FROM `$titleTable` WHERE `user` = ? AND `title_name` = ?");
$stmt->bind_param('ss', $user, $title_name);
$stmt->execute();
if ($stmt->get_result()->num_rows === 0) {
    jsonReturn(-1, '你还没有这个称号');
    exit;
}
$stmt->close();

// 设置称号
$stmt = $con->prepare("UPDATE `$usersj` SET `title` = ? WHERE `user` = ?");
$stmt->bind_param('ss', $title_name, $user);
$stmt->execute();
$stmt->close();

addLog($appid, 'set_title', "用户 $user 设置了称号 $title_name");
jsonReturn(1, '称号设置成功');
