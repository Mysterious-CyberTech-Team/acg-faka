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
$target_user = $_REQUEST['target_user'] ?? '';
$type = $_REQUEST['type'] ?? '';
$pay = $_REQUEST['pay'] ?? '';
$value = $_REQUEST['value'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '' || $type === '' || $pay === '' || $value === '') {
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

if (!is_numeric($value) || intval($value) <= 0) {
    jsonReturn(-1, '充值数值必须为正数');
    exit;
}
$value = intval($value);

// 计算时间增量
$pay = strtolower($pay);
switch ($pay) {
    case 'y': $seconds = $value * 365 * 86400; $unit = '年'; break;
    case 'm': $seconds = $value * 30 * 86400; $unit = '个月'; break;
    case 'd': $seconds = $value * 86400; $unit = '天'; break;
    case 'h': $seconds = $value * 3600; $unit = '小时'; break;
    default:
        jsonReturn(-1, '时间单位参数错误，只支持y(年)/m(月)/d(天)/h(小时)');
        exit;
}

$usersj = safeFilter($appid) . 'user';

// 查找目标用户
$stmt = $con->prepare("SELECT * FROM `$usersj` WHERE `user` = ?");
$stmt->bind_param('s', $target_user);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(-1, '用户不存在');
    exit;
}
$userRow = $result->fetch_assoc();
$stmt->close();

$currentVip = intval($userRow['viptime']);

if ($type === 'plus') {
    // 如果当前VIP已过期，从当前时间开始计算
    $baseTime = ($currentVip > time()) ? $currentVip : time();
    $newVipTime = $baseTime + $seconds;
} elseif ($type === 'reduce') {
    if ($currentVip <= time()) {
        jsonReturn(-1, '用户VIP已过期，无法减少');
        exit;
    }
    $newVipTime = $currentVip - $seconds;
    if ($newVipTime < time()) {
        $newVipTime = time();
    }
} else {
    jsonReturn(-1, '类型参数错误，只支持plus(增加)和reduce(减少)');
    exit;
}

// 更新VIP时间
$stmt = $con->prepare("UPDATE `$usersj` SET `viptime` = ? WHERE `user` = ?");
$stmt->bind_param('is', $newVipTime, $target_user);
$stmt->execute();
$stmt->close();

$newVipDate = date('Y-m-d H:i:s', $newVipTime);
$action = ($type === 'plus') ? '充值' : '减少';
addLog($appid, 'add_vip', "开发者 $devUser {$action}用户 $target_user VIP {$value}{$unit}");
jsonReturn(1, 'VIP时间' . $action . '成功，到期时间：' . $newVipDate);
