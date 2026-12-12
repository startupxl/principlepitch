<?php
$uid = (int)($_SESSION['pending_uid'] ?? 0); if (!$uid) go('/admin/?p=login');
$u = q('SELECT * FROM users WHERE id=?', [$uid])->fetch(); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (login_locked()) $err = 'Too many attempts. Try again in 15 minutes.';
    else {
        $code = trim((string)($_POST['code'] ?? ''));
        $ok = totp_verify((string)$u['totp_secret'], $code) || (strlen($code) > 6 && recovery_use($uid, $code));
        if ($ok) { if (!empty($_POST['remember'])) remember_set($u); login_finish($uid); go('/admin/?p=dashboard'); }
        q('INSERT INTO login_attempts (ip_hash,at) VALUES (?,NOW())', [ip_hash()]); $err = 'That code did not work.';
    }
}
?>
<div class="card auth"><h1>Two-factor code</h1><p>Enter the 6-digit code from your authenticator app, or a recovery code.</p>
<?php if ($err): ?><p class="err" role="alert"><?= h($err) ?></p><?php endif; ?>
<form method="post"><?= csrf_field() ?><label>Code<input name="code" inputmode="numeric" autocomplete="one-time-code" required autofocus></label>
<label class="chk"><input type="checkbox" name="remember" value="1"> Remember this device for 30 days</label><button class="btn">Verify</button></form></div>
