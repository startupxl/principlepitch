<?php
declare(strict_types=1);
/* TOTP (RFC 6238), pure PHP, no dependencies */
function b32_encode(string $bin): string {
    $a = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $bits = ''; $out = '';
    foreach (str_split($bin) as $c) $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
    foreach (str_split($bits, 5) as $chunk) $out .= $a[bindec(str_pad($chunk, 5, '0'))];
    return $out;
}
function b32_decode(string $s): string {
    $a = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'; $bits = '';
    foreach (str_split(strtoupper(preg_replace('/[^A-Za-z2-7]/', '', $s))) as $c) $bits .= str_pad(decbin(strpos($a, $c)), 5, '0', STR_PAD_LEFT);
    $out = ''; foreach (str_split($bits, 8) as $b) if (strlen($b) === 8) $out .= chr(bindec($b));
    return $out;
}
function totp_code(string $secret, ?int $t = null): string {
    $ctr = intdiv($t ?? time(), 30);
    $h = hash_hmac('sha1', pack('J', $ctr), b32_decode($secret), true);
    $o = ord($h[19]) & 15;
    $n = ((ord($h[$o]) & 0x7f) << 24) | (ord($h[$o + 1]) << 16) | (ord($h[$o + 2]) << 8) | ord($h[$o + 3]);
    return str_pad((string)($n % 1000000), 6, '0', STR_PAD_LEFT);
}
function totp_verify(string $secret, string $code): bool {
    $code = preg_replace('/\D/', '', $code);
    if (strlen($code) !== 6) return false;
    foreach ([-30, 0, 30] as $d) if (hash_equals(totp_code($secret, time() + $d), $code)) return true;
    return false;
}
function totp_new_secret(): string { return b32_encode(random_bytes(20)); }
function totp_uri(string $secret, string $email): string {
    return 'otpauth://totp/' . rawurlencode('Principle Pitch:' . $email) . '?secret=' . $secret . '&issuer=' . rawurlencode('Principle Pitch');
}

/* recovery codes: 10 single-use, stored hashed */
function recovery_make(): array {
    $plain = []; $hashed = [];
    for ($i = 0; $i < 10; $i++) { $c = strtolower(bin2hex(random_bytes(2)) . '-' . bin2hex(random_bytes(2))); $plain[] = $c; $hashed[] = password_hash($c, PASSWORD_DEFAULT); }
    return [$plain, $hashed];
}
function recovery_use(int $uid, string $code): bool {
    $code = strtolower(trim($code));
    $row = q('SELECT recovery_codes FROM users WHERE id=?', [$uid])->fetch();
    $list = json_decode($row['recovery_codes'] ?? '[]', true) ?: [];
    foreach ($list as $i => $h) {
        if (password_verify($code, $h)) { unset($list[$i]); q('UPDATE users SET recovery_codes=? WHERE id=?', [json_encode(array_values($list)), $uid]); return true; }
    }
    return false;
}

/* remember-this-device: signed cookie, 30 days, bound to the user's current 2FA secret */
function remember_sig(int $uid, int $exp, string $totp): string { return hash_hmac('sha256', "$uid.$exp." . $totp, (cfg()['secret'] ?? '')); }
function remember_set(array $u): void {
    $exp = time() + 30 * 86400; $row = q('SELECT totp_secret FROM users WHERE id=?', [$u['id']])->fetch();
    setcookie('pp_trust', $u['id'] . '.' . $exp . '.' . remember_sig((int)$u['id'], $exp, (string)$row['totp_secret']), ['expires' => $exp, 'path' => '/admin', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()]);
}
function remember_ok(array $u): bool {
    $p = explode('.', $_COOKIE['pp_trust'] ?? ''); if (count($p) !== 3) return false;
    [$uid, $exp, $sig] = $p; if ((int)$uid !== (int)$u['id'] || (int)$exp < time()) return false;
    $row = q('SELECT totp_secret FROM users WHERE id=?', [$u['id']])->fetch();
    return hash_equals(remember_sig((int)$uid, (int)$exp, (string)$row['totp_secret']), $sig);
}

/* login */
function login_step1(string $email, string $pass): string {   // returns 'ok' | 'twofa' | 'locked' | 'bad'
    if (login_locked()) return 'locked';
    $u = q('SELECT * FROM users WHERE email=?', [strtolower(trim($email))])->fetch();
    $hash = $u['pass_hash'] ?? password_hash('dummy-constant-time', PASSWORD_DEFAULT);
    $ok = password_verify($pass, $hash) && $u;
    if (!$ok) { q('INSERT INTO login_attempts (ip_hash,at) VALUES (?,NOW())', [ip_hash()]); return 'bad'; }
    start_session();
    if ($u['totp_on'] && !remember_ok($u)) { session_regenerate_id(true); $_SESSION['pending_uid'] = (int)$u['id']; return 'twofa'; }
    login_finish((int)$u['id']); return 'ok';
}
function login_finish(int $uid): void {
    start_session(); session_regenerate_id(true); unset($_SESSION['pending_uid']);
    $_SESSION['uid'] = $uid; $_SESSION['last'] = time();
    q('DELETE FROM login_attempts WHERE ip_hash=?', [ip_hash()]);
    audit('login', $uid);
}

/* revisions: keep last 10 per ref */
function revision_save(string $kind, string $ref, array $data): void {
    q('INSERT INTO revisions (kind,ref,data,user_id,created_at) VALUES (?,?,?,?,NOW())', [$kind, $ref, json_encode($data, JSON_UNESCAPED_UNICODE), $_SESSION['uid'] ?? null]);
    q('DELETE FROM revisions WHERE kind=? AND ref=? AND id NOT IN (SELECT id FROM (SELECT id FROM revisions WHERE kind=? AND ref=? ORDER BY id DESC LIMIT 10) t)', [$kind, $ref, $kind, $ref]);
}
