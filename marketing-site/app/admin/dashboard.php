<?php
require_once APP_DIR . '/lib/htaccess.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'htaccess') {
    csrf_check();
    $done = htaccess_repair();
    audit($done ? 'repaired .htaccess' : 'could not write .htaccess');
    flash($done ? 'The .htaccess file is in place. Open /robots.txt and /sitemap.xml to check.' : 'The server would not let the site write .htaccess. Upload it in File Manager instead (turn on "show hidden files").');
    go('/admin/');
}
$ht = htaccess_status(htaccess_current());
$stats = [
 'Unread messages' => (int)q("SELECT COUNT(*) c FROM submissions WHERE status='new'")->fetch()['c'],
 '404s this week' => (int)q("SELECT COALESCE(SUM(hits),0) c FROM log404 WHERE last_seen > NOW() - INTERVAL 7 DAY")->fetch()['c'],
 'Redirects' => (int)q('SELECT COUNT(*) c FROM redirects')->fetch()['c'],
];
$sv = (int)setting('schema_version', 0);
$lastBackup = glob(APP_DIR . '/storage/backups/*.gz'); $lb = $lastBackup ? date('Y-m-d H:i', filemtime(end($lastBackup))) : 'never';
$health = [
 ['Schema version', "$sv of " . SCHEMA_VERSION, $sv >= SCHEMA_VERSION],
 ['Last backup', $lb, (bool)$lastBackup],
 ['2FA on this account', $user['totp_on'] ? 'enabled' : 'not enabled', (bool)$user['totp_on']],
 ['Storage writable', is_writable(APP_DIR . '/storage') ? 'yes' : 'no', is_writable(APP_DIR . '/storage')],
 ['Address rules (.htaccess)', ['ok' => 'in place', 'missing' => 'missing', 'different' => 'out of date or changed'][$ht], $ht === 'ok'],
 ['HTTPS', is_https() ? 'yes' : 'no (fine on localhost)', is_https()],
];
?>
<h1>Dashboard</h1>
<?php if (!$user['totp_on']): ?><div class="warn">Turn on two-factor sign-in. <a href="/admin/?p=account">Set it up</a></div><?php endif; ?>
<?php if ($ht !== 'ok'): ?>
<form method="post" class="warn"><?= csrf_field() ?><input type="hidden" name="do" value="htaccess">
<p><b>The site's .htaccess file is <?= $ht === 'missing' ? 'missing' : 'not the current one' ?>.</b> Until it's fixed, pages like /about, /robots.txt and /sitemap.xml may show "not found". If the site shows an error after this, delete .htaccess in File Manager to undo it.</p>
<button class="btn">Write the correct .htaccess</button></form>
<?php endif; ?>
<div class="stats"><?php foreach ($stats as $l => $v): ?><div class="stat"><b><?= $v ?></b><span><?= h($l) ?></span></div><?php endforeach; ?></div>
<h2>System health</h2>
<table class="tbl"><?php foreach ($health as [$l, $v, $ok]): ?><tr><td><?= h($l) ?></td><td><?= h($v) ?></td><td><span class="pill <?= $ok ? 'g' : 'a' ?>"><?= $ok ? 'OK' : 'Check' ?></span></td></tr><?php endforeach; ?></table>
