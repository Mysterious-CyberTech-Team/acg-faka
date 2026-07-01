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
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');

if (empty($user) || empty($pass) || empty($appid)) {
    jsonReturn(400, '请填写完整信息');
}

$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(401, '开发者账号或密码错误');
}
$api = verifyApiOwner($appid, $user);
if (!$api) {
    jsonReturn(403, '该API不属于当前开发者');
}

$db = getDB();

$stmt = $db->prepare('SELECT * FROM api_list WHERE appid = ? AND user = ?');
$stmt->execute([$appid, $user]);
$row = $stmt->fetch();

if (!$row) {
    jsonReturn(400, 'API不存在');
}

jsonReturn(200, '获取成功', [
    'appid' => $row['appid'],
    'name' => $row['name'],
    'secret_key' => $row['secret_key'],
    'time' => $row['time'],
    'status' => $row['status'],
    'login_open' => $row['login_open'],
    'login_msg' => $row['login_msg'],
    'reg_open' => $row['reg_open'],
    'reg_msg' => $row['reg_msg'],
    'reg_gift_coin' => $row['reg_gift_coin'],
    'reg_gift_vip' => $row['reg_gift_vip'],
    'yzm_open' => $row['yzm_open'],
    'yzm_msg' => $row['yzm_msg'],
    'sign_open' => $row['sign_open'],
    'sign_msg' => $row['sign_msg'],
    'sign_coin' => $row['sign_coin'],
    'shop_open' => $row['shop_open'],
    'shop_msg' => $row['shop_msg'],
    'file_open' => $row['file_open'],
    'file_msg' => $row['file_msg'],
    'feedback_open' => $row['feedback_open'],
    'feedback_msg' => $row['feedback_msg'],
    'chat_open' => $row['chat_open'],
    'forum_open' => $row['forum_open'],
    'vote_open' => $row['vote_open'],
    'blindbox_open' => $row['blindbox_open'],
    'online_open' => $row['online_open'],
    'email_smtp' => $row['email_smtp'],
    'email_auth' => $row['email_auth'],
    'transfer_fee' => $row['transfer_fee'],
    'maintain_open' => $row['maintain_open'],
    'maintain_msg' => $row['maintain_msg'],
    'app_name' => $row['app_name'],
    'app_title' => $row['app_title']
]);
