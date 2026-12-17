<?php
require_once APP_DIR . '/lib/mcp.php';
$site = setting('site_name', 'Principle Pitch');
$url = base_url();
$canon = $url . ($path === '/' ? '/' : $path);
$og = (string)setting('og_image', '/assets/img/og.png');
if (str_starts_with($og, '/')) $og = $url . $og;
$sameAs = array_values(array_filter((array)setting('socials', [])));
$co = company();
[$org_hero] = block('home', 'hero');
$org_desc = trim(preg_replace('/\s+/', ' ', (string)$org_hero['sub']));
$graph = [
  ['@type' => 'Organization', '@id' => $url . '/#org', 'name' => $site, 'url' => $url, 'logo' => ['@type' => 'ImageObject', 'url' => $url . '/assets/img/icon-512.png', 'width' => 512, 'height' => 512],
   'description' => $org_desc, 'email' => 'hello@principlepitch.com',
   'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'customer support', 'email' => 'hello@principlepitch.com', 'availableLanguage' => 'English'],
                      ['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => 'sales@principlepitch.com', 'availableLanguage' => 'English']]]
   + ($sameAs ? ['sameAs' => $sameAs] : [])
   + ($co['name'] !== '' ? ['parentOrganization' => array_filter(['@type' => 'Organization', 'name' => $co['name'], 'legalName' => $co['name'], 'url' => $co['url'] ?: null, 'identifier' => $co['cin'] ?: null, 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'IN']])] : []),
  ['@type' => 'WebSite', '@id' => $url . '/#site', 'url' => $url, 'name' => $site, 'publisher' => ['@id' => $url . '/#org']],
  ['@type' => 'SoftwareApplication', '@id' => $url . '/#app', 'name' => $site, 'description' => $org_desc, 'publisher' => ['@id' => $url . '/#org'], 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web', 'url' => $url,
   'offers' => !empty($offers_ld) ? $offers_ld : ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']],
];
if (!empty($faq_ld)) $graph[] = $faq_ld;
foreach (($extra_ld ?? []) as $ld) $graph[] = $ld;
$legal = published_pages();
$social_label = fn(string $u): string => ['linkedin.com' => 'LinkedIn', 'x.com' => 'X', 'twitter.com' => 'X', 'youtube.com' => 'YouTube', 'github.com' => 'GitHub', 'instagram.com' => 'Instagram', 'facebook.com' => 'Facebook', 'threads.net' => 'Threads', 'producthunt.com' => 'Product Hunt', 'crunchbase.com' => 'Crunchbase'][preg_replace('/^www\./', '', (string)parse_url($u, PHP_URL_HOST))] ?? preg_replace('/^www\./', '', (string)parse_url($u, PHP_URL_HOST));
$nav = [['#frameworks','Frameworks'],['#coach','AI Coach'],['#how','How It Works'],['#pricing','Pricing'],['#faq','FAQ']];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title) ?></title>
<meta name="description" content="<?= h($page_desc) ?>">
<meta name="robots" content="<?= h($robots) ?>">
<link rel="canonical" href="<?= h($canon) ?>">
<meta name="theme-color" content="#ffffff">
<meta property="og:type" content="website"><meta property="og:site_name" content="<?= h($site) ?>">
<meta property="og:title" content="<?= h($page_title) ?>"><meta property="og:description" content="<?= h($page_desc) ?>">
<meta property="og:url" content="<?= h($canon) ?>"><meta property="og:image" content="<?= h($og) ?>"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<?php foreach (['google_verify' => 'google-site-verification', 'bing_verify' => 'msvalidate.01'] as $k => $n): if ($v = setting($k)): ?>
<meta name="<?= $n ?>" content="<?= h($v) ?>">
<?php endif; endforeach; ?>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="manifest" href="/assets/site.webmanifest">
<link rel="describedby" type="text/plain" href="/llms.txt">
<link rel="sitemap" type="application/xml" href="/sitemap.xml">
<?php if ($path === '/' || isset($pg)): ?><link rel="alternate" type="text/markdown" href="<?= h($path === '/' ? '/index.md' : $path . '.md') ?>">
<?php endif; ?>
<link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('assets/css/site.css') ?>">
<?php foreach (($extra_css ?? []) as $css): ?><link rel="stylesheet" href="<?= asset($css) ?>">
<?php endforeach; ?>
<script type="application/ld+json" nonce="<?= nonce() ?>"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
</head>
<body class="js-off">
<div class="progress" aria-hidden="true"></div>
<a class="skip" href="#main">Skip to content</a>
<header class="nav" id="nav">
  <a class="brand" href="/"><svg width="26" height="26" viewBox="0 0 32 32" aria-hidden="true"><path d="M16 3 4 9v8c0 6 5 10 12 12 7-2 12-6 12-12V9z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M16 9v14M10 14h12M12 19h8" stroke="#444CE7" stroke-width="1.6"/></svg><span>Principle<em>Pitch</em></span><span class="sr-only"> home</span></a>
  <nav class="nav-links" aria-label="Primary" id="navlinks">
    <?php foreach ($nav as [$href, $label]): ?><a href="/<?= h($href) ?>"><?= h($label) ?></a><?php endforeach; ?>
    <a class="nav-login" href="https://app.principlepitch.com/login">Log in</a>
  </nav>
  <div class="nav-cta"><a class="link" href="https://app.principlepitch.com/login">Log in</a><a class="btn btn--sm" href="https://app.principlepitch.com/signup" data-track="cta_nav">Start free</a></div>
  <button class="burger" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="navlinks"><span></span><span></span></button>
</header>
<main id="main"><?= $content ?></main>
<footer class="foot">
  <div class="foot-grid">
    <div><a class="brand" href="/"><span>Principle<em>Pitch</em></span></a><p class="muted">Structure your thinking. Decide with clarity.</p></div>
    <div><h3>Product</h3><a href="/#frameworks">Frameworks</a><a href="/#coach">AI Coach</a><a href="/#how">How It Works</a><a href="/#pricing">Pricing</a></div>
    <div><h3>Company</h3><?php foreach ($legal as $lp) if ($lp['group'] === 'company'): ?><a href="/<?= h($lp['slug']) ?>"><?= h($lp['nav']) ?></a><?php endif; ?><a href="/#faq">FAQ</a><?php foreach ($sameAs as $sl): ?><a href="<?= h($sl) ?>" rel="me noopener" target="_blank"><?= h($social_label($sl)) ?></a><?php endforeach; ?></div>
    <div><h3>Legal</h3><?php foreach ($legal as $lp) if ($lp['group'] === 'legal'): ?><a href="/<?= h($lp['slug']) ?>"><?= h($lp['nav']) ?></a><?php endif; ?><button type="button" class="linkbtn" id="cc-open">Cookie preferences</button></div>
  </div>
  <p class="copy">© <?= date('Y') ?> <?= h($site) ?><?php if ($co['name'] !== ''): ?>, a product of <?php if ($co['url'] !== ''): ?><a class="inline" href="<?= h($co['url']) ?>"><?= h($co['name']) ?></a><?php else: ?><?= h($co['name']) ?><?php endif; ?><?php if ($co['cin'] !== ''): ?> (CIN <?= h($co['cin']) ?>)<?php endif; ?><?php endif; ?>. All rights reserved.</p>
</footer>
<div class="consent" id="consent" role="dialog" aria-label="Cookie preferences" hidden>
  <p>We use optional analytics cookies to improve the site. Nothing loads until you choose.</p>
  <div><button class="btn btn-sm btn-ghost" id="cc-reject" type="button">Reject</button><button class="btn btn-sm" id="cc-accept" type="button">Accept</button></div>
</div>
<script nonce="<?= nonce() ?>">window.PP={ga:<?= json_encode((string)setting('ga4_id', '')) ?>,clarity:<?= json_encode((string)setting('clarity_id', '')) ?>,nonce:<?= json_encode(nonce()) ?>};window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('consent','default',{ad_storage:'denied',analytics_storage:'denied',ad_user_data:'denied',ad_personalization:'denied'});</script>
<script src="<?= asset('assets/js/site.js') ?>" defer></script>
<script type="application/json" id="pp-webmcp" nonce="<?= nonce() ?>"><?= json_encode(webmcp_data(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= asset('assets/js/webmcp.js') ?>" defer></script>
<?php foreach (($extra_js ?? []) as $js): ?><script src="<?= asset($js) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
