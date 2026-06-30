<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取所有开发者列表
 * 参数: user, pass
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();
$result = $db->query("SELECT `user`, `nickname`, `email`, `QQ`, `viptime`, `zctime`, `status`, `money`, `api_count`, `reg_ip`, `last_login` FROM developers ORDER BY zctime DESC");
$list = array();
while ($row = $result->fetch()) {
    $list[] = $row;
}

addLog($user, '获取开发者列表', '获取了全部开发者列表，共 ' . count($list) . ' 条');

jsonReturn(200, '获取成功', $list);
