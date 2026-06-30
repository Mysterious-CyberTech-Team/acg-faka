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
$key = safeFilter($_POST['key'] ?? $_GET['key'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($user) || empty($pass) || empty($appid) || empty($key) || empty($id)) {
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

// 验证secret_key
if ($api['secret_key'] !== $key) {
    jsonReturn(400, '密钥错误');
}

$db = getDB();

// 检查商品是否存在且属于该API
$stmt = $db->prepare("SELECT id, img FROM api_shop WHERE id = ? AND appid = ? LIMIT 1");
$stmt->bind_param('is', $id, $appid);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '商品不存在或无权操作');
}
$shop = $result->fetch_assoc();

// 删除商品图片文件
if (!empty($shop['img'])) {
    $imgPath = __DIR__ . '/../../' . $shop['img'];
    if (file_exists($imgPath)) {
        unlink($imgPath);
    }
}

// 删除商品
$stmt = $db->prepare("DELETE FROM api_shop WHERE id = ? AND appid = ?");
$stmt->bind_param('is', $id, $appid);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, '删除商品', "开发者 {$user} 删除API {$appid} 商品ID: {$id}");
    jsonReturn(200, '商品删除成功');
} else {
    jsonReturn(500, '商品删除失败');
}
