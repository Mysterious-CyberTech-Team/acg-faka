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
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($user) || empty($pass) || empty($appid) || empty($id)) {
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

// 清空指定帖子的所有评论
$stmt = $db->prepare("DELETE FROM api_forum_comment WHERE appid = ? AND forum_id = ?");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$stmt->close();

addLog($user, 'clear_comment', "清空帖子ID {$id} 的所有评论");
jsonReturn(200, '评论已清空');
