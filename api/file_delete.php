<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$file = safeFilter($_POST['file'] ?? $_GET['file'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($file)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

// 验证API归属
$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();

// 删除托管文件
$stmt = $db->prepare("DELETE FROM api_file WHERE appid = ? AND filename = ?");
$stmt->bind_param('ss', $appid, $file);
$stmt->execute();
$stmt->close();

addLog($user, 'file_delete', "删除文件: {$file}");
jsonReturn(200, '删除成功');
