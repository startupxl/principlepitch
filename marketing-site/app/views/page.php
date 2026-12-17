<?php
/** Simple page (Privacy Policy, Terms). $pg comes from site_page(); the body is safe Markdown (md() escapes first). */
$ld_type = ['about' => 'AboutPage', 'contact' => 'ContactPage'][$pg['slug']] ?? 'WebPage';
$extra_ld = [
  ['@type' => $ld_type, '@id' => base_url() . '/' . $pg['slug'] . '#page', 'url' => base_url() . '/' . $pg['slug'], 'name' => $pg['title'], 'description' => $pg['desc'], 'dateModified' => $pg['updated'], 'isPartOf' => ['@id' => base_url() . '/#site']] + ($ld_type !== 'WebPage' ? ['mainEntity' => ['@id' => base_url() . '/#org']] : []),
  ['@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => base_url() . '/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => $pg['title'], 'item' => base_url() . '/' . $pg['slug']],
  ]],
];
?>
<article class="legal wrap">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a> <span aria-hidden="true">/</span> <span aria-current="page"><?= h($pg['title']) ?></span></nav>
  <h1 class="h2"><?= h($pg['title']) ?></h1>
  <p class="legal-date">Last updated <time datetime="<?= h($pg['updated']) ?>"><?= h(human_date($pg['updated'])) ?></time></p>
  <div class="prose"><?= md($pg['body']) ?></div>
</article>
