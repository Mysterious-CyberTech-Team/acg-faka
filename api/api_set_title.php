<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../config.php';

header('Content-Type: application/json; charset=utf-8');

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$title = safeFilter($_POST['app_title'] ?? $_GET['app_title'] ?? $_POST['title'] ?? $_GET['title'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($title)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(401, "开发者账号或密码错误");
}
$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(403, "该API不属于当前开发者");
}

$db = getDB();

$stmt = $db->prepare('UPDATE api_list SET app_title = ? WHERE appid = ? AND user = ?');
$stmt->execute([$title, $appid, $user]);

addLog('设置网页标题', "开发者 {$user} 设置API {$appid} 网页标题为 {$title}");
jsonReturn(200, '修改成功');
