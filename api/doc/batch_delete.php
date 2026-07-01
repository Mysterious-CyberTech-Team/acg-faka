<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_REQUEST['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_REQUEST['appid'] ?? '');
$key = safeFilter($_REQUEST['key'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($key)) {
    jsonReturn(400, '参数不完整');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

// 验证密钥
$db = getDB();
$stmt = $db->prepare("SELECT `secret_key` FROM `api_list` WHERE `appid` = ? AND `user` = ? LIMIT 1");
$stmt->execute([$appid, $user]);
$apiInfo = $stmt->fetch(\PDO::FETCH_ASSOC);
if (!$apiInfo || $apiInfo['secret_key'] !== $key) {
    jsonReturn(400, '密钥验证失败');
}

// 批量删除所有文档
$stmt = $db->prepare("DELETE FROM `api_doc` WHERE `appid` = ?");
$stmt->execute([$appid]);
$affected = $stmt->rowCount();
addLog($user, 'batch_delete_doc', "开发者 {$user} 批量删除了API {$appid} 下所有文档，共 {$affected} 篇");
jsonReturn(200, '已删除所有文档，共' . $affected . '篇');
