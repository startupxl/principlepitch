<?php
declare(strict_types=1);
require __DIR__ . '/app/lib/core.php';
require __DIR__ . '/app/lib/blocks.php';
require __DIR__ . '/app/lib/seo.php';
require __DIR__ . '/app/lib/mcp.php';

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

/* Markdown versions for AI agents: /index.md, /<page>.md, or Accept: text/markdown on the HTML URL */
$md_url = str_ends_with($path, '.md');
$base = $md_url ? ($path === '/index.md' ? '/' : substr($path, 0, -3)) : $path;
$slug = ltrim($base, '/');
$pg = ($slug !== '' && isset(page_defaults()[$slug])) ? site_page($slug) : null;
if ($pg && !$pg['published']) $pg = null;
$is_doc = $base === '/' || $pg;
if ($is_doc) header('Vary: Accept');

if ($is_doc && ($md_url || wants_markdown())) {
    $GLOBALS['path'] = $path = $base;
    ob_start();
    $base === '/' ? render('home') : render_page($pg);
    $html = ob_get_clean();
    header('Content-Type: text/markdown; charset=utf-8');
    if ($md_url) header('Link: <' . base_url() . ($base === '/' ? '/' : $base) . '>; rel="canonical"');
    echo html_to_markdown_doc($html, $base === '/' ? home_markdown_body() : page_markdown_body($pg));
    exit;
}

switch ($path) {
    case '/':
        header('Link: ' . link_header('/index.md'));
        render('home'); break;
    case '/thank-you':
        $robots = 'noindex,follow'; render('thank-you'); break;
    case '/robots.txt':
        header('Content-Type: text/plain; charset=utf-8');
        echo robots_txt(); break;
    case '/sitemap.xml':
        header('Content-Type: application/xml; charset=utf-8');
        echo sitemap_xml(); break;
    case '/llms.txt':
        header('Content-Type: text/plain; charset=utf-8');
        echo llms_txt(); break;
    case '/.well-known/security.txt':
        header('Content-Type: text/plain; charset=utf-8');
        echo security_txt(); break;
    case '/mcp':
        mcp_serve(); break;
    case '/mcp/server-card':
        send_public_json(mcp_server_card(), 'application/mcp-server-card+json'); break;
    case '/.well-known/mcp/server-card.json':
        send_public_json(mcp_server_card_wellknown(), 'application/json'); break;
    case '/.well-known/ai-catalog.json':
        send_public_json(ai_catalog(), 'application/ai-catalog+json'); break;
    case '/llms-full.txt':
        header('Content-Type: text/plain; charset=utf-8');
        echo llms_full_txt(); break;
    default:
        if ($pg && !$md_url) { header('Link: ' . link_header($path . '.md')); render_page($pg); }
        else not_found($path);
}

function render_page(array $pg): void {
    render('page', ['pg' => $pg, 'page_title' => $pg['title'] . ' — ' . setting('site_name', 'Principle Pitch'), 'page_desc' => $pg['desc']]);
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
