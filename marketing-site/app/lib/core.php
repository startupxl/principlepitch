<?php
declare(strict_types=1);

define('APP_DIR', dirname(__DIR__));
define('ROOT_DIR', dirname(APP_DIR));
define('SCHEMA_VERSION', 1);

/* ---------- helpers ---------- */
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function cfg(): array {
    static $c = null;
    if ($c !== null) return $c;
    $c = [];
    foreach (array_filter([getenv('PP_CONFIG') ?: '', ROOT_DIR . '/../site-config.php', APP_DIR . '/config.php']) as $f) {
        if (is_file($f)) { $c = array_merge($c, (array)require $f); break; }
    }
    return $c;
}

function is_https(): bool {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') return true;
    if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') return true;
    return str_contains($_SERVER['HTTP_CF_VISITOR'] ?? '', '"https"');
}

function client_ip(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP']) && is_cloudflare($ip)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    return $ip;
}
function is_cloudflare(string $ip): bool {
    $ranges = ['173.245.48.0/20','103.21.244.0/22','103.22.200.0/22','103.31.4.0/22','141.101.64.0/18','108.162.192.0/18','190.93.240.0/20','188.114.96.0/20','197.234.240.0/22','198.41.128.0/17','162.158.0.0/15','104.16.0.0/13','104.24.0.0/14','172.64.0.0/13','131.0.72.0/22'];
    $n = ip2long($ip); if ($n === false) return false;
    foreach ($ranges as $r) {
        [$base, $bits] = explode('/', $r);
        $mask = -1 << (32 - (int)$bits);
        if (($n & $mask) === (ip2long($base) & $mask)) return true;
    }
    return false;
}
function ip_hash(): string { return hash('sha256', client_ip() . (cfg()['secret'] ?? '')); }

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = cfg();
    $pdo = new PDO(
        "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",
        $c['db_user'], $c['db_pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
    return $pdo;
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }

/* ---------- settings ---------- */
function setting(string $k, $default = null) {
    if (isset($GLOBALS['PP_TEST_SETTINGS'])) return $GLOBALS['PP_TEST_SETTINGS'][$k] ?? $default;   // test hook: no DB
    static $all = null;
    if ($all === null) {
        $all = [];
        try { foreach (q('SELECT k,v FROM settings')->fetchAll() as $r) $all[$r['k']] = json_decode($r['v'], true); } catch (Throwable $e) {}
    }
    return $all[$k] ?? $default;
}
/** Save a setting. null or '' deletes the row, so setting() falls back to its default. */
function set_setting(string $k, $v): void {
    if ($v === null || $v === '' || $v === []) { q('DELETE FROM settings WHERE k=?', [$k]); return; }
    q('REPLACE INTO settings (k,v) VALUES (?,?)', [$k, json_encode($v, JSON_UNESCAPED_UNICODE)]);
}

/** Registered umbrella company Principle Pitch operates under (wkndlp.com). Principle Pitch itself handles contact, support,
 *  socials and policies; the company is named only as the legal entity. Editable in Admin → Settings → Company. */
const COMPANY_DEFAULTS = ['company_name' => 'Weekend Launchpad (OPC) Private Limited', 'company_url' => 'https://wkndlp.com', 'company_cin' => 'U72200TN2021OPC145130'];
function company(): array {
    $c = [];
    foreach (COMPANY_DEFAULTS as $k => $d) $c[substr($k, 8)] = (string)setting($k, $d);
    return $c;   // ['name' => …, 'url' => …, 'cin' => …]
}

/* ---------- session / CSRF ---------- */
function start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    session_save_path(APP_DIR . '/storage/sessions');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => is_https(), 'path' => '/']);
    session_name('ppsid');
    session_start();
    if (isset($_SESSION['last']) && time() - $_SESSION['last'] > 14400) { session_unset(); session_regenerate_id(true); }
    $_SESSION['last'] = time();
}
function csrf_token(): string {
    start_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">'; }
function csrf_check(): void {
    start_session();
    $t = $_POST['_csrf'] ?? '';
    if (!$t || !hash_equals($_SESSION['csrf'] ?? '', $t)) { http_response_code(419); exit('Session expired. Go back and retry.'); }
}

/* ---------- headers ---------- */
function nonce(): string { static $n = null; return $n ??= base64_encode(random_bytes(16)); }
/** Content-Security-Policy. Analytics hosts cover GA4 (incl. regional collection endpoints) and Clarity's loader + collector. */
function csp(string $n): string {
    $ga = 'https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com';
    return "default-src 'self'; script-src 'self' 'nonce-$n' https://www.googletagmanager.com https://www.clarity.ms https://*.clarity.ms; "
         . "style-src 'self' 'unsafe-inline'; img-src 'self' data: blob: $ga https://*.clarity.ms https://c.bing.com; font-src 'self'; "
         . "connect-src 'self' $ga https://*.clarity.ms https://c.bing.com; frame-ancestors 'self'; base-uri 'self'; form-action 'self'";
}
function send_headers(bool $admin = false): void {
    header('Content-Security-Policy: ' . csp(nonce()));
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    if (is_https()) header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    if ($admin) { header('X-Robots-Tag: noindex, nofollow'); header('Cache-Control: no-store'); }
}

/* ---------- auth ---------- */
function current_user(): ?array {
    start_session();
    if (empty($_SESSION['uid'])) return null;
    $s = q('SELECT id,email,totp_on FROM users WHERE id=?', [$_SESSION['uid']]);
    return $s->fetch() ?: null;
}
function require_admin(): array {
    $u = current_user();
    if (!$u) { header('Location: /admin/?p=login'); exit; }
    return $u;
}
function login_locked(): bool {
    return (int)q('SELECT COUNT(*) c FROM login_attempts WHERE ip_hash=? AND at > (NOW() - INTERVAL 15 MINUTE)', [ip_hash()])->fetch()['c'] >= 5;
}
function audit(string $action, ?int $uid = null): void {
    q('INSERT INTO audit (user_id,action,ip_hash,at) VALUES (?,?,?,NOW())', [$uid ?? ($_SESSION['uid'] ?? null), $action, ip_hash()]);
}

/* ---------- misc ---------- */
function slugify(string $s): string {
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return $s !== '' ? $s : 'item';
}
function base_url(): string {
    $u = setting('site_url');
    if ($u) return rtrim($u, '/');
    return (is_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}
function asset(string $path): string {
    $f = ROOT_DIR . '/' . ltrim($path, '/');
    return '/' . ltrim($path, '/') . (is_file($f) ? '?v=' . filemtime($f) : '');
}
/** Safe Markdown subset: escape first, then render. */
function md(string $s): string {
    $s = h($s);
    $s = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $s);
    $s = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $s);
    $s = preg_replace('/`([^`\n]+)`/', '<code>$1</code>', $s);
    $s = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $s);
    $s = preg_replace('/(?<!\*)\*(?!\*)(.+?)(?<!\*)\*(?!\*)/s', '<em>$1</em>', $s);
    $s = preg_replace_callback('/\[([^\]]+)\]\((https?:\/\/[^\s)]+|mailto:[^\s)]+|\/[^\s)]*)\)/', fn($m) => '<a href="' . $m[2] . '">' . $m[1] . '</a>', $s);
    $s = preg_replace('/^&gt; (.+)$/m', '<blockquote>$1</blockquote>', $s);
    $s = preg_replace('/^- (.+)$/m', '<li>$1</li>', $s);
    $s = preg_replace('/(?:^<li>.*<\/li>$\n?)+/m', "<ul>$0</ul>", $s);
    $out = [];
    foreach (preg_split('/\n{2,}/', trim($s)) as $para) {
        $out[] = preg_match('/^<(h2|h3|ul|blockquote)/', $para) ? $para : '<p>' . nl2br($para) . '</p>';
    }
    return implode("\n", $out);
}
