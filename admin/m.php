<?php
/* Pulse: the phone dashboard. Opens with the admin login, or with the private link made on this page. */
require dirname(__DIR__) . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

$secure = str_starts_with(base_url(), 'https');
session_name('wladmin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/admin', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = rand_hex(16);

$key = (string)setting('pulse_key');
$given = (string)($_GET['k'] ?? ($_COOKIE['wlpulse'] ?? ''));
$byKey = $key !== '' && strlen($given) === strlen($key) && hash_equals($key, $given);
$isAdmin = !empty($_SESSION['admin']);
if (!$isAdmin && !$byKey) {
    if ($given !== '') sleep(1);
    http_response_code(403);
    echo '<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pulse</title><body style="font:16px system-ui;padding:40px 20px;text-align:center;color:#3a2a30;background:#FBF6F3">'
        . '<h2>This link has expired</h2><p>Open <a href="/admin/">Admin</a>, log in, then come back to <b>/admin/m.php</b> for a new link.</p></body>';
    exit;
}
// remember the private link on this phone for a year, so the home-screen icon keeps working
if ($byKey && isset($_GET['k'])) setcookie('wlpulse', $key, ['expires' => time() + 365 * 86400, 'path' => '/admin/m.php', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);

// make or reset the private link (admin only)
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
    if (($_POST['do'] ?? '') === 'newkey') set_setting('pulse_key', rand_hex(24));
    if (($_POST['do'] ?? '') === 'offkey') set_setting('pulse_key', '');
    header('Location: /admin/m.php?r=' . rawurlencode($_GET['r'] ?? 'today') . '#link'); exit;
}

// real couples: mark who said yes, or take one off (works with the private link too)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['do'] ?? '', ['real_yes', 'real_off'], true)) {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('This page is old. Go back, refresh and try again.'); }
    $inv = find_invite('id', (string)(int)($_POST['id'] ?? 0));
    // a couple who said no on their own page can only be switched on by themselves
    if ($inv && $_POST['do'] === 'real_yes' && $inv['real_by'] !== 'no') real_set($inv, true, 'owner');
    if ($inv && $_POST['do'] === 'real_off' && $inv['real_ok_at']) real_set($inv, false, '');
    header('Location: /admin/m.php?r=' . rawurlencode((string)($_GET['r'] ?? 'today')) . '#rc' . (int)($inv['id'] ?? 0)); exit;
}

$pdo = db();
$today = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$ranges = [
    'today' => ['Today', $today, $tomorrow],
    'yday'  => ['Yesterday', date('Y-m-d', strtotime('-1 day')), $today],
    '3'     => ['3 days', date('Y-m-d', strtotime('-2 days')), $tomorrow],
    '7'     => ['7 days', date('Y-m-d', strtotime('-6 days')), $tomorrow],
    'max'   => ['Max', '2000-01-01', $tomorrow],
];
$r = isset($ranges[$_GET['r'] ?? '']) ? $_GET['r'] : 'today';
[$rLabel, $from, $to] = $ranges[$r];
$F = $from . ' 00:00:00'; $T = $to . ' 00:00:00';

$one = function (string $sql, array $p = []) use ($pdo) { $s = $pdo->prepare($sql); $s->execute($p); return $s->fetchColumn(); };
$all = function (string $sql, array $p = []) use ($pdo) { $s = $pdo->prepare($sql); $s->execute($p); return $s->fetchAll(); };
const REAL_PAID = "status = 'paid' AND is_demo = 0 AND amount > 100";

/* ---------- headline numbers ---------- */
$started = $all("SELECT * FROM invites WHERE is_demo = 0 AND created_at >= ? AND created_at < ?", [$F, $T]);
$customers = count($started);
$contacts = $quick = $venue = $photo = $published = $checkout = $saved = 0;
$contactRows = [];
$fl = ['quick' => [], 'venue' => [], 'photo' => [], 'peek' => [], 'saved' => [], 'live' => [], 'checkout' => []]; $peek = 0; // people behind each funnel step
foreach ($started as $row) {
    $d = json_decode((string)$row['data'], true) ?: [];
    if (!empty($row['phone']) || !empty($row['email'])) { $contacts++; $contactRows[] = $row; }
    if (strtotime((string)$row['updated_at']) - strtotime((string)$row['created_at']) < 60) { $quick++; $fl['quick'][] = $row; }
    foreach (($d['events'] ?? []) as $ev) if (is_array($ev) && trim((string)($ev['venue'] ?? '')) !== '') { $venue++; $fl['venue'][] = $row; break; }
    if (!empty($d['photos'])) { $photo++; $fl['photo'][] = $row; }
    if ($row['status'] === 'paid') { $published++; $fl['live'][] = $row; }
    if (!empty($row['checkout_at'])) { $checkout++; $fl['checkout'][] = $row; }
    if (!empty($row['saved_at'])) { $saved++; $fl['saved'][] = $row; }
    if (!empty($row['peek_at'])) { $peek++; $fl['peek'][] = $row; }
}
// older trials have no start time saved: their publish time is the start
const TRIAL_AT = "COALESCE(trial_started_at, CASE WHEN trial = 1 THEN paid_at END)";
$trialsN = (int)$one("SELECT COUNT(*) FROM invites WHERE is_demo = 0 AND " . TRIAL_AT . " >= ? AND " . TRIAL_AT . " < ?", [$F, $T]);
$trialRows = $all("SELECT * FROM invites WHERE is_demo = 0 AND " . TRIAL_AT . " >= ? AND " . TRIAL_AT . " < ? ORDER BY " . TRIAL_AT . " DESC", [$F, $T]);
$paidRows = $all("SELECT * FROM invites WHERE " . REAL_PAID . " AND paid_at >= ? AND paid_at < ? ORDER BY paid_at DESC", [$F, $T]);
$bioRev = (int)$one("SELECT COALESCE(SUM(amount),0) FROM biodata WHERE paid = 1 AND is_demo = 0 AND paid_at >= ? AND paid_at < ?", [$F, $T]);
$bioN = (int)$one("SELECT COUNT(*) FROM biodata WHERE paid = 1 AND is_demo = 0 AND amount > 0 AND paid_at >= ? AND paid_at < ?", [$F, $T]);
$paidN = count($paidRows);
$rev = array_sum(array_map(fn($x) => (int)$x['amount'], $paidRows)) + $bioRev;
$freeN = (int)$one("SELECT COUNT(*) FROM invites WHERE status = 'paid' AND plan = 'free' AND is_demo = 0 AND paid_at >= ? AND paid_at < ?", [$F, $T]);
$v = $pdo->prepare("SELECT COALESCE(SUM(landing),0), COALESCE(SUM(create_views),0) FROM visits WHERE day >= ? AND day < ?"); $v->execute([$from, $to]); [$visits, $createViews] = array_map('intval', $v->fetch(PDO::FETCH_NUM));
$spend = (int)$one("SELECT COALESCE(SUM(amount),0) FROM adspend WHERE day >= ? AND day < ?", [$from, $to]) * 100;
$rsvpN = (int)$one("SELECT COUNT(*) FROM rsvps r JOIN invites i ON i.id = r.invite_id WHERE i.is_demo = 0 AND r.created_at >= ? AND r.created_at < ?", [$F, $T]);
$enqN = (int)$one("SELECT COUNT(*) FROM enquiries WHERE created_at >= ? AND created_at < ?", [$F, $T]);
$fees = (int)round($rev * 0.0236);

/* ---------- people to message now (not filtered by date: these are live) ---------- */
$rsvpSub = "(SELECT COUNT(*) FROM rsvps r WHERE r.invite_id = i.id)";
$trialsLive = $all("SELECT i.*, $rsvpSub AS rsvps FROM invites i WHERE i.trial = 1 AND i.is_demo = 0 AND NOT (" . REAL_PAID . ") AND i.expires_at > ? ORDER BY i.expires_at ASC LIMIT 40", [date('Y-m-d H:i:s', strtotime('-10 days'))]);
// running trials first (ending soonest at the top), then ended ones (most recent first)
usort($trialsLive, function ($a, $b) { $n = time(); $ea = strtotime((string)$a['expires_at']); $eb = strtotime((string)$b['expires_at']);
    if (($ea > $n) !== ($eb > $n)) return $ea > $n ? -1 : 1; return $ea > $n ? $ea <=> $eb : $eb <=> $ea; });
$savedLater = $all("SELECT * FROM invites WHERE saved_at IS NOT NULL AND preview_at IS NULL AND status != 'paid' AND is_demo = 0 AND COALESCE(phone,'') != '' ORDER BY saved_at DESC LIMIT 20");
$checkoutLeft = $all("SELECT * FROM invites WHERE checkout_at IS NOT NULL AND is_demo = 0 AND NOT (" . REAL_PAID . ") AND (COALESCE(phone,'') != '' OR COALESCE(email,'') != '') AND checkout_at > ? ORDER BY checkout_at DESC LIMIT 15", [date('Y-m-d H:i:s', strtotime('-10 days'))]);

/* ---------- where they came from, and which designs ---------- */
$srcExpr = "CASE WHEN COALESCE(utm_source,'') != '' THEN lower(utm_source) WHEN COALESCE(fbclid,'') != '' THEN 'meta ad' ELSE 'direct' END";
$sources = $all("SELECT $srcExpr AS s, COUNT(*) n, SUM(CASE WHEN " . TRIAL_AT . " IS NOT NULL THEN 1 ELSE 0 END) t, SUM(CASE WHEN " . REAL_PAID . " THEN 1 ELSE 0 END) p
    FROM invites WHERE is_demo = 0 AND created_at >= ? AND created_at < ? GROUP BY s ORDER BY n DESC LIMIT 8", [$F, $T]);
$designs = $all("SELECT theme, COUNT(*) n, SUM(CASE WHEN " . TRIAL_AT . " IS NOT NULL THEN 1 ELSE 0 END) t, SUM(CASE WHEN " . REAL_PAID . " THEN 1 ELSE 0 END) p
    FROM invites WHERE is_demo = 0 AND created_at >= ? AND created_at < ? GROUP BY theme ORDER BY n DESC, p DESC LIMIT 8", [$F, $T]);
$opens = $all("SELECT i.*, $rsvpSub AS rsvps FROM invites i WHERE i.is_demo = 0 AND i.status = 'paid' AND i.views > 0 ORDER BY i.views DESC LIMIT 8");
$opensTotal = (int)$one("SELECT COALESCE(SUM(views),0) FROM invites WHERE is_demo = 0 AND status = 'paid'");

/* ---------- partners ---------- */
$ptApps = (int)$one("SELECT COUNT(*) FROM partners WHERE status = 'pending'");
$ptNew = (int)$one("SELECT COUNT(*) FROM partners WHERE created_at >= ? AND created_at < ?", [$F, $T]);
$ptLive = (int)$one("SELECT COUNT(*) FROM partners WHERE status = 'approved'");
$ptStarted = (int)$one("SELECT COUNT(*) FROM invites WHERE partner_id IS NOT NULL AND is_demo = 0 AND created_at >= ? AND created_at < ?", [$F, $T]);
$ptSales = $all("SELECT i.*, p.name AS pname, p.code AS pcode FROM invites i JOIN partners p ON p.id = i.partner_id WHERE i.partner_comm > 0 AND i.partner_at >= ? AND i.partner_at < ? ORDER BY i.partner_at DESC", [$F, $T]);
$ptOwed = 0; foreach ($all("SELECT * FROM partners WHERE status = 'approved'") as $pp) $ptOwed += partner_money($pp)['ready'];

/* ---------- helpers ---------- */
function rs(int $p): string { return '₹' . number_format($p / 100, 0, '.', ','); }
function pc(int $a, int $b): string { return $b > 0 ? round($a * 100 / $b) . '%' : '–'; }
function title_of(array $row): string { return invite_title(json_decode((string)$row['data'], true) ?: []); }
function design(string $t): string { return THEMES[$t]['name'] ?? ucfirst($t); }
function ago(?string $ts): string
{
    if (!$ts) return '';
    $s = time() - strtotime($ts);
    if ($s < 0) { $s = -$s; $h = (int)floor($s / 3600); return $h >= 24 ? 'in ' . floor($h / 24) . 'd ' . ($h % 24) . 'h' : 'in ' . $h . 'h ' . floor(($s % 3600) / 60) . 'm'; }
    if ($s < 3600) return max(1, (int)floor($s / 60)) . 'm ago';
    if ($s < 86400) return floor($s / 3600) . 'h ago';
    return floor($s / 86400) . 'd ago';
}
function wa(?string $phone, string $msg): string
{
    $p = preg_replace('/\D/', '', (string)$phone);
    if (strlen($p) < 10) return '';
    return 'https://wa.me/91' . substr($p, -10) . '?text=' . rawurlencode($msg);
}
$base = base_url();
/** Which ad a couple came from, in plain words. The Malayalam ad runs without a tag, so an untagged Meta click since it started is most likely that one. */
function ad_name(array $row): string
{
    $src = strtolower(trim((string)($row['utm_source'] ?? ''))); $c = trim((string)($row['utm_campaign'] ?? ''));
    if ($src === 'meta_english') return 'English ad';
    if ($src === '' && $c === '') {
        if (empty($row['fbclid'])) return 'Direct, no ad';
        return (string)$row['created_at'] >= '2026-12-29' ? 'Malayalam ad (likely)' : 'Older Meta ad';
    }
    return mb_strimwidth(trim(str_replace('_', ' ', $c !== '' ? $c : $src)), 0, 40, '…');
}
/** The wedding city from the venue they typed ("Lulu Hall, Kochi" gives Kochi), else the city from their payment details. */
function wedding_city(array $row): string
{
    static $known = ['Thiruvananthapuram','Trivandrum','Kollam','Pathanamthitta','Alappuzha','Alleppey','Kottayam','Idukki','Thodupuzha','Ernakulam','Kochi','Cochin','Aluva','Angamaly','Thrissur','Guruvayur','Palakkad','Malappuram','Manjeri','Tirur','Kozhikode','Calicut','Wayanad','Kalpetta','Kannur','Thalassery','Kasaragod',
        'Bengaluru','Bangalore','Mysuru','Mangaluru','Mangalore','Chennai','Coimbatore','Madurai','Salem','Tiruchirappalli','Trichy','Hyderabad','Secunderabad','Vijayawada','Visakhapatnam','Tirupati','Mumbai','Navi Mumbai','Thane','Pune','Nagpur','Nashik','Delhi','New Delhi','Gurugram','Gurgaon','Noida','Ghaziabad','Faridabad',
        'Jaipur','Udaipur','Jodhpur','Ahmedabad','Surat','Vadodara','Rajkot','Lucknow','Kanpur','Agra','Varanasi','Patna','Ranchi','Kolkata','Guwahati','Bhubaneswar','Bhopal','Indore','Raipur','Chandigarh','Ludhiana','Amritsar','Dehradun','Goa','Dubai'];
    static $notCity = ['india','kerala','karnataka','tamil nadu','tamilnadu','telangana','andhra pradesh','maharashtra','gujarat','rajasthan','uttar pradesh','west bengal','punjab','haryana','bihar','odisha','assam'];
    $d = json_decode((string)$row['data'], true) ?: []; $v = [];
    foreach (($d['events'] ?? []) as $ev) if (is_array($ev) && ($x = trim((string)($ev['venue'] ?? ''))) !== '' && !preg_match('/^(at )?(our |my |bride\'?s |groom\'?s )?(home|house|residence|tba|tbd)$/i', $x)) {
        if (preg_match('/wedding|nikah|marriage|vivah|muhurtham|kalyan/i', (string)($ev['name'] ?? ''))) array_unshift($v, $x); else $v[] = $x;
    }
    foreach ($v as $x) { $hit = ''; foreach ($known as $k) if (preg_match('/\\b' . $k . '\\b/i', $x) && strlen($k) > strlen($hit)) $hit = $k; if ($hit !== '') return $hit; }
    foreach ($v as $x) {
        $p = array_values(array_filter(array_map(fn($q) => trim(preg_replace('/[\\d-]{5,}/', '', $q), " .\t"), explode(',', $x)), fn($q) => $q !== '' && !in_array(mb_strtolower($q), $notCity, true)));
        if (count($p) > 1) return mb_strimwidth(end($p), 0, 30, '…');
    }
    if ($c = trim((string)((customer_get('invite', (int)$row['id']) ?: [])['city'] ?? ''))) return $c;
    return $v ? mb_strimwidth($v[0], 0, 34, '…') : '';
}
/** The extra line under a couple's name in every list. */
function from_line(array $row): string
{
    $c = wedding_city($row);
    return '<small class="from">📍 ' . ($c !== '' ? e($c) : 'city not added') . ' · 📣 ' . e(ad_name($row)) . '</small>';
}
/** The WhatsApp message for a couple on a free trial: their first names, guest opens, RSVPs, wedding date, when it ends and the price. */
function trial_msg(array $row): string
{
    global $base;
    $d = json_decode((string)$row['data'], true) ?: [];
    $first = function ($n) { $n = trim((string)$n); return $n === '' ? '' : ucfirst(strtolower(strtok($n, ' '))); };
    $who = trim($first($d['p1'] ?? '') . ' & ' . $first($d['p2'] ?? ''), ' &') ?: 'there';
    $wd = 0; foreach (($d['events'] ?? []) as $ev) { if (is_array($ev) && !empty($ev['date']) && ($t = strtotime((string)$ev['date']))) { $wd = $wd ? min($wd, $t) : $t; } }
    $exp = strtotime((string)$row['expires_at']); $ended = $exp < time();
    $v = (int)$row['views']; $r = (int)($row['rsvps'] ?? 0);
    $price = rs(100 * price('premium'));
    $offer = offer_active() ? ' (' . rs(100 * regular_price('premium')) . ' after ' . date('j M', offer_end()) . ')' : '';
    $link = $base . '/p/' . $row['token'];
    $stats = $v ? ($v . ' guest' . ($v > 1 ? 's have' : ' has') . ' already opened it' . ($r ? ' and ' . $r . ' sent ' . ($r > 1 ? 'their RSVPs' : 'an RSVP') : '')) : '';
    $soon = $wd && $wd > time() && $wd - time() < 45 * 86400 ? ' Your wedding is on ' . date('j M', $wd) . ', so guests will keep opening it till then.' : '';
    if ($ended) {
        $m = "Hi " . $who . "! This is TheWedLink. " . ($stats ? 'Your wedding invite did well: ' . $stats . '. ' : '')
           . "Your free days ended on " . date('j M', $exp) . ", so guests now see only a preview." . $soon
           . " Reopen it for " . $price . " once" . $offer . ". Everything you made is saved.";
    } elseif (opens_limited($row) && (int)$row['preview_opens'] >= open_limit($row)) {
        $m = "Hi " . $who . "! This is TheWedLink. Lovely news: all " . open_limit($row) . " free opens of your wedding invite are used 🎉 New guests can't see it yet." . $soon
           . " Open it to every guest for " . $price . " once" . $offer . ". Love it, or your money back in 7 days.";
    } elseif (!empty($row['trial_started_at']) && time() - strtotime((string)$row['trial_started_at']) < 2 * 86400) {
        // day 1: help first, no selling
        $ph = !empty($d['photos']); $vn = !empty($d['events'][0]['venue']);
        $need = !$ph && !$vn ? 'your photo and the venue' : (!$ph ? 'your photo' : (!$vn ? 'the venue' : 'any other function, like Haldi or Reception'));
        return "Hi " . $who . "! This is TheWedLink. Your wedding invite looks lovely 😊 Shall I add " . $need . " for you? Just send it here and I'll do it today, free.\n\nYour page: " . $link;
    } else {
        $when = date('Y-m-d', $exp) === date('Y-m-d') ? 'today at ' . date('g:i a', $exp) : (date('Y-m-d', $exp) === date('Y-m-d', strtotime('+1 day')) ? 'tomorrow' : 'on ' . date('j M', $exp));
        $m = "Hi " . $who . "! This is TheWedLink. " . ($stats ? 'Lovely news: ' . $stats . ' 🎉 ' : 'Hope your family is enjoying your wedding invite. ')
           . "Your free days end " . $when . "." . $soon
           . " Open it to every guest till the wedding for " . $price . " once" . $offer . ", with every RSVP kept.";
    }
    return $m . "\n\nPay here: " . $link . "\n\nWant any change before you share it more? Just reply 🙏";
}
$waIcon = '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.7a2.8 2.8 0 0 0 1.8-1.3 2.3 2.3 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>';
/** One couple as a row: status, design, wedding date, details, phone, their page and a WhatsApp button. */
function person_row(array $row): string
{
    global $base, $waIcon;
    $t = title_of($row); $dd = json_decode((string)$row['data'], true) ?: [];
    $wd = ''; $hasVenue = false;
    foreach (($dd['events'] ?? []) as $ev) { if (!is_array($ev)) continue; if (!$wd && !empty($ev['date'])) $wd = (string)$ev['date']; if (trim((string)($ev['venue'] ?? '')) !== '') $hasVenue = true; }
    $isPaid = $row['status'] === 'paid' && (int)$row['amount'] > 100;
    if ($isPaid) $st = '<span class="tag live">Paid ' . e(rs((int)$row['amount'])) . '</span>';
    elseif ((int)$row['trial'] === 1) $st = strtotime((string)$row['expires_at']) > time() ? '<span class="tag live">Trial · ends ' . e(ago($row['expires_at'])) . '</span>' : '<span class="tag end">Trial ended</span>';
    elseif ($row['status'] === 'paid') $st = '<span class="tag">Live free</span>';
    elseif (!empty($row['checkout_at'])) $st = '<span class="tag end">Opened payment</span>';
    elseif (!empty($row['saved_at'])) $st = '<span class="tag">Saved for later</span>';
    elseif (!empty($row['peek_at'])) $st = '<span class="tag">Showed family</span>';
    else $st = '<span class="tag">Not live yet</span>';
    $msg = $isPaid
        ? "Hi! This is TheWedLink. Thank you for making your wedding website for " . $t . " with us. Is everything looking right? If you'd like any change, just reply here.\n\nYour page: " . $base . '/p/' . $row['token']
        : "Hi! This is TheWedLink. I saw you made a wedding website for " . $t . ". How did it look? If you'd like help adding the venue, photos or anything else, just reply here and I'll set it up for you.\n\nYour page: " . $base . '/p/' . $row['token'];
    $w = wa($row['phone'], $msg);
    $ph = preg_replace('/\D/', '', (string)$row['phone']);
    $n = count((array)($dd['photos'] ?? []));
    $h = '<div class="row"><div class="who"><b>' . e($t) . '</b>'
        . '<small>' . $st . ' · ' . e(design($row['theme'])) . ' · made ' . e(ago($row['created_at'])) . '</small>'
        . '<small>' . ($wd && strtotime($wd) ? 'Wedding ' . e(date('j M Y', strtotime($wd))) : 'No date') . ' · ' . ($hasVenue ? 'venue ✓' : 'no venue') . ' · ' . ($n ? $n . ' photo' . ($n > 1 ? 's' : '') : 'no photo') . ((int)$row['views'] ? ' · ' . (int)$row['views'] . ' opens' : '') . '</small>' . from_line($row)
        . '<small class="contact">';
    $bits = [];
    if (strlen($ph) >= 10) $bits[] = '<a href="tel:+91' . e(substr($ph, -10)) . '">' . e(substr($ph, -10)) . '</a>';
    if (!empty($row['email'])) $bits[] = '<a href="mailto:' . e($row['email']) . '">' . e($row['email']) . '</a>';
    if (!$bits) $bits[] = 'No number';
    $bits[] = '<a href="' . e($base . '/p/' . $row['token']) . '" target="_blank" rel="noopener">Open their page</a>';
    $h .= implode(' · ', $bits) . '</small></div>';
    if ($w) $h .= '<a class="wa" href="' . e($w) . '" target="_blank" rel="noopener" aria-label="WhatsApp ' . e($t) . '">' . $waIcon . '</a>';
    elseif (!empty($row['email'])) $h .= '<a class="wa" style="background:var(--ink)" href="mailto:' . e($row['email']) . '?subject=' . rawurlencode('Your wedding website') . '&amp;body=' . rawurlencode($msg) . '" aria-label="Email">@</a>';
    return $h . '</div>';
}
$link = $key !== '' ? $base . '/admin/m.php?k=' . $key : '';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#2A1A21">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Pulse">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title>Pulse · TheWedLink</title>
<style>
  :root { --bg: #FBF6F3; --card: #fff; --ink: #2A1A21; --ink2: #6E5A62; --line: #EFE4DF; --plum: #8C2346; --gold: #B98A3E; --green: #1F7A4D; --greenbg: #E8F5EE; --red: #B3392F; --wa: #25D366; }
  * { box-sizing: border-box; }
  html { -webkit-text-size-adjust: 100%; }
  body { margin: 0; background: var(--bg); color: var(--ink); font: 15px/1.45 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding-bottom: calc(40px + env(safe-area-inset-bottom)); }
  .top { background: var(--ink); color: #fff; padding: calc(14px + env(safe-area-inset-top)) 16px 0; position: sticky; top: 0; z-index: 5; }
  .top h1 { margin: 0; font-size: 1.15rem; display: flex; align-items: center; gap: 8px; letter-spacing: .01em; }
  .top h1 i { width: 9px; height: 9px; border-radius: 50%; background: #4ADE80; box-shadow: 0 0 0 4px rgba(74,222,128,.18); }
  .top small { display: block; color: #CDBCC3; font-size: .8rem; margin-top: 2px; }
  .chips { display: flex; gap: 6px; overflow-x: auto; padding: 12px 0; scrollbar-width: none; margin: 0 -16px; padding-left: 16px; padding-right: 16px; }
  .chips::-webkit-scrollbar { display: none; }
  .chips a { flex: none; padding: 8px 14px; border-radius: 99px; color: #EBDDE2; background: rgba(255,255,255,.08); text-decoration: none; font-weight: 600; font-size: .9rem; }
  .chips a.on { background: #fff; color: var(--ink); }
  main { padding: 14px 16px 0; max-width: 640px; margin: 0 auto; }
  .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .tile { background: var(--card); border-radius: 16px; padding: 14px; box-shadow: 0 0 0 1px var(--line); min-width: 0; }
  .tile span { display: block; color: var(--ink2); font-size: .8rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
  .tile b { display: block; font-size: 1.9rem; line-height: 1.15; margin-top: 4px; font-variant-numeric: tabular-nums; }
  .tile small { display: block; color: var(--ink2); font-size: .8rem; margin-top: 2px; }
  .tile.hero { background: var(--plum); color: #fff; box-shadow: none; }
  .tile.hero span, .tile.hero small { color: #F3D9E1; }
  .tile.good b { color: var(--green); }
  a.tile { color: inherit; text-decoration: none; display: block; }
  a.tile small { color: var(--plum); }
  a.fr { color: inherit; text-decoration: none; }
  a.fr:active { background: #FBF6F3; }
  .fr p small { color: var(--plum); font-weight: 600; }
  .drill { display: none; scroll-margin-top: 130px; }
  .drill:target { display: block; }
  .drill h2 em a { color: var(--plum); margin-left: 6px; }
  a.tile.hero small { color: #F3D9E1; }
  .contact a { color: var(--plum); }
  h2 { font-size: 1rem; margin: 26px 2px 10px; display: flex; justify-content: space-between; align-items: baseline; gap: 8px; }
  h2 em { font-style: normal; font-weight: 500; color: var(--ink2); font-size: .82rem; }
  .card { background: var(--card); border-radius: 16px; box-shadow: 0 0 0 1px var(--line); overflow: hidden; }
  .funnel { padding: 6px 14px 12px; }
  .fr { display: grid; grid-template-columns: 1fr auto; gap: 2px 10px; padding: 8px 0; border-bottom: 1px solid var(--line); }
  .fr:last-child { border-bottom: 0; }
  .fr p { margin: 0; font-size: .92rem; }
  .fr b { font-variant-numeric: tabular-nums; }
  .fr b small { color: var(--ink2); font-weight: 500; margin-left: 6px; }
  .bar { grid-column: 1 / -1; height: 6px; background: #F4ECE8; border-radius: 9px; overflow: hidden; }
  .bar i { display: block; height: 100%; background: var(--plum); border-radius: 9px; }
  .fr.warn .bar i { background: #D9A3A0; }
  .row { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-bottom: 1px solid var(--line); }
  .row:last-child { border-bottom: 0; }
  .row .who { flex: 1; min-width: 0; }
  .row .who b { display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .row .who small { display: block; color: var(--ink2); font-size: .82rem; }
  .row .amt { font-weight: 700; color: var(--green); white-space: nowrap; }
  .tag { display: inline-block; font-size: .72rem; font-weight: 700; padding: 2px 7px; border-radius: 99px; background: #F4ECE8; color: var(--ink2); vertical-align: 1px; }
  .tag.live { background: var(--greenbg); color: var(--green); }
  .tag.end { background: #FBE7E4; color: var(--red); }
  .wa { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 50%; background: var(--wa); color: #fff; text-decoration: none; }
  .wa svg { width: 22px; height: 22px; }
  .trow { border-bottom: 1px solid var(--line); }
  .trow .row { border-bottom: 0; padding-bottom: 6px; }
  .trow.done { opacity: .55; }
  .msg { padding: 0 14px 12px; }
  .msg p { margin: 0 0 8px; padding: 10px 12px; background: #DCF8C6; color: #1B2B1E; border-radius: 10px 10px 10px 2px; font-size: .86rem; line-height: 1.45; overflow-wrap: anywhere; }
  .sent-tag[hidden] { display: none; }
  .msg-b { display: flex; gap: 8px; flex-wrap: wrap; }
  .btn-s { display: inline-flex; align-items: center; min-height: 36px; padding: 0 14px; border-radius: 99px; background: var(--wa); color: #fff; font: inherit; font-size: .85rem; font-weight: 600; text-decoration: none; border: 0; cursor: pointer; }
  .btn-s.ghost { background: none; color: var(--ink); border: 1px solid var(--line); }
  .rcp { align-items: flex-start; scroll-margin-top: 130px; }
  .rcp img { flex: none; width: 60px; height: 88px; object-fit: cover; border-radius: 10px; }
  .rcp .msg-b { margin-top: 8px; align-items: center; }
  .rcp .btn-s { min-height: 44px; } .btn-s.yes { background: var(--plum); }
  .rc-all summary { padding: 14px; font-weight: 600; color: var(--plum); cursor: pointer; }
  .empty { padding: 16px 14px; color: var(--ink2); margin: 0; font-size: .92rem; }
  table { width: 100%; border-collapse: collapse; font-size: .9rem; }
  th, td { padding: 10px 14px; text-align: left; border-bottom: 1px solid var(--line); }
  th { color: var(--ink2); font-size: .75rem; text-transform: uppercase; letter-spacing: .04em; font-weight: 600; }
  td.n, th.n { text-align: right; font-variant-numeric: tabular-nums; }
  tr:last-child td { border-bottom: 0; }
  .note { color: var(--ink2); font-size: .82rem; margin: 8px 4px 0; }
  .linkbox { padding: 14px; }
  .linkbox input { width: 100%; font: inherit; font-size: .85rem; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--line); background: #FBF6F3; color: var(--ink); }
  .btns { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
  .btn { flex: 1; min-height: 44px; border: 0; border-radius: 12px; background: var(--ink); color: #fff; font: inherit; font-weight: 700; cursor: pointer; padding: 0 14px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
  .btn.ghost { background: #F4ECE8; color: var(--ink); }
  .foot { text-align: center; color: var(--ink2); font-size: .8rem; margin: 26px 0 0; }
  .foot a { color: var(--plum); }
</style>
</head>
<body>
<header class="top">
  <h1><i aria-hidden="true"></i>TheWedLink Pulse</h1>
  <small><?= e($rLabel) ?><?= $r === 'max' ? '' : ' · ' . e(date('j M', strtotime($from))) . ($to !== date('Y-m-d', strtotime($from . ' +1 day')) ? ' – ' . e(date('j M', strtotime($to . ' -1 day'))) : '') ?> · updated <?= e(date('g:i a')) ?></small>
  <nav class="chips" aria-label="Date range">
    <?php foreach ($ranges as $k => $x): ?><a class="<?= $k === $r ? 'on' : '' ?>" href="?r=<?= $k ?>"><?= e($x[0]) ?></a><?php endforeach; ?>
  </nav>
</header>
<main>
  <section class="grid" aria-label="Summary">
    <a class="tile hero link" href="#d-paid"><span>Paid</span><b><?= $paidN + $bioN ?></b><small><?= rs($rev) ?> revenue</small></a>
    <a class="tile link" href="#d-trials"><span>Trials</span><b><?= $trialsN ?></b><small>free <?= TRIAL_DAYS ?> days started</small></a>
    <a class="tile link" href="#d-couples"><span>Customers</span><b><?= $customers ?></b><small>couples started a design</small></a>
    <a class="tile link" href="#d-numbers"><span>Gave a number</span><b><?= $contacts ?></b><small><?= pc($contacts, $customers) ?> of couples</small></a>
  </section>

  <?php $drills = [
      'd-paid' => ['Paid', $paidRows, 'No payments in this period yet.'],
      'd-trials' => ['Trials started', $trialRows, 'No trials started in this period.'],
      'd-couples' => ['Couples who started', array_slice(array_reverse($started), 0, 100), 'No couples in this period yet.'],
      'd-numbers' => ['Gave a number', array_reverse($contactRows), 'Nobody gave a WhatsApp number or email in this period.'],
  ];
  foreach ($drills as $id => [$label, $rows, $none]): ?>
  <section class="drill" id="<?= $id ?>">
    <h2><?= e($label) ?> <em><?= e($rLabel) ?> · <a href="#">Close ✕</a></em></h2>
    <div class="card">
      <?php if (!$rows): ?><p class="empty"><?= e($none) ?></p><?php endif; ?>
      <?php foreach ($rows as $row) echo person_row($row); ?>
      <?php if ($id === 'd-paid' && $bioN): ?><div class="row"><div class="who"><b>Biodata</b><small><?= $bioN ?> paid</small></div><span class="amt"><?= rs($bioRev) ?></span></div><?php endif; ?>
      <?php if ($id === 'd-couples' && count($started) > 100): ?><p class="empty">Showing the latest 100 of <?= count($started) ?>.</p><?php endif; ?>
    </div>
  </section>
  <?php endforeach; ?>

  <h2>From visit to paid <em><?= e($rLabel) ?></em></h2>
  <div class="card funnel">
    <?php $top = max(1, $visits, $customers);
    $steps = [
        ['Visited the home page', $visits, null],
        ['Opened Create', $createViews, $visits],
        ['Started a design', $customers, $createViews ?: $visits, '', 'd-couples'],
        ['Changed nothing after 1 minute', $quick, $customers, 'warn', 'f-quick'],
        ['Added a venue', $venue, $customers, '', 'f-venue'],
        ['Added a photo', $photo, $customers, '', 'f-photo'],
        ['Showed family, no number', $peek, $customers, '', 'f-peek'],
        ['Gave WhatsApp or email', $contacts, $customers, '', 'd-numbers'],
        ['Saved for later', $saved, $customers, '', 'f-saved'],
        ['Went live (trial or free)', $published, $customers, '', 'f-live'],
        ['Opened payment', $checkout, $customers, '', 'f-checkout'],
        ['Paid', $paidN, $customers, '', 'd-paid'],
    ];
    foreach ($steps as $s): $w = $top > 0 ? max(1.5, min(100, $s[1] * 100 / $top)) : 0; ?>
      <?php $go = !empty($s[4]) && $s[1] > 0; $tag = $go ? 'a href="#' . $s[4] . '"' : 'div'; ?>
      <<?= $tag ?> class="fr<?= !empty($s[3]) ? ' ' . $s[3] : '' ?><?= $go ? ' go' : '' ?>"><p><?= e($s[0]) ?><?= $go ? ' <small>›</small>' : '' ?></p><b><?= (int)$s[1] ?><?php if ($s[2] !== null): ?><small><?= pc((int)$s[1], (int)$s[2]) ?></small><?php endif; ?></b><div class="bar"><i style="width:<?= $s[1] ? $w : 0 ?>%"></i></div></<?= $go ? 'a' : 'div' ?>>
    <?php endforeach; ?>
  </div>
  <p class="note">Percentages compare with the step above, or with couples who started. "Paid" here counts couples who started in this period; the Paid tile counts every payment in it.</p>

  <?php foreach ([
      'f-quick' => ['Changed nothing after 1 minute', 'quick'], 'f-venue' => ['Added a venue', 'venue'], 'f-photo' => ['Added a photo', 'photo'], 'f-peek' => ['Showed family, no number', 'peek'],
      'f-saved' => ['Saved for later', 'saved'], 'f-live' => ['Went live (trial or free)', 'live'], 'f-checkout' => ['Opened payment', 'checkout'],
  ] as $id => [$label, $k]): $rows = array_slice(array_reverse($fl[$k]), 0, 100); if (!$rows) continue; ?>
  <section class="drill" id="<?= $id ?>">
    <h2><?= e($label) ?> <em><?= e($rLabel) ?> · <a href="#">Close ✕</a></em></h2>
    <div class="card"><?php foreach ($rows as $row) echo person_row($row); ?></div>
  </section>
  <?php endforeach; ?>

  <section class="grid" style="margin-top:12px" aria-label="Money and guests">
    <div class="tile"><span>Ad spend</span><b><?= $spend ? rs($spend) : '–' ?></b><small><?= $spend ? ($customers ? rs((int)round($spend / $customers)) . ' per couple' : 'no couples yet') : 'add it in Admin' ?></small></div>
    <div class="tile <?= $spend && $rev >= $spend ? 'good' : '' ?>"><span>Profit</span><b><?= $spend || $rev ? rs($rev - $fees - $spend) : '–' ?></b><small><?= $spend ? ($paidN ? rs((int)round($spend / max(1, $paidN))) . ' per sale' : 'no sale yet') : 'after fees' ?></small></div>
    <div class="tile"><span>RSVPs</span><b><?= $rsvpN ?></b><small>from guests</small></div>
    <div class="tile"><span>Free plan</span><b><?= $freeN ?></b><small><?= $enqN ? $enqN . ' enquiries' : 'went live free' ?></small></div>
  </section>


  <h2>Trials: message these <em>live now</em></h2>
  <div class="card">
    <?php if (!$trialsLive): ?><p class="empty">No trials running right now.</p><?php endif; ?>
    <?php foreach ($trialsLive as $row): $t = title_of($row); $ended = strtotime((string)$row['expires_at']) < time();
        $msg = trial_msg($row); $w = wa($row['phone'], $msg); ?>
      <div class="trow" data-id="<?= (int)$row['id'] ?>">
      <div class="row"><div class="who"><b><?= e($t) ?> <span class="tag live sent-tag" hidden>Sent ✓</span></b><small><?= $ended ? '<span class="tag end">Ended ' . e(ago($row['expires_at'])) . '</span>' : '<span class="tag live">Ends ' . e(ago($row['expires_at'])) . '</span>' ?> · <?= e(design($row['theme'])) ?> · <?= (int)$row['views'] ?> opens<?= opens_limited($row) ? ' · ' . min(open_limit($row), (int)$row['preview_opens']) . ' of ' . open_limit($row) . ' people' : '' ?><?= (int)$row['rsvps'] ? ' · ' . (int)$row['rsvps'] . ' RSVP' : '' ?><?= $w ? '' : (!empty($row['email']) ? ' · email only' : ' · no number') ?></small><?= from_line($row) ?></div>
        <?php if ($w): ?><a class="wa js-send" href="<?= e($w) ?>" target="_blank" rel="noopener" aria-label="WhatsApp <?= e($t) ?>"><?= $waIcon ?></a><?php elseif (!empty($row['email'])): ?><a class="wa js-send" style="background:var(--ink)" href="mailto:<?= e($row['email']) ?>?subject=<?= rawurlencode('Your wedding invite') ?>&amp;body=<?= rawurlencode($msg) ?>" aria-label="Email">@</a><?php endif; ?></div>
      <div class="msg"><p><?= nl2br(e($msg)) ?></p><div class="msg-b"><?php if ($w): ?><a class="btn-s js-send" href="<?= e($w) ?>" target="_blank" rel="noopener">Send on WhatsApp</a><?php elseif (!empty($row['email'])): ?><a class="btn-s js-send" href="mailto:<?= e($row['email']) ?>?subject=<?= rawurlencode('Your wedding invite') ?>&amp;body=<?= rawurlencode($msg) ?>">Send by email</a><?php endif; ?><button type="button" class="btn-s ghost js-copy" data-msg="<?= e($msg) ?>">Copy</button></div></div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ($checkoutLeft): ?>
  <h2>Opened payment, didn't pay <em>last 10 days</em></h2>
  <div class="card">
    <?php foreach ($checkoutLeft as $row): $t = title_of($row); $d = json_decode((string)$row['data'], true) ?: [];
        $first = function ($n) { $n = trim((string)$n); return $n === '' ? '' : ucfirst(strtolower(strtok($n, ' '))); };
        $who = trim($first($d['p1'] ?? '') . ' & ' . $first($d['p2'] ?? ''), ' &') ?: 'there';
        // their own name (from the payment form), wedding date, guest opens and free days, so it reads like a person wrote it
        $cn = $first((customer_get('invite', (int)$row['id']) ?: [])['name'] ?? '');
        $wd = 0; foreach (($d['events'] ?? []) as $ev) if (is_array($ev) && !empty($ev['date']) && ($x = strtotime((string)$ev['date']))) $wd = $wd ? min($wd, $x) : $x;
        $v = (int)$row['views']; $exp = !empty($row['trial']) && !empty($row['expires_at']) ? strtotime((string)$row['expires_at']) : 0;
        $msg = "Hi " . ($cn ?: $who) . "! This is TheWedLink 😊 " . ($cn ? "The wedding website for " . $who . " looks lovely" : "Your wedding website looks lovely")
            . ($wd > time() && $wd < time() + 90 * 86400 ? ", and " . date('j F', $wd) . " is coming soon" : "") . "."
            . ($v > 1 ? " It has already been opened " . $v . " times." : "")
            . "\n\nI saw you opened the payment page but it didn't finish. Did something go wrong with the payment, or would you like to change anything first? Just tell me here and I'll help you myself."
            . "\n\nTo finish it, open this in Chrome, then GPay or PhonePe opens in one tap:\n" . $base . '/p/' . $row['token']
            . "\n\nIt's " . rs(100 * price('premium')) . " once" . (offer_active() ? ' (' . rs(100 * regular_price('premium')) . ' after ' . date('j M', offer_end()) . ')' : '') . ", for all your guests. Don't love it? Full money back within 7 days 🙏"
            . ($exp > time() ? "\n\nYour free link works till " . date('j M', $exp) . "." : "");
        $w = wa($row['phone'], $msg); ?>
      <div class="trow" data-id="c<?= (int)$row['id'] ?>">
      <div class="row"><div class="who"><b><?= e($t) ?> <span class="tag live sent-tag" hidden>Sent ✓</span></b><small><span class="tag end">Opened payment <?= e(ago($row['checkout_at'])) ?></span> · <?= e(design($row['theme'])) ?><?= (int)$row['views'] ? ' · ' . (int)$row['views'] . ' opens' : '' ?><?= $w ? '' : (!empty($row['email']) ? ' · email only' : ' · no number') ?></small><?= from_line($row) ?></div>
        <?php if ($w): ?><a class="wa js-send" href="<?= e($w) ?>" target="_blank" rel="noopener" aria-label="WhatsApp <?= e($t) ?>"><?= $waIcon ?></a><?php elseif (!empty($row['email'])): ?><a class="wa js-send" style="background:var(--ink)" href="mailto:<?= e($row['email']) ?>?subject=<?= rawurlencode('Your wedding invite') ?>&amp;body=<?= rawurlencode($msg) ?>" aria-label="Email">@</a><?php endif; ?></div>
      <div class="msg"><p><?= nl2br(e($msg)) ?></p><div class="msg-b"><?php if ($w): ?><a class="btn-s js-send" href="<?= e($w) ?>" target="_blank" rel="noopener">Send on WhatsApp</a><?php elseif (!empty($row['email'])): ?><a class="btn-s js-send" href="mailto:<?= e($row['email']) ?>?subject=<?= rawurlencode('Your wedding invite') ?>&amp;body=<?= rawurlencode($msg) ?>">Send by email</a><?php endif; ?><button type="button" class="btn-s ghost js-copy" data-msg="<?= e($msg) ?>">Copy</button></div></div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php $realRows = array_values(array_filter($all('SELECT * FROM invites WHERE is_demo = 0'), fn($x) => !empty(invite_data($x)['photos'])));
  usort($realRows, fn($a, $b) => real_score($b) <=> real_score($a));
  $realLeft = REAL_MIN - count(array_filter($realRows, fn($x) => $x['real_ok_at'])); ?>
  <h2 id="real">Real couples for the website <em>fullest first</em></h2>
  <p class="note" style="margin:0 4px 10px">Tap Ask to message a couple. When they say yes, tap "They said yes" and their website joins the home page.<?= $realLeft > 0 ? ' <b>The home page section opens after ' . $realLeft . ' more ' . ($realLeft === 1 ? 'yes' : 'yeses') . '.</b>' : ' <a href="/real" target="_blank" rel="noopener" style="color:var(--plum)">See what visitors see</a>' ?></p>
  <div class="card">
    <?php if (!$realRows): ?><p class="empty">No couple has added a photo yet.</p><?php endif; ?>
    <?php foreach ($realRows as $i => $row): $d = invite_data($row); $p = real_payload($row); $who = $p['p1'] . ' & ' . $p['p2']; $n = count($p['photos']); $city = real_city($d);
        $msg = "Hi " . $who . "! This is TheWedLink 😊 Your wedding website looks beautiful. Can we show it on TheWedLink as a real example for other couples?\n\nWe'd show only your first names, city, design and the photos on your website. Never your phone number, venue, date or family names. You can remove it any time.\n\nIf you're both happy with it, tap \"Yes, show ours\" here:\n" . $base . '/p/' . $row['token'] . '#show';
        $w = wa($row['phone'], $msg);
        $act = fn($do, $cls, $label) => '<form method="post" action="/admin/m.php?r=' . e($r) . '" style="margin:0"><input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '"><input type="hidden" name="id" value="' . (int)$row['id'] . '"><button class="btn-s ' . $cls . '" name="do" value="' . $do . '">' . $label . '</button></form>'; ?>
      <?php if ($i === 8): ?><details class="rc-all"><summary>Show all the other couples</summary><?php endif; ?>
      <div class="row rcp" id="rc<?= (int)$row['id'] ?>"><img src="<?= e($p['photos'][0]) ?>" alt="" loading="lazy" width="60" height="88"><div class="who"><b><?= e($who) ?></b>
        <small><?= $n ?> photo<?= $n > 1 ? 's' : '' ?> · <?= e(design($row['theme'])) ?><?= $city !== '' ? ' · ' . e($city) : '' ?></small>
        <?php if ($row['real_ok_at']): ?><small><span class="tag live">On the website</span> <?= $row['real_by'] === 'couple' ? 'they tapped yes' : 'you marked yes' ?> <?= e(date('j M', strtotime($row['real_ok_at']))) ?></small><?php elseif ($row['real_by'] === 'no'): ?><small><span class="tag end">They said no</span></small><?php endif; ?>
        <div class="msg-b"><?php if ($row['real_ok_at']): ?><a class="btn-s ghost" href="/real/<?= e($row['real_key']) ?>" target="_blank" rel="noopener">See it</a><?= $act('real_off', 'ghost', 'Take off') ?><?php elseif ($row['real_by'] !== 'no'): ?><?php if ($w): ?><a class="btn-s" href="<?= e($w) ?>" target="_blank" rel="noopener">Ask</a><?php elseif (!empty($row['email'])): ?><a class="btn-s" href="mailto:<?= e($row['email']) ?>?subject=<?= rawurlencode('Your wedding website') ?>&amp;body=<?= rawurlencode($msg) ?>">Ask by email</a><?php else: ?><small>No number</small><?php endif; ?><?= $act('real_yes', 'yes', 'They said yes') ?><?php endif; ?></div></div></div>
    <?php endforeach; if (count($realRows) > 8) echo '</details>'; ?>
  </div>

  <h2>Saved for later <em>not live yet</em></h2>
  <div class="card">
    <?php if (!$savedLater): ?><p class="empty">Nobody yet. Couples who tap "Save it for later" show up here.</p><?php endif; ?>
    <?php foreach ($savedLater as $row): $t = title_of($row); $dd = json_decode((string)$row['data'], true) ?: []; $wd = '';
        foreach (($dd['events'] ?? []) as $ev) if (is_array($ev) && !empty($ev['date'])) { $wd = (string)$ev['date']; break; }
        $msg = "Hi! This is TheWedLink. You saved your wedding invitation for " . $t . ". Whenever you're ready, here's your page to finish it: " . $base . '/p/' . $row['token'] . "\n\nWant help adding the venue or photos? Just reply here and we'll set it up for you."; ?>
      <div class="row"><div class="who"><b><?= e($t) ?></b><small><?= e(design($row['theme'])) ?> · saved <?= e(ago($row['saved_at'])) ?><?= $wd && strtotime($wd) ? ' · wedding ' . e(date('j M Y', strtotime($wd))) : '' ?></small><?= from_line($row) ?></div>
        <a class="wa" href="<?= e(wa($row['phone'], $msg)) ?>" target="_blank" rel="noopener" aria-label="WhatsApp <?= e($t) ?>"><?= $waIcon ?></a></div>
    <?php endforeach; ?>
  </div>

  <h2>Paid <em><?= e($rLabel) ?></em></h2>
  <div class="card">
    <?php if (!$paidRows && !$bioN): ?><p class="empty">No payments in this period yet.</p><?php endif; ?>
    <?php foreach ($paidRows as $row): ?>
      <div class="row"><div class="who"><b><?= e(title_of($row)) ?></b><small><?= e(design($row['theme'])) ?> · <?= e(date('j M, g:i a', strtotime((string)$row['paid_at']))) ?></small><?= from_line($row) ?></div><span class="amt"><?= rs((int)$row['amount']) ?></span></div>
    <?php endforeach; ?>
    <?php if ($bioN): ?><div class="row"><div class="who"><b>Biodata</b><small><?= $bioN ?> paid</small></div><span class="amt"><?= rs($bioRev) ?></span></div><?php endif; ?>
  </div>

  <h2>Partners <em><?= e($rLabel) ?></em></h2>
  <section class="grid" aria-label="Partners">
    <div class="tile"><span>Applications</span><b><?= $ptApps ?></b><small><?= $ptApps ? 'waiting for you' : 'none waiting' ?><?= $ptNew ? ' · ' . $ptNew . ' new' : '' ?></small></div>
    <div class="tile"><span>Partner couples</span><b><?= $ptStarted ?></b><small><?= count($ptSales) ?> paid · <?= $ptLive ?> partners live</small></div>
  </section>
  <div class="card" style="margin-top:10px">
    <?php foreach ($ptSales as $row): ?><div class="row"><div class="who"><b><?= e(title_of($row)) ?></b><small>via <?= e($row['pname']) ?> · <?= e($row['pcode']) ?> · partner earns <?= rs((int)$row['partner_comm']) ?></small></div><span class="amt"><?= rs((int)$row['amount']) ?></span></div><?php endforeach; ?>
    <div class="row"><div class="who"><b>Ready to pay partners</b><small>across all partners, all time</small></div><span class="amt" style="color:var(--ink)"><?= rs($ptOwed) ?></span></div>
    <?php if ($isAdmin): ?><div class="row"><a class="btn ghost" href="/admin/partners.php">Open partners</a></div><?php endif; ?>
  </div>

  <h2>Where couples came from <em><?= e($rLabel) ?></em></h2>
  <div class="card"><?php if (!$sources): ?><p class="empty">No couples in this period yet.</p><?php else: ?>
    <table><thead><tr><th>Source</th><th class="n">Started</th><th class="n">Trials</th><th class="n">Paid</th></tr></thead><tbody>
    <?php foreach ($sources as $s): ?><tr><td><?= e(['meta_english' => 'English ad', 'meta ad' => 'Meta ad, no tag (Malayalam and older)'][$s['s']] ?? $s['s']) ?></td><td class="n"><?= (int)$s['n'] ?></td><td class="n"><?= (int)$s['t'] ?></td><td class="n"><?= (int)$s['p'] ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?></div>

  <h2>Designs couples picked <em><?= e($rLabel) ?></em></h2>
  <div class="card"><?php if (!$designs): ?><p class="empty">No couples in this period yet.</p><?php else: ?>
    <table><thead><tr><th>Design</th><th class="n">Started</th><th class="n">Trials</th><th class="n">Paid</th></tr></thead><tbody>
    <?php foreach ($designs as $s): ?><tr><td><?= e(design($s['theme'])) ?></td><td class="n"><?= (int)$s['n'] ?></td><td class="n"><?= (int)$s['t'] ?></td><td class="n"><?= (int)$s['p'] ?></td></tr><?php endforeach; ?>
    </tbody></table><?php endif; ?></div>

  <h2>Guests opening invites <em><?= number_format($opensTotal) ?> opens in all</em></h2>
  <div class="card"><?php if (!$opens): ?><p class="empty">No guest opens yet.</p><?php else: ?>
    <?php foreach ($opens as $row): ?>
      <div class="row"><div class="who"><b><?= e(title_of($row)) ?></b><small><?= e(design($row['theme'])) ?> · <?= (int)$row['trial'] ? 'trial' : ($row['plan'] === 'free' ? 'free' : 'paid') ?><?= (int)$row['rsvps'] ? ' · ' . (int)$row['rsvps'] . ' RSVP' : '' ?></small></div><b><?= (int)$row['views'] ?></b></div>
    <?php endforeach; ?><?php endif; ?></div>
  <p class="note">Opens count guests only (not the couple's own phone, not link-preview bots). This list is all time.</p>

  <?php if ($isAdmin): ?>
  <h2 id="link">Your private phone link</h2>
  <div class="card linkbox">
    <?php if ($link): ?>
      <input type="text" readonly value="<?= e($link) ?>" id="pl" aria-label="Private link" onclick="this.select()">
      <div class="btns"><button class="btn" type="button" id="cp">Copy link</button>
        <form method="post" style="flex:1;display:flex"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="do" value="newkey"><button class="btn ghost" style="width:100%" onclick="return confirm('Make a new link? The old one stops working.')">New link</button></form></div>
      <p class="note">Anyone with this link sees your numbers and couples' phone numbers. Keep it to yourself. Tap "New link" if it ever leaks. On iPhone: open it in Safari, Share, Add to Home Screen.</p>
    <?php else: ?>
      <p style="margin:0 0 10px">Make a private link that opens this page on your phone without the Admin password.</p>
      <form method="post"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="do" value="newkey"><button class="btn" style="width:100%">Make my private link</button></form>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <p class="foot"><a href="/admin/">Full Admin</a> · Pull down or come back to refresh</p>
</main>
<script>
  (function () {
    var cp = document.getElementById('cp');
    if (cp) cp.addEventListener('click', function () {
      var i = document.getElementById('pl');
      (navigator.clipboard ? navigator.clipboard.writeText(i.value) : Promise.reject()).catch(function () { i.select(); document.execCommand('copy'); }).then(function () { cp.textContent = 'Copied'; setTimeout(function () { cp.textContent = 'Copy link'; }, 1600); });
    });
    // trial messages: copy, and remember who was messaged today (on this phone)
    var today = new Date().toDateString();
    function sentKey(id) { return 'wl_sent_' + id; }
    function mark(tr) { tr.classList.add('done'); var t = tr.querySelector('.sent-tag'); if (t) t.hidden = false; }
    document.querySelectorAll('.trow').forEach(function (tr) {
      try { if (localStorage.getItem(sentKey(tr.dataset.id)) === today) mark(tr); } catch (x) {}
      tr.querySelectorAll('.js-send').forEach(function (a) { a.addEventListener('click', function () { try { localStorage.setItem(sentKey(tr.dataset.id), today); } catch (x) {} mark(tr); }); });
      var c = tr.querySelector('.js-copy');
      if (c) c.addEventListener('click', function () { (navigator.clipboard ? navigator.clipboard.writeText(c.dataset.msg) : Promise.reject()).then(function () { c.textContent = 'Copied'; setTimeout(function () { c.textContent = 'Copy'; }, 1600); }, function () { prompt('Copy the message:', c.dataset.msg); }); });
    });
    // open the full list when coming back to a couple inside it
    var hc = /^#rc\d+$/.test(location.hash) && document.querySelector(location.hash), hd = hc && hc.closest('details');
    if (hd) { hd.open = true; hc.scrollIntoView(); }
    // fresh numbers whenever you come back to the app after a minute
    var t = Date.now();
    document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'visible' && Date.now() - t > 60000) location.reload(); });
    setInterval(function () { if (document.visibilityState === 'visible' && window.scrollY < 40) location.reload(); }, 180000);
  })();
</script>
</body>
</html>
