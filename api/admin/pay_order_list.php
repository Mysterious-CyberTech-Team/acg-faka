<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取支付订单列表
 * 参数: user, pass, page, limit
 */
require '../../config.php';

$user  = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass  = safeFilter($_POST['pass'] ?? $_GET['pass'] ?? '');
$page  = max(1, intval($_POST['page'] ?? $_GET['page'] ?? 1));
$limit = max(1, min(100, intval($_POST['limit'] ?? $_GET['limit'] ?? 20)));

if (empty($user) || empty($pass)) {
    jsonReturn(400, '缺少必要参数');
}

$admin = checkAdmin($user, $pass);
if (!$admin) {
    jsonReturn(401, '管理员验证失败');
}

$db     = getDB();
$offset = ($page - 1) * $limit;

// 获取总数
$total = 0;
$res = $db->query("SELECT COUNT(*) AS total FROM pay_order");
if ($row = $res->fetch()) {
    $total = intval($row['total']);
}

// 获取分页数据 (LIMIT 使用内联整数,兼容 EMULATE_PREPARES=false)
$offset = (int)$offset;
$limit  = (int)$limit;
$stmt = $db->prepare("SELECT * FROM pay_order ORDER BY id DESC LIMIT {$offset}, {$limit}");
$stmt->execute();
$list = $stmt->fetchAll();

addLog($user, '获取支付订单', '管理员 ' . $user . ' 查看了支付订单列表');

jsonReturn(200, '获取成功', array(
    'total' => $total,
    'page'  => $page,
    'limit' => $limit,
    'list'  => $list,
));
