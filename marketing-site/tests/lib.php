<?php
declare(strict_types=1);
/** Tiny dependency-free test helpers for the marketing site. */

$GLOBALS['__tests'] = [];

function test(string $name, callable $fn): void { $GLOBALS['__tests'][] = [$name, $fn]; }

final class AssertionFailed extends RuntimeException {}

function assert_true(bool $cond, string $msg): void { if (!$cond) throw new AssertionFailed($msg); }

function assert_same(mixed $expected, mixed $actual, string $msg = ''): void {
    if ($expected !== $actual) {
        throw new AssertionFailed(($msg ? "$msg: " : '') . 'expected ' . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

function assert_contains(string $needle, string $haystack, string $msg = ''): void {
    if (!str_contains($haystack, $needle)) throw new AssertionFailed(($msg ? "$msg: " : '') . "missing '$needle'");
}

function assert_not_contains(string $needle, string $haystack, string $msg = ''): void {
    if (str_contains($haystack, $needle)) throw new AssertionFailed(($msg ? "$msg: " : '') . "unexpected '$needle'");
}

/** Full HTML of "/" rendered without a database. $blocks: 'home/<section>' => ['data'=>[], 'visible'=>bool]. */
function render_home(array $blocks = []): string {
    $GLOBALS['PP_TEST_BLOCKS'] = $blocks;
    $level = ob_get_level();
    try {
        return (static function (): string {
            $path = '/';
            $GLOBALS['path'] = $path;
            $robots = 'index,follow';
            $page_title = 'Principle Pitch — Structure your thinking';
            $page_desc = 'Turn scattered thinking into structured, persuasive decisions with 72+ frameworks and a built-in AI coach.';
            ob_start();
            require APP_DIR . '/views/home.php';
            $content = ob_get_clean();
            ob_start();
            require APP_DIR . '/partials/layout.php';
            return (string)ob_get_clean();
        })();
    } finally {
        while (ob_get_level() > $level) ob_end_clean();
        unset($GLOBALS['PP_TEST_BLOCKS']);
    }
}

function xp(string $html): DOMXPath {
    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    return new DOMXPath($doc);
}

function css(): string {
    $out = '';
    foreach (glob(ROOT_DIR . '/assets/css/*.css') as $f) if (basename($f) !== 'admin.css') $out .= file_get_contents($f) . "\n";
    return $out;
}

function defs(): array { return json_decode((string)file_get_contents(APP_DIR . '/lib/defs.json'), true, 512, JSON_THROW_ON_ERROR); }

/** Selectors of CSS rules whose declarations contain $decl (whitespace ignored). Skips @keyframes bodies. */
function css_rules_with(string $decl): array {
    $src = preg_replace('#/\*.*?\*/#s', '', css());
    $src = preg_replace('/@keyframes[^{]*\{(?:[^{}]*\{[^{}]*\})*[^{}]*\}/s', '', $src);
    $needle = str_replace(' ', '', $decl);
    $out = [];
    preg_match_all('/([^{}]+)\{([^{}]*)\}/', $src, $m, PREG_SET_ORDER);
    foreach ($m as [$all, $sel, $body]) {
        if (str_contains(str_replace([' ', "\n"], '', $body), $needle)) {
            foreach (explode(',', $sel) as $s) { $s = trim(preg_replace('/^@media[^{]*$/', '', trim($s))); if ($s !== '') $out[] = $s; }
        }
    }
    return $out;
}

const PRIVACY_ANSWER = "Your workspaces are yours. We never use your data to train AI models. When you use an AI feature, the text you choose is sent to our AI provider to generate the reply, and it isn't used to train their models either.";

const KNOWN_FRAMEWORKS = ['SWOT Analysis', 'OKR Workshop', "Porter's Five Forces", 'SCQA Storytelling', 'RACI Matrix', 'Balanced Scorecard',
    'ICE Scoring', 'McKinsey 7S', 'Eisenhower Matrix', "The Hero's Journey", 'Sales Pipeline Kanban', 'Investor Relations Hub',
    'Stakeholder Mapping', 'First Principles', 'Pyramid Principle', '5 Whys', 'RICE'];

/** Text a sighted or screen-reader user gets: skips aria-hidden subtrees, <script> and <style>. */
function visible_text(?DOMNode $n): string {
    if (!$n) return '';
    if ($n instanceof DOMText) return $n->wholeText;
    if ($n instanceof DOMElement && ($n->getAttribute('aria-hidden') === 'true' || in_array($n->nodeName, ['script', 'style', 'template'], true))) return '';
    $out = '';
    foreach ($n->childNodes as $c) $out .= visible_text($c);
    return $out;
}
function squish(string $s): string { return trim(preg_replace('/\s+/u', ' ', $s)); }
