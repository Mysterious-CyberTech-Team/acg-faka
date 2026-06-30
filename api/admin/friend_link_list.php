<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取友情链接列表
 * 参数: 无
 */
require '../../config.php';

$db = getDB();
$result = $db->query("SELECT * FROM friend_link ORDER BY id ASC");
$list = array();
while ($row = $result->fetch()) {
    $list[] = $row;
}

jsonReturn(200, '获取成功', $list);
