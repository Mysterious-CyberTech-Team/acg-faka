<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 删除源码投稿
 * 参数: user, pass, id
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$id   = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($user) || empty($pass) || $id <= 0) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

// 检查是否存在
$stmt = $db->prepare("SELECT * FROM source_submit WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    jsonReturn(404, '源码投稿不存在');
}

$stmt = $db->prepare("DELETE FROM source_submit WHERE id = ?");
$stmt->execute([$id]);

addLog($user, '删除源码投稿', '管理员 ' . $user . ' 删除了源码投稿ID: ' . $id);

jsonReturn(200, '删除成功');
