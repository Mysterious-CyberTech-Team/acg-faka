<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_REQUEST['appid'] ?? '');
$user = safeFilter($_REQUEST['user'] ?? '');

if (empty($appid)) {
    jsonReturn(400, '参数不完整');
}

$db = getDB();

// 获取用户总数
$stmt = $db->prepare("SELECT COUNT(*) as total FROM `api_users` WHERE `appid` = ?");
$stmt->execute([$appid]);
$userCount = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
// 获取总启动数
$stmt = $db->prepare("SELECT COALESCE(SUM(`count`), 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'startup'");
$stmt->execute([$appid]);
$upCount = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
// 获取月启动数
$month = date('Y-m');
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'monthstart' AND `date` = ?");
$stmt->execute([$appid, $month]);
$monthStart = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
// 获取日启动数
$today = date('Y-m-d');
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'daystart' AND `date` = ?");
$stmt->execute([$appid, $today]);
$dayStart = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
// 获取月注册数
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'monthlyreg' AND `date` = ?");
$stmt->execute([$appid, $month]);
$monthlyReg = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
// 获取日注册数
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'dayreg' AND `date` = ?");
$stmt->execute([$appid, $today]);
$dayReg = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
// 获取签到数
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'sign' AND `date` = ?");
$stmt->execute([$appid, $today]);
$signCount = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
jsonReturn(200, '获取成功', [
    'user'        => intval($userCount),
    'up'          => intval($upCount),
    'monthstart'  => intval($monthStart),
    'daystart'    => intval($dayStart),
    'monthlyreg'  => intval($monthlyReg),
    'dayreg'      => intval($dayReg),
    'sign'        => intval($signCount),
]);
