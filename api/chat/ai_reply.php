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
$problem = safeFilter($_POST['problem'] ?? $_GET['problem'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($problem)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 验证用户身份
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

$stmt = $db->prepare("SELECT * FROM api_ai_lexicon WHERE appid = ? AND question LIKE ? LIMIT 1");
$likeProblem = '%' . $problem . '%';
$stmt->bind_param('ss', $appid, $likeProblem);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $answer = $row['answer'];
    $stmt->close();

    $time = time();
    $stmt2 = $db->prepare("INSERT INTO api_private_msg (appid, user_from, user_to, content, create_time) VALUES (?, ?, ?, ?, ?)");
    $stmt2->bind_param('sssss', $appid, $user, 'AI机器人', $problem, $time);
    $stmt2->execute();
    $stmt2->close();

    $stmt3 = $db->prepare("INSERT INTO api_private_msg (appid, user_from, user_to, content, create_time) VALUES (?, ?, ?, ?, ?)");
    $stmt3->bind_param('sssss', $appid, 'AI机器人', $user, $answer, $time);
    $stmt3->execute();
    $stmt3->close();

    jsonReturn(200, '回答成功', ['answer' => $answer]);
} else {
    $stmt->close();
    jsonReturn(200, '暂无匹配的回答', ['answer' => '抱歉，我暂时无法回答这个问题，请联系管理员。']);
}
