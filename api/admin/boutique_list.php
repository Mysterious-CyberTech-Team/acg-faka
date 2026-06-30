<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取精品推荐列表
 * 参数: user(可选)
 */
require '../../config.php';

$db = getDB();
$result = $db->query("SELECT * FROM boutique ORDER BY id DESC");
$list = array();
while ($row = $result->fetch()) {
    $list[] = $row;
}

jsonReturn(200, '获取成功', $list);
