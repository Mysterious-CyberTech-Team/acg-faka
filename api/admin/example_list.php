<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取对接实例列表
 * 参数: 无
 */
require '../../config.php';

$db = getDB();
$result = $db->query("SELECT * FROM example ORDER BY id DESC");
$list = array();
while ($row = $result->fetch()) {
    $list[] = $row;
}

jsonReturn(200, '获取成功', $list);
