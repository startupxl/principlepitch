<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/lib/core.php';
require dirname(__DIR__) . '/app/lib/auth.php';
require dirname(__DIR__) . '/app/lib/blocks.php';
if (!is_file(APP_DIR . '/storage/installed.lock')) { header('Location: /install.php'); exit; }
send_headers(true);
start_session();
$p = preg_replace('/[^a-z0-9_]/', '', $_GET['p'] ?? 'dashboard');
$public = ['login', 'twofa'];
if (!in_array($p, $public, true)) $user = require_admin(); else $user = null;
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
function flash(string $m): void { $_SESSION['flash'] = $m; }
function go(string $to): never { header('Location: ' . $to); exit; }
$file = APP_DIR . "/admin/$p.php";
if (str_starts_with($p, '_') || !is_file($file)) { http_response_code(404); $p = 'notfound'; $file = APP_DIR . '/admin/notfound.php'; }
ob_start(); require $file; $body = ob_get_clean();
require APP_DIR . '/admin/_layout.php';
