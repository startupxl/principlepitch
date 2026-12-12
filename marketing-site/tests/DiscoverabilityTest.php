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
    $draft = with_state([], [], ['terms' => ['published' => false]], fn() => sitemap_xml());
    assert_not_contains('/terms</loc>', $draft);
});

test('llms.txt follows llmstxt.org and only says what the page says', function () {
    $t = with_state([], [], [], fn() => llms_txt());
    assert_true(str_starts_with($t, "# Principle Pitch\n\n> Turn the mess in your head"), 'title then summary');
    assert_contains('## Product', $t);
    assert_contains('Free $0 / forever; Pro $19 / month; Team $39 / user / month', $t);
    assert_contains('- [Privacy Policy](http://localhost/privacy):', $t);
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
