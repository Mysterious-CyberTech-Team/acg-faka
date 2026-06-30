<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($appid) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

$stmt = $db->prepare("SELECT id, name, price, stock, sold, type, tips, discount, introduce, img, link, status, create_time FROM api_shop WHERE appid = ? AND id = ? AND status = 1 LIMIT 1");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    jsonReturn(400, '商品不存在或已下架');
}

$row = $result->fetch_assoc();

jsonReturn(200, '获取成功', [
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
    'link' => $row['link'],
    'status' => $row['status'],
    'create_time' => $row['create_time']
]);
