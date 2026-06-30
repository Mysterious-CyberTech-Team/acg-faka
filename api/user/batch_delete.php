<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$devUser = $_REQUEST['user'] ?? '';
$devPass = $_REQUEST['pass'] ?? '';
$appid = $_REQUEST['appid'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
$con = $db['conn'];

// 验证开发者身份
$devInfo = verifyDeveloper($devUser, $devPass);
if (!$devInfo) {
    jsonReturn(-1, '开发者账号或密码错误');
    exit;
}

$ownerInfo = verifyApiOwner($appid, $devUser);
if (!$ownerInfo) {
    jsonReturn(-1, 'API不存在或无权操作');
    exit;
}

$usersj = safeFilter($appid) . 'user';

// 获取用户数量
$stmt = $con->prepare("SELECT COUNT(*) as total FROM `$usersj`");
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

if ($total == 0) {
    jsonReturn(-1, '该API下暂无用户');
    exit;
}

// 清空用户表
$stmt = $con->prepare("TRUNCATE TABLE `$usersj`");
$stmt->execute();
$stmt->close();

addLog($appid, 'batch_delete', "开发者 $devUser 批量删除了API $appid 下所有用户，共 {$total} 个");
jsonReturn(1, '已删除该API下所有用户，共' . $total . '个');
