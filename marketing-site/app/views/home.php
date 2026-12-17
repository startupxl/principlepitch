<?php
/** Homepage (direction F). Every section reads from block(); helpers live in app/lib/view.php. */
require_once APP_DIR . '/lib/view.php';

$S = [];
foreach (['hero', 'problem', 'demo', 'picker', 'coach', 'how', 'library', 'social_proof', 'pricing', 'faq', 'cta'] as $s) $S[$s] = block('home', $s);
[$hero] = $S['hero'];

$faq_items = $S['faq'][1] ? array_values(array_filter($S['faq'][0]['items'] ?? [], fn($f) => trim((string)($f['q'] ?? '')) !== '' && trim((string)($f['a'] ?? '')) !== '')) : [];
$faq_ld = $faq_items ? ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faq_items)] : null;

$page_title = 'Principle Pitch: 72+ frameworks with an AI coach';
$page_desc = 'Turn messy notes into a decision people say yes to. 72+ proven frameworks for strategy, pitches and plans. Free to start; AI coach on Pro and Team.';
$extra_css = ['assets/css/home.css'];
$extra_js = ['assets/js/home.js'];
$offers_ld = [];
if ($S['pricing'][1]) foreach ($S['pricing'][0]['plans'] ?? [] as $p) {
    $n = price_number((string)($p['price'] ?? ''));
    if ($n !== null && trim((string)($p['name'] ?? '')) !== '') $offers_ld[] = ['@type' => 'Offer', 'name' => $p['name'], 'price' => $n, 'priceCurrency' => 'USD'];
}

$words = array_slice(array_values(array_filter(array_map(fn($w) => trim((string)($w['text'] ?? '')), $hero['words'] ?? []), 'strlen')), 0, 6);
$nw = count($words);
?>
<section class="hero" id="top">
  <div class="hero-bg" aria-hidden="true" data-loop>
    <span class="glow glow--1" style="width:440px;height:360px;right:4%;top:6%"></span>
    <span class="glow glow--2" style="width:340px;height:300px;right:30%;top:42%"></span>
    <span class="glow glow--3" style="width:300px;height:260px;right:-2%;top:56%"></span>
  </div>
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <?php if ($hero['badge'] !== ''): ?><p class="pill hero-badge"><span class="dot"></span><?= h($hero['badge']) ?></p><?php endif; ?>
      <h1 class="display"><?= h($hero['headline_before']) ?>
        <?php if ($nw === 1): ?><span class="hl"><?= h($words[0]) ?></span>
        <?php elseif ($nw > 1): ?><span class="rot-wrap"><span class="sr-only"><?= h($words[0]) ?></span><span class="rot rot--<?= $nw ?>" aria-hidden="true" data-loop><span class="rot-track"><?php foreach (array_merge($words, [$words[0]]) as $w): ?><span><?= h($w) ?></span><?php endforeach; ?></span></span></span>
        <?php endif; ?>
        <?= h($hero['headline_after']) ?></h1>
      <p class="lead"><?= h($hero['sub']) ?></p>
      <div class="cta-row">
        <a class="btn btn--lg magnetic" href="<?= h($hero['cta_url']) ?>" data-track="cta_hero"><?= h($hero['cta_label']) ?></a>
        <?php if ($hero['cta2_label'] !== ''): ?><a class="arrow-link" href="<?= h($hero['cta2_url']) ?>" data-track="cta_hero_secondary"><?= h($hero['cta2_label']) ?> <span aria-hidden="true">→</span></a><?php endif; ?>
      </div>
      <?php if (!empty($hero['trust'])): ?><ul class="trust"><?php foreach ($hero['trust'] as $t): ?><li><?= icon('check', 16) ?><?= h($t['text']) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="stack" data-loop>
        <div class="sc glass sc-3"><p class="sc-h">OKR Workshop <span>Q3 growth</span></p><div class="sc-g"><div><b>Objective</b><i></i><i style="width:60%"></i></div><div><b>Key result 1</b><i></i></div><div><b>Key result 2</b><i></i></div><div><b>Key result 3</b><i style="width:70%"></i></div></div></div>
        <div class="sc glass sc-2"><p class="sc-h">SCQA Storytelling <span>Board update</span></p><div class="sc-g"><div><b>Situation</b><i></i></div><div><b>Complication</b><i></i><i style="width:50%"></i></div><div><b>Question</b><i></i></div><div><b>Answer</b><i></i></div></div></div>
        <div class="sc glass sc-1"><p class="sc-h">SWOT Analysis <span>EU expansion</span></p><div class="sc-g"><div><b>Strengths</b><i></i><i style="width:70%"></i></div><div><b>Weaknesses</b><i></i></div><div><b>Opportunities</b><i></i><i style="width:55%"></i></div><div><b>Threats</b><i></i></div></div></div>
      </div>
      <?php if ($hero['coach_tip'] !== ''): ?><div class="coach-tip glass"><span class="coach-dot"></span><span><b>AI coach</b> · “<?= h($hero['coach_tip']) ?>”</span></div><?php endif; ?>
    </div>
  </div>
</section>

<?php if ($S['problem'][1]): $b = $S['problem'][0]; ?>
<section class="sec" id="problem"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
  <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
  <p class="lead reveal"><?= h($b['sub']) ?></p>
  <div class="problem-grid">
    <?php foreach ($b['items'] as $i => $c): ?>
    <article class="card reveal tilt"><span class="num"><?= sprintf('%02d', $i + 1) ?></span><h3><?= h($c['title']) ?></h3><p><?= h($c['body']) ?></p></article>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($S['demo'][1]): $b = $S['demo'][0];
  $scatter = [[34, -46, -9], [160, 30, 7], [60, 120, -5], [210, -10, 11], [120, 70, -12], [20, 40, 6]]; ?>
<section class="sec sec--soft demo" id="demo" data-sequence><div class="wrap demo-grid">
  <div class="demo-copy">
    <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
    <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
    <p class="lead reveal"><?= h($b['sub']) ?></p>
    <?php if ($b['time_after'] !== ''): ?>
    <p class="demo-time reveal"><b data-time-from="<?= h($b['time_before']) ?>"><?= h($b['time_after']) ?></b><?php if ($b['time_before'] !== ''): ?> <s><?= h($b['time_before']) ?></s><?php endif; ?><small><?= h($b['time_caption']) ?></small></p>
    <?php endif; ?>
  </div>
  <div class="demo-board">
    <div class="notes">
      <p class="board-label">Your notes</p>
      <?php foreach ($b['notes'] as $i => $n): [$sx, $sy, $r] = $scatter[$i % count($scatter)]; ?>
      <span class="note" style="--sx:<?= $sx ?>px;--sy:<?= $sy ?>px;--r:<?= $r ?>deg;--i:<?= $i ?>"><?= h($n['text']) ?></span>
      <?php endforeach; ?>
    </div>
    <svg class="demo-arrow" viewBox="0 0 60 24" aria-hidden="true"><path d="M2 12h52M44 3l10 9-10 9"/></svg>
    <div class="structure">
      <?php $last = count($b['structure']) - 1; foreach ($b['structure'] as $i => $row): ?>
      <div class="srow<?= $i === $last ? ' srow--answer' : '' ?>" style="--i:<?= $i ?>"><b><?= h($row['label']) ?></b><span><?= h($row['text']) ?></span><?php if ($i === $last): ?><svg class="pen" viewBox="0 0 100 40" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M8 6 Q50 -3 93 6 Q100 20 92 33 Q50 43 7 33 Q-1 20 8 6"/></svg><?php if ($b['pin_label'] !== ''): ?><span class="pin"><?= h($b['pin_label']) ?></span><?php endif; ?><?php endif; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</div></section>
<?php endif; ?>

<?php if ($S['picker'][1]): $b = $S['picker'][0]; [$sits, $cards] = picker_data($b['groups'] ?? []); if ($sits): ?>
<section class="sec" id="picker"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
  <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
  <p class="lead reveal"><?= h($b['sub']) ?></p>
  <div class="chips reveal" role="group" aria-label="What are you trying to do?">
    <?php foreach ($sits as $i => $s): ?>
    <button type="button" class="chip" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" data-group="<?= h($s['slug']) ?>" data-names="<?= h(implode(', ', $s['names'])) ?>"><?= h($s['name']) ?></button>
    <?php endforeach; ?>
  </div>
  <p class="sr-only" aria-live="polite" id="picker-live"></p>
  <div class="picker-grid">
    <?php foreach ($cards as $c): ?>
    <article class="fw-card card" data-groups="<?= h(implode(' ', $c['groups'])) ?>">
      <p class="fw-tags"><?php foreach ($c['labels'] as $l): ?><span><?= h($l) ?></span><?php endforeach; ?></p>
      <h3><?= h($c['name']) ?></h3>
      <?php if ($c['why'] !== ''): ?><p><?= h($c['why']) ?></p><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; endif; ?>

<?php if ($S['coach'][1]): $b = $S['coach'][0]; ?>
<section class="sec sec--soft" id="coach"><div class="wrap coach-grid">
  <div>
    <?php if ($b['intro_line'] !== ''): ?><p class="coach-intro reveal"><?= h($b['intro_line']) ?></p><?php endif; ?>
    <p class="pill reveal"><span class="dot"></span><?= h($b['badge']) ?></p>
    <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
    <p class="lead reveal"><?= h($b['sub']) ?></p>
    <?php if ($pts = lines($b['points'])): ?><ul class="ticks reveal"><?php foreach ($pts as $pt): ?><li><?= icon('check', 18) ?><?= h($pt) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ($b['cta_label'] !== ''): ?><a class="btn btn--lg reveal" href="<?= h($b['cta_url']) ?>" data-track="cta_coach"><?= h($b['cta_label']) ?></a><?php endif; ?>
  </div>
  <?php if (!empty($b['chat'])): ?>
  <div class="chat glass reveal" data-chat>
    <p class="chat-head"><span class="coach-dot"></span><b>AI coach</b><span>Porter's Five Forces</span></p>
    <div class="chat-body">
      <?php foreach ($b['chat'] as $m): $u = ($m['who'] ?? '') === 'user'; ?>
      <p class="bubble <?= $u ? 'bubble--user' : 'bubble--bot' ?>"><span class="sr-only"><?= $u ? 'You:' : 'Coach:' ?> </span><?= h($m['text']) ?></p>
      <?php endforeach; ?>
      <p class="typing" aria-hidden="true"><i></i><i></i><i></i></p>
    </div>
  </div>
  <?php endif; ?>
</div></section>
<?php endif; ?>

<?php if ($S['how'][1]): $b = $S['how'][0]; ?>
<section class="sec sec--soft" id="how"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
  <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
  <ol class="steps reveal">
    <?php foreach ($b['items'] as $i => $c): ?>
    <li class="step"><span class="step-n"><?= $i + 1 ?></span><h3><?= h($c['title']) ?></h3><p><?= h($c['body']) ?></p></li>
    <?php endforeach; ?>
  </ol>
</div></section>
<?php endif; ?>

<?php if ($S['library'][1]): $b = $S['library'][0];
  $ex = array_values(array_filter(lines($b['examples']), fn($l) => !str_starts_with($l, '+'))); ?>
<section class="sec" id="frameworks"><div class="wrap">
  <div class="lib-head">
    <div>
      <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
      <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
      <p class="lead reveal"><?= h($b['sub']) ?></p>
    </div>
    <div class="lib-counts reveal">
      <div><b data-count><?= h($b['count_frameworks']) ?></b><span>frameworks</span></div>
      <div><b data-count><?= h($b['count_categories']) ?></b><span>categories</span></div>
    </div>
  </div>
  <?php if (!empty($b['cats'])): ?><ul class="cats reveal"><?php foreach ($b['cats'] as $c): ?><li><?= h($c['name']) ?> <b><?= h($c['count']) ?></b></li><?php endforeach; ?></ul><?php endif; ?>
</div>
  <?php if ($ex): ?>
  <div class="ticker" data-loop>
    <div class="ticker-track"><?php foreach ($ex as $e): ?><span><?= h($e) ?></span><?php endforeach; ?></div>
    <div class="ticker-track" aria-hidden="true"><?php foreach ($ex as $e): ?><span><?= h($e) ?></span><?php endforeach; ?></div>
  </div>
  <?php endif; ?>
</section>
<?php endif; ?>
<?php if ($S['social_proof'][1] && !empty($S['social_proof'][0]['items'])): $b = $S['social_proof'][0]; ?>
<section class="sec sec--soft" id="proof"><div class="wrap">
  <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
  <div class="quotes">
    <?php foreach ($b['items'] as $q): if (trim((string)$q['quote']) === '') continue; ?>
    <figure class="card reveal"><blockquote><?= h($q['quote']) ?></blockquote><figcaption><b><?= h($q['name']) ?></b><?php if ($q['role'] !== ''): ?> · <?= h($q['role']) ?><?php endif; ?></figcaption></figure>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($S['pricing'][1]): $b = $S['pricing'][0];
  $plans = array_values(array_filter($b['plans'] ?? [], fn($p) => trim((string)($p['name'] ?? '')) !== ''));
  $has_annual = (bool)array_filter($plans, fn($p) => trim((string)($p['price_annual'] ?? '')) !== ''); ?>
<section class="sec" id="pricing"><div class="wrap">
  <div class="center">
    <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
    <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
    <p class="lead reveal"><?= h($b['sub']) ?></p>
    <?php if ($has_annual): ?>
    <div class="billing reveal" role="group" aria-label="Billing period">
      <button type="button" aria-pressed="true" data-billing="monthly"><?= h($b['label_monthly']) ?></button>
      <button type="button" aria-pressed="false" data-billing="annual"><?= h($b['label_annual']) ?></button>
    </div>
    <?php endif; ?>
  </div>
  <div class="plans">
    <?php foreach ($plans as $p): $feat = !empty($p['featured']); $annual = trim((string)($p['price_annual'] ?? '')); ?>
    <article class="plan card reveal<?= $feat ? ' plan--featured' : '' ?>">
      <?php if ($feat): ?><p class="plan-flag">Most popular</p><?php endif; ?>
      <h3><?= h($p['name']) ?></h3>
      <p class="plan-desc"><?= h($p['desc']) ?></p>
      <p class="plan-price"><span class="price" data-monthly="<?= h($p['price']) ?>"<?= $annual !== '' ? ' data-annual="' . h($annual) . '"' : '' ?>><?= h($p['price']) ?></span> <span class="unit"><?= h($p['unit']) ?></span></p>
      <p class="annual-note" data-note="<?= h($p['annual_note'] ?? '') ?>" hidden></p>
      <a class="btn<?= $feat ? '' : ' btn--ghost' ?> plan-cta" href="<?= h($p['cta_url']) ?>" data-track="cta_plan_<?= h(slugify($p['name'])) ?>"><?= h($p['cta_label']) ?></a>
      <?php if ($fs = lines((string)$p['features'])): ?><ul class="ticks"><?php foreach ($fs as $f): ?><li><?= icon('check', 16) ?><?= h($f) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
  <?php if ($b['addons'] !== ''): ?><p class="addons reveal"><?= h($b['addons']) ?></p><?php endif; ?>
  <?php if ($b['ent_title'] !== ''): ?>
  <div class="enterprise card reveal">
    <div><h3><?= h($b['ent_title']) ?></h3><p><?= h($b['ent_body']) ?></p></div>
    <?php if ($b['ent_cta_label'] !== ''): ?><a class="btn btn--dark" href="<?= h($b['ent_cta_url']) ?>" data-track="cta_enterprise"><?= h($b['ent_cta_label']) ?></a><?php endif; ?>
  </div>
  <?php endif; ?>
</div></section>
<?php endif; ?>

<?php if ($faq_items): $b = $S['faq'][0]; ?>
<section class="sec sec--soft" id="faq"><div class="wrap faq-grid">
  <div>
    <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p>
    <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
  </div>
  <div class="faq-list">
    <?php foreach ($faq_items as $f): ?>
    <details class="reveal"><summary><?= h($f['q']) ?><span class="plus" aria-hidden="true"></span></summary><div class="faq-a"><p><?= h($f['a']) ?></p></div></details>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($S['cta'][1]): $b = $S['cta'][0]; ?>
<section class="final" id="final">
  <div class="hero-bg" aria-hidden="true" data-loop>
    <span class="glow glow--1" style="width:420px;height:340px;left:8%;top:10%"></span>
    <span class="glow glow--2" style="width:360px;height:300px;right:10%;top:30%"></span>
  </div>
  <div class="wrap final-inner">
    <?php if ($b['takeaway'] !== ''): ?><p class="takeaway reveal"><?= h($b['takeaway']) ?></p><?php endif; ?>
    <h2 class="display reveal"><?= h($b['headline']) ?></h2>
    <p class="lead reveal"><?= h($b['sub']) ?></p>
    <a class="btn btn--lg magnetic reveal" href="<?= h($b['cta_url']) ?>" data-track="cta_final"><?= h($b['cta_label']) ?></a>
  </div>
</section>
<?php endif; ?>
<a class="sticky-cta" id="stickycta" href="<?= h($hero['cta_url']) ?>" data-track="cta_sticky"><?= h($hero['cta_label']) ?></a>
