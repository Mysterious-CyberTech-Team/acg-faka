<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 修改开发者API数量
 * 参数: user, pass, target_user, api(API数量)
 */
require '../../config.php';

$user        = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass        = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$target_user = safeFilter($_POST['target_user'] ?? $_GET['target_user'] ?? '');
$api         = intval($_POST['api'] ?? $_GET['api'] ?? 0);

if (empty($user) || empty($pass) || empty($target_user) || $api < 0) {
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

$stmt = $db->prepare("UPDATE developers SET `api_count` = ? WHERE `user` = ?");
$stmt->execute([$api, $target_user]);

addLog($user, '修改API数量', '管理员 ' . $user . ' 修改了开发者 ' . $target_user . ' 的API数量为 ' . $api);

jsonReturn(200, 'API数量修改成功');
