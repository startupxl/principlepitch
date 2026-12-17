<?php
declare(strict_types=1);
/**
 * Without the root .htaccess only "/" and /admin/ work: robots.txt, the sitemap and every page return the host's own 404,
 * and README.md becomes public. File managers hide dotfiles, so it's easily left out of an upload. The dashboard checks for it
 * and can write it back from app/htaccess.txt, an exact copy (a test keeps the two the same).
 */
function htaccess_rules(): string { return (string)file_get_contents(APP_DIR . '/htaccess.txt'); }

/** 'ok' | 'missing' | 'different' */
function htaccess_status(?string $current): string {
    if ($current === null || trim($current) === '') return 'missing';
    $n = fn(string $s): string => trim(str_replace("\r\n", "\n", $s));
    return str_contains($n($current), $n(htaccess_rules())) ? 'ok' : 'different';
}

/** New file contents: an older copy of our rules is replaced; anything the host added stays below ours. */
function htaccess_merged(?string $current): string {
    $cur = trim((string)$current);
    if ($cur === '' || str_contains($cur, 'RewriteRule ^app/ - [F,L]')) return htaccess_rules();
    return rtrim(htaccess_rules()) . "\n\n# --- kept from the previous .htaccess ---\n" . $cur . "\n";
}

function htaccess_current(): ?string {
    $f = ROOT_DIR . '/.htaccess';
    return is_file($f) ? (string)file_get_contents($f) : null;
}

/** Write the rules back, keeping a copy of what was there. */
function htaccess_repair(): bool {
    $cur = htaccess_current();
    if ($cur !== null && file_put_contents(APP_DIR . '/storage/backups/htaccess-' . date('Ymd-His') . '.txt', $cur) === false) return false;
    return file_put_contents(ROOT_DIR . '/.htaccess', htaccess_merged($cur), LOCK_EX) !== false;
}
