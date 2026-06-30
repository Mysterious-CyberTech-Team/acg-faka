<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_REQUEST['appid'] ?? '');
$type = safeFilter($_REQUEST['type'] ?? '');

if (empty($appid) || empty($type)) {
    jsonReturn(400, '参数不完整');
}

// 验证type参数
$allowedTypes = ['monthstart', 'daystart', 'monthlyreg', 'dayreg', 'sign'];
if (!in_array($type, $allowedTypes)) {
    jsonReturn(400, '类型参数不正确，可选: monthstart, daystart, monthlyreg, dayreg, sign');
}

$db = getDB();

// 根据类型确定日期格式和查询范围
if ($type === 'monthstart' || $type === 'monthlyreg') {
    // 月度数据，查询最近12个月
    $stmt = $db->prepare("SELECT `date`, `count` as data FROM `api_statistics` WHERE `appid` = ? AND `type` = ? ORDER BY `date` DESC LIMIT 12");
} else {
    // 日度数据，查询最近30天
    $stmt = $db->prepare("SELECT `date`, `count` as data FROM `api_statistics` WHERE `appid` = ? AND `type` = ? ORDER BY `date` DESC LIMIT 30");
}
$stmt->bind_param('ss', $appid, $type);
$stmt->execute();
$result = $stmt->get_result();

$list = [];
while ($row = $result->fetch_assoc()) {
    $list[] = [
        'time' => $row['date'],
        'data' => intval($row['data']),
    ];
}
$stmt->close();

jsonReturn(200, '获取成功', ['list' => $list]);
