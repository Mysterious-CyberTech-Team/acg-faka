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
$name = $_REQUEST['name'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $name === '') {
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
$usersj = safeFilter($appid) . 'user';

// 查找用户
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

// 验证昵称长度
if (mb_strlen($name) < 1 || mb_strlen($name) > 20) {
    jsonReturn(-1, '昵称长度为1-20个字符');
    exit;
}

// 更新昵称
$stmt = $db->prepare("UPDATE `$usersj` SET `name` = ? WHERE `user` = ?");
$stmt->execute([$name, $user]);
addLog($appid, 'modify_name', "用户 $user 修改了昵称为 $name");
jsonReturn(1, '昵称修改成功');
