<?php
declare(strict_types=1);
/** Site settings edited in Admin → Settings. Pure functions (no DB) so tests can cover validation. */

/** key => [type, label, help, placeholder]. Types: text | url | lines | bool. */
function settings_fields(): array {
    return [
        'site_name'     => ['text', 'Site name', 'Used in the browser tab, social previews and structured data.', 'Principle Pitch'],
        'site_url'      => ['url', 'Site address', 'The public address, used for canonical links and the sitemap. Leave empty to use the address the visitor typed.', 'https://principlepitch.com'],
        'ga4_id'        => ['text', 'Google Analytics 4 measurement ID', 'Starts with G-. Loads only after a visitor clicks Accept on the cookie banner.', 'G-ABC123XYZ'],
        'clarity_id'    => ['text', 'Microsoft Clarity project ID', 'From Clarity → Settings → Overview. Also waits for Accept.', 'abcd1234ef'],
        'google_verify' => ['text', 'Google Search Console verification', 'The content value of the HTML tag method. You can paste the whole <meta> tag.', ''],
        'bing_verify'   => ['text', 'Bing Webmaster Tools verification', 'The content value of the msvalidate.01 meta tag. You can paste the whole tag.', ''],
        'socials'       => ['lines', 'Official social profiles', 'One https:// link per line (LinkedIn, X, YouTube…). Real profiles only: search engines use these to identify the brand.', "https://www.linkedin.com/company/…"],
        'og_image'      => ['url', 'Social share image', '1200×630 image shown when the site is shared. Leave empty to use the built-in image.', '/assets/img/og.png'],
        'company_name'  => ['text', 'Company (legal name)', 'The registered company Principle Pitch operates under. Shown in the footer credit and structured data; contact, support and socials stay Principle Pitch\'s own.', COMPANY_DEFAULTS['company_name']],
        'company_url'   => ['url', 'Company website', 'Linked from the footer.', COMPANY_DEFAULTS['company_url']],
        'company_cin'   => ['text', 'Company registration number (CIN)', 'Shown in the footer and in structured data.', COMPANY_DEFAULTS['company_cin']],
        'ai_train'      => ['bool', 'Let AI companies train models on this site\'s text', 'Off by default. AI search and answer engines can still read and cite the site either way.', ''],
    ];
}

/** Pull the content="…" value out of a pasted <meta> tag, or return the input trimmed. */
function meta_content(string $v): string {
    return preg_match('/content\s*=\s*["\']([^"\']*)["\']/i', $v, $m) ? trim($m[1]) : trim($v);
}

/**
 * Validate raw POST input. Returns [values, errors]; values use null for "not set" (deleted on save).
 * @return array{0: array<string,mixed>, 1: array<string,string>}
 */
function clean_settings(array $in): array {
    $v = []; $err = [];
    $str = fn(string $k): string => trim(str_replace("\r\n", "\n", (string)($in[$k] ?? '')));

    $name = preg_replace('/\s+/', ' ', $str('site_name'));
    if ($name === '') $err['site_name'] = 'Enter a site name.';
    elseif (mb_strlen($name) > 80) $err['site_name'] = 'Keep the site name under 80 characters.';
    $v['site_name'] = $name;

    $url = rtrim($str('site_url'), '/');
    if ($url !== '' && !preg_match('~^https?://[a-z0-9.-]+(:\d+)?$~i', $url)) $err['site_url'] = 'Use just the address, like https://principlepitch.com (no path).';
    $v['site_url'] = $url !== '' ? strtolower($url) : null;

    $ga = strtoupper($str('ga4_id'));
    if ($ga !== '' && !preg_match('/^G-[A-Z0-9]{4,20}$/', $ga)) $err['ga4_id'] = 'A GA4 ID looks like G-ABC123XYZ.';
    $v['ga4_id'] = $ga !== '' ? $ga : null;

    $cl = strtolower($str('clarity_id'));
    if ($cl !== '' && !preg_match('/^[a-z0-9]{6,20}$/', $cl)) $err['clarity_id'] = 'A Clarity project ID is 6–20 letters and numbers.';
    $v['clarity_id'] = $cl !== '' ? $cl : null;

    foreach (['google_verify' => 'Google', 'bing_verify' => 'Bing'] as $k => $who) {
        $t = meta_content($str($k));
        if ($t !== '' && !preg_match('/^[A-Za-z0-9_\-]{6,100}$/', $t)) $err[$k] = "That doesn't look like a $who verification code.";
        $v[$k] = $t !== '' ? $t : null;
    }

    $socials = [];
    foreach (lines($str('socials')) as $l) {
        if (!preg_match('~^https://[^\s<>"]+$~i', $l)) { $err['socials'] = "Each line must be one https:// link. Check: $l"; break; }
        if (!in_array($l, $socials, true)) $socials[] = mb_substr($l, 0, 300);
    }
    if (count($socials) > 12) $err['socials'] = 'List at most 12 profiles.';
    $v['socials'] = $socials ?: null;

    $og = $str('og_image');
    if ($og !== '' && !preg_match('~^(https://[^\s<>"]+|/[^\s<>"]*)$~i', $og)) $err['og_image'] = 'Use an https:// link or a path on this site, like /uploads/share.png.';
    $v['og_image'] = $og !== '' ? mb_substr($og, 0, 500) : null;

    $co = preg_replace('/\s+/', ' ', $str('company_name'));
    if (mb_strlen($co) > 120) $err['company_name'] = 'Keep the company name under 120 characters.';
    $v['company_name'] = $co !== '' ? $co : null;
    $cu = rtrim($str('company_url'), '/');
    if ($cu !== '' && !preg_match('~^https://[^\s<>"]+$~i', $cu)) $err['company_url'] = 'Use an https:// link.';
    $v['company_url'] = $cu !== '' ? $cu : null;
    $cin = strtoupper(preg_replace('/\s+/', '', $str('company_cin')));
    if ($cin !== '' && !preg_match('/^[A-Z0-9]{8,30}$/', $cin)) $err['company_cin'] = 'A CIN is letters and numbers only, like U72200TN2021OPC145130.';
    $v['company_cin'] = $cin !== '' ? $cin : null;

    $v['ai_train'] = !empty($in['ai_train']) ? true : null;
    return [$v, $err];
}

/** Current values as the form shows them (strings). */
function settings_form_values(): array {
    $out = [];
    foreach (settings_fields() as $k => $f) {
        $val = setting($k, $k === 'site_name' ? 'Principle Pitch' : (COMPANY_DEFAULTS[$k] ?? null));
        $out[$k] = $f[0] === 'lines' ? implode("\n", (array)$val) : ($f[0] === 'bool' ? (bool)$val : (string)$val);
    }
    return $out;
}
