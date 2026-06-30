<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 添加友情链接
 * 参数: user, pass, title, url
 */
require '../../config.php';

$user  = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass  = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$title = safeFilter($_POST['title'] ?? $_GET['title'] ?? '');
$url   = safeFilter($_POST['url'] ?? $_GET['url'] ?? '');

if (empty($user) || empty($pass) || empty($title) || empty($url)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();
$stmt = $db->prepare("INSERT INTO friend_link (`title`, `url`) VALUES (?, ?)");
$stmt->execute([$title, $url]);

addLog($user, '添加友情链接', '管理员 ' . $user . ' 添加了友情链接: ' . $title);

jsonReturn(200, '添加成功');
