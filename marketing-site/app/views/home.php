<?php
/** Homepage (direction F). Every section reads from block(); helpers live in app/lib/view.php. */
require_once APP_DIR . '/lib/view.php';

$S = [];
foreach (['hero', 'problem', 'demo', 'picker', 'coach', 'how', 'library', 'social_proof', 'pricing', 'faq', 'cta'] as $s) $S[$s] = block('home', $s);
[$hero] = $S['hero'];

$faq_items = $S['faq'][1] ? ($S['faq'][0]['items'] ?? []) : [];
$faq_ld = $faq_items ? ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faq_items)] : null;

$page_title = 'Principle Pitch — Structure Your Thinking with 72+ Proven Frameworks';
$page_desc = 'Turn scattered thinking into structured, persuasive decisions. 72+ proven frameworks and a built-in AI coach, free to start.';
$extra_css = ['assets/css/home.css'];
$extra_js = ['assets/js/home.js'];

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
<a class="sticky-cta" id="stickycta" href="<?= h($hero['cta_url']) ?>" data-track="cta_sticky"><?= h($hero['cta_label']) ?></a>
