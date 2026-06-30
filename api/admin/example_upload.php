<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 上传对接实例
 * 参数: user, pass, name, type(V3/V5), file(.iApp文件)
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$name = safeFilter($_POST['name'] ?? $_GET['name'] ?? '');
$type = safeFilter($_POST['type'] ?? $_GET['type'] ?? '');

if (empty($user) || empty($pass) || empty($name) || empty($type)) {
    jsonReturn(400, '缺少必要参数');
}

if (!in_array($type, array('V3', 'V5'))) {
    jsonReturn(400, '类型参数错误，只支持V3或V5');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

// 处理文件上传
$file_url = '';
if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['file']['size'] > UPLOAD_MAX_SIZE) {
        jsonReturn(400, '文件过大，最大 ' . formatSize(UPLOAD_MAX_SIZE));
    }
    $ext      = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
    $filename = 'example_' . time() . '_' . randomStr(8) . '.' . $ext;
    $savePath = UPLOAD_PATH . 'example/';
    if (!is_dir($savePath)) {
        mkdir($savePath, 0755, true);
    }
    move_uploaded_file($_FILES['file']['tmp_name'], $savePath . $filename);
    $file_url = SITE_URL . '/uploads/example/' . $filename;
} else {
    jsonReturn(400, '请上传文件');
}

$db   = getDB();
$time = date('Y-m-d H:i:s');
$stmt = $db->prepare("INSERT INTO example (`name`, `type`, `file`, `time`) VALUES (?, ?, ?, ?)");
$stmt->execute([$name, $type, $file_url, $time]);

addLog($user, '上传对接实例', '管理员 ' . $user . ' 上传了对接实例: ' . $name . ' (' . $type . ')');

jsonReturn(200, '上传成功');
