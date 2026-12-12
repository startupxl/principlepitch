<?php
$err = '';
if (current_user()) go('/admin/?p=dashboard');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $r = login_step1((string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''));
    if ($r === 'ok') go('/admin/?p=dashboard');
    if ($r === 'twofa') go('/admin/?p=twofa');
    $err = $r === 'locked' ? 'Too many attempts. Try again in 15 minutes.' : 'Wrong email or password.';
}
?>
<div class="card auth"><h1>Sign in</h1>
<?php if (!empty($_GET['installed'])): ?><p class="ok">Installed. Sign in with the admin account you just created.</p><?php endif; ?>
<?php if ($err): ?><p class="err" role="alert"><?= h($err) ?></p><?php endif; ?>
<form method="post" autocomplete="on"><?= csrf_field() ?>
<label>Email<input type="email" name="email" required autofocus></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn">Sign in</button></form></div>
