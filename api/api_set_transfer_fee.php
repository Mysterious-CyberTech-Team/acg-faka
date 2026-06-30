<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../config.php';

header('Content-Type: application/json; charset=utf-8');

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$num = intval($_POST['num'] ?? $_GET['num'] ?? 0);

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

if ($num < 0 || $num > 99) {
    jsonReturn(400, '手续费百分比范围0-99');
}

$dev = verifyDeveloper($user, $pass);
verifyApiOwner($user, $appid);

$db = getDB();

$stmt = $db->prepare('UPDATE api_list SET transfer_fee = ? WHERE appid = ? AND user = ?');
$stmt->execute([$num, $appid, $user]);

addLog('修改转账手续费', "开发者 {$user} 修改API {$appid} 转账手续费为 {$num}%");
jsonReturn(200, '修改成功');
