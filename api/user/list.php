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

// 获取用户列表
$stmt = $con->prepare("SELECT * FROM `$usersj` ORDER BY `id` DESC");
$stmt->execute();
$result = $stmt->get_result();

$userList = [];
while ($row = $result->fetch_assoc()) {
    $vip = ($row['viptime'] > time()) ? 'true' : 'false';
    $viptime = date('Y-m-d H:i:s', $row['viptime']);
    $ban = ($row['fjtime'] > time()) ? 'true' : 'false';
    $bantime = date('Y-m-d H:i:s', $row['fjtime']);
    $level = calcLevel($row['exp'] ?? 0);

    $userList[] = [
        'user' => $row['user'],
        'name' => $row['name'],
        'QQ' => $row['QQ'],
        'email' => $row['email'],
        'coin' => $row['jb'],
        'exp' => $row['exp'] ?? 0,
        'level' => $level,
        'autograph' => $row['qm'],
        'join' => $row['zctime'],
        'vip' => $vip,
        'viptime' => $viptime,
        'ban' => $ban,
        'bantime' => $bantime,
    ];
}
$stmt->close();

if (empty($userList)) {
    jsonReturn(-1, '暂无用户');
} else {
    jsonReturn(1, '获取成功', ['list' => $userList]);
}
