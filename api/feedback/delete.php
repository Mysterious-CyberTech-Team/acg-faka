<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_REQUEST['user'] ?? '');
$pass = safeFilter($_REQUEST['pass'] ?? '');
$appid = safeFilter($_REQUEST['appid'] ?? '');
$key = safeFilter($_REQUEST['key'] ?? '');
$id = intval($_REQUEST['id'] ?? 0);

if (empty($user) || empty($pass) || empty($appid) || empty($key) || $id <= 0) {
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
$stmt->bind_param('ss', $appid, $user);
$stmt->execute();
$apiInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$apiInfo || $apiInfo['secret_key'] !== $key) {
    jsonReturn(400, '密钥验证失败');
}

// 删除指定反馈
$stmt = $db->prepare("DELETE FROM `api_feedback` WHERE `id` = ? AND `appid` = ?");
$stmt->bind_param('is', $id, $appid);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, 'delete_feedback', "开发者 {$user} 删除了API {$appid} 的反馈ID {$id}");
    jsonReturn(200, '删除成功');
} else {
    jsonReturn(400, '反馈不存在或已删除');
}
