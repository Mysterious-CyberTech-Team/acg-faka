<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 封禁/解封开发者
 * 参数: user, pass, target_user, mods(1封禁/2解封), time(封禁天数)
 */
require '../../config.php';

$user        = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass        = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$target_user = safeFilter($_POST['target_user'] ?? $_GET['target_user'] ?? '');
$mods        = intval($_POST['mods'] ?? $_GET['mods'] ?? 0);
$time        = intval($_POST['time'] ?? $_GET['time'] ?? 0);

if (empty($user) || empty($pass) || empty($target_user) || !in_array($mods, array(1, 2))) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

// 检查目标用户是否存在
$stmt = $db->prepare("SELECT `user` FROM developers WHERE `user` = ? LIMIT 1");
$stmt->execute([$target_user]);
if (!$stmt->fetch()) {
    jsonReturn(404, '目标开发者不存在');
}

if ($mods == 1) {
    if ($time <= 0) {
        jsonReturn(400, '请输入封禁天数');
    }
    $ban_time = date('Y-m-d H:i:s', strtotime("+{$time} days"));
    $status   = 3; // 3=封禁
    $stmt = $db->prepare("UPDATE developers SET `status` = ?, `ban_time` = ? WHERE `user` = ?");
    $stmt->execute([$status, $ban_time, $target_user]);

    addLog($user, '封禁开发者', '管理员 ' . $user . ' 封禁了开发者 ' . $target_user . '，封禁 ' . $time . ' 天');
    jsonReturn(200, '封禁成功，封禁至 ' . $ban_time);
} else {
    // 解封
    $status = 1;
    $ban_time = null;
    $stmt = $db->prepare("UPDATE developers SET `status` = ?, `ban_time` = NULL WHERE `user` = ?");
    $stmt->execute([$status, $target_user]);

    addLog($user, '解封开发者', '管理员 ' . $user . ' 解封了开发者 ' . $target_user);
    jsonReturn(200, '解封成功');
}
