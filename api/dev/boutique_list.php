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

$db = getDB();

// 如果提供了user，验证身份
if (!empty($user)) {
    $pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
    if (empty($pass)) {
        jsonReturn(400, '请填写密码');
    }
    verifyDeveloper($user, $pass);
}

$stmt = $db->prepare('SELECT id, title, content, img, coin, sell, create_time FROM boutique ORDER BY id DESC');
$stmt->execute([]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$list = [];
foreach ($rows as $row) {
    $list[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'content' => $row['content'],
        'img' => $row['img'],
        'coin' => $row['coin'],
        'sell' => $row['sell'],
        'create_time' => $row['create_time']
    ];
}

jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
