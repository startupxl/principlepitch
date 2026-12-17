<?php
test('picker buttons accessible', function () {
    $x = xp(render_home());
    $chips = $x->query('//*[@id="picker"]//button[contains(@class,"chip")]');
    assert_same(5, $chips->length);
    assert_same('true', $chips->item(0)->getAttribute('aria-pressed'));
    assert_same(1, $x->query('//*[@id="picker"]//*[@aria-live="polite"]')->length);
});
test('picker cards unique and grouped', function () {
    $x = xp(render_home());
    $names = array_map(fn($n) => trim($n->textContent), iterator_to_array($x->query('//*[@id="picker"]//*[contains(@class,"fw-card")]//h3')));
    assert_same(15, count($names));
    assert_same(count($names), count(array_unique($names)));
});
test('picker hidden when empty', function () {
    assert_same(0, xp(render_home(['home/picker' => ['data' => ['groups' => []], 'visible' => true]]))->query('//*[@id="picker"]')->length);
});
test('picker merges a framework listed in two situations', function () {
    $groups = [['situation' => 'Decide', 'frameworks' => "SWOT Analysis | a\nRICE | b"], ['situation' => 'Plan', 'frameworks' => "SWOT Analysis | c"]];
    $x = xp(render_home(['home/picker' => ['data' => ['groups' => $groups], 'visible' => true]]));
    $cards = $x->query('//*[@id="picker"]//*[contains(@class,"fw-card")]');
    assert_same(2, $cards->length);
    assert_same('decide plan', $cards->item(0)->getAttribute('data-groups'));
});
test('picker skips situations with no name', function () {
    $groups = [['situation' => '', 'frameworks' => 'RICE | b'], ['situation' => 'Plan', 'frameworks' => 'RICE | c']];
    assert_same(1, xp(render_home(['home/picker' => ['data' => ['groups' => $groups], 'visible' => true]]))->query('//*[@id="picker"]//button')->length);
});
test('picker slugs stay unique for non-latin names', function () {
    $groups = [['situation' => 'Décider', 'frameworks' => 'RICE | b'], ['situation' => '決める', 'frameworks' => 'SWOT Analysis | c'], ['situation' => '計画', 'frameworks' => '5 Whys | d']];
    $x = xp(render_home(['home/picker' => ['data' => ['groups' => $groups], 'visible' => true]]));
    $slugs = array_map(fn($n) => $n->getAttribute('data-group'), iterator_to_array($x->query('//*[@id="picker"]//button')));
    assert_same(3, count(array_unique($slugs)));
});
