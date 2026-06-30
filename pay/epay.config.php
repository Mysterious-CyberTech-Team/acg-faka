<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
include '../config.php';
$alipay_config['partner'] = $config['pay_id'];//商户ID

$alipay_config['key'] = $config['pay_key'];//商户KEY

$alipay_config['sign_type'] = strtoupper('MD5');//签名方式 不需修改

$alipay_config['input_charset'] = strtolower('utf-8');//字符编码格式 目前支持 gbk 或 utf-8

$alipay_config['transport'] = 'http';//访问模式,根据自己的服务器是否支持ssl访问，若支持请选择https；若不支持请选择http

$alipay_config['apiurl'] = $config['pay_web'];//支付API地址

?>