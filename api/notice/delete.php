<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$user = safeFilter($_REQUEST['user'] ?? '');
$pass = safeFilter($_REQUEST['pass'] ?? '');
$appid = safeFilter($_REQUEST['appid'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '参数不完整');
}

// 验证管理员身份
$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(400, '管理员账号或密码错误');
}

$db = getDB();

// 删除指定API的公告
$stmt = $db->prepare("DELETE FROM `api_notice` WHERE `appid` = ?");
$stmt->bind_param('s', $appid);
$stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();

if ($affected > 0) {
    addLog($user, 'delete_notice', "管理员 {$user} 删除了API {$appid} 的公告");
    jsonReturn(200, '公告删除成功');
} else {
    jsonReturn(400, '该API暂无公告');
}
