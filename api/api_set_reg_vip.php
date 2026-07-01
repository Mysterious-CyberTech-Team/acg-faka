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
$switch = intval($_POST['switch'] ?? $_GET['switch'] ?? 1);
$content = safeFilter($_POST['reg_gift_vip'] ?? $_GET['reg_gift_vip'] ?? $_POST['content'] ?? $_GET['content'] ?? '0');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

if (!in_array($switch, [0, 1])) {
    jsonReturn(400, '开关参数不正确');
}

$days = intval($content);
if ($days < 0) {
    jsonReturn(400, 'VIP天数不能为负数');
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

$stmt = $db->prepare('UPDATE api_list SET reg_gift_vip = ? WHERE appid = ? AND user = ?');
$stmt->execute([$switch ? $days : 0, $appid, $user]);

addLog('修改注册送VIP', "开发者 {$user} 修改API {$appid} 注册送VIP: 开关={$switch}, 天数={$days}");
jsonReturn(200, '修改成功');
