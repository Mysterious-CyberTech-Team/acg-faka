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
$title = safeFilter($_REQUEST['title'] ?? '');
$content = safeFilter($_REQUEST['content'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($title) || empty($content)) {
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

// 创建文档
$time = date('Y-m-d H:i:s');
$stmt = $db->prepare("INSERT INTO `api_doc` (`appid`, `title`, `content`, `create_time`, `update_time`) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('sssss', $appid, $title, $content, $time, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'create_doc', "开发者 {$user} 在API {$appid} 创建了文档: {$title}");
jsonReturn(200, '文档创建成功');
