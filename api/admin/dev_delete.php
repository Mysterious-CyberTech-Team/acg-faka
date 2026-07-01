<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 删除开发者
 * 参数: user, pass, target_user
 */
require '../../config.php';

$user        = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass        = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$target_user = safeFilter($_POST['target_user'] ?? $_GET['target_user'] ?? '');

if (empty($user) || empty($pass) || empty($target_user)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

if ($target_user === 'admin') {
    jsonReturn(403, '无法删除超级管理员');
}

$db = getDB();

// 检查目标用户是否存在
$stmt = $db->prepare("SELECT `user` FROM developers WHERE `user` = ? LIMIT 1");
$stmt->execute([$target_user]);
if (!$stmt->fetch()) {
    jsonReturn(404, '目标开发者不存在');
}

// 获取该开发者所有的API
$stmt = $db->prepare("SELECT appid FROM api_list WHERE `user` = ?");
$stmt->execute([$target_user]);
$appids = array();
while ($row = $stmt->fetch()) {
    $appids[] = $row['appid'];
}

// 删除该开发者所有API的用户数据
if (!empty($appids)) {
    foreach ($appids as $appid) {
        $appidFiltered = safeFilter($appid);
        $stmt = $db->prepare("DROP TABLE IF EXISTS `{$appidFiltered}user`");
        $stmt->execute();
        $stmt = $db->prepare("DROP TABLE IF EXISTS `{$appidFiltered}YZM`");
        $stmt->execute();
        $stmt = $db->prepare("DELETE FROM api_users WHERE appid = ?");
        $stmt->execute([$appid]);

        $stmt = $db->prepare("DELETE FROM api_km WHERE appid = ?");
        $stmt->execute([$appid]);
    }
}

// 删除该开发者所有API
$stmt = $db->prepare("DELETE FROM api_list WHERE `user` = ?");
$stmt->execute([$target_user]);

// 删除开发者
$stmt = $db->prepare("DELETE FROM developers WHERE `user` = ?");
$stmt->execute([$target_user]);

addLog($user, '删除开发者', '管理员 ' . $user . ' 删除了开发者 ' . $target_user);

jsonReturn(200, '删除成功');
