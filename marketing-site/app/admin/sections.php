<?php $defs = block_defs()['home']; ?>
<h1>Page sections</h1><p class="muted">Every block on the home page. Edit text, show or hide a section, and restore earlier versions.</p>
<table class="tbl"><tr><th>Section</th><th>Status</th><th></th></tr>
<?php foreach ($defs as $key => $d): [, $vis] = block('home', $key); ?>
<tr><td><?= h($d['label']) ?></td><td><span class="pill <?= $vis ? 'g' : '' ?>"><?= $vis ? 'Visible' : 'Hidden' ?></span></td><td><a class="btn sm" href="/admin/?p=section&amp;s=<?= h($key) ?>">Edit</a></td></tr>
<?php endforeach; ?></table>
