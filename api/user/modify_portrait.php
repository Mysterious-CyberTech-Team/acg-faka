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
$user = $_REQUEST['user'] ?? '';
$pass = $_REQUEST['pass'] ?? '';

if ($appid === '' || $user === '' || $pass === '') {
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

// 查找用户
$stmt = $con->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, '账号不存在');
    exit;
}
$userRow = $result->fetch_assoc();
$stmt->close();

// 验证密码
if ($pass !== $userRow['pass']) {
    jsonReturn(-1, '密码错误');
    exit;
}

// 检查封禁状态
if ($userRow['fjtime'] > time()) {
    $banTime = date('Y-m-d H:i:s', $userRow['fjtime']);
    jsonReturn(-2, '你的账号已被封禁，将于' . $banTime . '解除封禁');
    exit;
}

// 检查文件上传
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    jsonReturn(-1, '请上传头像图片');
    exit;
}

$file = $_FILES['file'];

// 检查文件类型
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($file['type'], $allowedTypes)) {
    jsonReturn(-1, '只支持JPG、PNG、GIF、WEBP格式的图片');
    exit;
}

// 检查文件大小（2MB）
if ($file['size'] > 2 * 1024 * 1024) {
    jsonReturn(-1, '头像图片大小不能超过2MB');
    exit;
}

// 创建头像目录
$portraitDir = '../../portrait/' . safeFilter($appid) . '/' . safeFilter($user);
if (!is_dir($portraitDir)) {
    mkdir($portraitDir, 0755, true);
}

// 生成文件名
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'portrait.' . $ext;
$filepath = $portraitDir . '/' . $filename;

// 移动文件
if (!move_uploaded_file($file['tmp_name'], $filepath)) {
    jsonReturn(-1, '头像上传失败');
    exit;
}

// 更新数据库中的头像路径
$portraitUrl = 'portrait/' . safeFilter($appid) . '/' . safeFilter($user) . '/' . $filename;
$stmt = $con->prepare("UPDATE `$usersj` SET `portrait` = ? WHERE `user` = ?");
$stmt->bind_param('ss', $portraitUrl, $user);
$stmt->execute();
$stmt->close();

addLog($appid, 'modify_portrait', "用户 $user 上传了头像");
jsonReturn(1, '头像上传成功', ['portrait' => $portraitUrl]);
