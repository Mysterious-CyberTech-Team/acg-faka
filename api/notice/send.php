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
$target_user = safeFilter($_REQUEST['target_user'] ?? '');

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

// 发送通知
$time = time();
$stmt = $db->prepare("INSERT INTO `api_notification` (`appid`, `title`, `content`, `user`, `create_time`) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('ssssi', $appid, $title, $content, $target_user, $time);
$stmt->execute();
$stmt->close();

$targetDesc = empty($target_user) ? '全部用户' : "用户 {$target_user}";
addLog($user, 'send_notification', "开发者 {$user} 向API {$appid} 的{$targetDesc}发送了通知: {$title}");
jsonReturn(200, '通知发送成功');
