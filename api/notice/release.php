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
$content = safeFilter($_REQUEST['content'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($content)) {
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

// 删除旧公告
$stmt = $db->prepare("DELETE FROM `api_notice` WHERE `appid` = ?");
$stmt->bind_param('s', $appid);
$stmt->execute();
$stmt->close();

// 插入新公告
$time = date('Y-m-d H:i:s');
$stmt = $db->prepare("INSERT INTO `api_notice` (`appid`, `content`, `create_time`) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $appid, $content, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'release_notice', "开发者 {$user} 发布了API {$appid} 的公告");
jsonReturn(200, '公告发布成功');
