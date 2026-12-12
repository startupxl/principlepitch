<?php
$page = 'home'; $s = preg_replace('/[^a-z_]/', '', $_GET['s'] ?? '');
$def = block_defs()[$page][$s] ?? null; if (!$def) go('/admin/?p=sections');
$ref = "$page/$s";

function clean_val(array $f, $raw) {
    $t = $f[0];
    if ($t === 'bool') return $raw ? '1' : '';
    $v = is_string($raw) ? str_replace("\r\n", "\n", trim($raw)) : '';
    if ($t === 'text' || $t === 'select') return mb_substr(preg_replace('/\s+/', ' ', $v), 0, 400);
    if ($t === 'url') return preg_match('~^(https?://|mailto:|/|#)~i', $v) || $v === '' ? mb_substr($v, 0, 500) : '';
    return mb_substr($v, 0, 8000);
}
function clean_all(array $def, array $in): array {
    $out = [];
    foreach ($def['fields'] as $name => $f) {
        if ($f[0] === 'repeater') {
            $rows = [];
            foreach ((array)($in[$name] ?? []) as $r) {
                if (!is_array($r)) continue; $row = []; $any = false;
                foreach ($f[2] as $sn => $sf) { $row[$sn] = clean_val($sf, $r[$sn] ?? ''); if ($row[$sn] !== '' && $sf[0] !== 'bool') $any = true; }
                if ($any) $rows[] = $row;
            }
            $out[$name] = $rows;
        } else $out[$name] = clean_val($f, $in[$name] ?? '');
    }
    return $out;
}
function save_block(string $page, string $s, array $data, bool $visible): void {
    q('REPLACE INTO blocks (page,section,data,visible,updated_at) VALUES (?,?,?,?,NOW())', [$page, $s, json_encode($data, JSON_UNESCAPED_UNICODE), $visible ? 1 : 0]);
    revision_save('block', "$page/$s", ['data' => $data, 'visible' => $visible]);
    audit("edit section $page/$s");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check(); $act = $_POST['act'] ?? 'save';
    if ($act === 'save') { save_block($page, $s, clean_all($def, (array)($_POST['f'] ?? [])), !empty($_POST['visible'])); flash('Saved.'); }
    elseif ($act === 'restore') {
        $r = q('SELECT data FROM revisions WHERE id=? AND kind=? AND ref=?', [(int)($_POST['rev'] ?? 0), 'block', $ref])->fetch();
        if ($r) { $d = json_decode($r['data'], true); save_block($page, $s, $d['data'], (bool)$d['visible']); flash('Revision restored.'); }
    } elseif ($act === 'reset') {
        $vals = []; foreach ($def['fields'] as $n => $f) $vals[$n] = $f[0] === 'repeater' ? $f[3] : $f[2];
        save_block($page, $s, $vals, (bool)($def['default_visible'] ?? 1)); flash('Reset to the launch copy.');
    }
    go("/admin/?p=section&s=$s");
}
[$vals, $visible] = block($page, $s);
$revs = q('SELECT id,data,created_at FROM revisions WHERE kind=? AND ref=? ORDER BY id DESC', ['block', $ref])->fetchAll();

function field_input(string $name, array $f, $val, string $nm): void {
    $t = $f[0]; $id = 'f_' . md5($nm);
    echo '<label class="fld" for="' . $id . '"><span>' . h($f[1]) . '</span>';
    if ($t === 'textarea' || $t === 'markdown') echo '<textarea id="' . $id . '" name="' . h($nm) . '" rows="4">' . h($val) . '</textarea>';
    elseif ($t === 'bool') echo '<input id="' . $id . '" type="checkbox" name="' . h($nm) . '" value="1"' . ($val ? ' checked' : '') . '>';
    elseif ($t === 'select') echo '<select id="' . $id . '" name="' . h($nm) . '">' . implode('', array_map(fn($o) => '<option' . ($o === $val ? ' selected' : '') . '>' . h($o) . '</option>', ['bot', 'user'])) . '</select>';
    else echo '<input id="' . $id . '" type="' . ($t === 'url' ? 'text' : 'text') . '" name="' . h($nm) . '" value="' . h($val) . '"' . ($t === 'url' ? ' placeholder="https://… or #anchor"' : '') . '>';
    echo '</label>';
}
function row_html(array $subs, array $row, string $nm, $i): string {
    ob_start(); echo '<div class="rrow"><div class="rbar"><button type="button" class="linkbtn" data-act="up">↑</button><button type="button" class="linkbtn" data-act="down">↓</button><button type="button" class="linkbtn danger" data-act="del">Remove</button></div>';
    foreach ($subs as $sn => $sf) field_input($sn, $sf, $row[$sn] ?? '', "{$nm}[$i][$sn]");
    echo '</div>'; return ob_get_clean();
}
?>
<p><a href="/admin/?p=sections">← All sections</a></p>
<h1><?= h($def['label']) ?></h1>
<form method="post" class="editor"><?= csrf_field() ?><input type="hidden" name="act" value="save">
<label class="fld inline"><input type="checkbox" name="visible" value="1" <?= $visible ? 'checked' : '' ?>> <span>Show this section on the site</span></label>
<?php foreach ($def['fields'] as $name => $f): ?>
  <?php if ($f[0] === 'repeater'): $nm = "f[$name]"; ?>
  <fieldset class="rep" data-name="<?= h($nm) ?>"><legend><?= h($f[1]) ?></legend>
    <div class="rows"><?php foreach ($vals[$name] as $i => $row) echo row_html($f[2], $row, $nm, $i); ?></div>
    <template><?= row_html($f[2], [], $nm, '__i__') ?></template>
    <button type="button" class="btn sm ghost" data-add>+ Add</button>
  </fieldset>
  <?php else: field_input($name, $f, $vals[$name], "f[$name]"); endif; ?>
<?php endforeach; ?>
<div class="bar"><button class="btn">Save</button></div></form>

<form method="post" class="inlineform" data-confirm="Reset this section to the launch copy?"><?= csrf_field() ?><input type="hidden" name="act" value="reset"><button class="linkbtn danger">Reset to launch copy</button></form>

<h2>Revision history</h2>
<?php if (!$revs): ?><p class="muted">No saved revisions yet. The last 10 saves are kept.</p><?php else: ?>
<table class="tbl"><tr><th>Saved</th><th>Changed vs current</th><th></th></tr>
<?php foreach ($revs as $r): $d = json_decode($r['data'], true); $chg = [];
  foreach ($def['fields'] as $n => $f) if (json_encode($d['data'][$n] ?? null) !== json_encode($vals[$n] ?? null)) $chg[] = $f[1];
  if ((bool)$d['visible'] !== $visible) $chg[] = 'Visibility'; ?>
<tr><td><?= h($r['created_at']) ?></td><td><?= $chg ? h(implode(', ', $chg)) : '<span class="muted">same as current</span>' ?></td>
<td><?php if ($chg): ?><form method="post" class="inlineform"><?= csrf_field() ?><input type="hidden" name="act" value="restore"><input type="hidden" name="rev" value="<?= (int)$r['id'] ?>"><button class="btn sm ghost">Restore</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><?php endif; ?>
