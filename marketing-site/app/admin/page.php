<?php
require_once APP_DIR . '/lib/pages.php';
$s = preg_replace('/[^a-z]/', '', $_GET['s'] ?? '');
$def = page_defaults()[$s] ?? null; if (!$def) go('/admin/?p=pages');
$err = [];

function save_page(string $slug, array $d): void {
    q("INSERT INTO items (type,slug,title,summary,body,status,created_at,updated_at) VALUES ('page',?,?,?,?,?,NOW(),NOW())
       ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),body=VALUES(body),status=VALUES(status),updated_at=NOW()",
      [$slug, $d['title'], $d['desc'], $d['body'], $d['published'] ? 'published' : 'draft']);
    revision_save('page', $slug, $d);
    audit("edit page $slug");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $act = $_POST['act'] ?? 'save';
    if ($act === 'save') {
        $d = ['title' => mb_substr(trim(preg_replace('/\s+/', ' ', (string)($_POST['title'] ?? ''))), 0, 120),
              'desc' => mb_substr(trim(preg_replace('/\s+/', ' ', (string)($_POST['desc'] ?? ''))), 0, 300),
              'body' => mb_substr(trim(str_replace("\r\n", "\n", (string)($_POST['body'] ?? ''))), 0, 60000),
              'published' => !empty($_POST['published'])];
        if ($d['title'] === '') $err['title'] = 'Enter a title.';
        if ($d['body'] === '') $err['body'] = 'The page needs some text.';
        if (!$err) { save_page($s, $d); flash('Saved.'); go("/admin/?p=page&s=$s"); }
    } elseif ($act === 'restore') {
        $r = q('SELECT data FROM revisions WHERE id=? AND kind=? AND ref=?', [(int)($_POST['rev'] ?? 0), 'page', $s])->fetch();
        if ($r) { save_page($s, json_decode($r['data'], true) + ['published' => true]); flash('Revision restored.'); }
        go("/admin/?p=page&s=$s");
    } elseif ($act === 'reset') {
        save_page($s, ['title' => $def['title'], 'desc' => $def['desc'], 'body' => $def['body'], 'published' => site_page($s)['published']]);
        flash('Reset to the launch copy.'); go("/admin/?p=page&s=$s");
    }
}
$pg = site_page($s);
$v = $err ? ['title' => $d['title'], 'desc' => $d['desc'], 'body' => $d['body'], 'published' => $d['published']] : $pg;
$dl = mb_strlen($v['desc']);
$revs = q('SELECT id,data,created_at FROM revisions WHERE kind=? AND ref=? ORDER BY id DESC', ['page', $s])->fetchAll();
?>
<p><a href="/admin/?p=pages">← Legal pages</a></p>
<h1><?= h($pg['title']) ?></h1>
<?php if ($err): ?><p class="err" role="alert">Nothing was saved: <?= h(implode(' ', $err)) ?></p><?php endif; ?>
<form method="post" class="editor"><?= csrf_field() ?><input type="hidden" name="act" value="save">
<label class="chk" for="pg_pub"><input id="pg_pub" type="checkbox" name="published" value="1"<?= $v['published'] ? ' checked' : '' ?>> <span>Published (linked in the footer and listed in the sitemap)</span></label>
<label class="fld" for="pg_title"><span>Title</span><input id="pg_title" type="text" name="title" value="<?= h($v['title']) ?>" required></label>
<label class="fld" for="pg_desc"><span>Search description</span><textarea id="pg_desc" name="desc" rows="2" aria-describedby="pg_desc_h"><?= h($v['desc']) ?></textarea></label>
<p class="muted help" id="pg_desc_h">Shown under the title in Google. Aim for 110–160 characters (now <?= $dl ?>).</p>
<label class="fld" for="pg_body"><span>Page text</span><textarea id="pg_body" name="body" rows="28" aria-describedby="pg_body_h"><?= h($v['body']) ?></textarea></label>
<p class="muted help" id="pg_body_h">Formatting: a blank line starts a new paragraph. <code>## Heading</code>, <code>- list item</code>, <code>**bold**</code>, <code>[link text](https://…)</code>. Saving sets "Last updated" to today.</p>
<div class="bar"><button class="btn">Save</button></div></form>

<form method="post" class="inlineform" data-confirm="Replace this page's text with the launch copy? Your current text stays in the revision history."><?= csrf_field() ?><input type="hidden" name="act" value="reset"><button class="linkbtn danger">Reset to launch copy</button></form>

<h2>Revision history</h2>
<?php if (!$revs): ?><p class="muted">No saved revisions yet. The last 10 saves are kept.</p><?php else: ?>
<table class="tbl"><tr><th>Saved</th><th>Changed vs current</th><th></th></tr>
<?php foreach ($revs as $r): $d = json_decode($r['data'], true); $chg = [];
  foreach (['title' => 'Title', 'desc' => 'Search description', 'body' => 'Page text', 'published' => 'Published'] as $k => $l) if (json_encode($d[$k] ?? null) !== json_encode($pg[$k])) $chg[] = $l; ?>
<tr><td><?= h($r['created_at']) ?></td><td><?= $chg ? h(implode(', ', $chg)) : '<span class="muted">same as current</span>' ?></td>
<td><?php if ($chg): ?><form method="post" class="inlineform"><?= csrf_field() ?><input type="hidden" name="act" value="restore"><input type="hidden" name="rev" value="<?= (int)$r['id'] ?>"><button class="btn sm ghost">Restore</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><?php endif; ?>
