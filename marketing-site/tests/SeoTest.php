<?php
test('title and description lengths', function () {
    $x = xp(render_home());
    $t = $x->query('//title')->item(0)->textContent;
    $d = $x->query('//meta[@name="description"]')->item(0)->getAttribute('content');
    assert_true(mb_strlen($t) >= 30 && mb_strlen($t) <= 65, "title length " . mb_strlen($t));
    assert_true(mb_strlen($d) >= 110 && mb_strlen($d) <= 160, "description length " . mb_strlen($d));
});
test('json-ld parses and og image sized', function () {
    $h = render_home();
    assert_true(is_array(json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true)), 'json-ld parses');
    assert_contains('og:image:width" content="1200"', $h);
    assert_contains('og:image:height" content="630"', $h);
    assert_true(is_file(ROOT_DIR . '/assets/img/og.png') && is_file(ROOT_DIR . '/assets/img/icon-512.png') && is_file(ROOT_DIR . '/assets/img/apple-touch-icon.png'), 'og and icon files exist');
});
test('no in-page links to missing anchors', function () {
    $x = xp(render_home());
    foreach ($x->query('//a[starts-with(@href,"/#") or starts-with(@href,"#")]') as $a) {
        $id = ltrim(strstr($a->getAttribute('href'), '#'), '#');
        if ($id !== '') assert_same(1, $x->query("//*[@id='$id']")->length, "missing #$id");
    }
});
test('manifest lists png icons', function () {
    $m = json_decode(file_get_contents(ROOT_DIR . '/assets/site.webmanifest'), true);
    assert_true(in_array('512x512', array_column($m['icons'], 'sizes'), true), '512 icon');
});
test('preloaded font url matches the css url', function () {
    preg_match('#rel="preload" href="([^"]+inter[^"]*)"#', render_home(), $m);
    assert_true(isset($m[1]), 'preload present');
    assert_contains('url(' . $m[1] . ')', preg_replace('/url\(["\']?([^"\')]+)["\']?\)/', 'url($1)', str_replace('../', '/assets/', file_get_contents(ROOT_DIR . '/assets/css/site.css'))));
});
