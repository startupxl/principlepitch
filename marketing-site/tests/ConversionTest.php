<?php
function app_ld(string $h): array {
    $ld = json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true);
    return array_values(array_filter($ld['@graph'], fn($n) => $n['@type'] === 'SoftwareApplication'))[0];
}
test('offers match visible prices', function () {
    assert_same(['0', '19', '39'], array_column(app_ld(render_home())['offers'], 'price'));
});
test('offers skip non numeric price', function () {
    $plans = defs()['home']['pricing']['fields']['plans'][3]; $plans[2]['price'] = 'Custom';
    assert_same(2, count(app_ld(render_home(['home/pricing' => ['data' => ['plans' => $plans], 'visible' => true]]))['offers']));
});
test('offers fall back when pricing hidden', function () {
    $app = app_ld(render_home(['home/pricing' => ['data' => [], 'visible' => false]]));
    assert_same('0', (string)($app['offers'][0]['price'] ?? $app['offers']['price']));
});
test('toggle hidden without annual', function () {
    assert_same(0, xp(render_home())->query('//*[contains(@class,"billing")]')->length);
});
test('toggle accessible', function () {
    $plans = defs()['home']['pricing']['fields']['plans'][3];
    foreach ($plans as $i => $p) $plans[$i]['price_annual'] = ['$0', '$15', '$31'][$i];
    $x = xp(render_home(['home/pricing' => ['data' => ['plans' => $plans], 'visible' => true]]));
    assert_same(2, $x->query('//*[contains(@class,"billing")]//button[@aria-pressed]')->length);
    assert_same(1, $x->query('//*[contains(@class,"billing")]//button[@aria-pressed="true"]')->length);
});
test('faq privacy and schema', function () {
    $h = render_home();
    assert_contains(h(PRIVACY_ANSWER), $h);
    assert_contains('"FAQPage"', $h);
    assert_same(count(defs()['home']['faq']['fields']['items'][3]), xp($h)->query('//*[@id="faq"]//details/summary')->length);
});
test('final takeaway and ctas tracked', function () {
    $h = render_home();
    foreach (['cta_coach', 'cta_plan_free', 'cta_plan_pro', 'cta_plan_team', 'cta_final', 'cta_sticky'] as $id) assert_contains("data-track=\"$id\"", $h);
    assert_true(xp($h)->query('//*[contains(@class,"final")]//*[contains(@class,"takeaway")]')->length === 1, 'takeaway line present');
});
test('coach chat bubbles in markup', function () {
    $x = xp(render_home());
    assert_same(4, $x->query('//*[@id="coach"]//*[contains(@class,"bubble")]')->length);
    assert_same(2, $x->query('//*[@id="coach"]//*[contains(@class,"bubble--user")]')->length);
});
test('social proof shows only when visible with quotes', function () {
    assert_not_contains('id="proof"', render_home());
    assert_not_contains('id="proof"', render_home(['home/social_proof' => ['data' => ['items' => []], 'visible' => true]]));
    $h = render_home(['home/social_proof' => ['data' => ['items' => [['quote' => 'Great', 'name' => 'A', 'role' => 'B']]], 'visible' => true]]);
    assert_contains('id="proof"', $h);
});
test('full section order', function () {
    $ids = array_map(fn($n) => $n->getAttribute('id'), iterator_to_array(xp(render_home())->query('//main/section[@id]')));
    assert_same(['top', 'problem', 'demo', 'picker', 'coach', 'how', 'frameworks', 'pricing', 'faq', 'final'], $ids);
});
test('blank faq rows are skipped in page and schema', function () {
    $h = render_home(['home/faq' => ['data' => ['items' => [['q' => 'Real?', 'a' => 'Yes.'], ['q' => '', 'a' => '']]], 'visible' => true]]);
    assert_same(1, xp($h)->query('//*[@id="faq"]//details')->length);
    assert_same(1, substr_count($h, '"Question"'));
});
