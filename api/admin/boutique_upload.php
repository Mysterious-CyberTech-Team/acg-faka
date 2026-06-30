<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 上传精品推荐
 * 参数: user, pass, title, content, coin, file(图片), file2(文件)
 */
require '../../config.php';

$user    = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass    = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$title   = safeFilter($_POST['title'] ?? $_GET['title'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');
$coin    = floatval($_POST['coin'] ?? $_GET['coin'] ?? 0);

if (empty($user) || empty($pass) || empty($title) || empty($content)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

// 处理图片上传
$image_url = '';
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['file']['size'] > UPLOAD_MAX_SIZE) {
        jsonReturn(400, '图片文件过大，最大 ' . formatSize(UPLOAD_MAX_SIZE));
    }
    $ext      = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $filename = 'boutique_img_' . time() . '_' . randomStr(8) . '.' . $ext;
    $savePath = UPLOAD_PATH . 'boutique/';
    if (!is_dir($savePath)) {
        mkdir($savePath, 0755, true);
    }
    move_uploaded_file($_FILES['file']['tmp_name'], $savePath . $filename);
    $image_url = SITE_URL . '/uploads/boutique/' . $filename;
}

// 处理文件上传
$file_url = '';
if (isset($_FILES['file2']) && $_FILES['file2']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['file2']['size'] > UPLOAD_MAX_SIZE) {
        jsonReturn(400, '文件过大，最大 ' . formatSize(UPLOAD_MAX_SIZE));
    }
    $ext      = pathinfo($_FILES['file2']['name'], PATHINFO_EXTENSION);
    $filename = 'boutique_file_' . time() . '_' . randomStr(8) . '.' . $ext;
    $savePath = UPLOAD_PATH . 'boutique/';
    if (!is_dir($savePath)) {
        mkdir($savePath, 0755, true);
    }
    move_uploaded_file($_FILES['file2']['tmp_name'], $savePath . $filename);
    $file_url = SITE_URL . '/uploads/boutique/' . $filename;
}

$db   = getDB();
$time = date('Y-m-d H:i:s');
$stmt = $db->prepare("INSERT INTO boutique (`title`, `content`, `coin`, `image`, `file`, `time`) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$title, $content, $coin, $image_url, $file_url, $time]);

addLog($user, '上传精品推荐', '管理员 ' . $user . ' 上传了精品推荐: ' . $title);

jsonReturn(200, '上传成功');
