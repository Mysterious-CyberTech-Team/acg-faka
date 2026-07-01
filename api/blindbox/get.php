<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$sex = intval($_POST['sex'] ?? $_GET['sex'] ?? 0);

if (empty($appid) || empty($user) || empty($pass)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 检查盲盒开关
$stmt = $db->prepare("SELECT blindbox_open FROM api_list WHERE appid = ? LIMIT 1");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(400, 'API不存在');
}
$api = $stmt->fetch(\PDO::FETCH_ASSOC);
if ($api['blindbox_open'] != 1) {
    jsonReturn(400, '盲盒功能已关闭');
}

$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

$coin = intval($apiUser['coin']);
if ($coin < 100) {
    jsonReturn(400, '金币不足，抽取盲盒需要100金币');
}

$stmt = $db->prepare("SELECT * FROM api_blindbox WHERE appid = ? AND sex = ? AND status = 0 ORDER BY RAND() LIMIT 1");
$stmt->execute([$appid, $sex]);
if ($stmt->rowCount() === 0) {
    jsonReturn(400, '暂无可抽取的盲盒');
}
$box = $stmt->fetch(\PDO::FETCH_ASSOC);
$newCoin = $coin - 100;
$usersj = safeFilter($appid) . 'user';
$stmt = $db->prepare("UPDATE `{$usersj}` SET `jb` = ? WHERE `user` = ?");
$stmt->execute([$newCoin, $user]);
$stmt = $db->prepare("UPDATE api_blindbox SET status = 1, draw_user = ? WHERE id = ? AND appid = ?");
$stmt->execute([$user, $box['id'], $appid]);
jsonReturn(200, '抽取盲盒成功', [
    'name' => $box['name'],
    'portrait' => $box['portrait'],
    'introduce' => $box['introduce'],
    'contact' => $box['contact']
]);
