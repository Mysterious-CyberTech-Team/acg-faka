<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$appid = $_REQUEST['appid'] ?? '';
$user = $_REQUEST['user'] ?? '';

if ($appid === '' || $user === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
// 检查API是否存在
$stmt = $db->prepare("SELECT * FROM `api_list` WHERE appid = ?");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $db->prepare("SELECT `user`,`name` FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$user]);
if ($stmt->rowCount() > 0) {
    $userRow = $stmt->fetch(\PDO::FETCH_ASSOC);
    jsonReturn(1, '搜索成功', ['user' => $userRow['user'], 'name' => $userRow['name']]);
} else {
    jsonReturn(-1, '账号不存在');
}
