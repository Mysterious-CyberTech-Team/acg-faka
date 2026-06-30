<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$qq = safeFilter($_POST['QQ'] ?? $_GET['QQ'] ?? '');

if (empty($user) || empty($pass) || empty($qq)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);

$db = getDB();

$stmt = $db->prepare('UPDATE developers SET QQ = ? WHERE user = ?');
$stmt->execute([$qq, $user]);

addLog('修改QQ', "开发者 {$user} 修改QQ为 {$qq}");
jsonReturn(200, 'QQ修改成功');
