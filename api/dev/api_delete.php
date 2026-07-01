<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$key = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($key)) {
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

// 验证secret_key
$stmt = $db->prepare('SELECT id FROM api_list WHERE appid = ? AND secret_key = ? AND user = ?');
$stmt->execute([$appid, $key, $user]);
if (!$stmt->fetch()) {
    jsonReturn(400, '密钥验证失败');
}

// 删除API
$stmt = $db->prepare('DELETE FROM api_list WHERE appid = ? AND user = ?');
$stmt->execute([$appid, $user]);

// 删除关联数据
$tables = ['api_users', 'api_km', 'api_shop', 'api_feedback', 'api_doc', 'api_file', 'api_notice', 'api_sign_log', 'api_chat', 'api_private_msg', 'api_forum', 'api_forum_comment', 'api_vote', 'api_vote_log', 'api_blindbox', 'api_online_msg', 'api_praise', 'api_notification', 'api_statistics', 'api_update', 'api_purchase', 'api_imei', 'api_moderator', 'api_ai_lexicon', 'api_online', 'api_transfer_log'];
foreach ($tables as $table) {
    $stmt = $db->prepare("DELETE FROM {$table} WHERE appid = ?");
    $stmt->execute([$appid]);
}

// 更新开发者API数量
$stmt = $db->prepare('UPDATE developers SET api_count = api_count - 1 WHERE user = ? AND api_count > 0');
$stmt->execute([$user]);

addLog('删除API', "开发者 {$user} 删除了API: {$appid}");
jsonReturn(200, 'API删除成功');
