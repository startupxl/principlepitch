<?php
test('demo renders end state in markup', function () {
    $x = xp(render_home());
    assert_same(4, $x->query('//*[@id="demo"]//*[contains(@class,"structure")]/*')->length);
    assert_contains('Example', visible_text($x->query('//*[@id="demo"]')->item(0)), 'time figure labelled as example');
    assert_same(1, $x->query('//*[@id="demo"][@data-sequence]')->length);
});
test('demo hidden when section hidden', function () {
    assert_same(0, xp(render_home(['home/demo' => ['data' => [], 'visible' => false]]))->query('//*[@id="demo"]')->length);
});
test('demo sits between problem and picker', function () {
    $ids = array_map(fn($n) => $n->getAttribute('id'), iterator_to_array(xp(render_home())->query('//main/section[@id]')));
    assert_same(['top', 'problem', 'demo'], array_slice($ids, 0, 3));
});
test('home script loaded on home only once', function () {
    assert_same(1, substr_count(render_home(), 'assets/js/home.js'));
});
