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
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($user) || empty($pass) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

$stmt = $db->prepare('SELECT id, title, content, img, coin, sell, link, create_time FROM boutique WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    jsonReturn(400, '精品推荐不存在');
}

// 检查是否已购买
$stmt = $db->prepare('SELECT id FROM boutique_purchase WHERE user = ? AND boutique_id = ?');
$stmt->execute([$user, $id]);
$purchased = $stmt->fetch() ? true : false;

$data = [
    'id' => $row['id'],
    'title' => $row['title'],
    'content' => $row['content'],
    'img' => $row['img'],
    'coin' => $row['coin'],
    'sell' => $row['sell'],
    'create_time' => $row['create_time'],
    'purchased' => $purchased
];

// 购买后显示下载链接
if ($purchased) {
    $data['link'] = $row['link'];
} else {
    $data['link'] = '';
}

jsonReturn(200, '获取成功', $data);
