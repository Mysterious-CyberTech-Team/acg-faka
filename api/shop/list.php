<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');

if (empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

if (!empty($user)) {
    // 开发者查看全部商品（包括下架的）
    $dev = verifyDeveloper($user, '');
    if ($dev) {
        $api = verifyApiOwner($appid, $user);
        if ($api) {
            $stmt = $db->prepare("SELECT id, name, price, stock, sold, type, tips, discount, introduce, img, status, create_time FROM api_shop WHERE appid = ? ORDER BY id DESC");
            $stmt->bind_param('s', $appid);
            $stmt->execute();
            $result = $stmt->get_result();
            $list = [];
            while ($row = $result->fetch_assoc()) {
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
                    'status' => $row['status'],
                    'create_time' => $row['create_time']
                ];
            }
            jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
        }
    }
}

// 普通用户只看上架商品
$stmt = $db->prepare("SELECT id, name, price, stock, sold, type, tips, discount, introduce, img, create_time FROM api_shop WHERE appid = ? AND status = 1 ORDER BY id DESC");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
$list = [];
while ($row = $result->fetch_assoc()) {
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
