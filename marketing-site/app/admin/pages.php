<?php require_once APP_DIR . '/lib/pages.php'; ?>
<h1>Pages</h1>
<p class="muted">The essential pages every site needs. They're always live, linked in the footer and listed in the sitemap: you can edit their text, but not hide them.</p>
<div class="warn">The policy pages are plain-language drafts, not legal advice. Have a lawyer review them before you rely on them, especially the Refund &amp; Cancellation Policy.</div>
<table class="tbl"><tr><th>Page</th><th>Text</th><th>Last updated</th><th></th></tr>
<?php foreach (array_keys(page_defaults()) as $slug): $pg = site_page($slug); ?>
<tr><td><?= h($pg['title']) ?><br><span class="muted">/<?= h($slug) ?></span></td>
<td><span class="pill g">Live</span> <span class="muted"><?= $pg['saved'] ? 'edited' : 'launch copy' ?></span></td>
<td><?= h(human_date($pg['updated'])) ?></td>
<td><a class="btn sm" href="/admin/?p=page&amp;s=<?= h($slug) ?>">Edit</a> <a class="btn sm ghost" href="/<?= h($slug) ?>" target="_blank" rel="noopener">View</a></td></tr>
<?php endforeach; ?></table>
