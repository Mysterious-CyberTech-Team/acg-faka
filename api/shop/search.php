<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$search = safeFilter($_POST['search'] ?? $_GET['search'] ?? '');

if (empty($appid) || empty($search)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

$stmt = $db->prepare("SELECT id, name, price, stock, sold, type, tips, discount, introduce, img, create_time FROM api_shop WHERE appid = ? AND status = 1 AND name LIKE ? ORDER BY id DESC");
$stmt->execute([$appid, "%{$search}%"]);
$list = [];
while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
    $list[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => $row['price'],
        'stock' => $row['stock'],
        'sold' => $row['sold'],
        'type' => $row['type'],
        'tips' => $row['tips'],
        'discount' => $row['discount'],
        'introduce' => $row['introduce'],
        'img' => $row['img'],
        'create_time' => $row['create_time']
    ];
}

jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
