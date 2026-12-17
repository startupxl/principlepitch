<?php
declare(strict_types=1);
/** View helpers for the public pages. Views must not declare functions; put them here. */

/** "Name | why" lines -> [['name'=>..., 'why'=>...], ...]. Blank lines and empty names are skipped. */
function framework_lines(string $text): array {
    $out = [];
    foreach (lines($text) as $l) {
        [$name, $why] = array_pad(array_map('trim', explode('|', $l, 2)), 2, '');
        if ($name !== '') $out[] = ['name' => $name, 'why' => $why];
    }
    return $out;
}

/** "$19" -> "19", "$1,200.50" -> "1200.50", "Custom" -> null. */
function price_number(string $price): ?string {
    $n = preg_replace('/[^0-9.]/', '', $price);
    return ($n !== '' && is_numeric($n)) ? (string)(0 + $n) : null;
}

/** Inline SVG icon from a tiny fixed set (stroke icons, 24x24). */
function icon(string $name, int $size = 20): string {
    $paths = [
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'spark' => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
    ];
    return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

/**
 * Picker data from the `groups` repeater: situations with a name and at least one framework,
 * and one card per unique framework name carrying every situation it appears in.
 * @return array{0: list<array{slug:string,name:string,names:list<string>}>, 1: list<array{name:string,why:string,groups:list<string>,labels:list<string>}>}
 */
function picker_data(array $groups): array {
    $sits = []; $cards = [];
    foreach ($groups as $g) {
        $name = trim((string)($g['situation'] ?? ''));
        $fws = framework_lines((string)($g['frameworks'] ?? ''));
        if ($name === '' || !$fws) continue;
        $slug = slugify($name);
        if (in_array($slug, array_column($sits, 'slug'), true)) $slug .= '-' . count($sits);
        $sits[] = ['slug' => $slug, 'name' => $name, 'names' => array_column($fws, 'name')];
        foreach ($fws as $f) {
            $k = mb_strtolower($f['name']);
            $cards[$k] ??= ['name' => $f['name'], 'why' => $f['why'], 'groups' => [], 'labels' => []];
            if (!in_array($slug, $cards[$k]['groups'], true)) { $cards[$k]['groups'][] = $slug; $cards[$k]['labels'][] = $name; }
        }
    }
    return [$sits, array_values($cards)];
}
