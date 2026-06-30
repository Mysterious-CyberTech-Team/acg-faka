<?php
/**
 * 安装状态检测接口
 * 返回 {"code":200,"installed":true/false}
 */
error_reporting(0);

require __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

// 独立连接,不使用 getDB() (避免连接失败时 exit 导致无响应)
function checkInstalled() {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $db = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $tables = ['admin', 'developers', 'system_config'];
        foreach ($tables as $t) {
            try {
                $db->query("SELECT 1 FROM `{$t}` LIMIT 1");
            } catch (Throwable $e) {
                return false;
            }
        }
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

echo json_encode([
    'code' => 200,
    'installed' => checkInstalled()
], JSON_UNESCAPED_UNICODE);
