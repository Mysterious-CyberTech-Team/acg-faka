<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取支付配置
 * 参数: user, pass
 * 返回支付PID和支付网关URL(不返回密钥)
 */
require '../../config.php';

$user = isset($_POST['user']) ? safeFilter($_POST['user']) : '';
$pass = isset($_POST['pass']) ? safeFilter($_POST['pass']) : '';

// 参数校验
if (empty($user) || empty($pass)) {
    jsonReturn(-1, '缺少必要参数');
}

// 验证开发者身份
$dev = verifyDeveloper($user, $pass);
if (!$dev) {
    jsonReturn(-1, '用户名或密码错误');
}

// 返回支付配置（不包含密钥）
jsonReturn(0, '获取成功', array(
    'pay_id'  => PAY_ID,
    'pay_url' => PAY_URL,
));
