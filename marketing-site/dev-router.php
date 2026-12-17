<?php
// Local dev only (php -S): mirrors the .htaccess rules. Excluded from the release zip.
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if (preg_match('#^/[a-z-]+\.md$#', $uri)) { require __DIR__ . '/index.php'; return true; }
if (preg_match('#^/\.well-known/(mcp/server-card|ai-catalog)\.json$#', $uri)) { require __DIR__ . '/index.php'; return true; }
if (preg_match('#^/app/|(^|/)\.(?!well-known)|\.(sql|log|md|json|lock)$#', $uri)) { http_response_code(403); exit('Forbidden'); }
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) {
    if (str_ends_with($file, '.php')) { chdir(dirname($file)); require $file; return true; }
    return false; // let the built-in server send static files
}
if (is_dir($file) && is_file(rtrim($file, '/') . '/index.php')) { chdir($file); require rtrim($file, '/') . '/index.php'; return true; }
require __DIR__ . '/index.php';
