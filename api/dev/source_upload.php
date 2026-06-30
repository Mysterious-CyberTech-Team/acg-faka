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
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? '');
$layout = safeFilter($_POST['layout'] ?? $_GET['layout'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');

if (empty($user) || empty($pass) || empty($name) || empty($content)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

$img = '';
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../../uploads/source/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array(strtolower($ext), $allowed)) {
        jsonReturn(400, '图片格式不支持');
    }
    $fileName = md5(uniqid(mt_rand(), true)) . '.' . $ext;
    $filePath = $uploadDir . $fileName;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $filePath)) {
        $img = 'uploads/source/' . $fileName;
    } else {
        jsonReturn(400, '图片上传失败');
    }
}

$now = date('Y-m-d H:i:s');

$stmt = $db->prepare('INSERT INTO source_submit (user, name, type, layout, content, img, status, create_time) VALUES (?, ?, ?, ?, ?, ?, 0, ?)');
$result = $stmt->execute([$user, $name, $type, $layout, $content, $img, $now]);

if ($result) {
    addLog('源码投稿', "开发者 {$user} 提交了源码: {$name}");
    jsonReturn(200, '投稿成功，等待审核');
} else {
    jsonReturn(500, '投稿失败，请稍后重试');
}
