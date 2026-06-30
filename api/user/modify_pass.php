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
$password = $_REQUEST['password'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $password === '') {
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

// 验证旧密码
if ($pass !== $userRow['pass']) {
    jsonReturn(-1, '旧密码错误');
    exit;
}

// 检查封禁状态
if ($userRow['fjtime'] > time()) {
    $banTime = date('Y-m-d H:i:s', $userRow['fjtime']);
    jsonReturn(-2, '你的账号已被封禁，将于' . $banTime . '解除封禁');
    exit;
}

// 验证新密码格式
if (!checkPassword($password)) {
    jsonReturn(-1, '新密码格式不正确，长度8-20位，只能包含数字、字母、点、下划线');
    exit;
}

// 更新密码
$stmt = $con->prepare("UPDATE `$usersj` SET `pass` = ? WHERE `user` = ?");
$stmt->bind_param('ss', $password, $user);
$stmt->execute();
$stmt->close();

addLog($appid, 'modify_pass', "用户 $user 修改了密码");
jsonReturn(1, '密码修改成功');
