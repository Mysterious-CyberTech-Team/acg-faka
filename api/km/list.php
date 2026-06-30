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
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(400, 'API不存在或无权操作');
}

$db = getDB();

$stmt = $db->prepare("SELECT id, km, type, value, status, use_time, use_user, create_time FROM api_km WHERE appid = ? ORDER BY id DESC");
$stmt->bind_param('s', $appid);
$stmt->execute();
$result = $stmt->get_result();
$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = [
        'id' => $row['id'],
        'km' => $row['km'],
        'type' => $row['type'],
        'value' => $row['value'],
        'status' => $row['status'],
        'use_time' => $row['use_time'],
        'use_user' => $row['use_user'],
        'create_time' => $row['create_time']
    ];
}

jsonReturn(200, '获取成功', ['list' => $list, 'count' => count($list)]);
