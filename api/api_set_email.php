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
$email = safeFilter($_POST['email_smtp'] ?? $_GET['email_smtp'] ?? $_POST['email'] ?? $_GET['email'] ?? '');
$emailsq = safeFilter($_POST['email_auth'] ?? $_GET['email_auth'] ?? $_POST['emailsq'] ?? $_GET['emailsq'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($email) || empty($emailsq)) {
    jsonReturn(400, '请填写完整信息');
}

if (!checkEmail($email)) {
    jsonReturn(400, '邮箱格式不正确');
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

$stmt = $db->prepare('UPDATE api_list SET email_smtp = ?, email_auth = ? WHERE appid = ? AND user = ?');
$stmt->execute([$email, $emailsq, $appid, $user]);

addLog('修改邮箱配置', "开发者 {$user} 修改API {$appid} 邮箱配置");
jsonReturn(200, '修改成功');
