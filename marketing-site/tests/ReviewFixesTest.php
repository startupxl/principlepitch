<?php
/** Rules for a selector, comments stripped: all declaration blocks whose selector list contains $sel. */
function css_blocks_for(string $css, string $sel): string {
    $css = preg_replace('#/\*.*?\*/#s', '', $css);
    preg_match_all('/([^{}]+)\{([^{}]*)\}/', $css, $m, PREG_SET_ORDER);
    $out = '';
    foreach ($m as [, $s, $d]) foreach (array_map('trim', explode(',', $s)) as $one) if ($one === $sel) $out .= $d . ';';
    return $out;
}
test('demo board clips scattered notes so phones never scroll sideways', function () {
    $d = css_blocks_for(file_get_contents(ROOT_DIR . '/assets/css/home.css'), '.demo-board');
    assert_true((bool)preg_match('/overflow:\s*(clip|hidden)/', $d), 'overflow clip on .demo-board');
});
test('home start states wait for home.js, not just site.js', function () {
    $css = preg_replace('#/\*.*?\*/#s', '', file_get_contents(ROOT_DIR . '/assets/css/home.css'));
    $css = preg_replace('/@keyframes[^{]+\{(?:[^{}]*\{[^{}]*\})*[^{}]*\}/', '', $css);
    preg_match_all('/([^{}]+)\{([^{}]*)\}/', $css, $m, PREG_SET_ORDER);
    foreach ($m as [, $sel, $decl]) {
        if (!preg_match('/opacity:\s*0(?![.\d])|display:\s*none|scale\(0\)|scaleX\(0\)|stroke-dashoffset:\s*1/', $decl)) continue;
        foreach (array_map('trim', explode(',', $sel)) as $s) {
            if (str_starts_with($s, '@media') || str_starts_with($s, '.js ')) assert_true(!str_starts_with($s, '.js '), "home state scoped to .js instead of .js-home: $s");
        }
    }
    assert_contains("classList.add('js-home')", file_get_contents(ROOT_DIR . '/assets/js/home.js'));
});
test('admin text cannot close the json-ld script', function () {
    $h = render_home(['home/faq' => ['data' => ['items' => [['q' => 'Q?', 'a' => 'x </script><h1>INJECTED</h1>']]], 'visible' => true]]);
    assert_not_contains('<h1>INJECTED</h1>', $h);
    assert_same(1, xp($h)->query('//h1')->length);
});
test('htaccess prefers index.php', function () {
    assert_true((bool)preg_match('/^DirectoryIndex index\.php/m', file_get_contents(ROOT_DIR . '/.htaccess')), 'DirectoryIndex index.php');
});
test('csp allows clarity loader and ga4 regional endpoints', function () {
    $c = csp('n0nce');
    preg_match("/script-src ([^;]+)/", $c, $s); preg_match("/connect-src ([^;]+)/", $c, $k); preg_match("/img-src ([^;]+)/", $c, $i);
    assert_contains('https://*.clarity.ms', $s[1]);
    assert_contains("'nonce-n0nce'", $s[1]);
    foreach (['https://*.google-analytics.com', 'https://*.analytics.google.com', 'https://*.googletagmanager.com'] as $host) { assert_contains($host, $k[1]); assert_contains($host, $i[1]); }
});
test('phone menu has a log in link', function () {
    assert_same(1, xp(render_home())->query('//*[@id="navlinks"]//a[contains(@href,"/login")]')->length);
});
