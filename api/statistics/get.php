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
$stmt->bind_param('s', $appid);
$stmt->execute();
$userCount = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取总启动数
$stmt = $db->prepare("SELECT COALESCE(SUM(`count`), 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'startup'");
$stmt->bind_param('s', $appid);
$stmt->execute();
$upCount = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取月启动数
$month = date('Y-m');
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'monthstart' AND `date` = ?");
$stmt->bind_param('ss', $appid, $month);
$stmt->execute();
$monthStart = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取日启动数
$today = date('Y-m-d');
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'daystart' AND `date` = ?");
$stmt->bind_param('ss', $appid, $today);
$stmt->execute();
$dayStart = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取月注册数
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'monthlyreg' AND `date` = ?");
$stmt->bind_param('ss', $appid, $month);
$stmt->execute();
$monthlyReg = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取日注册数
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'dayreg' AND `date` = ?");
$stmt->bind_param('ss', $appid, $today);
$stmt->execute();
$dayReg = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

// 获取签到数
$stmt = $db->prepare("SELECT COALESCE(`count`, 0) as total FROM `api_statistics` WHERE `appid` = ? AND `type` = 'sign' AND `date` = ?");
$stmt->bind_param('ss', $appid, $today);
$stmt->execute();
$signCount = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

jsonReturn(200, '获取成功', [
    'user'        => intval($userCount),
    'up'          => intval($upCount),
    'monthstart'  => intval($monthStart),
    'daystart'    => intval($dayStart),
    'monthlyreg'  => intval($monthlyReg),
    'dayreg'      => intval($dayReg),
    'sign'        => intval($signCount),
]);
