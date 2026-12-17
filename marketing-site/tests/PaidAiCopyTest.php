<?php
/** Owner decision (2026-12-12): AI features are paid-only. Free has no AI coach and no AI-assist actions. */
test('free plan lists no AI features; Pro and Team do', function () {
    $plans = array_column(defs()['home']['pricing']['fields']['plans'][3], 'features', 'name');
    assert_true(!preg_match('/\bAI\b/', $plans['Free']), 'Free plan mentions AI: ' . $plans['Free']);
    assert_contains('AI coach', $plans['Pro']);
    assert_contains('AI coach', $plans['Team']);
});

test('launch copy never offers AI for free', function () {
    $all = json_encode(defs(), JSON_UNESCAPED_UNICODE);
    foreach (['coach free', 'Every plan also includes optional AI', '20 AI-assist actions', 'AI-assist allowances scale with the tier'] as $bad) assert_not_contains($bad, $all);
    $f = defs()['home'];
    assert_contains('Pro and Team', $f['coach']['fields']['sub'][2]);
    assert_contains('Pro and Team', $f['pricing']['fields']['sub'][2]);
    assert_contains('Pro and Team', $f['hero']['fields']['sub'][2]);
});

test('rendered home: coach CTA points at Pro, meta description says AI is paid', function () {
    $x = xp(render_home());
    assert_same('https://app.principlepitch.com/signup?plan=pro', $x->query('//a[@data-track="cta_coach"]/@href')->item(0)?->nodeValue);
    assert_contains('AI coach on Pro and Team', $x->query('//meta[@name="description"]/@content')->item(0)->nodeValue);
});
