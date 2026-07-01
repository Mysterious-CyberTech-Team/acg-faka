<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';
header('Content-Type:application/json;charset=utf-8');

$appid = $_REQUEST['appid'] ?? '';
$email = $_REQUEST['email'] ?? '';

if ($appid === '' || $email === '') {
    jsonReturn(-1, '参数不完整');
    exit;
}

$db = getDB();
// 检查API是否存在
$stmt = $db->prepare("SELECT * FROM `api_list` WHERE appid = ?");
$stmt->execute([$appid]);
if ($stmt->rowCount() === 0) {
    jsonReturn(-1, 'API不存在');
    exit;
}
// 验证邮箱格式
if (!checkEmail($email)) {
    jsonReturn(-1, '邮箱格式错误');
    exit;
}

// 检查发送频率（3分钟内只能发一次）
$yzmsj = safeFilter($appid) . 'YZM';
$stmt = $db->prepare("SELECT * FROM `$yzmsj` WHERE `email` = ? ORDER BY `id` DESC LIMIT 1");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    $lastRow = $stmt->fetch(\PDO::FETCH_ASSOC);
    if ($lastRow['time'] > time() - 180) {
        jsonReturn(-1, '三分钟内只能获取一次验证码');
        exit;
    }
}
// 生成验证码
$yzm = randomStr(5);
$date = time();

// 写入验证码
$stmt = $db->prepare("INSERT INTO `$yzmsj` (`email`,`yzm`,`time`,`zt`) VALUES (?,?,?,'false')");
$stmt->execute([$email, $yzm, $date]);
// 发送邮件
$content = '你的验证码：' . $yzm . '<br>五分钟内有效';
$result = sendMail($email, '注册验证码', $content);

if ($result) {
    jsonReturn(1, '验证码已发送到你的邮箱，可能在垃圾邮箱中');
} else {
    jsonReturn(-1, '邮件发送失败');
}
