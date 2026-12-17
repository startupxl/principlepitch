<?php
test('section order', function () {
    assert_same(['hero','problem','demo','picker','coach','how','library','social_proof','pricing','faq','cta'], array_keys(defs()['home']));
});
test('privacy answer is the approved rewrite', function () {
    $faq = array_column(defs()['home']['faq']['fields']['items'][3], 'a', 'q');
    assert_same(PRIVACY_ANSWER, $faq['Is my data private?']);
    assert_not_contains('third-party AI service', json_encode(defs()));
});
test('picker uses only known framework names', function () {
    foreach (defs()['home']['picker']['fields']['groups'][3] as $g)
        foreach (lines($g['frameworks']) as $l) assert_true(in_array(trim(explode('|', $l)[0]), KNOWN_FRAMEWORKS, true), "unknown: $l");
});
test('social proof hidden by default', function () {
    assert_same(0, defs()['home']['social_proof']['default_visible'] ?? 1);
});
test('hero fields for rotating headline', function () {
    $f = defs()['home']['hero']['fields'];
    assert_same(['SWOT', 'pitch', 'OKR'], array_column($f['words'][3], 'text'));
    assert_same('Make your next', $f['headline_before'][2]);
    assert_same('impossible to ignore.', $f['headline_after'][2]);
});
test('pricing has empty annual prices by default', function () {
    foreach (defs()['home']['pricing']['fields']['plans'][3] as $p) assert_same('', $p['price_annual'] ?? null, $p['name']);
});
test('every field definition is well formed', function () {
    $types = ['text','textarea','markdown','url','image','bool','datetime','select'];
    foreach (defs()['home'] as $sec => $def) foreach ($def['fields'] as $name => $f) {
        if ($f[0] === 'repeater') { foreach ($f[2] as $sn => $sf) assert_true(in_array($sf[0], $types, true), "$sec.$name.$sn"); assert_true(is_array($f[3]), "$sec.$name rows"); }
        else assert_true(in_array($f[0], $types, true) && count($f) === 3, "$sec.$name");
    }
});
