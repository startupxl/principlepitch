<?php
declare(strict_types=1);
/** robots.txt, sitemap.xml and llms.txt, generated from the same content the pages render. */
require_once __DIR__ . '/pages.php';
require_once __DIR__ . '/view.php';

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
    $co = company();
    if ($co['name'] !== '') $out .= "$site is a product of {$co['name']}" . ($co['url'] !== '' ? " ({$co['url']})" : '') . ", a company registered in India.\n\n";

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

    $out .= "## For AI agents\n\n- [MCP endpoint]($u/mcp): read-only tools to find a framework, check plans and prices, and read any page. No sign-in.\n- [MCP server card]($u/mcp/server-card)\n\n";

    $opt = ["- [Full text of the site]($u/llms-full.txt): the homepage and every policy page as one Markdown document.",
            "- [Homepage as Markdown]($u/index.md)"];
    foreach (published_pages() as $p) $opt[] = "- [{$p['title']}]($u/{$p['slug']}.md): " . $one($p['desc']);
    $out .= "## Optional\n\n" . implode("\n", $opt) . "\n";
    return $out;
}

/** RFC 8288 Link header for HTML pages; the same links are repeated as <link> elements in the layout. */
function link_header(string $md = '/index.md'): string {
    return '</llms.txt>; rel="describedby"; type="text/plain", </sitemap.xml>; rel="sitemap"; type="application/xml", <' . $md . '>; rel="alternate"; type="text/markdown"';
}

/* ---------- Markdown versions (Accept: text/markdown, /index.md, /<page>.md) and llms-full.txt ---------- */

/** Absolute URL for a link stored in the admin ("#pricing", "/privacy", "https://…"). */
function abs_url(string $u): string {
    if ($u === '' || preg_match('~^(https?:|mailto:)~i', $u)) return $u;
    return base_url() . ($u[0] === '#' ? '/' . $u : $u);
}

/** The homepage as Markdown, from the same visible sections the HTML renders. */
function home_markdown_body(): string {
    $one = fn($s): string => trim(preg_replace('/\s+/', ' ', (string)$s));
    $link = fn($label, $url): string => trim((string)$label) !== '' && trim((string)$url) !== '' ? '[' . $one($label) . '](' . abs_url(trim((string)$url)) . ')' : '';
    $out = [];
    foreach (['hero', 'problem', 'demo', 'picker', 'coach', 'how', 'library', 'social_proof', 'pricing', 'faq', 'cta'] as $s) {
        [$b, $on] = block('home', $s);
        if (!$on) continue;
        $m = '';
        switch ($s) {
            case 'hero':
                $w = array_values(array_filter(array_map(fn($r) => trim((string)($r['text'] ?? '')), $b['words'] ?? []), 'strlen'));
                $m = '# ' . $one($b['headline_before'] . ' ' . ($w[0] ?? '') . ' ' . $b['headline_after']) . "\n\n" . $one($b['sub']) . "\n\n"
                   . implode(' · ', array_filter([$link($b['cta_label'], $b['cta_url']), $link($b['cta2_label'], $b['cta2_url'])])) . "\n\n"
                   . implode("\n", array_map(fn($r) => '- ' . $one($r['text']), array_filter($b['trust'] ?? [], fn($r) => trim((string)($r['text'] ?? '')) !== '')));
                break;
            case 'problem': case 'how':
                $m = '## ' . $one($b['headline']) . "\n\n" . (isset($b['sub']) && $b['sub'] !== '' ? $one($b['sub']) . "\n\n" : '');
                foreach ($b['items'] ?? [] as $i => $r) $m .= ($s === 'how' ? ($i + 1) . '. ' : '- ') . '**' . $one($r['title']) . '.** ' . $one($r['body']) . "\n";
                break;
            case 'demo':
                $m = '## ' . $one($b['headline']) . "\n\n" . $one($b['sub']) . "\n\n";
                foreach ($b['structure'] ?? [] as $r) $m .= '- **' . $one($r['label']) . ':** ' . $one($r['text']) . "\n";
                break;
            case 'picker':
                $m = '## ' . $one($b['headline']) . "\n\n" . $one($b['sub']) . "\n";
                foreach ($b['groups'] ?? [] as $g) {
                    if (trim((string)($g['situation'] ?? '')) === '') continue;
                    $m .= "\n### " . $one($g['situation']) . "\n\n";
                    foreach (framework_lines((string)$g['frameworks']) as $f) $m .= '- **' . $f['name'] . '**' . ($f['why'] !== '' ? ': ' . $f['why'] : '') . "\n";
                }
                break;
            case 'coach':
                $m = '## ' . $one($b['headline']) . "\n\n" . ($b['intro_line'] !== '' ? $one($b['intro_line']) . ' ' : '') . $one($b['sub']) . "\n\n"
                   . implode("\n", array_map(fn($l) => "- $l", lines((string)$b['points']))) . "\n\n" . $link($b['cta_label'], $b['cta_url']);
                break;
            case 'library':
                $m = '## ' . $one($b['headline']) . "\n\n" . $one($b['sub']) . "\n\n"
                   . implode("\n", array_map(fn($r) => '- ' . $one($r['name']) . ' (' . $one($r['count']) . ')', array_filter($b['cats'] ?? [], fn($r) => trim((string)($r['name'] ?? '')) !== '')))
                   . "\n\nExamples: " . implode(', ', lines((string)$b['examples'])) . '.';
                break;
            case 'social_proof':
                $items = array_filter($b['items'] ?? [], fn($r) => trim((string)($r['quote'] ?? '')) !== '');
                if (!$items) continue 2;
                $m = '## ' . $one($b['headline']) . "\n\n";
                foreach ($items as $r) $m .= '> ' . $one($r['quote']) . "\n>\n> — " . $one(trim(($r['name'] ?? '') . ', ' . ($r['role'] ?? ''), ', ')) . "\n\n";
                break;
            case 'pricing':
                $m = '## ' . $one($b['headline']) . "\n\n" . $one($b['sub']) . "\n";
                foreach ($b['plans'] ?? [] as $p) {
                    if (trim((string)($p['name'] ?? '')) === '') continue;
                    $m .= "\n### " . $one($p['name']) . ': ' . $one($p['price'] . ' ' . $p['unit']) . "\n\n" . ($p['desc'] !== '' ? $one($p['desc']) . "\n\n" : '')
                        . implode("\n", array_map(fn($l) => "- $l", lines((string)$p['features']))) . "\n\n" . $link($p['cta_label'], $p['cta_url']) . "\n";
                }
                if ($b['addons'] !== '') $m .= "\n" . $one($b['addons']) . "\n";
                if ($b['ent_title'] !== '') $m .= "\n### " . $one($b['ent_title']) . "\n\n" . $one($b['ent_body']) . "\n\n" . $link($b['ent_cta_label'], $b['ent_cta_url']) . "\n";
                break;
            case 'faq':
                $m = '## ' . $one($b['headline']) . "\n";
                foreach ($b['items'] ?? [] as $f) if (trim((string)($f['q'] ?? '')) !== '' && trim((string)($f['a'] ?? '')) !== '') $m .= "\n### " . $one($f['q']) . "\n\n" . $one($f['a']) . "\n";
                break;
            case 'cta':
                $m = '## ' . $one($b['headline']) . "\n\n" . $one($b['sub']) . "\n\n" . $link($b['cta_label'], $b['cta_url']);
                break;
        }
        $out[] = rtrim($m);
    }
    return implode("\n\n", $out) . "\n";
}

/** YAML frontmatter + body + the page's JSON-LD in one fenced block. JSON strings are valid YAML scalars. */
function markdown_doc(string $title, string $desc, string $body, string $jsonld = ''): string {
    $j = fn(string $s): string => json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $og = (string)setting('og_image', '/assets/img/og.png');
    return "---\ntitle: " . $j($title) . "\ndescription: " . $j($desc) . "\nimage: " . $j(abs_url($og)) . "\n---\n\n"
         . rtrim($body) . "\n" . ($jsonld !== '' ? "\n```json\n" . $jsonld . "\n```\n" : '');
}

/** Simple page body as Markdown: title, date, then the stored Markdown (absolute links). */
function page_markdown_body(array $pg): string {
    $body = preg_replace_callback('/\]\((\/[^)\s]*)\)/', fn($m) => '](' . abs_url($m[1]) . ')', $pg['body']);
    return '# ' . $pg['title'] . "\n\nLast updated: " . $pg['updated'] . "\n\n" . $body . "\n";
}

/** llms-full.txt: everything on the site as one plain Markdown document. */
function llms_full_txt(): string {
    [$hero] = block('home', 'hero');
    $out = '# ' . setting('site_name', 'Principle Pitch') . "\n\n> " . trim(preg_replace('/\s+/', ' ', $hero['sub'])) . "\n\nSource: " . base_url() . "/\n\n"
         . preg_replace('/^#( |$)/m', '##$1', preg_replace('/^(#{2,}) /m', '#$1 ', home_markdown_body()));
    foreach (published_pages() as $p) $out .= "\n## " . $p['title'] . "\n\nSource: " . base_url() . '/' . $p['slug'] . "\n\n" . preg_replace('/^(#{2,}) /m', '#$1 ', $p['body']) . "\n";
    return $out;
}

/** True when the client asked for Markdown over HTML. */
function wants_markdown(): bool {
    return (bool)preg_match('#\btext/markdown\b#i', $_SERVER['HTTP_ACCEPT'] ?? '');
}

/** Turn a rendered HTML page into its Markdown version: title, description and JSON-LD are read from the HTML. */
function html_to_markdown_doc(string $html, string $body): string {
    $dec = fn(string $s): string => html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    preg_match('#<title>(.*?)</title>#s', $html, $t);
    preg_match('#<meta name="description" content="([^"]*)"#', $html, $d);
    preg_match('#<script type="application/ld\+json"[^>]*>(.*?)</script>#s', $html, $j);
    $ld = isset($j[1]) ? json_encode(json_decode($j[1], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '';
    return markdown_doc($dec($t[1] ?? ''), $dec($d[1] ?? ''), $body, $ld ?: '');
}

/** /.well-known/security.txt (RFC 9116). */
function security_txt(): string {
    $u = base_url();
    return "Contact: mailto:hello@principlepitch.com\nExpires: " . gmdate('Y-m-d\\TH:i:s\\Z', strtotime('+1 year')) . "\nPreferred-Languages: en\n"
         . "Canonical: $u/.well-known/security.txt\nPolicy: $u/privacy\n";
}
