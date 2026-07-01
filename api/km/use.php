<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$user = safeFilter($_POST['user'] ?? $_GET['user'] ?? '');
$pass = trim($_POST['pass'] ?? $_GET['pass'] ?? '');
$dense = safeFilter($_POST['dense'] ?? $_GET['dense'] ?? '');

if (empty($appid) || empty($user) || empty($pass) || empty($dense)) {
    jsonReturn(400, '请填写完整信息');
}

// 验证用户
$apiUser = verifyApiUser($appid, $user, $pass);
if (!$apiUser) {
    jsonReturn(400, '用户账号或密码错误');
}

// 检查用户是否被封禁
if ($apiUser['status'] != 1) {
    jsonReturn(400, '账号已被封禁');
}

$db = getDB();
$usersj = safeFilter($appid) . 'user';

// 查询卡密
$stmt = $db->prepare("SELECT * FROM api_km WHERE appid = ? AND km = ? LIMIT 1");
$stmt->execute([$appid, $dense]);
if ($stmt->rowCount() === 0) {
    jsonReturn(400, '卡密不存在');
}
$kmInfo = $stmt->fetch(\PDO::FETCH_ASSOC);

// 检查卡密是否已使用
if ($kmInfo['status'] == 1) {
    jsonReturn(400, '该卡密已被使用');
}

$db->beginTransaction();

try {
    $time = date('Y-m-d H:i:s');

    switch ($kmInfo['type']) {
        case 'vip':
            // VIP类型：增加VIP时间
            $vipDays = intval($kmInfo['value']);
            $currentVip = intval($apiUser['viptime']);
            $baseTime = ($currentVip > time()) ? $currentVip : time();
            $newVipTime = $baseTime + $vipDays * 86400;
            $stmt = $db->prepare("UPDATE `{$usersj}` SET `viptime` = ? WHERE `user` = ?");
            $stmt->execute([$newVipTime, $user]);
            $resultMsg = "VIP {$vipDays}天，到期时间：" . date('Y-m-d H:i:s', $newVipTime);
            break;

        case 'coin':
            // 金币类型：增加金币
            $coin = intval($kmInfo['value']);
            $newCoin = $apiUser['coin'] + $coin;
            $stmt = $db->prepare("UPDATE `{$usersj}` SET `jb` = ? WHERE `user` = ?");
            $stmt->execute([$newCoin, $user]);
            $resultMsg = "获得 {$coin} 金币，当前余额：{$newCoin}";
            break;

        default:
            $db->rollback();
            jsonReturn(400, '未知卡密类型');
    }

    // 标记卡密已使用
    $stmt = $db->prepare("UPDATE api_km SET status = 1, use_time = ?, use_user = ? WHERE id = ?");
    $stmt->execute([$time, $user, $kmInfo['id']]);

    $db->commit();
    jsonReturn(200, '卡密使用成功', ['type' => $kmInfo['type'], 'value' => $kmInfo['value'], 'msg' => $resultMsg]);

} catch (Exception $e) {
    $db->rollback();
    jsonReturn(500, '卡密使用失败：' . $e->getMessage());
}
