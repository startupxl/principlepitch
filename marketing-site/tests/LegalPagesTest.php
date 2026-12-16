<?php
test('privacy page renders with one h1, good meta and breadcrumbs', function () {
    $h = render_legal('privacy');
    assert_true($h !== null, 'privacy renders');
    $x = xp($h);
    assert_same(1, $x->query('//h1')->length);
    assert_same('Privacy Policy', trim($x->query('//h1')->item(0)->textContent));
    $t = $x->query('//title')->item(0)->textContent; $d = $x->query('//meta[@name="description"]/@content')->item(0)->nodeValue;
    assert_true(mb_strlen($t) >= 30 && mb_strlen($t) <= 65, 'title length ' . mb_strlen($t));
    assert_true(mb_strlen($d) >= 110 && mb_strlen($d) <= 160, 'description length ' . mb_strlen($d));
    assert_same('http://localhost/privacy', $x->query('//link[@rel="canonical"]/@href')->item(0)->nodeValue);
    $ld = json_decode($x->query('//script[@type="application/ld+json"]')->item(0)->textContent, true);
    assert_true(in_array('BreadcrumbList', array_column($ld['@graph'], '@type'), true), 'BreadcrumbList');
    assert_same(1, $x->query('//nav[@aria-label="Breadcrumb"]')->length);
});

test('privacy copy matches the approved FAQ answer and says AI is paid-only', function () {
    $text = squish(visible_text(xp(render_legal('privacy'))->query('//main')->item(0)));
    assert_contains(PRIVACY_ANSWER, $text);
    assert_contains('AI-assist actions are available on Pro and Team plans only', $text);
    assert_contains("isn't used to train their models", $text);
    assert_not_contains('third-party AI service', $text);
});

test('terms page renders and says the Free plan has no AI features', function () {
    $x = xp(render_legal('terms'));
    assert_same('Terms of Service', trim($x->query('//h1')->item(0)->textContent));
    $text = squish(visible_text($x->query('//main')->item(0)));
    assert_contains("Free costs nothing and doesn't include AI features", $text);
    assert_true($x->query('//main//a[@href="/privacy"]')->length >= 1, 'links to privacy');
    assert_true($x->query('//main//a[@href="mailto:hello@principlepitch.com"]')->length >= 1, 'mailto links render');
});

test('saved page text is escaped; essential pages can never be hidden or blanked', function () {
    $h = render_legal('privacy', ['privacy' => ['body' => "## Hi\n\n<script>alert(1)</script> [x](javascript:alert(1))", 'updated' => '2027-01-05']]);
    assert_not_contains('<script>alert(1)', $h);
    assert_not_contains('href="javascript:', $h);
    assert_contains('5 January 2027', $h);
    assert_true(render_legal('privacy', ['privacy' => ['published' => false]]) !== null, 'a saved draft flag is ignored');
    assert_contains('Who we are', render_legal('privacy', ['privacy' => ['body' => '', 'title' => '']]), 'blank text falls back to the launch copy');
    assert_contains('href="/privacy"', render_home([], null, ['privacy' => ['published' => false]]));
    assert_same(null, render_legal('press'), 'unknown slug 404s');
    $src = file_get_contents(APP_DIR . '/admin/page.php');
    assert_not_contains('name="published"', $src, 'no hide switch in the editor');
    assert_not_contains("'published' => !empty", $src);
});

test('index.php routes simple pages, llms.txt and the generated files', function () {
    $src = file_get_contents(ROOT_DIR . '/index.php');
    foreach (["case '/llms.txt'", "case '/robots.txt'", "case '/sitemap.xml'", "render('page'", 'page_defaults()[$slug]', "echo llms_txt()", "echo robots_txt()", "echo sitemap_xml()"] as $n) assert_contains($n, $src);
});

test('every simple page renders with one h1, unique title and a good description', function () {
    $titles = [];
    foreach (array_keys(page_defaults()) as $slug) {
        $x = xp(render_legal($slug));
        assert_same(1, $x->query('//h1')->length, $slug);
        $t = $x->query('//title')->item(0)->textContent; $d = $x->query('//meta[@name="description"]/@content')->item(0)->nodeValue;
        assert_true(mb_strlen($t) >= 30 && mb_strlen($t) <= 65, "$slug title length " . mb_strlen($t));
        assert_true(mb_strlen($d) >= 110 && mb_strlen($d) <= 160, "$slug description length " . mb_strlen($d));
        $titles[] = $t;
    }
    assert_same(count($titles), count(array_unique($titles)), 'titles unique');
    assert_same(['about', 'contact', 'privacy', 'terms', 'refunds', 'shipping', 'cookies', 'accessibility', 'credits'], array_keys(page_defaults()));
});

test('cookie policy names the real storage keys', function () {
    $text = squish(visible_text(xp(render_legal('cookies'))->query('//main')->item(0)));
    foreach (['pp_consent', 'ppsid', 'pp_trust', '_ga', '_clck'] as $k) assert_contains($k, $text);
    assert_contains("var KEY = 'pp_consent'", file_get_contents(ROOT_DIR . '/assets/js/site.js'));
    assert_contains("session_name('ppsid')", file_get_contents(APP_DIR . '/lib/core.php'));
    assert_contains("setcookie('pp_trust'", file_get_contents(APP_DIR . '/lib/auth.php'));
});

test('md() lists contain only list items', function () {
    $x = xp('<div>' . md("Intro\n\n- **one**\n- two\n\nAfter\n\n- three") . '</div>');
    assert_same(2, $x->query('//ul')->length);
    assert_same(3, $x->query('//ul/li')->length);
    foreach ($x->query('//ul') as $ul) assert_same('', trim(implode('', array_map(fn($n) => $n instanceof DOMText ? $n->wholeText : '', iterator_to_array($ul->childNodes)))), 'no stray text in <ul>');
});

test('legal pages name the company behind Principle Pitch', function () {
    $priv = squish(visible_text(xp(render_legal('privacy'))->query('//main')->item(0)));
    assert_contains('Weekend Launchpad (OPC) Private Limited', $priv);
    assert_contains('CIN U72200TN2021OPC145130', $priv);
    assert_contains("India's Digital Personal Data Protection Act, 2023", $priv);
    $terms = squish(visible_text(xp(render_legal('terms'))->query('//main')->item(0)));
    assert_contains('These terms are between you and Principle Pitch ("we", "us")', $terms);
    assert_contains('Principle Pitch ("we", "us") runs this website', $priv);
    foreach ([$priv, $terms] as $t) assert_not_contains('"Weekend Launchpad", "we"', $t, 'the brand, not the umbrella company, is "we"');
    assert_contains('These terms are governed by the laws of India, and the courts of India have jurisdiction', $terms);
    foreach (['privacy', 'terms', 'cookies'] as $slug) assert_contains(COMPANY_DEFAULTS['company_name'], page_defaults()[$slug]['body'], $slug);
});

test('refund, shipping, contact and about pages say what a payment provider looks for', function () {
    $t = fn($slug) => squish(visible_text(xp(render_legal($slug))->query('//main')->item(0)));
    $r = $t('refunds');
    foreach (['cancel a paid plan at any time', 'charged twice', 'charged after you cancelled', 'Ask within 30 days', 'back through PayPal to the payment method', 'Plan & billing page', 'renew automatically', 'withdraw from an online purchase within 14 days'] as $n) assert_contains($n, $r);
    $sh = $t('shipping');
    foreach (['Nothing is shipped', 'no shipping charges', 'once your payment is confirmed'] as $n) assert_contains($n, $sh);
    $c = $t('contact');
    foreach (['hello@principlepitch.com', 'sales@principlepitch.com', 'grievance contact', 'CIN U72200TN2021OPC145130'] as $n) assert_contains($n, $c);
    assert_contains('on Pro and Team an AI coach', $t('about'), 'about keeps AI paid-only');
    assert_contains('/refunds', page_defaults()['terms']['body'], 'terms link the refund policy');
    assert_contains('Data Protection Board of India', $t('privacy'));
    assert_contains('the courts of India have jurisdiction', $t('terms'));
});

test('credits page and font licence file match the fonts actually shipped', function () {
    $lic = file_get_contents(ROOT_DIR . '/assets/fonts/LICENSES-OFL.txt');
    foreach (glob(ROOT_DIR . '/assets/fonts/*.woff2') as $f) {
        $fam = str_contains(basename($f), 'inter') ? 'Inter' : (str_contains(basename($f), 'plex') ? 'IBM Plex Mono' : basename($f));
        assert_contains("== $fam", $lic, basename($f));
        assert_contains($fam, page_defaults()['credits']['body'], basename($f));
    }
    assert_contains('SIL OPEN FONT LICENSE Version 1.1', $lic);
});

test('security.txt follows RFC 9116', function () {
    require_once APP_DIR . '/lib/seo.php';
    $t = with_state([], [], [], fn() => security_txt());
    assert_true((bool)preg_match('/^Contact: mailto:hello@principlepitch\.com$/m', $t), 'contact');
    assert_true((bool)preg_match('/^Expires: \d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ$/m', $t), 'expires');
    assert_contains("case '/.well-known/security.txt'", file_get_contents(ROOT_DIR . '/index.php'));
});

test('privacy policy covers every compliance item and names each provider', function () {
    $x = xp(render_legal('privacy'));
    $heads = array_map(fn($n) => trim($n->textContent), iterator_to_array($x->query('//main//h2')));
    foreach (['What we collect', 'Why we use it, and our legal basis', 'Marketing emails', 'AI features', 'Who receives your data', 'Where your data goes', 'Cookies', 'How long we keep data', 'Delete your account or data', 'Your rights', 'Children', 'Security', "If there's a data breach"] as $n) assert_true(in_array($n, $heads, true), "section: $n");
    $t = squish(visible_text($x->query('//main')->item(0)));
    foreach (['Hostinger', 'Firebase Authentication', 'Google Fonts', 'OpenAI', 'PayPal', 'Google Analytics', 'Microsoft Clarity', '18 or older', 'eight financial years', 'within one month'] as $n) assert_contains($n, $t);
    assert_true($x->query('//main//a[starts-with(@href, "mailto:hello@principlepitch.com?subject=")]')->length === 1, 'deletion request link');
});

test('policies have no unfilled placeholders or promises the app cannot keep', function () {
    foreach (page_defaults() as $slug => $d) {
        foreach (['[CONFIRM', 'TODO', 'lorem', 'GDPR compliant', 'bank-grade', 'account settings', 'accept the invitation'] as $n) assert_not_contains($n, $d['body'], $slug);
    }
    assert_not_contains('account settings', file_get_contents(APP_DIR . '/lib/defs.json'), 'the app has a Plan & billing page, not account settings');
    $terms = squish(visible_text(xp(render_legal('terms'))->query('//main')->item(0)));
    foreach (['18 or older', 'intellectual property', 'infringes your copyright or trademark', 'renew automatically'] as $n) assert_contains($n, $terms);
});
