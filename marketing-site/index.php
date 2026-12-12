<?php
declare(strict_types=1);
require __DIR__ . '/app/lib/core.php';
require __DIR__ . '/app/lib/blocks.php';

if (!is_file(APP_DIR . '/storage/installed.lock')) {
    if (is_file(__DIR__ . '/install.php')) { header('Location: /install.php'); exit; }
    http_response_code(503); exit('Not installed.');
}

$path = '/' . trim(rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
if ($path !== '/' && str_ends_with($path, '/')) $path = rtrim($path, '/');

/* health: no secrets */
if ($path === '/health') {
    header('Content-Type: application/json');
    $ok = ['db' => false, 'disk' => is_writable(APP_DIR . '/storage'), 'cache' => is_writable(APP_DIR . '/storage/cache')];
    try { q('SELECT 1'); $ok['db'] = true; } catch (Throwable $e) {}
    http_response_code(in_array(false, $ok, true) ? 503 : 200);
    echo json_encode(['status' => in_array(false, $ok, true) ? 'fail' : 'ok'] + $ok); exit;
}

/* maintenance mode (admins still see the site) */
if (setting('maintenance')) {
    start_session();
    if (empty($_SESSION['uid'])) { http_response_code(503); header('Retry-After: 3600'); exit('<!doctype html><title>Back soon</title><p style="font:16px system-ui;padding:3rem">Principle Pitch is getting a quick upgrade. Back shortly.</p>'); }
}

/* redirects */
$r = q('SELECT id,to_path FROM redirects WHERE from_path=?', [$path])->fetch();
if ($r) { q('UPDATE redirects SET hits=hits+1 WHERE id=?', [$r['id']]); header('Location: ' . $r['to_path'], true, 301); exit; }

send_headers();

switch ($path) {
    case '/':
        render('home'); break;
    case '/thank-you':
        $robots = 'noindex,follow'; render('thank-you'); break;
    case '/robots.txt':
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\nDisallow: /admin/\nDisallow: /app/\nDisallow: /thank-you\n\nSitemap: " . base_url() . "/sitemap.xml\n";
        break;
    case '/sitemap.xml':
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>' . h(base_url()) . '/</loc><changefreq>weekly</changefreq></url></urlset>';
        break;
    default:
        not_found($path);
}

function render(string $view, array $vars = []): void {
    extract($vars);
    $path = $GLOBALS['path'];
    $robots = $robots ?? ($GLOBALS['robots'] ?? 'index,follow');
    $page_title = $page_title ?? 'Principle Pitch — Structure your thinking';
    $page_desc  = $page_desc  ?? 'Turn scattered thinking into structured, persuasive decisions with 72+ frameworks and a built-in AI coach.';
    ob_start();
    require APP_DIR . "/views/$view.php";
    $content = ob_get_clean();
    require APP_DIR . '/partials/layout.php';
}

function not_found(string $path): void {
    http_response_code(404);
    if (!preg_match('#(wp-login|wp-admin|\.env|xmlrpc|\.php$|\.git)#i', $path)) {
        q('INSERT INTO log404 (path,hits,referrer,last_seen) VALUES (?,1,?,NOW()) ON DUPLICATE KEY UPDATE hits=hits+1,last_seen=NOW(),referrer=VALUES(referrer)',
          [substr($path, 0, 255), substr($_SERVER['HTTP_REFERER'] ?? '', 0, 255)]);
    }
    $GLOBALS['robots'] = 'noindex,follow';
    render('404', ['page_title' => 'Page not found — Principle Pitch']);
}
