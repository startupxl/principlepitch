<?php
$u = q('SELECT * FROM users WHERE id=?', [$user['id']])->fetch(); $codes = null; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $act = $_POST['act'] ?? '';
    if ($act === 'pw') {
        if (!password_verify((string)$_POST['current'], $u['pass_hash'])) $err = 'Current password is wrong.';
        elseif (strlen((string)$_POST['new']) < 12) $err = 'New password must be at least 12 characters.';
        else { q('UPDATE users SET pass_hash=? WHERE id=?', [password_hash((string)$_POST['new'], PASSWORD_DEFAULT), $u['id']]); audit('password changed'); flash('Password changed.'); go('/admin/?p=account'); }
    } elseif ($act === 'email') {
        $e = strtolower(trim((string)$_POST['email']));
        if (!filter_var($e, FILTER_VALIDATE_EMAIL)) $err = 'Enter a valid email.';
        elseif (!password_verify((string)$_POST['current'], $u['pass_hash'])) $err = 'Current password is wrong.';
        else { q('UPDATE users SET email=? WHERE id=?', [$e, $u['id']]); audit('email changed'); flash('Email updated.'); go('/admin/?p=account'); }
    } elseif ($act === '2fa_start') {
        $_SESSION['totp_pending'] = totp_new_secret();
    } elseif ($act === '2fa_confirm') {
        $sec = $_SESSION['totp_pending'] ?? '';
        if ($sec && totp_verify($sec, (string)$_POST['code'])) {
            [$plain, $hashed] = recovery_make();
            q('UPDATE users SET totp_secret=?, totp_on=1, recovery_codes=? WHERE id=?', [$sec, json_encode($hashed), $u['id']]);
            unset($_SESSION['totp_pending']); audit('2fa enabled'); $codes = $plain;
            $u = q('SELECT * FROM users WHERE id=?', [$user['id']])->fetch();
        } else $err = 'That code did not match. Check your authenticator and try again.';
    } elseif ($act === '2fa_off') {
        if (!password_verify((string)$_POST['current'], $u['pass_hash'])) $err = 'Current password is wrong.';
        else { q('UPDATE users SET totp_secret=NULL,totp_on=0,recovery_codes=NULL WHERE id=?', [$u['id']]); audit('2fa disabled'); flash('Two-factor sign-in turned off.'); go('/admin/?p=account'); }
    } elseif ($act === '2fa_regen') {
        if (!password_verify((string)$_POST['current'], $u['pass_hash'])) $err = 'Current password is wrong.';
        else { [$plain, $hashed] = recovery_make(); q('UPDATE users SET recovery_codes=? WHERE id=?', [json_encode($hashed), $u['id']]); audit('recovery codes regenerated'); $codes = $plain; }
    }
}
$pending = $_SESSION['totp_pending'] ?? null;
$left = $u['totp_on'] ? count(json_decode($u['recovery_codes'] ?? '[]', true) ?: []) : 0;
$log = q('SELECT action,at FROM audit ORDER BY id DESC LIMIT 20')->fetchAll();
?>
<h1>My account</h1>
<?php if ($err): ?><p class="err" role="alert"><?= h($err) ?></p><?php endif; ?>
<?php if ($codes): ?><div class="card"><h2>Save your recovery codes</h2><p>Each works once. They won't be shown again.</p><pre class="codes"><?= h(implode("\n", $codes)) ?></pre></div><?php endif; ?>

<div class="card"><h2>Two-factor sign-in</h2>
<?php if ($u['totp_on']): ?><p><span class="pill g">On</span> <?= $left ?> recovery codes left.</p>
<form method="post" class="row2"><?= csrf_field() ?><input type="hidden" name="act" value="2fa_regen"><input type="password" name="current" placeholder="Current password" required autocomplete="current-password"><button class="btn sm ghost">New recovery codes</button></form>
<form method="post" class="row2" data-confirm="Turn off two-factor sign-in?"><?= csrf_field() ?><input type="hidden" name="act" value="2fa_off"><input type="password" name="current" placeholder="Current password" required autocomplete="current-password"><button class="btn sm danger">Turn off</button></form>
<?php elseif ($pending): ?>
<p>1. In your authenticator app (Google Authenticator, 1Password, Authy), add an account by entering this setup key:</p>
<pre class="codes"><?= h(implode(' ', str_split($pending, 4))) ?></pre><p class="muted">Account: <?= h($u['email']) ?> · Time-based · 6 digits</p>
<p>2. Enter the 6-digit code it shows:</p>
<form method="post" class="row2"><?= csrf_field() ?><input type="hidden" name="act" value="2fa_confirm"><input name="code" inputmode="numeric" autocomplete="one-time-code" required><button class="btn sm">Turn on</button></form>
<?php else: ?><p><span class="pill a">Off</span> Strongly recommended.</p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="2fa_start"><button class="btn sm">Set up two-factor</button></form><?php endif; ?></div>

<div class="card"><h2>Change password</h2><form method="post" class="stack"><?= csrf_field() ?><input type="hidden" name="act" value="pw">
<input type="password" name="current" placeholder="Current password" required autocomplete="current-password"><input type="password" name="new" placeholder="New password (12+ characters)" required autocomplete="new-password"><button class="btn sm">Update password</button></form></div>
<div class="card"><h2>Change email</h2><form method="post" class="stack"><?= csrf_field() ?><input type="hidden" name="act" value="email">
<input type="email" name="email" value="<?= h($u['email']) ?>" required><input type="password" name="current" placeholder="Current password" required autocomplete="current-password"><button class="btn sm">Update email</button></form></div>
<h2>Recent activity</h2><table class="tbl"><?php foreach ($log as $l): ?><tr><td><?= h($l['at']) ?></td><td><?= h($l['action']) ?></td></tr><?php endforeach; ?></table>
