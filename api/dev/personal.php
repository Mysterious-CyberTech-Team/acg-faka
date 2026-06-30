<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

$stmt = $db->prepare('SELECT * FROM developers WHERE user = ?');
$stmt->execute([$user]);
$row = $stmt->fetch();

if (!$row) {
    jsonReturn(400, '用户不存在');
}

jsonReturn(200, '获取成功', [
    'user' => $row['user'],
    'nickname' => $row['nickname'],
    'email' => $row['email'],
    'QQ' => $row['QQ'],
    'portrait' => $row['portrait'],
    'vip' => $row['viptime'] > time() ? 1 : 0,
    'viptime' => $row['viptime'],
    'money' => $row['money'],
    'api_count' => $row['api_count'],
    'zctime' => $row['zctime'],
    'last_login' => $row['last_login'],
    'is_admin' => $row['is_admin'],
    'role' => $row['role']
]);
