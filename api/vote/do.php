<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$option = safeFilter($_POST['option'] ?? $_GET['option'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($appid) || empty($user) || empty($pass) || empty($option) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 检查投票是否存在
$stmt = $db->prepare("SELECT * FROM api_vote WHERE appid = ? AND id = ? LIMIT 1");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '投票不存在');
}
$vote = $result->fetch_assoc();
$stmt->close();

// 检查是否已投过票
$stmt = $db->prepare("SELECT * FROM api_vote_log WHERE appid = ? AND user = ? AND vote_id = ? LIMIT 1");
$stmt->bind_param('ssi', $appid, $user, $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    jsonReturn(400, '你已经投过票了');
}
$stmt->close();

// 验证选项是否有效
$optionMap = [
    'option1' => 'vote1',
    'option2' => 'vote2',
    'option3' => 'vote3',
    'option4' => 'vote4',
    'option5' => 'vote5',
];

if (!isset($optionMap[$option])) {
    jsonReturn(400, '无效的投票选项');
}

// 检查选项是否为空
if (empty($vote[$option])) {
    jsonReturn(400, '该选项不存在');
}

// 增加票数
$voteField = $optionMap[$option];
$stmt = $db->prepare("UPDATE api_vote SET {$voteField} = {$voteField} + 1 WHERE id = ? AND appid = ?");
$stmt->bind_param('is', $id, $appid);
$stmt->execute();
$stmt->close();

// 记录投票
$stmt = $db->prepare("INSERT INTO api_vote_log (appid, user, vote_id) VALUES (?, ?, ?)");
$stmt->bind_param('ssi', $appid, $user, $id);
$stmt->execute();
$stmt->close();

jsonReturn(200, '投票成功');
