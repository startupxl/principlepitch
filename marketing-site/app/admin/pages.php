<?php require_once APP_DIR . '/lib/pages.php'; ?>
<h1>Legal pages</h1>
<p class="muted">Your Privacy Policy and Terms of Service. Published pages are linked in the site footer and listed in the sitemap.</p>
<div class="warn">The launch copy is a plain-language draft, not legal advice. Have a lawyer review both pages before you rely on them.</div>
<table class="tbl"><tr><th>Page</th><th>Status</th><th>Last updated</th><th></th></tr>
<?php foreach (array_keys(page_defaults()) as $slug): $pg = site_page($slug); ?>
<tr><td><?= h($pg['title']) ?><br><span class="muted">/<?= h($slug) ?></span></td>
<td><span class="pill <?= $pg['published'] ? 'g' : '' ?>"><?= $pg['published'] ? 'Published' : 'Draft' ?></span><?= $pg['saved'] ? '' : ' <span class="muted">launch copy</span>' ?></td>
<td><?= h(human_date($pg['updated'])) ?></td>
<td><a class="btn sm" href="/admin/?p=page&amp;s=<?= h($slug) ?>">Edit</a> <?php if ($pg['published']): ?><a class="btn sm ghost" href="/<?= h($slug) ?>" target="_blank" rel="noopener">View</a><?php endif; ?></td></tr>
<?php endforeach; ?></table>
