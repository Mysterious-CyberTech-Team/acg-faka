<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$votetitle = safeFilter($_POST['votetitle'] ?? $_GET['votetitle'] ?? '');
$option1 = safeFilter($_POST['option1'] ?? $_GET['option1'] ?? '');
$option2 = safeFilter($_POST['option2'] ?? $_GET['option2'] ?? '');
$option3 = safeFilter($_POST['option3'] ?? $_GET['option3'] ?? '');
$option4 = safeFilter($_POST['option4'] ?? $_GET['option4'] ?? '');
$option5 = safeFilter($_POST['option5'] ?? $_GET['option5'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($votetitle) || empty($option1) || empty($option2)) {
    jsonReturn(400, '请填写完整信息(标题和至少2个选项必填)');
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

// 检查投票开关
$stmt = $db->prepare("SELECT vote_open FROM api_list WHERE appid = ? LIMIT 1");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
$api = $result->fetch_assoc();
$stmt->close();

if ($api['vote_open'] != 1) {
    jsonReturn(400, '投票功能已关闭');
}

// 创建投票(最多5个选项)
$time = time();
$stmt = $db->prepare("INSERT INTO api_vote (appid, title, option1, option2, option3, option4, option5, create_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('sssssssi', $appid, $votetitle, $option1, $option2, $option3, $option4, $option5, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'vote_create', "创建投票: {$votetitle}");
jsonReturn(200, '创建投票成功');
