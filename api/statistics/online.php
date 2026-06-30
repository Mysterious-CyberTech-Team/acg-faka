<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_REQUEST['appid'] ?? '');

if (empty($appid)) {
    jsonReturn(400, '参数不完整');
}

$db = getDB();

// 获取在线人数（5分钟内活跃的用户数）
$activeTime = time() - 300;
$stmt = $db->prepare("SELECT COUNT(*) as total FROM `api_online` WHERE `appid` = ? AND `last_active` > ?");
$stmt->bind_param('si', $appid, $activeTime);
$stmt->execute();
$online = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

jsonReturn(200, '获取成功', ['online' => intval($online)]);
