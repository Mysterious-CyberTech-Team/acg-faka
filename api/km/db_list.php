<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证管理员身份
$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(400, '管理员账号或密码错误');
}

$db = getDB();

// 查看所有API的卡密列表
$stmt = $db->prepare("SELECT id, appid, km, type, value, status, use_time, use_user, create_time FROM api_km ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = [
        'id' => $row['id'],
        'appid' => $row['appid'],
        'km' => $row['km'],
        'type' => $row['type'],
        'value' => $row['value'],
        'status' => $row['status'],
        'use_time' => $row['use_time'],
        'use_user' => $row['use_user'],
        'create_time' => $row['create_time']
    ];
}

addLog($user, '查看数据库卡密', "管理员 {$user} 查看所有API卡密列表");
jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
