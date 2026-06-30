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
$id = intval($_REQUEST['id'] ?? 0);
$title = safeFilter($_REQUEST['title'] ?? '');
$content = safeFilter($_REQUEST['content'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || $id <= 0 || empty($title) || empty($content)) {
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

$db = getDB();

// 修改文档
$time = date('Y-m-d H:i:s');
$stmt = $db->prepare("UPDATE `api_doc` SET `title` = ?, `content` = ?, `update_time` = ? WHERE `id` = ? AND `appid` = ?");
$stmt->bind_param('sssds', $title, $content, $time, $id, $appid);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, 'modify_doc', "开发者 {$user} 修改了API {$appid} 的文档ID {$id}");
    jsonReturn(200, '文档修改成功');
} else {
    jsonReturn(400, '文档不存在或未修改');
}
