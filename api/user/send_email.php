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
$target_email = $_REQUEST['target_email'] ?? '';
$title = $_REQUEST['title'] ?? '';
$content = $_REQUEST['content'] ?? '';

if ($devUser === '' || $devPass === '' || $appid === '' || $target_email === '' || $title === '' || $content === '') {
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

// 验证邮箱格式
if (!checkEmail($target_email)) {
    jsonReturn(-1, '目标邮箱格式错误');
    exit;
}

// 发送邮件
$result = sendMail($target_email, $title, $content);

if ($result) {
    addLog($appid, 'send_email', "开发者 $devUser 向 $target_email 发送了邮件：$title");
    jsonReturn(1, '邮件发送成功');
} else {
    jsonReturn(-1, '邮件发送失败');
}
