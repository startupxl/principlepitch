<?php
/** Home page: every section reads from block(). */
[$hero] = block('home', 'hero');
$sections = ['stats','problem','solution','coach','how','why','library','social_proof','pricing','faq','cta'];
$B = []; foreach ($sections as $s) { $B[$s] = block('home', $s); }
$faq_items = $B['faq'][0]['items'] ?? [];
$faq_ld = ['@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faq_items)];
$GLOBALS['faq_ld'] = $faq_ld;
$page_title = 'Principle Pitch — Structure Your Thinking with 72+ Proven Frameworks';
$page_desc = 'Turn scattered thinking into structured, persuasive decisions. 72+ proven frameworks and a built-in AI coach, free to start.';
?>
<section class="hero">
  <div class="blueprint" aria-hidden="true"></div>
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="badge reveal"><span class="dot"></span><?= h($hero['badge']) ?></p>
      <h1 class="display reveal d1"><?= h($hero['headline']) ?></h1>
      <p class="lead reveal d2"><?= h($hero['sub']) ?></p>
      <div class="cta-row reveal d3">
        <a class="btn btn-lg magnetic" href="<?= h($hero['cta_url']) ?>" data-track="cta_hero"><?= h($hero['cta_label']) ?></a>
        <a class="btn btn-lg btn-ghost" href="<?= h($hero['cta2_url']) ?>"><?= h($hero['cta2_label']) ?></a>
      </div>
      <ul class="trust reveal d4"><?php foreach ($hero['trust'] as $t): ?><li><?= h($t['text']) ?></li><?php endforeach; ?></ul>
    </div>
    <div class="hero-card reveal d2" aria-hidden="true">
      <span class="mbadge b1"><?= h($hero["mock_badge1"]) ?></span><span class="mbadge b2"><?= h($hero["mock_badge2"]) ?></span>
      <div class="swot tilt">
        <div class="swot-head"><span class="mono">SWOT ANALYSIS</span><span class="mono dim">Q3 Market Position</span></div>
        <div class="swot-grid">
          <div class="q s"><b>Strengths</b><i></i><i></i><i></i></div>
          <div class="q w"><b>Weaknesses</b><i></i><i></i></div>
          <div class="q o"><b>Opportunities</b><i></i><i></i><i></i></div>
          <div class="q t"><b>Threats</b><i></i><i></i></div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($B['stats'][1]): ?>
<section class="stats"><div class="wrap stats-grid">
  <?php foreach ($B['stats'][0]['items'] as $s): if (str_contains($s['value'], '[')) continue; ?>
  <div class="stat reveal"><div class="stat-v" data-count="<?= h($s['value']) ?>"><?= h($s['value']) ?></div><div class="stat-l"><?= h($s['label']) ?></div></div>
  <?php endforeach; ?>
</div></section>
<?php endif; ?>

<?php if ($B['problem'][1]): $b = $B['problem'][0]; ?>
<section class="sec" id="problem"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <p class="sub reveal d2"><?= h($b["sub"]) ?></p>
  <div class="grid g4"><?php foreach ($b['items'] as $i => $c): ?>
    <article class="card reveal tilt" style="--i:<?= $i ?>"><span class="num mono">0<?= $i + 1 ?></span><h3><?= h($c['title']) ?></h3><p><?= h($c['body']) ?></p></article>
  <?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php if ($B['solution'][1]): $b = $B['solution'][0]; ?>
<section class="sec dark" id="solution"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <p class="sub reveal d2"><?= h($b["sub"]) ?></p>
  <div class="grid g4"><?php foreach ($b['items'] as $c): ?>
    <article class="card card-dark reveal tilt"><h3><?= h($c['title']) ?></h3><ul class="ticks"><?php foreach (lines($c['points']) as $p): ?><li><?= h($p) ?></li><?php endforeach; ?></ul></article>
  <?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php if ($B['coach'][1]): $b = $B['coach'][0]; ?>
<section class="sec" id="coach"><div class="wrap split">
  <div>
    <p class="badge reveal"><span class="dot"></span><?= h($b['badge']) ?></p>
    <h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
    <p class="sub reveal d2"><?= h($b["sub"]) ?></p>
    <ul class="ticks big reveal d2"><?php foreach (lines($b['points']) as $p): ?><li><?= h($p) ?></li><?php endforeach; ?></ul>
    <a class="btn reveal d3" href="<?= h($b['cta_url']) ?>" data-track="cta_coach"><?= h($b['cta_label']) ?></a>
  </div>
  <div class="chat reveal d2" aria-hidden="true">
    <?php foreach ($b['chat'] as $m): $you = ($m['who'] ?? 'bot') === 'user'; ?>
    <div class="msg <?= $you ? 'you' : 'ai' ?>"><?php if (!$you): ?><span class="mono dim">AI Coach</span><?php endif; ?><?= h($m['text']) ?></div>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($B['how'][1]): $b = $B['how'][0]; ?>
<section class="sec alt" id="how"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <ol class="steps"><?php foreach ($b['items'] as $i => $c): ?>
    <li class="step reveal"><span class="step-n"><?= $i + 1 ?></span><div><h3><?= h($c['title']) ?></h3><p><?= h($c['body']) ?></p></div></li>
  <?php endforeach; ?></ol>
</div></section>
<?php endif; ?>

<?php if ($B['why'][1]): $b = $B['why'][0]; ?>
<section class="sec" id="why"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <div class="grid g3"><?php foreach ($b['items'] as $c): ?>
    <article class="card reveal tilt"><h3><?= h($c['title']) ?></h3><p><?= h($c['body']) ?></p></article>
  <?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php if ($B['library'][1]): $b = $B['library'][0]; ?>
<section class="sec dark" id="frameworks"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <p class="sub reveal d2"><?= h($b["sub"]) ?></p>
  <div class="cats reveal"><?php foreach ($b['cats'] as $c): ?><span class="cat"><?= h($c['name']) ?> <b><?= h($c['count']) ?></b></span><?php endforeach; ?></div>
  <div class="examples reveal"><?php foreach (lines($b['examples']) as $e): ?><span class="pill"><?= h($e) ?></span><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php if ($B['social_proof'][1] && $B['social_proof'][0]['items']): $b = $B['social_proof'][0]; ?>
<section class="sec" id="proof"><div class="wrap">
  <h2 class="h2 reveal"><?= h($b['headline']) ?></h2>
  <div class="grid g3"><?php foreach ($b['items'] as $c): ?>
    <figure class="card reveal"><blockquote><?= h($c['quote']) ?></blockquote><figcaption><?= h($c['name']) ?> · <?= h($c['role']) ?></figcaption></figure>
  <?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php if ($B['pricing'][1]): $b = $B['pricing'][0]; ?>
<section class="sec alt" id="pricing"><div class="wrap">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <p class="sub reveal d2"><?= h($b["sub"]) ?></p>
  <div class="grid g3 pricing"><?php foreach ($b['plans'] as $p): ?>
    <article class="plan reveal tilt <?= $p['featured'] ? 'featured' : '' ?>">
      <?php if ($p['featured']): ?><span class="pop">Most popular</span><?php endif; ?>
      <h3><?= h($p['name']) ?></h3>
      <p class="pdesc"><?= h($p["desc"] ?? "") ?></p>
      <div class="price<?= strlen($p['price']) > 5 ? ' long' : '' ?>"><?= h($p['price']) ?><small><?= h($p['unit']) ?></small></div>
      <ul class="ticks"><?php foreach (lines($p['features']) as $f): ?><li><?= h($f) ?></li><?php endforeach; ?></ul>
      <a class="btn <?= $p['featured'] ? '' : 'btn-ghost' ?>" href="<?= h($p['cta_url']) ?>" data-track="cta_plan_<?= h(slugify($p['name'])) ?>"><?= h($p['cta_label']) ?></a>
    </article>
  <?php endforeach; ?></div>
  <p class="muted center reveal"><?= h($b['addons']) ?></p>
  <div class="ent reveal"><div><h3><?= h($b['ent_title']) ?></h3><p><?= h($b['ent_body']) ?></p></div><a class="btn btn-ghost" href="<?= h($b['ent_cta_url']) ?>" data-track="cta_enterprise"><?= h($b['ent_cta_label']) ?></a></div>
</div></section>
<?php endif; ?>

<?php if ($B['faq'][1]): $b = $B['faq'][0]; ?>
<section class="sec" id="faq"><div class="wrap narrow">
  <p class="eyebrow reveal"><?= h($b['eyebrow']) ?></p><h2 class="h2 reveal d1"><?= h($b['headline']) ?></h2>
  <?php foreach ($b['items'] as $f): ?>
  <details class="faq reveal"><summary><?= h($f['q']) ?></summary><p><?= h($f['a']) ?></p></details>
  <?php endforeach; ?>
</div></section>
<?php endif; ?>

<?php if ($B['cta'][1]): $b = $B['cta'][0]; ?>
<section class="final"><div class="blueprint" aria-hidden="true"></div><div class="wrap center">
  <h2 class="display reveal"><?= h($b['headline']) ?></h2>
  <p class="lead reveal d1" style="margin:0 auto 32px"><?= h($b["sub"]) ?></p>
  <a class="btn btn-lg magnetic reveal d1" href="<?= h($b['cta_url']) ?>" data-track="cta_final"><?= h($b['cta_label']) ?></a>
</div></section>
<?php endif; ?>
<a class="sticky-cta" id="stickycta" href="<?= h($hero['cta_url']) ?>" data-track="cta_sticky">Start Free</a>
