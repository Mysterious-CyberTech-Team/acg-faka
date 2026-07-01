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
$switch = intval($_POST['switch'] ?? $_GET['switch'] ?? 0);
$notice = safeFilter($_POST['content'] ?? $_GET['content'] ?? $_POST['notice'] ?? $_GET['notice'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

if (!in_array($switch, [0, 1])) {
    jsonReturn(400, '开关参数不正确');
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

$stmt = $db->prepare('UPDATE api_list SET maintain_open = ?, maintain_msg = ? WHERE appid = ? AND user = ?');
$stmt->execute([$switch, $notice, $appid, $user]);

addLog('设置维护模式', "开发者 {$user} 设置API {$appid} 维护模式: 开关={$switch}");
jsonReturn(200, '修改成功');
