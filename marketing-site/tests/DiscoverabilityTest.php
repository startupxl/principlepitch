<?php
require_once APP_DIR . '/lib/seo.php';

test('robots.txt: content signal, training bots blocked by default, admin closed, sitemap', function () {
    $r = with_state([], [], [], fn() => robots_txt());
    assert_contains("User-agent: *\nContent-Signal: search=yes, ai-input=yes, ai-train=no\nAllow: /", $r);
    foreach (['/admin/', '/app/', '/install.php'] as $p) assert_contains("Disallow: $p\n", $r);
    assert_contains("User-agent: GPTBot\nDisallow: /", $r);
    assert_contains('Sitemap: http://localhost/sitemap.xml', $r);
    assert_not_contains('OAI-SearchBot', $r, 'search bots fall under * and stay allowed');
});

test('robots.txt follows the AI training setting', function () {
    $r = with_state([], ['ai_train' => true], [], fn() => robots_txt());
    assert_contains('ai-train=yes', $r);
    assert_not_contains('GPTBot', $r);
});

test('sitemap.xml: home and published legal pages, each with lastmod', function () {
    $x = with_state([], [], [], fn() => sitemap_xml());
    $doc = simplexml_load_string($x);
    assert_true($doc !== false, 'parses');
    assert_same(substr_count($x, '<loc>'), substr_count($x, '<lastmod>'), 'lastmod on every url');
    foreach (['http://localhost/', 'http://localhost/privacy', 'http://localhost/terms'] as $u) assert_contains("<loc>$u</loc>", $x);
    assert_same(10, substr_count($x, '<loc>'), 'home + 9 essential pages');
    $draft = with_state([], [], ['terms' => ['published' => false]], fn() => sitemap_xml());
    assert_contains('/terms</loc>', $draft, 'essential pages stay in the sitemap');
});

test('llms.txt follows llmstxt.org and only says what the page says', function () {
    $t = with_state([], [], [], fn() => llms_txt());
    assert_true(str_starts_with($t, "# Principle Pitch\n\n> Turn the mess in your head"), 'title then summary');
    assert_contains('## Product', $t);
    assert_contains('Free $0 / forever; Pro $19 / month; Team $39 / user / month', $t);
    assert_contains('- [Privacy Policy](http://localhost/privacy.md):', $t);
    assert_contains('(http://localhost/llms-full.txt)', $t);
    assert_true(strrpos($t, '## Optional') > strrpos($t, '## '.'App'), 'Optional section last');
    assert_contains(PRIVACY_ANSWER, $t);
});

test('llms.txt drops hidden sections and picks up edited copy', function () {
    $t = with_state(['home/coach' => ['data' => [], 'visible' => false], 'home/hero' => ['data' => ['sub' => 'Edited summary.'], 'visible' => true]], [], [], fn() => llms_txt());
    assert_not_contains('[AI coach]', $t);
    assert_contains('> Edited summary.', $t);
});

test('pages advertise llms.txt and the sitemap', function () {
    $x = xp(render_home());
    assert_same(1, $x->query('//link[@rel="describedby" and @href="/llms.txt"]')->length);
    assert_same(1, $x->query('//link[@rel="sitemap" and @href="/sitemap.xml"]')->length);
    assert_contains('rel="describedby"', link_header());
});

test('homepage Markdown mirrors the visible sections', function () {
    $m = with_state(['home/social_proof' => ['data' => [], 'visible' => false]], [], [], fn() => home_markdown_body());
    assert_true(str_starts_with($m, "# Make your next SWOT impossible to ignore.\n"), 'h1 first');
    foreach (['## The decision type picks the framework.', '### Pro: $19 / month', '### Is my data private?', PRIVACY_ANSWER, '[Get the coach with Pro](https://app.principlepitch.com/signup?plan=pro)', '[Explore the frameworks](http://localhost/#frameworks)'] as $n) assert_contains($n, $m);
    assert_not_contains('Why teams like yours', $m, 'hidden section left out');
    $hidden = with_state(['home/faq' => ['data' => [], 'visible' => false]], [], [], fn() => home_markdown_body());
    assert_not_contains('Is my data private?', $hidden);
});

test('Markdown document: frontmatter, body, then the JSON-LD from the HTML page', function () {
    $html = render_home();
    $doc = with_state([], [], [], fn() => html_to_markdown_doc($html, home_markdown_body()));
    assert_true(str_starts_with($doc, "---\ntitle: \"Principle Pitch: 72+ frameworks with an AI coach\"\ndescription: \""), 'frontmatter');
    assert_contains("image: \"http://localhost/assets/img/og.png\"\n---\n\n# Make your next", $doc);
    preg_match('/```json\n(.*)\n```\n$/s', $doc, $j);
    assert_true(isset($j[1]) && is_array(json_decode($j[1], true)), 'json-ld block parses');
    $page = with_state([], [], [], fn() => page_markdown_body(site_page('terms')));
    assert_contains('[Privacy Policy](http://localhost/privacy)', $page, 'relative links made absolute');
});

test('llms-full.txt holds the homepage and every published page', function () {
    $t = with_state([], [], [], fn() => llms_full_txt());
    assert_true(str_starts_with($t, "# Principle Pitch\n\n> "), 'title then summary');
    assert_same(1, preg_match_all('/^# /m', $t), 'one top-level heading');
    foreach (['## Privacy Policy', '## Terms of Service', '## Cookie Policy', '#### Is my data private?'] as $n) assert_contains($n, $t);
    foreach (['## Refund & Cancellation Policy', '## Shipping & Delivery Policy', '## About Principle Pitch', '## Credits & Licences'] as $n) assert_contains($n, $t);
});

test('Markdown URLs are routed and README.md stays blocked', function () {
    $ht = file_get_contents(ROOT_DIR . '/.htaccess');
    $allow = strpos($ht, 'RewriteRule ^[a-z-]+\.md$ index.php [L]'); $deny = strpos($ht, 'RewriteRule \.(sql|log|md|json|lock)$ - [F,L]');
    assert_true($allow !== false && $deny !== false && $allow < $deny, 'page .md allowed before the .md deny rule');
    assert_contains("#^/[a-z-]+\\.md$#", file_get_contents(ROOT_DIR . '/dev-router.php'));
    foreach (array_keys(page_defaults()) as $slug) assert_true((bool)preg_match('/^[a-z-]+$/', $slug), "$slug matches the .md route");
    foreach (['wants_markdown()', "header('Vary: Accept')", "case '/llms-full.txt'", 'text/markdown'] as $n) assert_contains($n, file_get_contents(ROOT_DIR . '/index.php'));
    assert_same(1, xp(render_home())->query('//link[@rel="alternate" and @type="text/markdown" and @href="/index.md"]')->length);
    assert_same(1, xp(render_legal('privacy'))->query('//link[@rel="alternate" and @type="text/markdown" and @href="/privacy.md"]')->length);
});
