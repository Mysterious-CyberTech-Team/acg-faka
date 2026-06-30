<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取系统配置
 * 参数: user, pass, key(可选，不传返回全部)
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$key  = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

if (!empty($key)) {
    $stmt = $db->prepare("SELECT `key`, `value` FROM system_config WHERE `key` = ? LIMIT 1");
    $stmt->execute([$key]);
    if ($row = $stmt->fetch()) {
        jsonReturn(200, '获取成功', $row);
    } else {
        jsonReturn(404, '配置项不存在');
    }
} else {
    $result = $db->query("SELECT `key`, `value` FROM system_config ORDER BY id ASC");
    $list = array();
    while ($row = $result->fetch()) {
        $list[] = $row;
    }
    jsonReturn(200, '获取成功', $list);
}
