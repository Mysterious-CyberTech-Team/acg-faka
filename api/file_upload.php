<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(400, '开发者账号或密码错误');
}

$owner = verifyApiOwner($appid, $user);
if (!$owner) {
    jsonReturn(400, 'API不存在或无权操作');
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    jsonReturn(400, '请选择要上传的文件');
}

$file = $_FILES['file'];

// 检查文件大小
if ($file['size'] > UPLOAD_MAX_SIZE) {
    jsonReturn(400, '文件大小超过限制(最大' . formatSize(UPLOAD_MAX_SIZE) . ')');
}

// 生成文件名
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'file_' . date('YmdHis') . '_' . randomStr(8) . '.' . $ext;
$savePath = UPLOAD_PATH . 'files/' . $filename;

// 确保目录存在
$dir = dirname($savePath);
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

// 移动文件
if (!move_uploaded_file($file['tmp_name'], $savePath)) {
    jsonReturn(400, '文件上传失败');
}

$db = getDB();

// 记录到api_file表
$filepath = '/uploads/files/' . $filename;
$filesize = formatSize($file['size']);
$time = date('Y-m-d H:i:s');

$stmt = $db->prepare("INSERT INTO api_file (appid, filename, filepath, filesize, status, create_time) VALUES (?, ?, ?, ?, 1, ?)");
$stmt->bind_param('sssss', $appid, $file['name'], $filepath, $filesize, $time);
$stmt->execute();
$stmt->close();

addLog($user, 'file_upload', "上传文件: {$file['name']}");
jsonReturn(200, '上传成功', [
    'filename' => $file['name'],
    'filepath' => $filepath,
    'filesize' => $filesize,
    'url' => SITE_URL . $filepath
]);
