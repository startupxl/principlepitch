<?php
declare(strict_types=1);
/** robots.txt, sitemap.xml and llms.txt, generated from the same content the pages render. */
require_once __DIR__ . '/pages.php';

/** Crawlers that collect text to train AI models (not search or answer engines). Blocked unless Settings allows AI training. */
const AI_TRAINING_BOTS = ['GPTBot', 'ClaudeBot', 'CCBot', 'Google-Extended', 'Applebot-Extended', 'Bytespider', 'meta-externalagent'];

function robots_txt(): string {
    $train = (bool)setting('ai_train');
    $out = "User-agent: *\nContent-Signal: search=yes, ai-input=yes, ai-train=" . ($train ? 'yes' : 'no') . "\nAllow: /\n"
         . "Disallow: /admin/\nDisallow: /app/\nDisallow: /install.php\nDisallow: /thank-you\n";
    if (!$train) foreach (AI_TRAINING_BOTS as $bot) $out .= "\nUser-agent: $bot\nDisallow: /\n";
    return $out . "\nSitemap: " . base_url() . "/sitemap.xml\n";
}

/** Date the homepage copy last changed: newest saved section, else the launch copy file. */
function home_lastmod(): string {
    $d = date('Y-m-d', (int)filemtime(APP_DIR . '/lib/defs.json'));
    try { $m = q('SELECT MAX(updated_at) m FROM blocks')->fetch()['m'] ?? null; if ($m) $d = max($d, substr($m, 0, 10)); } catch (Throwable $e) {}
    return $d;
}

function sitemap_xml(): string {
    $u = base_url();
    $urls = [[$u . '/', home_lastmod(), $u . '/assets/img/og.png']];
    foreach (published_pages() as $p) $urls[] = [$u . '/' . $p['slug'], $p['updated'], null];
    $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
       . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
    foreach ($urls as [$loc, $mod, $img]) {
        $x .= '<url><loc>' . h($loc) . '</loc><lastmod>' . h($mod) . '</lastmod>'
            . ($img ? '<image:image><image:loc>' . h($img) . '</image:loc></image:image>' : '') . "</url>\n";
    }
    return $x . "</urlset>\n";
}

/** llms.txt (llmstxt.org): built from the visible homepage sections, so it never claims more than the page. */
function llms_txt(): string {
    $u = base_url();
    $site = (string)setting('site_name', 'Principle Pitch');
    $one = fn(string $s): string => trim(preg_replace('/\s+/', ' ', $s));
    $sec = fn(string $s): array => block('home', $s);

    [$hero] = $sec('hero');
    $out = "# $site\n\n> " . $one($hero['sub']) . "\n\n";

    $links = [];
    [$lib, $libOn] = $sec('library');
    if ($libOn) $links[] = "- [Framework library]($u/#frameworks): " . $one($lib['headline'] . ' ' . $lib['sub']);
    [$coach, $coachOn] = $sec('coach');
    if ($coachOn) $links[] = "- [AI coach]($u/#coach): " . $one($coach['sub']);
    [$how, $howOn] = $sec('how');
    if ($howOn) $links[] = "- [How it works]($u/#how): " . $one(implode(' ', array_map(fn($i) => $i['title'] . '.', $how['items'] ?? [])));
    [$pr, $prOn] = $sec('pricing');
    if ($prOn) {
        $plans = [];
        foreach ($pr['plans'] ?? [] as $p) if (trim((string)($p['name'] ?? '')) !== '') $plans[] = $one($p['name'] . ' ' . $p['price'] . ' ' . $p['unit']);
        $links[] = "- [Pricing]($u/#pricing): " . implode('; ', $plans) . '. ' . $one($pr['sub']);
    }
    [$faq, $faqOn] = $sec('faq');
    if ($faqOn && ($qs = array_filter(array_column($faq['items'] ?? [], 'q')))) $links[] = "- [FAQ]($u/#faq): " . $one(implode(' ', $qs));
    if ($links) $out .= "## Product\n\n" . implode("\n", $links) . "\n\n";

    if ($faqOn && $faq['items']) {
        $out .= "## Questions and answers\n\n";
        foreach ($faq['items'] as $f) if (trim((string)($f['q'] ?? '')) !== '' && trim((string)($f['a'] ?? '')) !== '') $out .= '- **' . $one($f['q']) . '** ' . $one($f['a']) . "\n";
        $out .= "\n";
    }

    $out .= "## App\n\n- [Sign up](https://app.principlepitch.com/signup): create an account. The Free plan needs no card.\n- [Log in](https://app.principlepitch.com/login)\n\n";

    $legal = array_map(fn($p) => "- [{$p['title']}]($u/{$p['slug']}): " . $one($p['desc']), published_pages());
    if ($legal) $out .= "## Optional\n\n" . implode("\n", $legal) . "\n";
    return $out;
}

/** RFC 8288 Link header for HTML pages; the same links are repeated as <link> elements in the layout. */
function link_header(): string {
    return '</llms.txt>; rel="describedby"; type="text/plain", </sitemap.xml>; rel="sitemap"; type="application/xml"';
}
