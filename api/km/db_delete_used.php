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
$km = safeFilter($_POST['km'] ?? $_GET['km'] ?? '');

if (empty($user) || empty($pass) || empty($km)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证管理员身份
$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(400, '管理员账号或密码错误');
}

$db = getDB();

// 检查卡密是否存在且已使用
$stmt = $db->prepare("SELECT id, status FROM api_km WHERE km = ? LIMIT 1");
$stmt->bind_param('s', $km);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '卡密不存在');
}
$kmInfo = $result->fetch_assoc();

if ($kmInfo['status'] != 1) {
    jsonReturn(400, '该卡密未被使用，无法删除');
}

// 删除已使用的卡密记录
$stmt = $db->prepare("DELETE FROM api_km WHERE id = ?");
$stmt->bind_param('i', $kmInfo['id']);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    addLog($user, '删除已使用卡密', "管理员 {$user} 删除已使用卡密: {$km}");
    jsonReturn(200, '已使用卡密记录删除成功');
} else {
    jsonReturn(500, '删除失败');
}
