<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = $_REQUEST['appid'] ?? '';
$user = $_REQUEST['user'] ?? '';

if ($appid === '' || $user === '') {
    header('Content-Type:application/json;charset=utf-8');
    echo json_encode(['code' => -1, 'msg' => '参数不完整']);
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
    header('Content-Type:application/json;charset=utf-8');
    echo json_encode(['code' => -1, 'msg' => 'API不存在']);
    exit;
}
$stmt->close();

$usersj = safeFilter($appid) . 'user';

// 查找用户
$stmt = $con->prepare("SELECT `portrait` FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    header('Content-Type:application/json;charset=utf-8');
    echo json_encode(['code' => -1, 'msg' => '用户不存在']);
    exit;
}
$userRow = $result->fetch_assoc();
$stmt->close();

$portrait = $userRow['portrait'] ?? '';

if ($portrait !== '' && file_exists('../../' . $portrait)) {
    // 302重定向到头像URL
    $config = getConfig();
    $baseUrl = rtrim($config['url'] ?? '', '/');
    header('Location: ' . $baseUrl . '/' . $portrait);
    exit;
} else {
    // 返回默认头像
    header('Content-Type:application/json;charset=utf-8');
    echo json_encode(['code' => 1, 'msg' => '获取成功', 'portrait' => '']);
}
