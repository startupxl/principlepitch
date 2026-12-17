<?php
test('h1 reads as sentence', function () {
    assert_same('Make your next SWOT impossible to ignore.', squish(visible_text(xp(render_home())->query('//h1')->item(0))));
});
test('hero without words', function () {
    $html = render_home(['home/hero' => ['data' => ['words' => []], 'visible' => true]]);
    assert_same('Make your next impossible to ignore.', squish(visible_text(xp($html)->query('//h1')->item(0))));
    assert_same(0, xp($html)->query('//*[@id="top"]//*[contains(@class,"rot")]')->length, 'no rotating track');
});
test('hero with one word is static', function () {
    $html = render_home(['home/hero' => ['data' => ['words' => [['text' => 'pitch']]], 'visible' => true]]);
    assert_same('Make your next pitch impossible to ignore.', squish(visible_text(xp($html)->query('//h1')->item(0))));
    assert_same(0, xp($html)->query('//*[@id="top"]//*[contains(@class,"rot--")]')->length, 'no animated track');
});
test('hero loops are pausable', function () {
    assert_true(xp(render_home())->query('//*[@id="top"]//*[@data-loop]')->length >= 2, 'word track and card stack carry data-loop');
});
test('primary ctas tracked', function () {
    $h = render_home();
    foreach (['cta_nav', 'cta_hero', 'cta_hero_secondary'] as $id) assert_contains("data-track=\"$id\"", $h);
});
test('library counts and ticker', function () {
    $x = xp(render_home());
    assert_same(2, $x->query('//*[@id="frameworks"]//*[@data-count]')->length);
    assert_same(1, $x->query('//*[@id="frameworks"]//*[contains(@class,"ticker")]//*[@aria-hidden="true"]')->length, 'duplicate ticker track is aria-hidden');
});
test('problem and how sections render', function () {
    $x = xp(render_home());
    assert_same(4, $x->query('//*[@id="problem"]//article')->length);
    assert_same(3, $x->query('//*[@id="how"]//li')->length);
});
test('admin text is escaped', function () {
    $h = render_home(['home/hero' => ['data' => ['badge' => '<script>alert(1)</script>'], 'visible' => true]]);
    assert_not_contains('<script>alert(1)</script>', $h);
});
