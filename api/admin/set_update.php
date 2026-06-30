<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 设置全局更新信息
 * 参数: user, pass, edition, link, content
 * 说明: 更新信息存储于 system_config(edition / update_link / update_content)
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$user    = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass    = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$edition = safeFilter($_POST['edition'] ?? $_GET['edition'] ?? '');
$link    = safeFilter($_POST['link'] ?? $_GET['link'] ?? '');
$content = safeFilter($_POST['content'] ?? $_GET['content'] ?? '');

if (empty($user) || empty($pass) || empty($edition) || empty($content)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db = getDB();
$stmt = $db->prepare("INSERT INTO system_config (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)");

$pairs = array(
    'edition'        => $edition,
    'update_link'    => $link,
    'update_content' => $content,
);
foreach ($pairs as $key => $value) {
    $stmt->execute([$key, $value]);
}

addLog($user, '设置更新信息', '管理员 ' . $user . ' 设置了更新信息，版本: ' . $edition);

jsonReturn(200, '设置成功');
