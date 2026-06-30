<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 修改开发者VIP
 * 参数: user, pass, target_user, vip(VIP到期时间字符串如2026-06-11)
 */
require '../../config.php';

$user        = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass        = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$target_user = safeFilter($_POST['target_user'] ?? $_GET['target_user'] ?? '');
$vip         = safeFilter($_POST['vip'] ?? $_GET['vip'] ?? '');

if (empty($user) || empty($pass) || empty($target_user) || empty($vip)) {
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

$stmt = $db->prepare("UPDATE developers SET `viptime` = ? WHERE `user` = ?");
$stmt->execute([$vip, $target_user]);

addLog($user, '修改VIP', '管理员 ' . $user . ' 修改了开发者 ' . $target_user . ' 的VIP到期时间为 ' . $vip);

jsonReturn(200, 'VIP修改成功');
