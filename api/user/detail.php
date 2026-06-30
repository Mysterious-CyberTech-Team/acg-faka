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

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '') {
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

$vip = ($userRow['viptime'] > time()) ? 'true' : 'false';
$viptime = date('Y-m-d H:i:s', $userRow['viptime']);
$ban = ($userRow['fjtime'] > time()) ? 'true' : 'false';
$bantime = date('Y-m-d H:i:s', $userRow['fjtime']);
$level = calcLevel($userRow['exp'] ?? 0);

$data = [
    'user' => $userRow['user'],
    'pass' => $userRow['pass'],
    'name' => $userRow['name'],
    'email' => $userRow['email'],
    'QQ' => $userRow['QQ'],
    'coin' => $userRow['jb'],
    'exp' => $userRow['exp'] ?? 0,
    'level' => $level,
    'autograph' => $userRow['qm'],
    'zctime' => $userRow['zctime'],
    'vip' => $vip,
    'viptime' => $viptime,
    'ban' => $ban,
    'bantime' => $bantime,
    'portrait' => $userRow['portrait'] ?? '',
    'title' => $userRow['title'] ?? '',
];
jsonReturn(1, '获取成功', $data);
