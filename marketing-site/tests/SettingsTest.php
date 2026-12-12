<?php
require_once APP_DIR . '/lib/settings.php';

test('settings: valid input is cleaned and normalised', function () {
    [$v, $err] = clean_settings([
        'site_name' => '  Principle   Pitch ', 'site_url' => 'https://PrinciplePitch.com/', 'ga4_id' => ' g-abc123xyz ', 'clarity_id' => 'AbCd1234EF',
        'google_verify' => '<meta name="google-site-verification" content="abcDEF_123-xyz456" />', 'bing_verify' => '0123456789ABCDEF0123456789ABCDEF',
        'socials' => "https://www.linkedin.com/company/principlepitch\r\n\r\nhttps://x.com/principlepitch\nhttps://x.com/principlepitch",
        'og_image' => '/uploads/share.png', 'ai_train' => '1',
    ]);
    assert_same([], $err);
    assert_same('Principle Pitch', $v['site_name']);
    assert_same('https://principlepitch.com', $v['site_url']);
    assert_same('G-ABC123XYZ', $v['ga4_id']);
    assert_same('abcd1234ef', $v['clarity_id']);
    assert_same('abcDEF_123-xyz456', $v['google_verify'], 'pasted meta tag');
    assert_same(['https://www.linkedin.com/company/principlepitch', 'https://x.com/principlepitch'], $v['socials'], 'blank lines and duplicates dropped');
    assert_same(true, $v['ai_train']);
});

test('settings: bad values are rejected per field', function () {
    [, $err] = clean_settings(['site_name' => '', 'site_url' => 'principlepitch.com/path', 'ga4_id' => 'UA-12345-1', 'clarity_id' => 'x',
        'google_verify' => 'bad token!', 'socials' => "http://insecure.example\nhttps://ok.example", 'og_image' => 'javascript:alert(1)']);
    assert_same(['site_name', 'site_url', 'ga4_id', 'clarity_id', 'google_verify', 'socials', 'og_image'], array_keys($err));
});

test('settings: empty optional fields clear the saved value', function () {
    [$v, $err] = clean_settings(['site_name' => 'Principle Pitch']);
    assert_same([], $err);
    foreach (['site_url', 'ga4_id', 'clarity_id', 'google_verify', 'bing_verify', 'socials', 'og_image', 'ai_train'] as $k) assert_same(null, $v[$k], $k);
});

test('public page uses the saved analytics, verification, social and share settings', function () {
    $h = render_home([], ['ga4_id' => 'G-TEST1234', 'clarity_id' => 'clar1234', 'google_verify' => 'gv_token_123', 'bing_verify' => 'BINGTOKEN1',
        'og_image' => '/uploads/share.png', 'socials' => ['https://www.linkedin.com/company/principlepitch'], 'site_name' => 'Principle Pitch']);
    assert_contains('ga:"G-TEST1234"', $h);
    assert_contains('clarity:"clar1234"', $h);
    $x = xp($h);
    assert_same('gv_token_123', $x->query('//meta[@name="google-site-verification"]/@content')->item(0)?->nodeValue);
    assert_same('BINGTOKEN1', $x->query('//meta[@name="msvalidate.01"]/@content')->item(0)?->nodeValue);
    assert_same('http://localhost/uploads/share.png', $x->query('//meta[@property="og:image"]/@content')->item(0)?->nodeValue, 'og image made absolute');
    $ld = json_decode($x->query('//script[@type="application/ld+json"]')->item(0)->textContent, true);
    assert_same(['https://www.linkedin.com/company/principlepitch'], $ld['@graph'][0]['sameAs']);
    assert_same(1, $x->query('//footer//a[@href="https://www.linkedin.com/company/principlepitch" and normalize-space()="LinkedIn"]')->length, 'footer lists the same profile');
});

test('no analytics or verification output when settings are empty', function () {
    $h = render_home([], []);
    assert_contains('ga:"",clarity:""', $h);
    assert_not_contains('google-site-verification', $h);
    assert_not_contains('msvalidate.01', $h);
});

test('saved site name is escaped everywhere it appears', function () {
    $h = render_home([], ['site_name' => 'PP <img src=x>']);
    assert_not_contains('<img src=x>', $h);
    assert_true(is_array(json_decode(xp($h)->query('//script[@type="application/ld+json"]')->item(0)->textContent, true)), 'json-ld still parses');
});

test('admin settings screen: CSRF, audit, nav entry, no inline handlers', function () {
    $src = file_get_contents(APP_DIR . '/admin/settings.php');
    foreach (['csrf_field()', 'csrf_check()', 'audit(', 'clean_settings(', 'set_setting('] as $needle) assert_contains($needle, $src);
    assert_contains("'settings' => 'Settings'", file_get_contents(APP_DIR . '/admin/_layout.php'));
    assert_contains("'pages' => 'Legal pages'", file_get_contents(APP_DIR . '/admin/_layout.php'));
    foreach (['admin/settings.php', 'admin/pages.php', 'admin/page.php', 'views/page.php', 'partials/layout.php'] as $f)
        assert_true(!preg_match('/\son[a-z]+\s*=/i', file_get_contents(APP_DIR . "/$f")), "inline event handler in $f");
});

test('readme no longer sends the owner to phpMyAdmin for analytics', function () {
    $r = file_get_contents(ROOT_DIR . '/README.md');
    assert_not_contains('REPLACE INTO settings', $r);
    assert_contains('Admin → Settings', $r);
});

test('footer and structured data credit the company, editable in Settings', function () {
    $x = xp(render_home());
    $copy = squish($x->query('//footer//p[contains(@class,"copy")]')->item(0)->textContent);
    assert_same('© ' . date('Y') . ' Principle Pitch, a product of Weekend Launchpad (OPC) Private Limited (CIN U72200TN2021OPC145130). All rights reserved.', $copy);
    assert_same(1, $x->query('//footer//a[@href="https://wkndlp.com"]')->length);
    $org = json_decode($x->query('//script[@type="application/ld+json"]')->item(0)->textContent, true)['@graph'][0];
    assert_same('Weekend Launchpad (OPC) Private Limited', $org['parentOrganization']['legalName']);
    assert_same('U72200TN2021OPC145130', $org['parentOrganization']['identifier']);
    assert_same(['customer support', 'sales'], array_column($org['contactPoint'], 'contactType'));
    $edited = render_home([], ['company_name' => 'Acme Ltd', 'company_url' => 'https://acme.example', 'company_cin' => 'X1234567']);
    assert_contains('a product of <a class="inline" href="https://acme.example">Acme Ltd</a> (CIN X1234567)', $edited);
    [, $err] = clean_settings(['site_name' => 'PP', 'company_cin' => 'not a cin!', 'company_url' => 'http://insecure.example']);
    assert_same(['company_url', 'company_cin'], array_keys($err));
    assert_contains('is a product of Weekend Launchpad (OPC) Private Limited (https://wkndlp.com)', with_state([], [], [], fn() => llms_txt()));
});
