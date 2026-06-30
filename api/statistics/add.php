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

// 记录启动数据 - 总启动数(+1)
$today = date('Y-m-d');
$stmt = $db->prepare("INSERT INTO `api_statistics` (`appid`, `type`, `date`, `count`) VALUES (?, 'startup', ?, 1) ON DUPLICATE KEY UPDATE `count` = `count` + 1");
$stmt->bind_param('ss', $appid, $today);
$stmt->execute();
$stmt->close();

// 日启动数(+1)
$stmt = $db->prepare("INSERT INTO `api_statistics` (`appid`, `type`, `date`, `count`) VALUES (?, 'daystart', ?, 1) ON DUPLICATE KEY UPDATE `count` = `count` + 1");
$stmt->bind_param('ss', $appid, $today);
$stmt->execute();
$stmt->close();

// 月启动数(+1)
$month = date('Y-m');
$stmt = $db->prepare("INSERT INTO `api_statistics` (`appid`, `type`, `date`, `count`) VALUES (?, 'monthstart', ?, 1) ON DUPLICATE KEY UPDATE `count` = `count` + 1");
$stmt->bind_param('ss', $appid, $month);
$stmt->execute();
$stmt->close();

jsonReturn(200, '记录成功');
