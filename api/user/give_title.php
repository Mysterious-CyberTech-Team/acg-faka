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
$devPass = $_POST['pass'] ?? $_GET['pass'] ?? '';
$appid = $_REQUEST['appid'] ?? '';
$target_user = $_REQUEST['target_user'] ?? '';
$title_name = $_REQUEST['title_name'] ?? '';
$title_price = $_REQUEST['title_price'] ?? '';
$give = $_REQUEST['give'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_user === '' || $title_name === '' || $title_price === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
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
$stmt = $db->prepare("SELECT `user` FROM `$usersj` WHERE `user` = ?");
$stmt->execute([$target_user]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, '用户不存在');
    exit;
}
// 检查是否已有该称号
$titleTable = safeFilter($appid) . 'title';
$stmt = $db->prepare("SELECT * FROM `$titleTable` WHERE `user` = ? AND `title_name` = ?");
if ($stmt->rowCount() > 0) {
    jsonReturn(-1, '该用户已拥有此称号');
    exit;
}
// 插入称号
$stmt = $db->prepare("INSERT INTO `$titleTable` (`user`,`title_name`,`price`,`give`,`time`) VALUES (?,?,?,?,?)");
$stmt->execute([$target_user, $title_name, $title_price, $give ?? '', time()]);
addLog($appid, 'give_title', "开发者 $devUser 赠送用户 $target_user 称号 $title_name");
jsonReturn(1, '称号赠送成功');
