<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 审核拒绝源码
 * 参数: user, pass, id, nr(拒绝原因)
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$id   = intval($_POST['id'] ?? $_GET['id'] ?? 0);
$nr   = safeFilter($_POST['nr'] ?? $_GET['nr'] ?? '');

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
if (!$stmt->fetch()) {
    jsonReturn(404, '源码不存在或已审核');
}

// 更新状态为拒绝
$status = 2;
$reason = empty($nr) ? '未通过审核' : $nr;
$stmt = $db->prepare("UPDATE source_submit SET `status` = ?, `reason` = ? WHERE id = ?");
$stmt->execute([$status, $reason, $id]);

addLog($user, '审核拒绝源码', '管理员 ' . $user . ' 拒绝了源码ID: ' . $id . '，原因: ' . $reason);

jsonReturn(200, '已拒绝');
