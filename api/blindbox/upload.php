<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    jsonReturn(400, '请选择要上传的图片');
}

$file = $_FILES['file'];

// 检查文件大小(限制5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    jsonReturn(400, '图片大小不能超过5MB');
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($file['type'], $allowedTypes)) {
    jsonReturn(400, '仅支持JPG、PNG、GIF、WEBP格式的图片');
}

$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'blindbox_' . date('YmdHis') . '_' . randomStr(8) . '.' . $ext;
$savePath = UPLOAD_PATH . 'blindbox/' . $filename;

$dir = dirname($savePath);
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $savePath)) {
    jsonReturn(400, '图片上传失败');
}

$url = SITE_URL . '/uploads/blindbox/' . $filename;

jsonReturn(200, '上传成功', ['url' => $url, 'filename' => $filename]);
