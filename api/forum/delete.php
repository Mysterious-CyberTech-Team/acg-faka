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
$title = safeFilter($_POST['title'] ?? $_GET['title'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');
$time = safeFilter($_POST['time'] ?? $_GET['time'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
$mods = intval($_POST['mods'] ?? $_GET['mods'] ?? 0);

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

if ($mods == 1) {
    // 1=管理员删除
    $dev = verifyDeveloper($user, $pass);
    if (!$dev) {
        jsonReturn(400, '管理员账号或密码错误');
    }
    $owner = verifyApiOwner($appid, $user);
    if (!$owner) {
        jsonReturn(400, 'API不存在或无权操作');
    }
} elseif ($mods == 2) {
    // 2=版主删除
    $dev = verifyDeveloper($user, $pass);
    if (!$dev) {
        jsonReturn(400, '账号或密码错误');
    }
    // 检查是否为版主
    $stmt = $db->prepare("SELECT * FROM api_moderator WHERE appid = ? AND user = ? LIMIT 1");
    $stmt->bind_param('ss', $appid, $user);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        jsonReturn(400, '你不是版主，无权删除');
    }
    $stmt->close();
} elseif ($mods == 3) {
    // 3=用户删除自己的帖子
    $apiUser = verifyApiUser($appid, $user, $pass);
    if (!$apiUser) {
        jsonReturn(400, '用户账号或密码错误');
    }
} else {
    jsonReturn(400, '删除模式参数不正确');
}

// 如果提供了id，直接按id删除
if ($id > 0) {
    if ($mods == 3) {
        // 用户只能删除自己的帖子
        $stmt = $db->prepare("DELETE FROM api_forum WHERE id = ? AND appid = ? AND user = ?");
        $stmt->bind_param('iss', $id, $appid, $user);
    } else {
        $stmt = $db->prepare("DELETE FROM api_forum WHERE id = ? AND appid = ?");
        $stmt->bind_param('is', $id, $appid);
    }
    $stmt->execute();
    $stmt->close();

    // 同时删除该帖子的评论
    $stmt = $db->prepare("DELETE FROM api_forum_comment WHERE forum_id = ? AND appid = ?");
    $stmt->bind_param('is', $id, $appid);
    $stmt->execute();
    $stmt->close();

    jsonReturn(200, '删除成功');
}

// 否则按条件匹配删除
if (empty($title) || empty($content) || empty($time)) {
    jsonReturn(400, '请提供完整的删除条件');
}

if ($mods == 3) {
    $stmt = $db->prepare("DELETE FROM api_forum WHERE appid = ? AND user = ? AND title = ? AND content = ? AND create_time = ?");
    $stmt->bind_param('sssss', $appid, $user, $title, $content, $time);
} else {
    $stmt = $db->prepare("DELETE FROM api_forum WHERE appid = ? AND title = ? AND content = ? AND create_time = ?");
    $stmt->bind_param('ssss', $appid, $title, $content, $time);
}
$stmt->execute();
$stmt->close();

addLog($user, 'delete_forum', "删除帖子: {$title}");
jsonReturn(200, '删除成功');
