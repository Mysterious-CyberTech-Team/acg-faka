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
$con = $db['conn'];

// 检查API是否存在
$stmt = $con->prepare("SELECT * FROM `api` WHERE appid = ?");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
$stmt->close();

$usersj = safeFilter($appid) . 'user';

// 获取金币排行榜前50名
$stmt = $con->prepare("SELECT `user`,`name`,`jb` FROM `$usersj` ORDER BY CAST(`jb` AS SIGNED) DESC LIMIT 50");
$stmt->execute();
$result = $stmt->get_result();

$rankList = [];
$rank = 1;
while ($row = $result->fetch_assoc()) {
    $rankList[] = [
        'rank' => $rank,
        'user' => $row['user'],
        'name' => $row['name'],
        'coin' => $row['jb'],
    ];
    $rank++;
}
$stmt->close();

jsonReturn(1, '获取成功', ['list' => $rankList]);
