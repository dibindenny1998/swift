<?php
/* Customer accounts: sign in with an email code or Google, then add a mobile number. Invites and biodatas attach to the account. */

function accounts_schema(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        email TEXT UNIQUE NOT NULL, name TEXT, phone TEXT, google_sub TEXT, via TEXT,
        created_at TEXT NOT NULL, last_login TEXT
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_codes (
        id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT NOT NULL, code_hash TEXT NOT NULL,
        expires_at INTEGER NOT NULL, tries INTEGER NOT NULL DEFAULT 0, used INTEGER NOT NULL DEFAULT 0, ip TEXT, created_at TEXT NOT NULL
    )");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_codes_email ON login_codes(email, created_at)');
    foreach (['invites', 'biodata'] as $t) {
        $cols = array_column($pdo->query("PRAGMA table_info($t)")->fetchAll(), 'name');
        if (!in_array('user_id', $cols, true)) $pdo->exec("ALTER TABLE $t ADD COLUMN user_id INTEGER");
    }
}

function user_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_name('wluser');
    session_set_cookie_params(['lifetime' => 86400 * 90, 'path' => '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    ini_set('session.gc_maxlifetime', (string)(86400 * 90));
    session_start();
}
/** The signed-in customer, or null. Only opens a session when the visitor already has one. */
function current_user(): ?array
{
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (empty($_COOKIE['wluser']) && session_status() !== PHP_SESSION_ACTIVE) return null;
    user_session();
    if (!empty($_SESSION['uid'])) {
        $st = db()->prepare('SELECT * FROM users WHERE id = ?');
        $st->execute([(int)$_SESSION['uid']]);
        $u = $st->fetch() ?: null;
    }
    return $u;
}
function sign_in_user(int $id, string $via): void
{
    user_session();
    session_regenerate_id(true);
    $_SESSION['uid'] = $id;
    db()->prepare('UPDATE users SET last_login = ?, via = COALESCE(via, ?) WHERE id = ?')->execute([now(), $via, $id]);
}
function sign_out_user(): void { user_session(); $_SESSION = []; session_destroy(); setcookie('wluser', '', time() - 3600, '/'); }

function user_by_email(string $email): ?array
{
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([strtolower($email)]);
    return $st->fetch() ?: null;
}
function user_upsert(string $email, string $name = '', string $googleSub = ''): array
{
    $email = strtolower($email);
    if (!($u = user_by_email($email))) {
        db()->prepare('INSERT INTO users (email, name, google_sub, created_at) VALUES (?,?,?,?)')->execute([$email, $name, $googleSub ?: null, now()]);
        $u = user_by_email($email);
    } else {
        if ($name !== '' && !$u['name']) db()->prepare('UPDATE users SET name = ? WHERE id = ?')->execute([$name, $u['id']]);
        if ($googleSub !== '' && !$u['google_sub']) db()->prepare('UPDATE users SET google_sub = ? WHERE id = ?')->execute([$googleSub, $u['id']]);
    }
    return user_by_email($email);
}

/** Puts an invite or biodata into the signed-in account (whoever holds the private link owns it). */
function attach_to_user(string $table, int $id): void
{
    $u = current_user();
    if (!$u || !in_array($table, ['invites', 'biodata'], true)) return;
    db()->prepare("UPDATE $table SET user_id = ? WHERE id = ? AND user_id IS NULL")->execute([$u['id'], $id]);
}

function send_login_code(string $email, string $code): bool
{
    $brand = setting('brand');
    $host = preg_replace('#^https?://#', '', base_url());
    $from = setting('mail_from') ?: ('no-reply@' . preg_replace('/^www\./', '', parse_url(base_url(), PHP_URL_HOST) ?: 'localhost'));
    $subject = "$code is your $brand sign-in code";
    $body = "Your $brand sign-in code is:\r\n\r\n    $code\r\n\r\nIt works for 15 minutes. If you did not ask for it, you can ignore this email.\r\n\r\n$brand · $host";
    $headers = "From: $brand <$from>\r\nReply-To: " . (setting('support_email') ?: $from) . "\r\nContent-Type: text/plain; charset=UTF-8";
    return @mail($email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers, '-f' . $from);
}

/** Emails a couple the private link to their (unpublished) wedding website. */
function send_owner_link(string $email, array $inv): bool
{
    $brand = setting('brand');
    $host = preg_replace('#^https?://#', '', base_url());
    $from = setting('mail_from') ?: ('no-reply@' . preg_replace('/^www\./', '', parse_url(base_url(), PHP_URL_HOST) ?: 'localhost'));
    $title = invite_title(invite_data($inv));
    $link = base_url() . '/p/' . $inv['token'];
    $subject = "Your wedding website: $title";
    $body = "Hi!\r\n\r\nHere is your wedding website on $brand. Open it any time to edit it, preview it and publish it:\r\n\r\n    $link\r\n\r\n"
        . "This is your private link, so keep it safe and don't forward it. When you publish, you get a separate link to share with guests.\r\n\r\n"
        . "Go live free for 3 days with everyone. After that it stays as a preview for 10 people until you keep it live, from the same page.\r\n\r\n"
        . "Any questions? Just reply to this email.\r\n\r\n$brand · $host";
    $headers = "From: $brand <$from>\r\nReply-To: " . (setting('support_email') ?: $from) . "\r\nContent-Type: text/plain; charset=UTF-8";
    return @mail($email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers, '-f' . $from);
}

/** Trial emails. $kind: 'start' (website is live) or 'reminder' (sent the day before it pauses). */
function send_trial_mail(string $email, array $inv, string $kind): bool
{
    $brand = setting('brand');
    $host = preg_replace('#^https?://#', '', base_url());
    $from = setting('mail_from') ?: ('no-reply@' . preg_replace('/^www\./', '', parse_url(base_url(), PHP_URL_HOST) ?: 'localhost'));
    $title = invite_title(invite_data($inv));
    $guest = base_url() . '/i/' . $inv['slug']; $owner = base_url() . '/p/' . $inv['token'];
    $ends = date('l, j F, g:i a', strtotime((string)$inv['expires_at']));
    $price = '₹' . number_format(price('premium'));
    if ($kind === 'start') {
        $subject = "Your wedding website is live: $title";
        $body = "Congratulations! Your wedding website is live, free until $ends.\r\n\r\n"
            . "Share this link with your family and guests:\r\n    $guest\r\n\r\n"
            . "Your private page, to edit it, add photos and venues, and see RSVPs (keep this one to yourself):\r\n    $owner\r\n\r\n"
            . "Love it? Keep it live for a whole year for $price, once. Just open your private page and tap \"Keep it live\".\r\n\r\n"
            . "Any questions? Just reply to this email.\r\n\r\n$brand · $host";
    } else {
        $subject = "Your wedding website pauses tomorrow: $title";
        $rs = db()->prepare('SELECT COUNT(*) n, COALESCE(SUM(CASE WHEN attending = 1 THEN guests ELSE 0 END), 0) g FROM rsvps WHERE invite_id = ?'); $rs->execute([$inv['id']]); $rs = $rs->fetch();
        $views = (int)$inv['views'];
        $act = $views || $rs['n'] ? 'Your guests are already using it: ' . $views . ' ' . ($views === 1 ? 'open' : 'opens') . ($rs['n'] ? ', ' . $rs['n'] . ' RSVP' . ($rs['n'] == 1 ? '' : 's') . ' (' . $rs['g'] . ' coming)' : '') . ".\r\n\r\n" : '';
        if ($views || $rs['n']) $subject = "$views guests opened your wedding website. It pauses tomorrow";
        $body = "Hi! " . $act . "Your free trial ends on $ends, and your wedding website will pause until it is renewed.\r\n\r\n"
            . "Keep it live for a whole year, through your wedding, for $price, once. Same link, nothing to redo:\r\n    $owner\r\n\r\n"
            . "Your guests' link stays the same:\r\n    $guest\r\n\r\n"
            . "Need help adding venues or photos? Just reply to this email.\r\n\r\n$brand · $host";
    }
    $headers = "From: $brand <$from>\r\nReply-To: " . (setting('support_email') ?: $from) . "\r\nContent-Type: text/plain; charset=UTF-8";
    return @mail($email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers, '-f' . $from);
}

/** Sends the day-before reminder to trials ending in the next 26 hours (at most every 15 minutes, after the page is sent). */
function run_trial_reminders(): void
{
    if ((int)setting('reminders_at') > time() - 900) return;
    set_setting('reminders_at', (string)time());
    $st = db()->prepare("SELECT i.*, u.email AS acct_email FROM invites i LEFT JOIN users u ON u.id = i.user_id WHERE i.trial = 1 AND i.trial_reminded = 0 AND i.expires_at > ? AND i.expires_at <= ?");
    $st->execute([now(), date('Y-m-d H:i:s', time() + 26 * 3600)]);
    foreach ($st->fetchAll() as $inv) {
        $email = $inv['email'] ?: ($inv['acct_email'] ?? '');
        db()->prepare('UPDATE invites SET trial_reminded = 1 WHERE id = ?')->execute([$inv['id']]);
        if ($email) send_trial_mail($email, $inv, 'reminder');
    }
}

/** Checks a Google sign-in token with Google and returns [email, name, sub] or null. */
function google_verify(string $idToken): ?array
{
    $cid = setting('google_client_id');
    if ($cid === '' || $idToken === '' || !function_exists('curl_init')) return null;
    $ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($idToken));
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10]);
    $res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    $j = $code === 200 ? json_decode((string)$res, true) : null;
    if (!is_array($j) || ($j['aud'] ?? '') !== $cid || !in_array($j['iss'] ?? '', ['accounts.google.com', 'https://accounts.google.com'], true)) return null;
    if (($j['email_verified'] ?? '') !== 'true' && ($j['email_verified'] ?? false) !== true) return null;
    if ((int)($j['exp'] ?? 0) < time()) return null;
    return [strtolower((string)$j['email']), (string)($j['name'] ?? ''), (string)$j['sub']];
}
