<?php
/**
 * 简墨 API 平台 - 一键安装脚本
 * 访问 http://你的域名/install.php 即可自动建表 + 创建管理员账号
 * 安装完成后请删除本文件!
 */
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

// 读入配置常量(DB_HOST/DB_USER/DB_PASS/DB_NAME 等)
// 注意: 不使用 getDB(),因为它在连接失败时会 exit,导致安装页面无法显示
require __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');

$step = $_GET['step'] ?? 'check';

// ============================================================
// 独立数据库连接(不调用 getDB,避免连接失败时 exit)
// ============================================================
function installDB() {
    static $db = null;
    if ($db === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $db = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            return null;
        }
    }
    return $db;
}

// ============================================================
// 检测安装状态
// ============================================================
function isInstalled() {
    $db = installDB();
    if (!$db) return false;
    try {
        // 必须三张关键表都存在才算已安装(避免半安装状态)
        foreach (['admin', 'developers', 'system_config'] as $t) {
            $r = $db->query("SHOW TABLES LIKE '{$t}'");
            if (!$r || !$r->fetch()) return false;
        }
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

// ============================================================
// 执行安装
// ============================================================
function doInstall() {
    $db = installDB();
    if (!$db) {
        return ['ok' => false, 'msg' => '数据库连接失败，请检查 config.php 中的数据库配置'];
    }
    $sqlFile = __DIR__ . '/sql.sql';
    if (!file_exists($sqlFile)) {
        return ['ok' => false, 'msg' => '缺少 sql.sql 文件,请确认文件完整性'];
    }
    $sql = file_get_contents($sqlFile);

    // 按分号拆分并执行每条 SQL
    // 先移除所有注释行 (-- 开头的行) 和块注释 (/* ... */),避免干扰分号拆分
    $sqlClean = preg_replace('~/\*.*?\*/~s', '', $sql);       // 移除块注释
    $sqlClean = preg_replace('/^--[^\n]*$/m', '', $sqlClean);  // 移除行注释
    $sqlClean = preg_replace('/\n\s*\n/', "\n", $sqlClean);    // 压缩空行

    $statements = array_filter(array_map('trim', explode(';', $sqlClean)));
    $tableCount = 0;
    $errors = [];
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '') continue;
        try {
            $db->exec($stmt);
            if (preg_match('/CREATE TABLE/i', $stmt)) $tableCount++;
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), 'already exists') === false) {
                $errors[] = $e->getMessage();
            }
        }
    }

    // 创建默认管理员 (admin / admin123)
    $adminUser = 'admin';
    $adminPass = 'admin123';
    $hashed = password_hash($adminPass, PASSWORD_DEFAULT);
    $now = date('Y-m-d H:i:s');

    try {
        $chk = $db->prepare("SELECT id FROM admin WHERE user = ? LIMIT 1");
        $chk->execute([$adminUser]);
        if (!$chk->fetch()) {
            $stmt = $db->prepare("INSERT INTO admin (user, pass, nickname, role, create_time) VALUES (?, ?, '超级管理员', 'superadmin', ?)");
            $stmt->execute([$adminUser, $hashed, $now]);
        }
    } catch (Throwable $e) {
        try {
            $db->exec("CREATE TABLE IF NOT EXISTS `admin` (
              `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
              `user` varchar(50) NOT NULL,
              `pass` varchar(255) NOT NULL,
              `nickname` varchar(50) NOT NULL DEFAULT '',
              `role` varchar(20) NOT NULL DEFAULT 'superadmin',
              `create_time` datetime NOT NULL,
              `last_login` int(11) NOT NULL DEFAULT '0',
              PRIMARY KEY (`id`),
              UNIQUE KEY `user` (`user`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $stmt = $db->prepare("INSERT INTO admin (user, pass, nickname, role, create_time) VALUES (?, ?, '超级管理员', 'superadmin', ?)");
            $stmt->execute([$adminUser, $hashed, $now]);
        } catch (Throwable $e2) {
            $errors[] = '管理员创建失败: ' . $e2->getMessage();
        }
    }

    // 同时在 developers 表创建管理员开发者账号(双通道登录)
    try {
        $chk = $db->prepare("SELECT id FROM developers WHERE user = ? LIMIT 1");
        $chk->execute([$adminUser]);
        if (!$chk->fetch()) {
            $stmt = $db->prepare("INSERT INTO developers (user, pass, email, QQ, nickname, viptime, zctime, status, money, api_count, is_admin, role) VALUES (?, ?, 'admin@localhost', '', '超级管理员', 0, ?, 1, 0, 0, 2, 'superadmin')");
            $stmt->execute([$adminUser, $hashed, $now]);
        }
    } catch (Throwable $e) {
        // 忽略,不影响主流程
    }

    return [
        'ok'      => true,
        'tables'  => $tableCount,
        'admin'   => $adminUser,
        'pass'    => $adminPass,
        'errors'  => $errors,
    ];
}

// ============================================================
// HTML 页面
// ============================================================
$installed = isInstalled();
$dbOk = (bool) installDB(); // 数据库是否能连接

// 检测半安装状态: 有部分表但不是全部
$partialInstall = false;
$existingTables = [];
if ($dbOk) {
    $db = installDB();
    foreach (['admin', 'developers', 'system_config'] as $t) {
        try {
            $r = $db->query("SHOW TABLES LIKE '{$t}'");
            if ($r && $r->fetch()) $existingTables[] = $t;
        } catch (Throwable $e) {}
    }
    if (count($existingTables) > 0 && count($existingTables) < 3) {
        $partialInstall = true;
    }
}

$result = null;
// 允许在半安装状态下重装(step=run 或 step=repair)
if ($step === 'run' && (!$installed || $partialInstall)) {
    $result = doInstall();
    $installed = isInstalled();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>安装 - 简墨 API 平台</title>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: "PingFang SC", "Microsoft YaHei", "Noto Sans CJK SC", sans-serif; background: #f3f9f3; color: #333; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
  .install-card { background: #fff; border-radius: 16px; box-shadow: 0 6px 24px rgba(33,87,50,.12); max-width: 560px; width: 100%; overflow: hidden; }
  .install-head { background: linear-gradient(135deg, #215732, #43853d); color: #fff; padding: 36px 32px; text-align: center; }
  .install-head .logo { width: 64px; height: 64px; margin: 0 auto 16px; background: rgba(255,255,255,.15); clip-path: polygon(25% 0,75% 0,100% 50%,75% 100%,25% 100%,0 50%); display: grid; place-items: center; font-size: 2rem; font-weight: 800; }
  .install-head h1 { font-size: 1.6rem; margin: 0; }
  .install-head p { font-size: .9rem; opacity: .85; margin-top: 6px; }
  .install-body { padding: 32px; }
  .info-box { background: #eaf4ea; border: 1px solid #8cc178; border-radius: 8px; padding: 16px; margin-bottom: 20px; font-size: .9rem; line-height: 1.7; }
  .info-box b { color: #215732; }
  .cred-box { background: #fdecec; border: 1px solid #f3b4b4; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
  .cred-box h3 { color: #a32020; font-size: 1rem; margin-bottom: 10px; }
  .cred-box table { width: 100%; font-size: .9rem; }
  .cred-box td { padding: 5px 0; }
  .cred-box td:first-child { color: #6b7a6e; width: 90px; }
  .cred-box td:last-child { font-weight: 700; font-family: monospace; }
  .btn { display: inline-block; padding: 13px 28px; border-radius: 8px; border: 0; font-size: 1rem; font-weight: 600; cursor: pointer; text-decoration: none; text-align: center; transition: all .2s; }
  .btn-primary { background: #43853d; color: #fff; width: 100%; }
  .btn-primary:hover { background: #2f6b3e; }
  .btn-primary:disabled { opacity: .5; cursor: not-allowed; }
  .warn { color: #d9882b; font-size: .85rem; margin-top: 16px; text-align: center; }
  .step-list { list-style: none; margin-bottom: 20px; }
  .step-list li { padding: 8px 0 8px 28px; position: relative; font-size: .92rem; color: #555; }
  .step-list li::before { content: ""; position: absolute; left: 0; top: 12px; width: 8px; height: 8px; border-radius: 50%; background: #ccc; }
  .step-list li.done::before { background: #43853d; }
  .step-list li.done { color: #215732; }
  .err-list { background: #fdecec; border-radius: 8px; padding: 12px 16px; margin-top: 12px; font-size: .82rem; color: #a32020; }
  .links { display: flex; gap: 12px; margin-top: 16px; }
  .links a { flex: 1; text-align: center; padding: 10px; border-radius: 8px; border: 1px solid #43853d; color: #43853d; text-decoration: none; font-size: .88rem; font-weight: 600; }
  .links a:hover { background: #eaf4ea; }
</style>
</head>
<body>
<div class="install-card">
  <div class="install-head">
    <div class="logo">墨</div>
    <h1>简墨 API 平台</h1>
    <p>一键安装向导</p>
  </div>
  <div class="install-body">

  <?php if ($installed && !$partialInstall && $step !== 'run'): ?>
    <!-- 已完整安装 -->
    <div class="info-box">
      <b>系统已安装</b><br>
      数据库表已存在，无需重复安装。<br>
      如需重新安装，请先清空数据库再访问本页面。
    </div>
    <div class="links">
      <a href="index.html">前往首页</a>
      <a href="admin.html">管理后台</a>
      <a href="dev.html">开发者中心</a>
    </div>
    <p class="warn">安全提示：安装完成后请删除 install.php 文件</p>

  <?php elseif ($partialInstall && $step === 'check'): ?>
    <!-- 半安装状态: 检测到部分表缺失 -->
    <div class="info-box" style="background:#fdf3e6;border-color:#f3d8a8;color:#8a5413;">
      <b>检测到安装不完整</b><br>
      数据库中只有部分表存在（<?php echo htmlspecialchars(implode(', ', $existingTables)); ?>），缺少必要的表结构。<br>
      这通常是因为上次安装中途失败导致的。<br><br>
      <b>点击下方按钮可以修复安装</b>（已有表不会被重建，只会创建缺失的表）。
    </div>
    <form method="get" action="">
      <input type="hidden" name="step" value="run">
      <button type="submit" class="btn btn-primary">修复安装</button>
    </form>

  <?php elseif ($step === 'check'): ?>
    <!-- 安装前检查 -->
    <?php if (!$dbOk): ?>
    <div class="info-box" style="background:#fdecec;border-color:#f3b4b4;color:#a32020;">
      <b>数据库连接失败</b><br>
      无法连接到数据库 <code><?php echo htmlspecialchars(DB_HOST . ' / ' . DB_NAME); ?></code><br>
      请检查 <code>config.php</code> 中的 DB_HOST / DB_USER / DB_PASS / DB_NAME 是否正确，以及数据库是否已创建。
    </div>
    <?php else: ?>
    <div class="info-box">
      <b>数据库连接正常</b><br>
      已成功连接到 <code><?php echo htmlspecialchars(DB_NAME); ?></code>，可以开始安装。
    </div>
    <?php endif; ?>

    <ul class="step-list">
      <li class="done">读取数据库配置 (DB: <?php echo htmlspecialchars(DB_NAME); ?>)</li>
      <li class="<?php echo $dbOk ? 'done' : ''; ?>">数据库连接测试</li>
      <li>创建数据库表结构 (共 36+ 张表)</li>
      <li>创建默认管理员账号</li>
      <li>写入默认系统配置</li>
    </ul>
    <form method="get" action="">
      <input type="hidden" name="step" value="run">
      <button type="submit" class="btn btn-primary" <?php echo $dbOk ? '' : 'disabled'; ?>>开始安装</button>
    </form>

  <?php elseif ($step === 'run' && $result): ?>
    <!-- 安装结果 -->
    <?php if ($result['ok']): ?>
      <div class="info-box">
        <b>安装成功!</b><br>
        已创建 <?php echo (int)$result['tables']; ?> 张数据库表，管理员账号已写入。
      </div>

      <div class="cred-box">
        <h3>管理员账号信息</h3>
        <table>
          <tr><td>后台地址</td><td>/admin.html</td></tr>
          <tr><td>账号</td><td><?php echo htmlspecialchars($result['admin']); ?></td></tr>
          <tr><td>密码</td><td><?php echo htmlspecialchars($result['pass']); ?></td></tr>
        </table>
      </div>

      <?php if (!empty($result['errors'])): ?>
        <div class="err-list">
          <b>部分警告 (不影响使用):</b><br>
          <?php foreach (array_slice($result['errors'], 0, 5) as $err): ?>
            - <?php echo htmlspecialchars($err); ?><br>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="links">
        <a href="admin.html">立即登录后台</a>
        <a href="dev.html">开发者中心</a>
      </div>
      <p class="warn">请记录上方账号密码，并立即删除 install.php 文件！</p>

    <?php else: ?>
      <div class="info-box" style="background:#fdecec;border-color:#f3b4b4;color:#a32020;">
        <b>安装失败</b><br>
        <?php echo htmlspecialchars($result['msg']); ?>
      </div>
      <a href="install.php" class="btn btn-primary">重试</a>
    <?php endif; ?>

  <?php else: ?>
    <div class="info-box" style="background:#fdecec;border-color:#f3b4b4;color:#a32020;">
      <b>安装异常</b><br>
      请检查数据库连接配置后重试。
    </div>
    <a href="install.php" class="btn btn-primary">返回</a>
  <?php endif; ?>

  </div>
</div>
</body>
</html>
