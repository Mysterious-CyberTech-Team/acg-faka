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

$praiseTable = safeFilter($appid) . 'praise';

// 获取点赞列表
$stmt = $con->prepare("SELECT * FROM `$praiseTable` WHERE `user` = ? ORDER BY `time` DESC");
$stmt->bind_param('s', $user);
$stmt->execute();
$result = $stmt->get_result();

$praiseList = [];
while ($row = $result->fetch_assoc()) {
    $praiseList[] = [
        'user_to' => $row['user_to'],
        'time' => date('Y-m-d H:i:s', $row['time']),
    ];
}
$stmt->close();

jsonReturn(1, '获取成功', ['list' => $praiseList]);
