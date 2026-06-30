<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 删除友情链接
 * 参数: user, pass, name
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');

if (empty($user) || empty($pass) || empty($name)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();
$stmt = $db->prepare("DELETE FROM friend_link WHERE `title` = ?");
$stmt->execute([$name]);

if ($stmt->rowCount() > 0) {
    addLog($user, '删除友情链接', '管理员 ' . $user . ' 删除了友情链接: ' . $name);
    jsonReturn(200, '删除成功');
} else {
    jsonReturn(404, '友情链接不存在');
}
