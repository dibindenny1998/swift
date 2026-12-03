<?php
/* Partner programme: people who share TheWedLink earn a share of each couple's first invite payment,
   and the couple gets money off. Partners apply, start sharing at once, and earn once approved. */

const PARTNER_JOBS = ['Wedding photographer / videographer', 'Makeup artist / mehendi artist', 'Decorator / event planner', 'Wedding venue / caterer',
    'Printing / invitation shop', 'Student', 'Working professional', 'Business owner', 'Homemaker', 'Other'];
const PARTNER_CHANNELS = ['WhatsApp status', 'WhatsApp groups', 'Instagram', 'Facebook', 'I meet couples in person', 'Friends and family'];
const PARTNER_KINDS = ['poster', 'video', 'pdf', 'other'];
const PARTNER_EXT = ['jpg' => 'poster', 'jpeg' => 'poster', 'png' => 'poster', 'webp' => 'poster', 'mp4' => 'video', 'mov' => 'video', 'webm' => 'video', 'pdf' => 'pdf'];

function partner_schema(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS partners (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        code TEXT UNIQUE NOT NULL, token TEXT UNIQUE NOT NULL,
        name TEXT NOT NULL, phone TEXT NOT NULL, whatsapp TEXT, email TEXT NOT NULL,
        city TEXT, state TEXT, job TEXT, job_other TEXT, channels TEXT, instagram TEXT, audience TEXT,
        upi TEXT, acc_name TEXT, acc_no TEXT, ifsc TEXT, bank TEXT, pan TEXT,
        status TEXT NOT NULL DEFAULT 'pending', note TEXT, ip TEXT,
        created_at TEXT NOT NULL, approved_at TEXT, updated_at TEXT NOT NULL
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS partner_payouts (
        id INTEGER PRIMARY KEY AUTOINCREMENT, partner_id INTEGER NOT NULL, amount INTEGER NOT NULL, ref TEXT, method TEXT, note TEXT, paid_at TEXT NOT NULL
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS partner_files (
        id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, kind TEXT NOT NULL, file TEXT NOT NULL, orig TEXT, size INTEGER NOT NULL DEFAULT 0,
        caption TEXT, stamp INTEGER NOT NULL DEFAULT 0, corner TEXT NOT NULL DEFAULT 'br', sort INTEGER NOT NULL DEFAULT 0, created_at TEXT NOT NULL
    )");
    $pdo->exec("CREATE TABLE IF NOT EXISTS partner_visits (partner_id INTEGER NOT NULL, day TEXT NOT NULL, n INTEGER NOT NULL DEFAULT 0, PRIMARY KEY (partner_id, day))");
    $cols = array_column($pdo->query('PRAGMA table_info(invites)')->fetchAll(), 'name');
    if (!in_array('partner_id', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN partner_id INTEGER');
    // what the partner earned on this couple's first payment (paise), and when
    if (!in_array('partner_comm', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN partner_comm INTEGER NOT NULL DEFAULT 0');
    if (!in_array('partner_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN partner_at TEXT');
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_inv_partner ON invites(partner_id)');
}

/** Trims text to a length (the same rule the API uses). */
function pclip($v, int $len): string { return mb_substr(trim(is_string($v) ? $v : ''), 0, $len); }

/* ---------- settings, with defaults ---------- */
function partner_rate(): int { $v = setting('partner_rate'); return $v === '' ? 45 : max(0, min(90, (int)$v)); }
function partner_off_pct(): int { $v = setting('partner_off'); return $v === '' ? 10 : max(0, min(50, (int)$v)); }
function partner_min_payout(): int { $v = setting('partner_min'); return $v === '' ? 2000 : max(0, (int)$v); }
function partner_hold_days(): int { $v = setting('partner_hold'); return $v === '' ? 7 : max(0, min(60, (int)$v)); }
/** What a partner earns on one Premium sale today (₹), for the sign-up page. */
function partner_example_earning(): int { $p = price('premium'); return (int)floor(($p - (int)round($p * partner_off_pct() / 100)) * partner_rate() / 100); }

/* ---------- lookups ---------- */
function partner_find(string $col, string $val): ?array
{
    if (!in_array($col, ['id', 'code', 'token', 'phone', 'email'], true)) return null;
    $st = db()->prepare("SELECT * FROM partners WHERE $col = ? LIMIT 1");
    $st->execute([$col === 'code' ? strtoupper($val) : $val]);
    return $st->fetch() ?: null;
}
/** Partners whose link still gives couples the discount: waiting for review, or approved. */
function partner_active(?array $p): bool { return $p && in_array($p['status'], ['pending', 'approved'], true); }
function partner_link(array $p): string { return base_url() . '/r/' . strtolower($p['code']); }
function partner_page(array $p): string { return base_url() . '/partner/' . $p['token']; }
function partner_first(array $p): string { return trim(explode(' ', trim((string)$p['name']))[0] ?? '') ?: 'a friend'; }

/** The partner this visitor came from (link cookie), if still active. */
function partner_from_cookie(): ?array
{
    $c = (string)($_COOKIE['wl_partner'] ?? '');
    if (!preg_match('/^[A-Za-z0-9]{3,20}$/', $c)) return null;
    $p = partner_find('code', $c);
    return partner_active($p) ? $p : null;
}

/** A new, readable code from the first name: ANU10, then ANU10B, ANU10C… */
function partner_new_code(string $name): string
{
    $first = strtoupper(preg_replace('/[^A-Za-z]/', '', explode(' ', trim($name))[0] ?? '')) ?: 'WED';
    $first = substr($first, 0, 8);
    if (strlen($first) < 3) $first = str_pad($first, 3, 'X');
    $base = $first . partner_off_pct();
    if (!partner_find('code', $base)) return $base;
    foreach (range('B', 'Z') as $ch) if (!partner_find('code', $base . $ch)) return $base . $ch;
    do { $c = $base . strtoupper(substr(rand_hex(2), 0, 3)); } while (partner_find('code', $c));
    return $c;
}

/** Is this invite the partner's own (same phone or email)? Partners can't earn on themselves. */
function partner_is_self(array $p, array $inv): bool
{
    $ph = fn($x) => substr(preg_replace('/\D/', '', (string)$x), -10);
    $phones = array_filter([$ph($p['phone']), $ph($p['whatsapp'] ?? '')]);
    if ($ph($inv['phone'] ?? '') !== '' && in_array($ph($inv['phone']), $phones, true)) return true;
    $em = strtolower(trim((string)($inv['email'] ?? '')));
    return $em !== '' && $em === strtolower(trim((string)$p['email']));
}

/** Links an unpaid invite to a partner (last link wins until the first payment). */
function partner_attach(array $inv, array $p): bool
{
    if ((int)$inv['amount'] > 0 || !partner_active($p) || partner_is_self($p, $inv)) return false;
    db()->prepare('UPDATE invites SET partner_id = ? WHERE id = ? AND amount = 0')->execute([$p['id'], $inv['id']]);
    return true;
}

/** Discount on this invite's first payment (₹), from the partner who sent the couple. */
function partner_discount(array $inv, int $base): int
{
    if (empty($inv['partner_id']) || (int)$inv['amount'] > 0 || $base <= 0) return 0;
    $p = partner_find('id', (string)$inv['partner_id']);
    if (!partner_active($p) || partner_is_self($p, $inv)) return 0;
    return min($base, (int)round($base * partner_off_pct() / 100));
}

/** After a couple's first real invite payment: record what their partner earned. */
function partner_on_paid(array $before, int $amountPaise): void
{
    if ((int)$before['amount'] > 0) return;  // only the first payment counts, not upgrades
    $inv = find_invite('id', (string)$before['id']);
    if (!$inv || empty($inv['partner_id']) || (int)$inv['partner_comm'] > 0 || !empty($inv['is_demo'])) return;
    $p = partner_find('id', (string)$inv['partner_id']);
    if (!$p || !in_array($p['status'], ['pending', 'approved'], true) || partner_is_self($p, $inv)) return;
    $comm = (int)round($amountPaise * partner_rate() / 10000) * 100;  // whole rupees
    if ($comm <= 0) return;
    db()->prepare('UPDATE invites SET partner_comm = ?, partner_at = ? WHERE id = ? AND partner_comm = 0')->execute([$comm, now(), $inv['id']]);
    $held = $p['status'] !== 'approved';
    mail_send($p['email'], '🎉 You earned ₹' . number_format($comm / 100) . ' on ' . setting('brand'), [
        '# You earned ₹' . number_format($comm / 100),
        'A couple you sent just paid for their wedding website. Thank you for sharing!',
        $held ? 'Your application is still being reviewed. This amount is on hold and becomes yours once you are approved.'
              : 'It becomes ready to pay ' . partner_hold_days() . ' days after their payment. We pay every month once you have ₹' . number_format(partner_min_payout()) . ' ready.',
        ['See your earnings', partner_page($p)],
    ], 'partner_sale');
}

/** Money for one partner, in paise: earned, on hold, ready to pay, paid out. */
function partner_money(array $p): array
{
    $st = db()->prepare("SELECT i.id, i.partner_comm, i.partner_at, (SELECT status FROM refunds r WHERE r.invite_id = i.id ORDER BY r.id DESC LIMIT 1) AS rf
        FROM invites i WHERE i.partner_id = ? AND i.partner_comm > 0");
    $st->execute([$p['id']]);
    $cut = date('Y-m-d H:i:s', time() - partner_hold_days() * 86400);
    $earned = $cleared = 0;
    foreach ($st->fetchAll() as $r) {
        if ($r['rf'] === 'refunded') continue;
        $earned += (int)$r['partner_comm'];
        if ($p['status'] === 'approved' && (string)$r['partner_at'] <= $cut && ($r['rf'] === null || $r['rf'] === 'rejected')) $cleared += (int)$r['partner_comm'];
    }
    $st = db()->prepare('SELECT COALESCE(SUM(amount),0) FROM partner_payouts WHERE partner_id = ?');
    $st->execute([$p['id']]);
    $paid = (int)$st->fetchColumn();
    return ['earned' => $earned, 'hold' => $earned - $cleared, 'ready' => max(0, $cleared - $paid), 'paid' => $paid];
}

/** Link taps, couples started and couples paid for one partner. */
function partner_counts(array $p): array
{
    $st = db()->prepare('SELECT COALESCE(SUM(n),0) FROM partner_visits WHERE partner_id = ?'); $st->execute([$p['id']]); $taps = (int)$st->fetchColumn();
    $st = db()->prepare("SELECT COUNT(*) n, SUM(CASE WHEN partner_comm > 0 THEN 1 ELSE 0 END) p FROM invites WHERE partner_id = ? AND is_demo = 0"); $st->execute([$p['id']]);
    $r = $st->fetch() ?: [];
    return ['taps' => $taps, 'started' => (int)($r['n'] ?? 0), 'paid' => (int)($r['p'] ?? 0)];
}

/** The slim strip couples see after tapping a partner's link. */
function partner_bar(): string
{
    $p = partner_from_cookie();
    if (!$p) return '';
    return '<div class="pt-bar">🎁 <b>' . partner_off_pct() . '% off</b> your wedding website, from ' . e(partner_first($p)) . ' · code <b>' . e($p['code']) . '</b></div>'
        . '<style>.pt-bar{background:#1F5A3B;color:#fff;text-align:center;font-size:.9rem;padding:8px 14px;line-height:1.35}.pt-bar b{color:#fff}</style>';
}

/** Where partner materials live (public, random file names). */
function partner_files_dir(): string { return dirname(__DIR__) . '/pm'; }

// a partner link (/r/anu10 or ?via=anu10): remember the partner for 60 days and count the tap once per visitor
if (PHP_SAPI !== 'cli' && isset($_GET['via']) && is_string($_GET['via']) && preg_match('/^[A-Za-z0-9]{3,20}$/', $_GET['via']) && !headers_sent()) {
    $code = strtoupper($_GET['via']);
    if (($p = partner_find('code', $code)) && partner_active($p)) {
        // link previews (WhatsApp, Facebook, Telegram…) fetch the page too: don't count those as taps
        $bot = preg_match('/bot|crawl|spider|facebookexternalhit|whatsapp|telegram|slack|preview|curl/i', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (!$bot && strtoupper((string)($_COOKIE['wl_partner'] ?? '')) !== $code) {
            db()->prepare('INSERT INTO partner_visits (partner_id, day, n) VALUES (?, ?, 1) ON CONFLICT(partner_id, day) DO UPDATE SET n = n + 1')->execute([$p['id'], date('Y-m-d')]);
        }
        setcookie('wl_partner', $code, ['expires' => time() + 86400 * 60, 'path' => '/', 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'httponly' => true]);
        $_COOKIE['wl_partner'] = $code;
    }
}
