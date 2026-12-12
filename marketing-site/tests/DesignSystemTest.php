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
test('footer links only legal pages that exist', function () {
    $h = render_home();
    foreach (['/privacy', '/terms', '/cookies', '/accessibility'] as $p) assert_contains("href=\"$p\"", $h);
    foreach (['/press', '/legal'] as $p) assert_not_contains("href=\"$p\"", $h);
    assert_contains('id="cc-open"', $h);
});
test('palette tokens', function () {
    foreach (['--accent:#444ce7', '--ink:#101828', '--bg:#ffffff'] as $t) assert_contains($t, str_replace(' ', '', css()));
});
