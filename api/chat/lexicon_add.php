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
$question = safeFilter($_POST['question'] ?? $_GET['question'] ?? '');
$answer = safeFilter($_POST['answer'] ?? $_GET['answer'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($question) || empty($answer)) {
    jsonReturn(400, '请填写完整信息');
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

// 添加AI词库
$stmt = $db->prepare("INSERT INTO api_ai_lexicon (appid, question, answer) VALUES (?, ?, ?)");
$stmt->bind_param('sss', $appid, $question, $answer);
$stmt->execute();
$stmt->close();

addLog($user, 'lexicon_add', "添加AI词库: {$question}");
jsonReturn(200, '添加成功');
