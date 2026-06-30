<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 编辑开发者
 * 参数: user, pass, target_user, 可选修改: nickname/email/QQ/viptime/status/money/api_count
 */
require '../../config.php';

$user        = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass        = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$target_user = safeFilter($_POST['target_user'] ?? $_GET['target_user'] ?? '');

if (empty($user) || empty($pass) || empty($target_user)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();

// 检查目标用户是否存在
$stmt = $db->prepare("SELECT `user` FROM developers WHERE `user` = ? LIMIT 1");
$stmt->execute([$target_user]);
if (!$stmt->fetch()) {
    jsonReturn(404, '目标开发者不存在');
}

$fields  = array();
$values  = array();

$allowed = array('nickname', 'email', 'QQ', 'viptime', 'status', 'money', 'api_count');
foreach ($allowed as $field) {
    $val = safeFilter($_POST[$field] ?? $_GET[$field] ?? '');
    if ($val !== '') {
        $fields[] = "`{$field}` = ?";
        $values[] = $val;
    }
}

if (empty($fields)) {
    jsonReturn(400, '没有需要修改的字段');
}

$values[] = $target_user;

$sql = "UPDATE developers SET " . implode(', ', $fields) . " WHERE `user` = ?";
$stmt = $db->prepare($sql);
$stmt->execute($values);

addLog($user, '编辑开发者', '管理员 ' . $user . ' 修改了开发者 ' . $target_user . ' 的信息: ' . implode(', ', $fields));

jsonReturn(200, '修改成功');
