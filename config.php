<?php
/**
 * 简墨 @ 1460577994
 * 能跑就行，别嫌丑
 * 用着不爽就来骂，别偷偷改完装没看见
 * 群: 422637757
 */
date_default_timezone_set('PRC');
header('Content-Type: application/json; charset=utf-8');

// ============================================================
// 数据库配置
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'root');

// ============================================================
// 邮箱配置
// ============================================================
define('QQ_EMAIL', 'root@qq.com');
define('EMAIL_SQ', '授权码');
define('EMAIL_NAME', '简墨后台管理系统');

// ============================================================
// 站点配置
// ============================================================
define('SITE_NAME', '简墨后台管理系统');
define('SITE_URL', 'https://简墨.cn');
define('SITE_VERSION', '2.0.0');

// ============================================================
// 支付配置
// ============================================================
define('PAY_ID', 'your_pay_id');
define('PAY_KEY', 'your_pay_key');
define('PAY_URL', 'https://pay.example.com/submit.php');

// ============================================================
// 安全设置
// ============================================================
define('REG_OPEN', true);              // 是否开放注册
define('MAX_API_PER_USER', 3);       // 每个开发者最大API数量
define('ADMIN_SESSION_EXPIRE', 7200);  // 管理员会话过期时间(秒)

// ============================================================
// 文件上传配置
// ============================================================
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('UPLOAD_PATH', __DIR__ . '/uploads/');

// ============================================================
// getDB() - 单例数据库连接(PDO, utf8mb4)
// 说明: 各业务端点统一使用 PDO 风格 (prepare -> execute([...]) ->
//       fetch()/fetchAll(PDO::FETCH_ASSOC))，故此处返回 PDO 实例。
// ============================================================
function getDB()
{
    static $db = null;
    if ($db === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            jsonReturn(500, '数据库连接失败');
            exit;
        }
    }
    return $db;
}

// ============================================================
// jsonReturn() - 统一JSON返回
// ============================================================
function jsonReturn($code, $msg, $data = null)
{
    $result = array(
        'code' => (int)$code,
        'msg'  => $msg,
    );
    if ($data !== null) {
        $result['data'] = $data;
    }
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

// ============================================================
// getRealIp() - 获取真实IP
// ============================================================
function getRealIp()
{
    $ip = '';
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip  = trim($ips[0]);
    } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

// ============================================================
// randomStr() - 随机字符串
// ============================================================
function randomStr($length = 16)
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $str   = '';
    $len   = strlen($chars) - 1;
    for ($i = 0; $i < $length; $i++) {
        $str .= $chars[mt_rand(0, $len)];
    }
    return $str;
}

// ============================================================
// generateAppId() - 生成AppID
// ============================================================
function generateAppId()
{
    return 'app_' . strtolower(randomStr(12));
}

// ============================================================
// generateSecretKey() - 生成密钥
// ============================================================
function generateSecretKey()
{
    return 'sk_' . randomStr(32);
}

// ============================================================
// checkPassword() - 密码格式检测(6-30位字母数字点下划线)
// ============================================================
function checkPassword($pw)
{
    return (bool)preg_match('/^[a-zA-Z0-9._]{6,30}$/', $pw);
}

// ============================================================
// checkEmail() - 邮箱格式检测
// ============================================================
function checkEmail($email)
{
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

// ============================================================
// checkUsername() - 账号格式检测(3-20位字母数字下划线)
// ============================================================
function checkUsername($user)
{
    return (bool)preg_match('/^[a-zA-Z0-9_]{3,20}$/', $user);
}

// ============================================================
// getConfig() - 获取系统配置
// ============================================================
function getConfig($key)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT `value` FROM system_config WHERE `key` = ? LIMIT 1");
    $stmt->execute([$key]);
    if ($row = $stmt->fetch()) {
        return $row['value'];
    }
    return null;
}

// ============================================================
// verifyDeveloper() - 验证开发者(密码为 bcrypt 哈希,用 password_verify)
// ============================================================
function verifyDeveloper($user, $pass)
{
    if (empty($user) || empty($pass)) {
        return false;
    }
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM developers WHERE `user` = ? LIMIT 1");
    $stmt->execute([$user]);
    $row = $stmt->fetch();
    if (!$row) {
        return false;
    }
    // 兼容历史明文密码: 哈希校验失败时再尝试明文比对
    if (password_verify($pass, $row['pass']) || $pass === $row['pass']) {
        return $row;
    }
    return false;
}

// ============================================================
// verifyApiOwner() - 验证API归属
// ============================================================
function verifyApiOwner($appid, $user)
{
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM api_list WHERE appid = ? AND `user` = ? LIMIT 1");
    $stmt->execute([$appid, $user]);
    return $stmt->fetch() ?: null;
}

// ============================================================
// verifyApiUser() - 验证API用户(密码哈希,兼容历史明文)
// ============================================================
function verifyApiUser($appid, $user, $pass)
{
    $db = getDB();
    $appidFiltered = safeFilter($appid);
    $table = $appidFiltered . 'user';
    $stmt = $db->prepare("SELECT * FROM `{$table}` WHERE `user` = ? LIMIT 1");
    $stmt->execute([$user]);
    $row = $stmt->fetch();
    if (!$row) {
        return false;
    }
    if (password_verify($pass, $row['pass']) || $pass === $row['pass']) {
        // 映射旧列名到新列名，保持调用方兼容
        $row['coin'] = intval($row['jb'] ?? 0);
        $row['status'] = ((int)($row['fjtime'] ?? 0) > time()) ? 0 : 1;
        return $row;
    }
    return false;
}

// ============================================================
// verifyPassHash() - 验证密码(兼容bcrypt与历史明文)
// 返回 true 表示密码匹配
// ============================================================
function verifyPassHash($input, $stored)
{
    if (password_verify($input, $stored)) {
        return true;
    }
    // 兼容历史明文密码
    if ($input === $stored) {
        return true;
    }
    return false;
}

// ============================================================
// upgradePassIfPlain() - 如果匹配的是明文密码,自动升级为bcrypt
// 在 verifyPassHash() 返回 true 后调用此函数
// $db: PDO实例, $table: 表名, $userCol: 用户列值, $passCol: 密码列名, $input: 用户输入密码
// ============================================================
function upgradePassIfPlain($db, $table, $user, $input, $stored)
{
    // 只有明文密码才需要升级(bcrypt哈希开头是 $2y$ 或 $2a$)
    if (!empty($stored) && $stored[0] === '$') {
        return; // 已经是bcrypt,无需升级
    }
    $hash = password_hash($input, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE `$table` SET `pass` = ? WHERE `user` = ?");
    $stmt->execute([$hash, $user]);
}

// ============================================================
// ensureUserTables() - 确保API的用户表存在(自动建表)
// ============================================================
function ensureUserTables($appid)
{
    $db = getDB();
    $appidFiltered = safeFilter($appid);
    $userTable = $appidFiltered . 'user';
    $yzmTable  = $appidFiltered . 'YZM';

    // 创建用户表
    $db->exec("CREATE TABLE IF NOT EXISTS `{$userTable}` (
        `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
        `user` varchar(50) NOT NULL COMMENT '账号',
        `pass` varchar(255) NOT NULL COMMENT '密码(bcrypt)',
        `email` varchar(100) NOT NULL COMMENT '邮箱',
        `QQ` varchar(20) NOT NULL DEFAULT '' COMMENT 'QQ号',
        `name` varchar(50) NOT NULL DEFAULT '' COMMENT '昵称',
        `portrait` varchar(255) NOT NULL DEFAULT '' COMMENT '头像',
        `jb` int(11) NOT NULL DEFAULT '0' COMMENT '金币',
        `qm` varchar(255) NOT NULL DEFAULT '' COMMENT '签名',
        `viptime` int(11) NOT NULL DEFAULT '0' COMMENT 'VIP到期时间戳',
        `exp` int(11) NOT NULL DEFAULT '0' COMMENT '经验值',
        `sign_date` varchar(10) NOT NULL DEFAULT '' COMMENT '签到日期',
        `fjtime` int(11) NOT NULL DEFAULT '0' COMMENT '封禁到期时间戳',
        `zctime` datetime NOT NULL COMMENT '注册时间',
        `title` varchar(255) NOT NULL DEFAULT '' COMMENT '称号',
        PRIMARY KEY (`id`),
        UNIQUE KEY `user` (`user`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='应用用户表';");

    // 创建验证码表
    $db->exec("CREATE TABLE IF NOT EXISTS `{$yzmTable}` (
        `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
        `email` varchar(100) NOT NULL COMMENT '邮箱',
        `yzm` varchar(10) NOT NULL COMMENT '验证码',
        `zt` varchar(5) NOT NULL DEFAULT 'false' COMMENT '是否已使用',
        `time` int(11) NOT NULL COMMENT '时间戳',
        PRIMARY KEY (`id`),
        KEY `email` (`email`),
        KEY `email_yzm` (`email`, `yzm`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='应用验证码表';");
}

// ============================================================
// addLog() - 记录日志(表名 admin_log)
// 兼容两种调用方式:
//   addLog($action, $content)             开发者端 (2参)
//   addLog($admin, $action, $content)     管理后台 (3参)
// ============================================================
function addLog($arg1, $arg2, $arg3 = null)
{
    try {
        $db   = getDB();
        $ip   = getRealIp();
        $time = date('Y-m-d H:i:s');
        if ($arg3 === null) {
            $admin   = '';
            $action  = $arg1;
            $content = $arg2;
        } else {
            $admin   = $arg1;
            $action  = $arg2;
            $content = $arg3;
        }
        $stmt = $db->prepare("INSERT INTO admin_log (`admin`, `action`, `content`, `ip`, `time`) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$admin, $action, $content, $ip, $time]);
    } catch (Throwable $e) {
        // 日志失败不应影响主流程
    }
}

// ============================================================
// sendMail() - 发送邮件
// ============================================================
function sendMail($to, $title, $content)
{
    // 项目内 PHPMailer(5.1)类文件位于 phpmailer/ 目录(小写),无 autoload
    require_once __DIR__ . '/phpmailer/class.phpmailer.php';
    require_once __DIR__ . '/phpmailer/class.smtp.php';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->CharSet    = 'UTF-8';
        $mail->Host       = 'smtp.qq.com';
        $mail->Port       = 465;
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = 'ssl';
        $mail->Username   = QQ_EMAIL;
        $mail->Password   = EMAIL_SQ;
        $mail->From       = QQ_EMAIL;
        $mail->FromName   = EMAIL_NAME;
        $mail->addAddress($to);
        $mail->Subject    = $title;
        $mail->Body       = $content;
        $mail->isHTML(true);
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// ============================================================
// formatSize() - 文件大小格式化
// ============================================================
function formatSize($size)
{
    if ($size >= 1073741824) {
        return round($size / 1073741824, 2) . ' GB';
    } elseif ($size >= 1048576) {
        return round($size / 1048576, 2) . ' MB';
    } elseif ($size >= 1024) {
        return round($size / 1024, 2) . ' KB';
    }
    return $size . ' B';
}

// ============================================================
// calcLevel() - 等级计算(10级)
// ============================================================
function calcLevel($exp)
{
    $levels = array(
        0,     // Lv0
        100,   // Lv1
        500,   // Lv2
        1500,  // Lv3
        3500,  // Lv4
        6000,  // Lv5
        10000, // Lv6
        15000, // Lv7
        22000, // Lv8
        30000, // Lv9
        50000, // Lv10
    );
    for ($i = count($levels) - 1; $i >= 0; $i--) {
        if ($exp >= $levels[$i]) {
            return $i;
        }
    }
    return 0;
}

// ============================================================
// safeFilter() - 安全过滤函数
// ============================================================
function safeFilter($str)
{
    if (is_array($str)) {
        foreach ($str as $key => $val) {
            $str[$key] = safeFilter($val);
        }
        return $str;
    }
    $str = trim($str);
    $str = stripslashes($str);
    $danger = array('/', '\\', 'eval', '&', '#', '<', '>', "'", '"', '(', ')', ';', '{', '}', '/*', '*/', '--', 'union', 'select', 'insert', 'update', 'delete', 'drop', 'exec', 'script', 'javascript', 'expression');
    $str = str_ireplace($danger, '', $str);
    return $str;
}

// ============================================================
// checkAdmin() - 验证管理员身份(公共函数供接口调用)
// ============================================================
function checkAdmin($user, $pass)
{
    if (empty($user) || empty($pass)) {
        return false;
    }
    $db = getDB();
    // 超级管理员admin: 优先查 admin 表, 表不存在则回退到 developers 表
    if ($user === 'admin') {
        try {
            $stmt = $db->prepare("SELECT * FROM admin WHERE `user` = ? LIMIT 1");
            $stmt->execute([$user]);
            if ($row = $stmt->fetch()) {
                if (password_verify($pass, $row['pass']) || $pass === $row['pass']) {
                    return $row;
                }
            }
        } catch (Throwable $e) {
            // admin 表未创建, 回退到 developers 表
        }
    }
    // 验证 is_admin>=1 的开发者(密码为 bcrypt 哈希, 兼容历史明文)
    $stmt = $db->prepare("SELECT * FROM developers WHERE `user` = ? AND is_admin >= 1 LIMIT 1");
    $stmt->execute([$user]);
    if ($row = $stmt->fetch()) {
        if (password_verify($pass, $row['pass']) || $pass === $row['pass']) {
            return $row;
        }
    }
    return false;
}
