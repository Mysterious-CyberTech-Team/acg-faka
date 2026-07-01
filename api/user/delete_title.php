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
$id = $_REQUEST['id'] ?? '';
$shopname = $_REQUEST['shopname'] ?? '';
$price = $_REQUEST['price'] ?? '';

if ($appid === '' || $user === '' || $pass === '' || $id === '' || $shopname === '' || $price === '') {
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

// 删除指定称号
$titleTable = safeFilter($appid) . 'title';
$stmt = $db->prepare("DELETE FROM `$titleTable` WHERE `id` = ? AND `user` = ? AND `title_name` = ? AND `price` = ?");
$stmt->execute([$id, $user, $shopname, $price]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '称号不存在或无权删除');
    exit;
}
// 如果当前佩戴的是该称号，则卸下
if ($userRow['title'] === $shopname) {
    $stmt = $db->prepare("UPDATE `$usersj` SET `title` = '' WHERE `user` = ?");
    $stmt->execute([$user]);
    }

addLog($appid, 'delete_title', "用户 $user 删除了称号 $shopname");
jsonReturn(1, '称号删除成功');
