<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 管理员登录
 * 参数: user, pass
 */
require '../../config.php';

$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');

if (empty($user) || empty($pass)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员账号或密码错误');
}

addLog($user, '管理员登录', '管理员 ' . $user . ' 登录成功');

// 检测是否为默认密码(首次登录需强制修改)
// 检查: 明文密码是 admin123, 或数据库中存储的哈希对应 admin123
$mustChangePass = false;
if ($pass === 'admin123') {
    $mustChangePass = true;
} elseif (isset($admin['pass']) && $admin['pass'] !== '' && password_verify('admin123', $admin['pass'])) {
    $mustChangePass = true;
}

jsonReturn(200, '登录成功', array(
    'user'            => $user,
    'nickname'        => $admin['nickname'] ?? $user,
    'must_change_pass' => $mustChangePass,
));
