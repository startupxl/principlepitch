<?php
require_once APP_DIR . '/lib/settings.php';
$fields = settings_fields(); $errors = []; $vals = settings_form_values();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$clean, $errors] = clean_settings($_POST);
    if (!$errors) {
        $changed = [];
        foreach ($clean as $k => $v) {
            if (json_encode(setting($k) === '' ? null : setting($k)) !== json_encode($v)) $changed[] = $k;
            set_setting($k, $v);
        }
        audit($changed ? 'settings saved: ' . implode(', ', $changed) : 'settings saved (no changes)');
        flash('Settings saved.'); go('/admin/?p=settings');
    }
    foreach ($fields as $k => $f) $vals[$k] = $f[0] === 'bool' ? !empty($_POST[$k]) : (string)($_POST[$k] ?? '');
}
$groups = ['Site' => ['site_name', 'site_url', 'og_image', 'socials'], 'Company' => ['company_name', 'company_url', 'company_cin'], 'Analytics' => ['ga4_id', 'clarity_id'], 'Search engine verification' => ['google_verify', 'bing_verify'], 'AI crawlers' => ['ai_train']];
?>
<h1>Settings</h1>
<?php if ($errors): ?><p class="err" role="alert">Nothing was saved. Fix the <?= count($errors) === 1 ? 'field' : count($errors) . ' fields' ?> marked below.</p><?php endif; ?>
<form method="post" class="editor" novalidate><?= csrf_field() ?>
<?php foreach ($groups as $title => $keys): ?>
<div class="card"><h2><?= h($title) ?></h2>
<?php foreach ($keys as $k): [$type, $label, $help, $ph] = $fields[$k]; $id = 'set_' . $k; $e = $errors[$k] ?? ''; ?>
<?php if ($type === 'bool'): ?>
  <label class="chk" for="<?= $id ?>"><input id="<?= $id ?>" type="checkbox" name="<?= $k ?>" value="1"<?= $vals[$k] ? ' checked' : '' ?> aria-describedby="<?= $id ?>_h"> <span><?= h($label) ?></span></label>
<?php else: ?>
  <label class="fld" for="<?= $id ?>"><span><?= h($label) ?></span>
  <?php if ($type === 'lines'): ?><textarea id="<?= $id ?>" name="<?= $k ?>" rows="4" placeholder="<?= h($ph) ?>" aria-describedby="<?= $e ? $id . '_e ' : '' ?><?= $id ?>_h"<?= $e ? ' aria-invalid="true"' : '' ?>><?= h($vals[$k]) ?></textarea>
  <?php else: ?><input id="<?= $id ?>" type="text" name="<?= $k ?>" value="<?= h($vals[$k]) ?>" placeholder="<?= h($ph) ?>" aria-describedby="<?= $e ? $id . '_e ' : '' ?><?= $id ?>_h"<?= $e ? ' aria-invalid="true"' : '' ?> spellcheck="false"><?php endif; ?>
  </label>
<?php endif; ?>
  <?php if ($e): ?><p class="err" id="<?= $id ?>_e"><?= h($e) ?></p><?php endif; ?>
  <p class="muted help" id="<?= $id ?>_h"><?= h($help) ?></p>
<?php endforeach; ?>
</div>
<?php endforeach; ?>
<div class="bar"><button class="btn">Save settings</button></div>
</form>
