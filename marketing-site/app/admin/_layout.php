<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Admin · Principle Pitch</title>
<link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>"></head>
<body class="adm <?= $user ? '' : 'bare' ?>">
<?php if ($user): ?>
<aside class="side"><div class="logo">Principle<em>Pitch</em><small>Admin</small></div>
<nav><?php foreach (['dashboard' => 'Dashboard', 'sections' => 'Page sections', 'pages' => 'Legal pages', 'settings' => 'Settings', 'account' => 'My account'] as $k => $l): ?>
<a href="/admin/?p=<?= $k ?>" class="<?= str_starts_with($p, rtrim($k, 's')) ? 'on' : '' ?>"><?= h($l) ?></a><?php endforeach; ?>
<a href="/" target="_blank" rel="noopener">View site ↗</a></nav>
<form method="post" action="/admin/?p=logout"><?= csrf_field() ?><button class="linkbtn">Log out (<?= h($user['email']) ?>)</button></form></aside>
<?php endif; ?>
<main class="mainc"><?php if ($flash): ?><div class="flash" role="status"><?= h($flash) ?></div><?php endif; ?><?= $body ?></main>
<script src="<?= asset('assets/js/admin.js') ?>" defer></script></body></html>
