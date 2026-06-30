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

if (empty($user) || empty($pass) || empty($appid)) {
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

// 获取有待回复消息的用户列表(用户发送的最后一条消息)
$stmt = $db->prepare("SELECT DISTINCT user FROM api_online_msg WHERE appid = ? AND is_admin = 0");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();

$userList = [];
while ($row = $result->fetch_assoc()) {
    $targetUser = $row['user'];

    // 获取该用户的最后一条消息
    $stmt2 = $db->prepare("SELECT * FROM api_online_msg WHERE appid = ? AND user = ? ORDER BY create_time DESC LIMIT 1");
    $stmt2->bind_param('ss', $appid, $targetUser);
    $stmt2->execute();
    $res2 = $stmt2->get_result();
    $lastMsg = $res2->fetch_assoc();
    $stmt2->close();

    // 检查最后一条消息是否来自用户(未回复)
    if ($lastMsg && $lastMsg['is_admin'] == 0) {
        $userList[] = [
            'user' => $targetUser,
            'last_content' => $lastMsg['content'],
            'last_time' => $lastMsg['create_time']
        ];
    }
}
$stmt->close();

jsonReturn(200, '获取成功', $userList);
