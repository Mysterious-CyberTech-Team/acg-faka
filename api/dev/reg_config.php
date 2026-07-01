<?php
require '../../config.php';

header('Content-Type: application/json; charset=utf-8');

$yzmOpen = getConfig('yzm_open');
$regOpen = getConfig('reg_open');

jsonReturn(200, '获取成功', [
    'yzm_open' => ($yzmOpen === '0') ? 0 : 1,
    'reg_open' => ($regOpen === '0') ? 0 : 1
]);
