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

$db = getDB();

$stmt = $db->prepare('SELECT id, user, pass, nickname, email, QQ, viptime, money, api_count, zctime, status, is_admin, role FROM developers WHERE user = ?');
$stmt->execute([$user]);
$row = $stmt->fetch();

if (!$row) {
    jsonReturn(400, '账号不存在');
}

if ($row['status'] != 1) {
    jsonReturn(400, '账号已被封禁');
}

if (!password_verify($pass, $row['pass'])) {
    jsonReturn(400, '密码错误');
}

// 更新最后登录时间
$stmt = $db->prepare('UPDATE developers SET last_login = ? WHERE id = ?');
$stmt->execute([time(), $row['id']]);

addLog('开发者登录', "开发者登录: {$user}");

jsonReturn(200, '登录成功', [
    'user' => $row['user'],
    'nickname' => $row['nickname'],
    'email' => $row['email'],
    'QQ' => $row['QQ'],
    'vip' => $row['viptime'] > time() ? 1 : 0,
    'viptime' => $row['viptime'],
    'money' => $row['money'],
    'api_count' => $row['api_count'],
    'zctime' => $row['zctime'],
    'is_admin' => $row['is_admin'],
    'role' => $row['role']
]);
