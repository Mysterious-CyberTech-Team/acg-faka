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
$user_to = $_REQUEST['user_to'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $user_to === '') {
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
if ($user === $user_to) {
    jsonReturn(-1, '不能给自己点赞');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 查找操作用户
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

// 检查目标用户是否存在
$stmt = $db->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$user_to]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '目标用户不存在');
    exit;
}
$praiseTable = safeFilter($appid) . 'praise';

// 检查是否已点赞
$stmt = $db->prepare("SELECT * FROM `$praiseTable` WHERE `user` = ? AND `user_to` = ?");
$stmt->execute([$user, $user_to]);
if ($stmt->rowCount() > 0) {
    // 取消点赞
    $stmt = $db->prepare("DELETE FROM `$praiseTable` WHERE `user` = ? AND `user_to` = ?");
    $stmt->execute([$user, $user_to]);
    jsonReturn(1, '已取消点赞');
} else {
    // 点赞
    $stmt = $db->prepare("INSERT INTO `$praiseTable` (`user`,`user_to`,`time`) VALUES (?,?,?)");
    $stmt->execute([$user, $user_to, time()]);
    jsonReturn(1, '点赞成功');
}
