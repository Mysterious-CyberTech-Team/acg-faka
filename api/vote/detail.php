<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
require '../../config.php';

$appid = safeFilter($_POST['appid'] ?? $_GET['appid'] ?? '');
$id = intval($_POST['id'] ?? $_GET['id'] ?? 0);

if (empty($appid) || empty($id)) {
    jsonReturn(400, '请填写完整信息');
}

$db = getDB();

// 获取投票详情
$stmt = $db->prepare("SELECT * FROM api_vote WHERE appid = ? AND id = ? LIMIT 1");
$stmt->bind_param('si', $appid, $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    jsonReturn(400, '投票不存在');
}
$vote = $result->fetch_assoc();
$stmt->close();

// 构建选项数据
$options = [];
for ($i = 1; $i <= 5; $i++) {
    if (!empty($vote['option' . $i])) {
        $options[] = [
            'name' => $vote['option' . $i],
            'votes' => intval($vote['vote' . $i])
        ];
    }
}

$totalVotes = intval($vote['vote1']) + intval($vote['vote2']) + intval($vote['vote3']) + intval($vote['vote4']) + intval($vote['vote5']);

jsonReturn(200, '获取成功', [
    'id' => $vote['id'],
    'title' => $vote['title'],
    'options' => $options,
    'total_votes' => $totalVotes,
    'create_time' => $vote['create_time']
]);
