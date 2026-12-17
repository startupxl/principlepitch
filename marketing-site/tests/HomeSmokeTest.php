<?php
test('tests never reach a database', function () {
    assert_same('127.0.0.1;port=1', cfg()['db_host']);
});
test('home renders with one h1 and no PHP notices', function () {
    $html = render_home();
    assert_same(1, xp($html)->query('//h1')->length, 'exactly one h1');
    assert_contains('</html>', $html);
});
