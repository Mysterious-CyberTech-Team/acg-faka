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
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$app = safeFilter($_POST['app'] ?? $_GET['app'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($app)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);
verifyApiOwner($user, $appid);

$db = getDB();

$stmt = $db->prepare('UPDATE api_list SET app_name = ? WHERE appid = ? AND user = ?');
$stmt->execute([$app, $appid, $user]);

addLog('设置软件名称', "开发者 {$user} 设置API {$appid} 软件名称为 {$app}");
jsonReturn(200, '修改成功');
