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

$stmt = $db->prepare('SELECT id, user, name, type, layout, content, img, link, create_time FROM source_submit WHERE status = 1 ORDER BY id DESC');
$stmt->execute([]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$list = [];
foreach ($rows as $row) {
    $list[] = [
        'id' => $row['id'],
        'user' => $row['user'],
        'name' => $row['name'],
        'type' => $row['type'],
        'layout' => $row['layout'],
        'content' => $row['content'],
        'img' => $row['img'],
        'link' => $row['link'],
        'create_time' => $row['create_time']
    ];
}

jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
