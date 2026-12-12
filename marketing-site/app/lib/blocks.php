<?php
declare(strict_types=1);
/**
 * Editable page sections, defined once as data (app/lib/defs.json holds the launch copy).
 * Field = [type, label, default] ; repeater = ['repeater', label, subfields, default rows]
 * Copy source: the live principlepitch.com index.html supplied by Rabbit (verbatim).
 */
function block_defs(): array {
    static $d = null;
    return $d ??= json_decode((string)file_get_contents(__DIR__ . '/defs.json'), true);
}

/** Read a section's values merged over defaults. Returns [values, visible]. */
function block(string $page, string $section): array {
    static $cache = [];
    $k = "$page/$section";
    $test = $GLOBALS['PP_TEST_BLOCKS'][$k] ?? null;   // test hook: acts as a saved DB row, never cached
    if (!$test && isset($cache[$k])) return $cache[$k];
    $def = block_defs()[$page][$section] ?? null;
    if (!$def) return $cache[$k] = [[], false];
    $vals = [];
    foreach ($def['fields'] as $name => $f) $vals[$name] = $f[0] === 'repeater' ? $f[3] : $f[2];
    $visible = (bool)($def['default_visible'] ?? 1);
    if ($test) return [array_replace($vals, $test['data'] ?? []), (bool)($test['visible'] ?? $visible)];
    try {
        $row = q('SELECT data,visible FROM blocks WHERE page=? AND section=?', [$page, $section])->fetch();
        if ($row) { $vals = array_replace($vals, json_decode($row['data'], true) ?: []); $visible = (bool)$row['visible']; }
    } catch (Throwable $e) {}
    return $cache[$k] = [$vals, $visible];
}
function lines(string $s): array { return array_values(array_filter(array_map('trim', preg_split('/\R/', $s)), 'strlen')); }
