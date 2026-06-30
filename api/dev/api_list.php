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

$stmt = $db->prepare('SELECT id, appid, name, time, status, login_open, reg_open, sign_open, shop_open, maintain_open FROM api_list WHERE user = ? ORDER BY id DESC');
$stmt->execute([$user]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$list = [];
foreach ($rows as $row) {
    $list[] = [
        'id' => $row['id'],
        'appid' => $row['appid'],
        'name' => $row['name'],
        'time' => $row['time'],
        'status' => $row['status'],
        'login_open' => $row['login_open'],
        'reg_open' => $row['reg_open'],
        'sign_open' => $row['sign_open'],
        'shop_open' => $row['shop_open'],
        'maintain_open' => $row['maintain_open']
    ];
}

jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
