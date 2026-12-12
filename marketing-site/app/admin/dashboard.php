<?php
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
 ['HTTPS', is_https() ? 'yes' : 'no (fine on localhost)', is_https()],
];
?>
<h1>Dashboard</h1>
<?php if (!$user['totp_on']): ?><div class="warn">Turn on two-factor sign-in. <a href="/admin/?p=account">Set it up</a></div><?php endif; ?>
<div class="stats"><?php foreach ($stats as $l => $v): ?><div class="stat"><b><?= $v ?></b><span><?= h($l) ?></span></div><?php endforeach; ?></div>
<h2>System health</h2>
<table class="tbl"><?php foreach ($health as [$l, $v, $ok]): ?><tr><td><?= h($l) ?></td><td><?= h($v) ?></td><td><span class="pill <?= $ok ? 'g' : 'a' ?>"><?= $ok ? 'OK' : 'Check' ?></span></td></tr><?php endforeach; ?></table>
