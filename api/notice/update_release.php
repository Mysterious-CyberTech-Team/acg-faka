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
$edition = safeFilter($_REQUEST['edition'] ?? '');
$link = safeFilter($_REQUEST['link'] ?? '');
$content = safeFilter($_REQUEST['content'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($edition) || empty($content)) {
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

// 发布更新信息
$time = time();
$stmt = $db->prepare("INSERT INTO `api_update` (`appid`, `edition`, `link`, `content`, `create_time`) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('ssssi', $appid, $edition, $link, $content, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'release_update', "开发者 {$user} 发布了API {$appid} 的更新信息 v{$edition}");
jsonReturn(200, '更新信息发布成功');
