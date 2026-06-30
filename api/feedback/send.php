<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_REQUEST['appid'] ?? '');
$user = safeFilter($_REQUEST['user'] ?? '');
$pass = safeFilter($_REQUEST['pass'] ?? '');
$content = safeFilter($_REQUEST['content'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($content)) {
    jsonReturn(400, '参数不完整');
}

$db = getDB();

// 检查反馈开关
$stmt = $db->prepare("SELECT `feedback_open`, `feedback_msg` FROM `api_list` WHERE `appid` = ? LIMIT 1");
$stmt->bind_param('s', $appid);
$stmt->execute();
$apiInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$apiInfo) {
    jsonReturn(400, 'API不存在');
}

if ($apiInfo['feedback_open'] != 1) {
    jsonReturn(400, $apiInfo['feedback_msg'] ?: '反馈功能已关闭');
}

// 检查5分钟内是否已提交
$fiveMinAgo = date('Y-m-d H:i:s', time() - 300);
$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM `api_feedback` WHERE `appid` = ? AND `user` = ? AND `create_time` > ?");
$stmt->bind_param('sss', $appid, $user, $fiveMinAgo);
$stmt->execute();
$cnt = $stmt->get_result()->fetch_assoc()['cnt'];
$stmt->close();

if ($cnt > 0) {
    jsonReturn(400, '请勿频繁提交，5分钟内只能提交一次反馈');
}

// 插入反馈
$time = date('Y-m-d H:i:s');
$stmt = $db->prepare("INSERT INTO `api_feedback` (`appid`, `user`, `content`, `create_time`) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $appid, $user, $content, $time);
$stmt->execute();
$stmt->close();

jsonReturn(200, '反馈提交成功');
