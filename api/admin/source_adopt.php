<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 审核通过源码
 * 参数: user, pass, id, nr(赠送VIP天数，可选)
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$id   = intval($_POST['id'] ?? $_GET['id'] ?? 0);
$nr   = intval($_POST['nr'] ?? $_GET['nr'] ?? 0);

if (empty($user) || empty($pass) || $id <= 0) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

// 检查源码是否存在
$stmt = $db->prepare("SELECT * FROM source_submit WHERE id = ? AND `status` = 0 LIMIT 1");
$stmt->execute([$id]);
$source = $stmt->fetch();
if (!$source) {
    jsonReturn(404, '源码不存在或已审核');
}

// 更新状态为通过
$status = 1;
$stmt = $db->prepare("UPDATE source_submit SET `status` = ? WHERE id = ?");
$stmt->execute([$status, $id]);

if ($nr > 0) {
    $submit_user = $source['user'];
    $stmt = $db->prepare("SELECT viptime FROM developers WHERE `user` = ? LIMIT 1");
    $stmt->execute([$submit_user]);
    $dev = $stmt->fetch();

    if ($dev) {
        $current_vip = $dev['viptime'];
        $now = time();
        $base_time = ($current_vip && strtotime($current_vip) > $now) ? strtotime($current_vip) : $now;
        $new_vip = date('Y-m-d H:i:s', $base_time + $nr * 86400);

        $stmt = $db->prepare("UPDATE developers SET `viptime` = ? WHERE `user` = ?");
        $stmt->execute([$new_vip, $submit_user]);
    }
}

addLog($user, '审核通过源码', '管理员 ' . $user . ' 审核通过了源码ID: ' . $id . ($nr > 0 ? '，赠送VIP ' . $nr . ' 天' : ''));

jsonReturn(200, '审核通过' . ($nr > 0 ? '，已赠送VIP ' . $nr . ' 天' : ''));
