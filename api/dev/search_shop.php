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
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$search = safeFilter($_POST['search'] ?? $_GET['search'] ?? '');

if (empty($user) || empty($pass) || empty($appid) || empty($search)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(401, "开发者账号或密码错误");
}
$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(403, "该API不属于当前开发者");
}

$db = getDB();

$stmt = $db->prepare('SELECT id, name, price, stock, sold, type, img, status, create_time FROM api_shop WHERE appid = ? AND name LIKE ? ORDER BY id DESC');
$stmt->execute([$appid, "%{$search}%"]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$list = [];
foreach ($rows as $row) {
    $list[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => $row['price'],
        'stock' => $row['stock'],
        'sold' => $row['sold'],
        'type' => $row['type'],
        'img' => $row['img'],
        'status' => $row['status'],
        'create_time' => $row['create_time']
    ];
}

jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
