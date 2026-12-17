<?php
declare(strict_types=1);
require __DIR__ . '/app/lib/core.php';
if (is_file(APP_DIR . '/storage/installed.lock')) { http_response_code(403); exit('Already installed. Delete install.php.'); }
send_headers(true);

$checks = [
  'PHP 8.0+' => PHP_VERSION_ID >= 80000, 'PDO MySQL' => extension_loaded('pdo_mysql'), 'GD' => extension_loaded('gd'),
  'WebP support' => function_exists('imagewebp'), 'fileinfo' => extension_loaded('fileinfo'), 'openssl' => extension_loaded('openssl'),
  'app/ writable' => is_writable(APP_DIR), 'app/storage writable' => is_writable(APP_DIR . '/storage'), 'uploads writable' => is_writable(ROOT_DIR . '/uploads'),
];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        if (in_array(false, $checks, true)) throw new RuntimeException('Fix the failed checks first.');
        $f = fn($k) => trim((string)($_POST[$k] ?? ''));
        $email = $f('admin_email'); $pass = (string)($_POST['admin_pass'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid admin email.');
        if (strlen($pass) < 12) throw new RuntimeException('Admin password must be at least 12 characters.');
        $c = ['db_host' => $f('db_host') ?: 'localhost', 'db_name' => $f('db_name'), 'db_user' => $f('db_user'), 'db_pass' => (string)($_POST['db_pass'] ?? ''), 'secret' => bin2hex(random_bytes(32))];
        $pdo = new PDO("mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4", $c['db_user'], $c['db_pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        file_put_contents(APP_DIR . '/config.php', "<?php\nreturn " . var_export($c, true) . ";\n");
        foreach (array_filter(array_map('trim', explode(';', file_get_contents(APP_DIR . '/schema.sql')))) as $sql) $pdo->exec($sql);
        $pdo->prepare('INSERT INTO users (email,pass_hash,created_at) VALUES (?,?,NOW())')->execute([$email, password_hash($pass, PASSWORD_DEFAULT)]);
        $set = $pdo->prepare('REPLACE INTO settings (k,v) VALUES (?,?)');
        $set->execute(['schema_version', json_encode(SCHEMA_VERSION)]);
        $set->execute(['site_name', json_encode('Principle Pitch')]);
        $set->execute(['site_url', json_encode(rtrim($f('site_url'), '/'))]);
        file_put_contents(APP_DIR . '/storage/installed.lock', date('c'));
        header('Location: /admin/?p=login&installed=1'); exit;
    } catch (Throwable $e) { $err = $e instanceof PDOException ? 'Database error: ' . $e->getMessage() : $e->getMessage(); }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install</title>
<style>body{font:16px/1.5 system-ui;max-width:560px;margin:40px auto;padding:0 20px}label{display:block;margin:14px 0 4px;font-weight:600}input{width:100%;padding:10px;border:1px solid #bbb;border-radius:6px}button{margin-top:22px;padding:12px 22px;background:#3e7cff;color:#fff;border:0;border-radius:6px;font-weight:600}.ok{color:#127a4a}.no{color:#c0272d}.err{background:#fde8e8;padding:10px;border-radius:6px}</style></head><body>
<h1>Principle Pitch — installer</h1>
<?php foreach ($checks as $n => $ok): ?><div class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? '✓' : '✗' ?> <?= h($n) ?></div><?php endforeach; ?>
<?php if ($err): ?><p class="err"><?= h($err) ?></p><?php endif; ?>
<form method="post" autocomplete="off"><?= csrf_field() ?>
<label>Site URL</label><input name="site_url" placeholder="https://principlepitch.com">
<label>Database host</label><input name="db_host" value="localhost">
<label>Database name</label><input name="db_name" required>
<label>Database user</label><input name="db_user" required>
<label>Database password</label><input name="db_pass" type="password" autocomplete="new-password">
<label>Admin email</label><input name="admin_email" type="email" required>
<label>Admin password (12+ characters)</label><input name="admin_pass" type="password" required autocomplete="new-password">
<button>Install</button></form></body></html>
