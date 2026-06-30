<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
/**
 * 获取全局更新信息
 * 参数: 无
 * 说明: 更新信息存储于 system_config(edition / update_link / update_content)
 */
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$db = getDB();
$stmt = $db->prepare("SELECT `key`, `value` FROM system_config WHERE `key` IN ('edition', 'update_link', 'update_content')");
$stmt->execute();
$map = array();
foreach ($stmt->fetchAll() as $r) {
    $map[$r['key']] = $r['value'];
}

jsonReturn(200, '获取成功', array(
    'edition' => $map['edition'] ?? '',
    'link'    => $map['update_link'] ?? '',
    'content' => $map['update_content'] ?? '',
));
