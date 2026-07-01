<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$appid = $_REQUEST['appid'] ?? '';

if ($appid === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
// 检查API是否存在
$stmt = $db->prepare("SELECT * FROM `api_list` WHERE appid = ?");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
$usersj = safeFilter($appid) . 'user';

// 获取金币排行榜前50名
$stmt = $db->prepare("SELECT `user`,`name`,`jb` FROM `$usersj` ORDER BY CAST(`jb` AS SIGNED) DESC LIMIT 50");
$stmt->execute();
$rankList = [];
$rank = 1;
while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
    $rankList[] = [
        'rank' => $rank,
        'user' => $row['user'],
        'name' => $row['name'],
        'coin' => $row['jb'],
    ];
    $rank++;
}
jsonReturn(1, '获取成功', ['list' => $rankList]);
