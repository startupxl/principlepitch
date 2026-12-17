<?php
test('no Instrument Serif anywhere', function () {
    assert_not_contains('Instrument Serif', css() . render_home());
});
test('theme colour is white', function () {
    assert_contains('<meta name="theme-color" content="#ffffff">', render_home());
});
test('css hidden states scoped to js', function () {
    foreach (css_rules_with('opacity:0') as $selector) {
        assert_true(str_starts_with($selector, '.js'), "unscoped hidden state: $selector");
    }
});
test('reduced motion block present', function () {
    assert_true((bool)preg_match('/@media\s*\(prefers-reduced-motion:\s*reduce\)\s*\{[^@]*animation:\s*none/s', css()), 'reduced-motion block disables animations');
});
test('footer always links every essential page in the right column', function () {
    $x = xp(render_home());
    foreach (['about', 'contact'] as $p) assert_same(1, $x->query("//footer//div[h3='Company']/a[@href='/$p']")->length, "company/$p");
    foreach (['privacy', 'terms', 'refunds', 'shipping', 'cookies', 'accessibility', 'credits'] as $p) assert_same(1, $x->query("//footer//div[h3='Legal']/a[@href='/$p']")->length, "legal/$p");
    assert_contains('id="cc-open"', $x->document->saveHTML());
});
test('palette tokens', function () {
    foreach (['--accent:#444ce7', '--ink:#101828', '--bg:#ffffff'] as $t) assert_contains($t, str_replace(' ', '', css()));
});
