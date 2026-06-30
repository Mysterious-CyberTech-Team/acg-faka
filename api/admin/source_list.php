<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取待审核源码列表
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
$result = $db->query("SELECT * FROM source_submit WHERE `status` = 0 ORDER BY id DESC");
$list = array();
while ($row = $result->fetch()) {
    $list[] = $row;
}

addLog($user, '获取源码列表', '获取了待审核源码列表，共 ' . count($list) . ' 条');

jsonReturn(200, '获取成功', $list);
