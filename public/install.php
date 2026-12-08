<?php
declare(strict_types=1);

$basePath = dirname(__DIR__);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('seakumb_setup');
    session_start();
}

function splitSqlStatements(string $sql): array
{
    $statements = [];
    $buffer = '';
    $quote = null;
    $escaped = false;
    for ($i = 0, $length = strlen($sql); $i < $length; $i++) {
        $char = $sql[$i];
        if ($escaped) { $buffer .= $char; $escaped = false; continue; }
        if ($quote !== null && $char === '\\') { $buffer .= $char; $escaped = true; continue; }
        if ($quote !== null) { $buffer .= $char; if ($char === $quote) $quote = null; continue; }
        if (in_array($char, ["'", '"', '`'], true)) { $quote = $char; $buffer .= $char; continue; }
        if ($char === ';') { if (trim($buffer) !== '') $statements[] = trim($buffer); $buffer = ''; continue; }
        $buffer .= $char;
    }
    if (trim($buffer) !== '') $statements[] = trim($buffer);
    return $statements;
}

function setupEscape(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function setupValue(array $form, string $key, string $default = ''): string { return setupEscape($form[$key] ?? $default); }
function setupToken(): string
{
    if (empty($_SESSION['_setup_token'])) $_SESSION['_setup_token'] = bin2hex(random_bytes(32));
    return (string) $_SESSION['_setup_token'];
}
function validAppUrl(string $url): bool
{
    $parts = parse_url($url);
    return $parts !== false && in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true)
        && !empty($parts['host']) && empty($parts['user']) && empty($parts['pass'])
        && !str_contains($url, "\n") && !str_contains($url, "\r");
}
function safeDbMessage(Throwable $e): string
{
    $message = strtolower($e->getMessage());
    if (str_contains($message, 'access denied')) return 'The database server rejected the supplied username or password.';
    if (str_contains($message, 'unknown database')) return 'The database name was not found and could not be created by this account.';
    if (str_contains($message, 'could not find driver')) return 'PHP PDO MySQL is not enabled on this server.';
    if (str_contains($message, 'timed out') || str_contains($message, 'refused') || str_contains($message, 'getaddrinfo')) return 'The database host or port could not be reached.';
    return 'The database connection could not be completed. Check the host, port, database name, credentials, and hosting permissions.';
}
function connectionPdo(string $host, string $port, string $user, string $pass): PDO
{
    if ($host === '' || strlen($host) > 255 || preg_match('/[\s;\\]/', $host)) throw new RuntimeException('Enter a valid database hostname or IP address.');
    if (!ctype_digit($port) || (int) $port < 1 || (int) $port > 65535) throw new RuntimeException('Enter a valid database port.');
    if ($user === '' || strlen($user) > 150) throw new RuntimeException('Enter a valid database username.');
    return new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

$installed = is_file($basePath . '/.env');
$requestedMode = strtolower((string) ($_GET['mode'] ?? $_POST['mode'] ?? 'local'));
$mode = in_array($requestedMode, ['local', 'online', 'hybrid'], true) ? $requestedMode : 'local';
$suggestedUrl = trim((string) ($_GET['subdomain'] ?? ''));
$requirements = [
    'PHP 8.2+' => version_compare(PHP_VERSION, '8.2.0', '>='),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'GD' => extension_loaded('gd'),
    'Mbstring' => extension_loaded('mbstring'),
    'ZIP' => extension_loaded('zip'),
    'DOM' => extension_loaded('dom'),
    'Fileinfo' => extension_loaded('fileinfo'),
    'Composer dependencies' => is_file($basePath . '/vendor/autoload.php'),
];
$missingRequirements = array_keys(array_filter($requirements, static fn(bool $ok): bool => !$ok));
$form = $_POST ?: [];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    if (!hash_equals(setupToken(), (string) ($_POST['_setup_token'] ?? ''))) {
        $error = 'This setup form expired. Refresh the page and try again.';
    } elseif ($missingRequirements) {
        $error = 'Missing requirements: ' . implode(', ', $missingRequirements) . '. Install or enable them before continuing.';
    } else {
        $action = $_POST['action'] ?? 'install';
        $host = trim((string) ($_POST['db_host'] ?? '127.0.0.1'));
        $port = trim((string) ($_POST['db_port'] ?? '3306'));
        $name = trim((string) ($_POST['db_name'] ?? 'universal_qr_attendance'));
        $user = trim((string) ($_POST['db_user'] ?? 'root'));
        $pass = (string) ($_POST['db_pass'] ?? '');
        $appUrl = rtrim(trim((string) ($_POST['app_url'] ?? '')), '/');
        $deploymentEnvironment = in_array($_POST['deployment_environment'] ?? 'test', ['test', 'production'], true) ? $_POST['deployment_environment'] : 'test';
        $adminName = trim((string) ($_POST['admin_name'] ?? 'System Administrator'));
        $adminEmail = trim((string) ($_POST['admin_email'] ?? 'admin@example.com'));
        $adminUser = trim((string) ($_POST['admin_username'] ?? 'admin'));
        $adminPassword = (string) ($_POST['admin_password'] ?? '');

        try {
            if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) throw new RuntimeException('Database name may contain only letters, numbers, and underscores.');
            if (!validAppUrl($appUrl)) throw new RuntimeException('Enter a complete application URL beginning with http:// or https://.');
            $pdo = connectionPdo($host, $port, $user, $pass);
            if ($action === 'test_connection') {
                $check = $pdo->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME=?');
                $check->execute([$name]);
                if (!$check->fetchColumn()) {
                    $message = 'Database server connection succeeded. The named database does not exist yet; installation will create it only when you explicitly select Save Configuration & Install and the account has permission.';
                } else {
                    $pdo->exec("USE `{$name}`");
                    $requiredTables = ['roles','users','people','attendance','qr_codes','settings'];
                    $placeholders = implode(',', array_fill(0, count($requiredTables), '?'));
                    $tableCheck = $pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=? AND TABLE_NAME IN ({$placeholders})");
                    $tableCheck->execute(array_merge([$name], $requiredTables));
                    $found = $tableCheck->fetchAll(PDO::FETCH_COLUMN);
                    $missing = array_values(array_diff($requiredTables, $found));
                    $message = $missing ? 'Database connected, but required application tables are missing: ' . implode(', ', $missing) . '. No changes were made.' : 'Database connection and required application tables are compatible.';
                }
            } else {
                if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || $adminName === '' || $adminUser === '' || strlen($adminPassword) < 8) throw new RuntimeException('Complete the administrator fields. The password must contain at least 8 characters.');
                try { $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"); } catch (Throwable $createError) {
                    $check = $pdo->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME=?');
                    $check->execute([$name]);
                    if (!$check->fetchColumn()) throw $createError;
                }
                $pdo->exec("USE `{$name}`");
                $schema = file_get_contents($basePath . '/database/schema.sql');
                if ($schema === false) throw new RuntimeException('The application schema file could not be read.');
                foreach (splitSqlStatements($schema) as $statement) $pdo->exec($statement);
                $setting = $pdo->prepare('INSERT INTO settings (`key`,`value`,group_name) VALUES (?,?,?) ON DUPLICATE KEY UPDATE `value`=VALUES(`value`),group_name=VALUES(group_name)');
                $setting->execute(['deployment_mode', $mode, 'deployment']);
                $setting->execute(['deployment_environment', $deploymentEnvironment, 'deployment']);
                $setting->execute(['last_working_url', $appUrl, 'deployment']);
                $users = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
                if ($users === 0) {
                    $role = $pdo->query("SELECT id FROM roles WHERE slug='super-administrator' LIMIT 1")->fetchColumn();
                    if (!$role) throw new RuntimeException('The Super Administrator role could not be initialized.');
                    $stmt = $pdo->prepare('INSERT INTO users (role_id,full_name,username,email,password,status) VALUES (?,?,?,?,?,"Active")');
                    $stmt->execute([$role, $adminName, $adminUser, $adminEmail, password_hash($adminPassword, PASSWORD_DEFAULT)]);
                }
                $appKey = bin2hex(random_bytes(32));
                $env = "APP_NAME=\"GraphTick Attendance Management System\"\nAPP_URL=\"" . addcslashes($appUrl, "\\\"") . "\"\nAPP_ENV=\"production\"\nAPP_DEBUG=false\nAPP_KEY=\"{$appKey}\"\nDB_HOST=\"" . addcslashes($host, "\\\"") . "\"\nDB_PORT=\"{$port}\"\nDB_NAME=\"{$name}\"\nDB_USER=\"" . addcslashes($user, "\\\"") . "\"\nDB_PASS=\"" . addcslashes($pass, "\\\"") . "\"\n";
                if (file_put_contents($basePath . '/.env', $env, LOCK_EX) === false) throw new RuntimeException('The database was prepared, but the protected .env file could not be written. Create it from .env.example with restrictive permissions.');
                @chmod($basePath . '/.env', 0600);
                $installed = true;
                $message = 'Installation completed. Your first Super Administrator can now sign in.';
            }
        } catch (Throwable $e) {
            $error = $e instanceof PDOException ? safeDbMessage($e) : $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $installed ? 'Installation Complete' : 'Set up GraphTick Attendance Management System' ?></title>
    <link rel="icon" type="image/png" href="assets/graphtick-icon.png"><link rel="manifest" href="manifest.webmanifest">
    <link rel="stylesheet" href="assets/vendor/bootstrap.min.css"><link rel="stylesheet" href="assets/vendor/fontawesome.min.css">
    <style>body{background:#eef2f7}.card{max-width:900px;margin:34px auto;border:0;box-shadow:0 10px 35px rgba(0,0,0,.08)}.brand{font-weight:700;color:#102a43}.mode{background:#e8f1ff;border-left:4px solid #2563eb}.hosted{background:#e6fbf7;border-left-color:#0ea5a4}.help{font-size:.86rem;color:#64748b}</style>
</head>
<body><div class="container"><div class="card"><div class="card-body p-4 p-md-5">
    <div class="text-uppercase small font-weight-bold text-primary">GraphTick</div>
    <h1 class="brand h2 mb-1">GraphTick Attendance Management System</h1>
    <p class="text-muted mb-4"><?= $installed ? 'Installation complete' : ($mode === 'online' ? 'Customer-owned hosting setup' : ($mode === 'hybrid' ? 'Hybrid local kiosk and online server setup' : 'Local or office-network setup')) ?></p>
    <div class="card bg-light mb-4" style="box-shadow:none"><div class="card-body py-3"><strong>Requirements</strong><div class="row mt-2"><?php foreach ($requirements as $label => $ok): ?><div class="col-md-4 mb-1"><span class="badge badge-<?= $ok ? 'success' : 'danger' ?>"><?= $ok ? 'Ready' : 'Missing' ?></span> <?= setupEscape($label) ?></div><?php endforeach; ?></div><?php if ($missingRequirements): ?><small class="text-danger d-block mt-2">Install Composer dependencies and enable the missing PHP extensions before installation.</small><?php endif; ?></div></div>
    <?php if ($error): ?><div class="alert alert-danger"><?= setupEscape($error) ?></div><?php endif; ?>
    <?php if ($message): ?><div class="alert alert-success"><?= setupEscape($message) ?></div><?php endif; ?>
    <?php if ($installed): ?><p>This application is already configured. Existing records and database settings were not reset.</p><a class="btn btn-primary" href="index.php?route=login">Open Login</a>
    <?php else: ?>
    <div class="mode <?= $mode === 'online' ? 'hosted' : '' ?> p-3 mb-4"><strong><?= $mode === 'online' ? 'Online Hosting / Domain' : ($mode === 'hybrid' ? 'Hybrid Local Kiosk + Online Server' : 'Localhost / Local Network') ?></strong><br><span class="help"><?= $mode === 'online' ? 'Use the database hostname, name, user, and password supplied by your hosting control panel.' : ($mode === 'hybrid' ? 'Use the central hosted URL for kiosks and authorized mobile devices. A hosted server cannot change a kiosk computer\'s Wi-Fi settings.' : 'Typical XAMPP values are shown as examples; confirm them with your local MySQL/MariaDB service.') ?></span></div>
    <form method="post" autocomplete="off"><input type="hidden" name="_setup_token" value="<?= setupEscape(setupToken()) ?>"><input type="hidden" name="mode" value="<?= setupEscape($mode) ?>">
        <h5>Website and database</h5><div class="form-row">
            <div class="form-group col-md-8"><label>Database Host</label><input class="form-control" name="db_host" value="<?= setupValue($form,'db_host','127.0.0.1') ?>" required></div>
            <div class="form-group col-md-4"><label>Database Port</label><input class="form-control" name="db_port" value="<?= setupValue($form,'db_port','3306') ?>" required></div>
        </div><div class="form-row">
            <div class="form-group col-md-5"><label>Database Name</label><input class="form-control" name="db_name" value="<?= setupValue($form,'db_name','universal_qr_attendance') ?>" required></div>
            <div class="form-group col-md-4"><label>Database Username</label><input class="form-control" name="db_user" value="<?= setupValue($form,'db_user','root') ?>" required></div>
            <div class="form-group col-md-3"><label>Database Password</label><input id="dbPass" class="form-control" type="password" name="db_pass"><div class="form-check mt-1"><input class="form-check-input" type="checkbox" id="showDbPass"><label class="form-check-label help" for="showDbPass">Show password</label></div></div>
        </div><div class="form-row"><div class="form-group col-md-8"><label>Application URL</label><input class="form-control" name="app_url" value="<?= setupValue($form,'app_url',$suggestedUrl ?: ($mode === 'online' ? 'https://your-domain.example' : 'http://localhost/universal_qr_attendance/public')) ?>" required><small class="help">Use the real reachable URL. Do not use localhost on a phone connecting to another computer. Hosted deployments should use HTTPS.</small></div><div class="form-group col-md-4"><label>Environment</label><select class="form-control" name="deployment_environment"><option value="test" <?= ($form['deployment_environment'] ?? 'test') === 'test' ? 'selected' : '' ?>>Test</option><option value="production" <?= ($form['deployment_environment'] ?? '') === 'production' ? 'selected' : '' ?>>Production</option></select></div></div>
        <hr><h5>First Super Administrator</h5><div class="form-row">
            <div class="form-group col-md-6"><label>Full Name</label><input class="form-control" name="admin_name" value="<?= setupValue($form,'admin_name','System Administrator') ?>" required></div>
            <div class="form-group col-md-6"><label>Username</label><input class="form-control" name="admin_username" value="<?= setupValue($form,'admin_username','admin') ?>" required></div>
        </div><div class="form-row">
            <div class="form-group col-md-7"><label>Email</label><input class="form-control" type="email" name="admin_email" value="<?= setupValue($form,'admin_email','admin@example.com') ?>" required></div>
            <div class="form-group col-md-5"><label>Password</label><input class="form-control" type="password" name="admin_password" minlength="8" required></div>
        </div>
        <div class="d-flex flex-wrap gap-2"><button class="btn btn-outline-primary mr-2" name="action" value="test_connection">Test Connection</button><button class="btn btn-primary" name="action" value="install">Save Configuration &amp; Install</button><a class="btn btn-light ml-2" href="setup.php">Back</a></div>
    </form><?php endif; ?>
</div></div></div><script>document.getElementById('showDbPass')?.addEventListener('change',e=>document.getElementById('dbPass').type=e.target.checked?'text':'password');</script></body></html>

