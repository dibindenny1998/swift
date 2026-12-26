<?php
require dirname(__DIR__) . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

$secure = str_starts_with(base_url(), 'https');
session_name('wladmin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/admin', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = rand_hex(16);

function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function check_csrf(): void { if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Session expired. Go back and try again.'); } }
function admin_hash(): string { return setting('admin_hash') ?: ADMIN_DEFAULT_HASH; }

$flash = '';
$ip = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 64);

if (($_GET['logout'] ?? '') === '1') { session_destroy(); header('Location: /admin/'); exit; }

if (empty($_SESSION['admin'])) {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        $key = 'fail:' . $ip;
        [$n, $ts] = array_map('intval', explode('|', setting($key) ?: '0|0') + [0, 0]);
        if ($n >= 8 && time() - $ts < 900) {
            $err = 'Too many wrong attempts. Wait 15 minutes and try again.';
        } elseif (password_verify((string)($_POST['password'] ?? ''), admin_hash())) {
            session_regenerate_id(true);
            $_SESSION['admin'] = 1;
            set_setting($key, '0|0');
            header('Location: /admin/'); exit;
        } else {
            sleep(1);
            set_setting($key, (time() - $ts < 900 ? $n + 1 : 1) . '|' . time());
            $err = 'That password is not right.';
        }
    }
    site_head('Admin | ' . setting('brand'));
    echo '<body><main class="wrap" style="max-width:420px;padding:80px 0"><div class="card"><h1 style="font-size:2rem">Admin</h1>'
        . '<form method="post" style="margin-top:20px">' . csrf_field()
        . '<div class="field"><label for="pw">Password</label><input id="pw" type="password" name="password" autocomplete="current-password" required autofocus></div>'
        . ($err ? '<p class="err">' . e($err) . '</p>' : '')
        . '<button class="btn" style="width:100%">Log in</button></form></div></main></body></html>';
    exit;
}

$pdo = db();
$view = $_GET['v'] ?? 'dash';

/* ---------- customer list as a CSV file (opens in Excel or Google Sheets) ---------- */
if ($view === 'customers' && !empty($_GET['csv'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="customers-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Date', 'For', 'Name', 'Mobile', 'Email', 'Address', 'City', 'State', 'PIN', 'Status', 'Amount (Rs)', 'Link']);
    foreach (customer_rows() as $r) fputcsv($out, [$r['created_at'], $r['for'], $r['name'], $r['phone'], $r['email'], $r['address'], $r['city'], $r['state'], $r['pincode'], $r['status'], $r['amount'], $r['link']]);
    exit;
}

/* ---------- actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $act = $_POST['act'] ?? '';
    if ($act === 'spend') {
        $day = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['day'] ?? '') ? $_POST['day'] : date('Y-m-d');
        $amt = (int)round((float)($_POST['amount'] ?? 0));
        if ($amt > 0) $pdo->prepare('INSERT INTO adspend (day, amount, note, created_at) VALUES (?,?,?,?)')->execute([$day, $amt, mb_substr(trim((string)($_POST['note'] ?? '')), 0, 80), now()]);
        header('Location: /admin/?saved=spend'); exit;
    }
    if (in_array($act, ['refund_go', 'refund_mark', 'refund_reject'], true)) {
        $st = $pdo->prepare('SELECT * FROM refunds WHERE id = ?'); $st->execute([(int)($_POST['id'] ?? 0)]); $rf = $st->fetch();
        $msg = 'notfound';
        if ($rf && $rf['status'] === 'requested') {
            if ($act === 'refund_go') { [$ok, $m] = refund_process($rf); $msg = $ok ? 'refunded' : 'error'; }
            elseif ($act === 'refund_mark') { refund_mark_done($rf, 'manual'); $msg = 'refunded'; }
            else { $pdo->prepare("UPDATE refunds SET status = 'rejected', done_at = ? WHERE id = ?")->execute([now(), $rf['id']]); $msg = 'rejected'; }
        }
        header('Location: /admin/?v=refunds&r=' . $msg); exit;
    }
    if ($act === 'spend_del') {
        $pdo->prepare('DELETE FROM adspend WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        header('Location: /admin/'); exit;
    }
    if ($act === 'mail_test') {
        $to = setting('notify_email') ?: setting('support_email') ?: setting('mail_from');
        $ok = $to && mail_send($to, 'Test email from ' . setting('brand'), ['This is a test. If you can read this, couples are getting your emails too.', ['Open admin', base_url() . '/admin/']], 'test');
        header('Location: /admin/?v=settings&mt=' . ($ok ? 'ok' : 'fail') . '#mailbox'); exit;
    }
    if ($act === 'settings') {
        foreach (['brand', 'business_name', 'site_domain', 'demo_video', 'support_phone', 'support_email', 'notify_email', 'address', 'pixel_id', 'clarity_id', 'test_email'] as $k) set_setting($k, mb_substr(trim((string)($_POST[$k] ?? '')), 0, 200));
        $mf = strtolower(trim((string)($_POST['mail_from'] ?? ''))); set_setting('mail_from', filter_var($mf, FILTER_VALIDATE_EMAIL) ? $mf : '');
        if (trim((string)($_POST['smtp_pass'] ?? '')) !== '') { set_setting('smtp_pass', (string)$_POST['smtp_pass']); set_setting('smtp_error', ''); }
        if (!empty($_POST['smtp_clear'])) set_setting('smtp_pass', '');
        $tc = preg_replace('/\D/', '', (string)($_POST['test_code'] ?? '')); set_setting('test_code', strlen($tc) === 6 ? $tc : '');
        foreach (['price_premium', 'price_built', 'founding_price'] as $k) { $v = (int)($_POST[$k] ?? 0); if ($v >= 1) set_setting($k, (string)$v); } if ((int)($_POST['price_premium'] ?? 0) >= 1) set_setting('price_next', (string)(int)$_POST['price_premium']);
        foreach (['founding_total', 'founding_taken', 'launch_total'] as $k) if (isset($_POST[$k])) set_setting($k, (string)max(0, (int)$_POST[$k]));
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($_POST['founding_until'] ?? ''))) set_setting('founding_until', $_POST['founding_until'] . ' 23:59:59');
        set_setting('offer_on', !empty($_POST['offer_on']) ? '1' : '0');
        foreach (['founding_on', 'reviews_on', 'reviews_real'] as $k) set_setting($k, !empty($_POST[$k]) ? '1' : '0');
        $rv = [];
        foreach ((array)($_POST['rv_text'] ?? []) as $i => $t) {
            $t = mb_substr(trim((string)$t), 0, 400);
            if ($t !== '') $rv[] = ['name' => mb_substr(trim((string)($_POST['rv_name'][$i] ?? '')), 0, 60), 'place' => mb_substr(trim((string)($_POST['rv_place'][$i] ?? '')), 0, 60), 'text' => $t];
        }
        set_setting('reviews', $rv ? json_encode($rv, JSON_UNESCAPED_UNICODE) : '');
        if (($op = (int)($_POST['offer_premium'] ?? 0)) >= 1) set_setting('offer_premium', (string)$op);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($_POST['offer_until'] ?? ''))) set_setting('offer_until', $_POST['offer_until'] . ' 23:59:59');
        set_setting('google_client_id', mb_substr(trim((string)($_POST['google_client_id'] ?? '')), 0, 200));
        set_setting('mail_from', mb_substr(trim((string)($_POST['mail_from'] ?? '')), 0, 120));
        foreach (['ref_friend_off', 'ref_reward'] as $k) if (isset($_POST[$k])) set_setting($k, (string)max(0, min(1000, (int)$_POST[$k])));
        foreach (['cf_app_id', 'cf_secret'] as $k) { $v = trim((string)($_POST[$k] ?? '')); if ($v !== '') set_setting($k, $v); }
        if (isset($_POST['card_daily_cap'])) set_setting('card_daily_cap', (string)max(1, min(5000, (int)$_POST['card_daily_cap'])));
        if (!empty($_POST['anthropic_key_off'])) set_setting('anthropic_key', '');
        if (isset($_POST['cf_mode'])) set_setting('cf_mode', $_POST['cf_mode'] === 'test' ? 'test' : 'live');
        $pk = trim((string)($_POST['payu_key'] ?? ''));
        if ($pk !== '') set_setting('payu_key', $pk);
        set_setting('payu_mode', ($_POST['payu_mode'] ?? '') === 'live' ? 'live' : 'test');
        foreach (['payu_salt', 'capi_token', 'anthropic_key'] as $k) { $v = trim((string)($_POST[$k] ?? '')); if ($v !== '') set_setting($k, $v); }
        header('Location: /admin/?v=settings&saved=1'); exit;
    }
    if ($act === 'slot_upload' || $act === 'slot_remove') {
        $key = (string)($_POST['slot'] ?? '');
        $slots = all_slots();
        if (!isset($slots[$key])) { header('Location: /admin/?v=images'); exit; }
        $dest = slot_file($key);
        if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0750, true);
        if ($act === 'slot_remove') { @unlink($dest); header('Location: /admin/?v=images&ok=removed#' . $key); exit; }
        $f = $_FILES['image'] ?? null;
        $info = $f && $f['error'] === UPLOAD_ERR_OK ? @getimagesize($f['tmp_name']) : false;
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) { header('Location: /admin/?v=images&err=type#' . $key); exit; }
        $img = @imagecreatefromstring((string)file_get_contents($f['tmp_name']));
        if (!$img) { header('Location: /admin/?v=images&err=type#' . $key); exit; }
        $w = imagesx($img); $h = imagesy($img);
        $s = min(1, $slots[$key]['w'] / $w, $slots[$key]['h'] / $h);
        if ($s >= 1) $s = min(1, max($slots[$key]['w'] / $w, $slots[$key]['h'] / $h));
        $nw = max(1, (int)round($w * $s)); $nh = max(1, (int)round($h * $s));
        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imageinterlace($dst, true);
        imagejpeg($dst, $dest, 84);
        imagedestroy($img); imagedestroy($dst);
        header('Location: /admin/?v=images&ok=uploaded#' . $key); exit;
    }
    if ($act === 'enq_done') {
        $pdo->prepare("UPDATE enquiries SET status = CASE WHEN status = 'done' THEN 'new' ELSE 'done' END WHERE id = ?")->execute([(int)($_POST['id'] ?? 0)]);
        header('Location: /admin/?v=custom'); exit;
    }
    if ($act === 'rzp_clear') {
        set_setting('payu_key', ''); set_setting('payu_salt', ''); set_setting('cf_app_id', ''); set_setting('cf_secret', '');
        header('Location: /admin/?v=settings&saved=1'); exit;
    }
    if ($act === 'password') {
        $cur = (string)($_POST['current'] ?? ''); $new = (string)($_POST['new'] ?? '');
        if (!password_verify($cur, admin_hash())) { header('Location: /admin/?v=settings&pw=wrong'); exit; }
        if (mb_strlen($new) < 10) { header('Location: /admin/?v=settings&pw=short'); exit; }
        set_setting('admin_hash', password_hash($new, PASSWORD_DEFAULT));
        header('Location: /admin/?v=settings&pw=ok'); exit;
    }
}

/* ---------- metrics ---------- */
function metrics(string $from): array
{
    $pdo = db();
    $q = fn(string $sql, array $p = []) => (function () use ($pdo, $sql, $p) { $s = $pdo->prepare($sql); $s->execute($p); return $s->fetchColumn(); })();
    $rev = (int)$q("SELECT COALESCE(SUM(amount),0) FROM invites WHERE status='paid' AND is_demo=0 AND paid_at >= ?", [$from . ' 00:00:00'])
        + (int)$q("SELECT COALESCE(SUM(amount),0) FROM biodata WHERE paid=1 AND is_demo=0 AND paid_at >= ?", [$from . ' 00:00:00']);
    $orders = (int)$q("SELECT COUNT(*) FROM invites WHERE status='paid' AND is_demo=0 AND amount > 0 AND paid_at >= ?", [$from . ' 00:00:00'])
        + (int)$q("SELECT COUNT(*) FROM biodata WHERE paid=1 AND is_demo=0 AND paid_at >= ?", [$from . ' 00:00:00']);
    $free = (int)$q("SELECT COUNT(*) FROM invites WHERE status='paid' AND plan='free' AND paid_at >= ?", [$from . ' 00:00:00']);
    $bios = (int)$q("SELECT COUNT(*) FROM biodata WHERE created_at >= ?", [$from . ' 00:00:00']);
    $drafts = (int)$q("SELECT COUNT(*) FROM invites WHERE created_at >= ?", [$from . ' 00:00:00']);
    $checkouts = (int)$q("SELECT COUNT(*) FROM invites WHERE checkout_at >= ?", [$from . ' 00:00:00']);
    $visits = (int)$q("SELECT COALESCE(SUM(landing),0) FROM visits WHERE day >= ?", [$from]);
    $spend = (int)$q("SELECT COALESCE(SUM(amount),0) FROM adspend WHERE day >= ?", [$from]);
    $fees = (int)round($rev * 0.0236);
    return ['free' => $free, 'bios' => $bios, 'rev' => $rev, 'orders' => $orders, 'drafts' => $drafts, 'checkouts' => $checkouts, 'visits' => $visits,
        'spend' => $spend * 100, 'fees' => $fees, 'profit' => $rev - $fees - $spend * 100];
}
function pct(int $a, int $b): string { return $b > 0 ? round($a * 100 / $b, 1) . '%' : '–'; }
function money(int $paise): string { return ($paise < 0 ? '−' : '') . rupees(abs($paise)); }

$ranges = ['today' => [date('Y-m-d'), 'Today'], '7' => [date('Y-m-d', strtotime('-6 days')), 'Last 7 days'], '30' => [date('Y-m-d', strtotime('-29 days')), 'Last 30 days'], 'all' => ['2000-01-01', 'All time']];
$r = isset($ranges[$_GET['r'] ?? '']) ? $_GET['r'] : '7';

site_head('Admin | ' . setting('brand'));
?>
<body>
<style>
  .adm-nav { display: flex; gap: 6px; flex-wrap: wrap; }
  header.top { position: static; }
  header.top .top-in { height: auto; min-height: 64px; flex-wrap: wrap; padding: 10px 0; }
  @media (max-width: 800px) {
    header.top .top-in { flex-direction: column; align-items: flex-start; gap: 8px; }
    .adm-nav { flex-wrap: nowrap; overflow-x: auto; width: 100%; padding-bottom: 4px; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    .adm-nav a { flex: none; }
  }
  .adm-nav a { padding: 8px 14px; border-radius: 99px; text-decoration: none; color: var(--plum); font-weight: 600; font-size: .95rem; }
  .adm-nav a.on { background: var(--plum); color: #fff; }
  .adm { padding: 26px 0 80px; }
  .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 18px 0 26px; }
  .kpi { background: #fff; border-radius: 18px; padding: 18px; box-shadow: 0 0 0 1px var(--line); }
  .kpi span { font-size: .88rem; color: var(--plum-2); }
  .kpi b { display: block; font-family: var(--display); font-weight: 400; font-size: 2rem; line-height: 1.15; }
  .kpi small { color: var(--plum-2); }
  .kpi.big { background: var(--plum); color: #fff; }
  .kpi.big span, .kpi.big small { color: #F2D9DF; }
  .kpi.good b { color: var(--leaf); } .kpi.bad b { color: var(--kumkum); }
  .tbl { width: 100%; border-collapse: collapse; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 0 0 1px var(--line); font-size: .95rem; }
  .tbl th, .tbl td { padding: 10px 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
  .tbl th { font-size: .82rem; color: var(--plum-2); background: #F6F5EE; }
  .tbl td.n, .tbl th.n { text-align: right; font-variant-numeric: tabular-nums; }
  .scroll { overflow-x: auto; }
  .chips2 { display: flex; gap: 6px; flex-wrap: wrap; }
  .chips2 a { padding: 6px 14px; border-radius: 99px; box-shadow: 0 0 0 1px var(--line); text-decoration: none; color: var(--plum); font-size: .92rem; background: #fff; }
  .chips2 a.on { box-shadow: 0 0 0 2px var(--kumkum); font-weight: 700; }
  .inline-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; }
  .inline-form .field { margin: 0; }
  .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 18px; }
  .pill { display: inline-block; padding: 1px 8px; border-radius: 99px; font-size: .78rem; font-weight: 600; background: var(--rose-2); }
  .pill.ok { background: #DFF2E5; color: var(--leaf); }
  .linkbtn { background: none; border: 0; color: var(--kumkum); cursor: pointer; font: inherit; padding: 0; text-decoration: underline; }
  h2.sub { font-size: 1.6rem; margin: 30px 0 12px; }
  .slots-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
  .slot-card { padding: 18px; }
  .slot-card h3 { font-family: var(--body); font-weight: 700; font-size: 1.05rem; margin-top: 12px; }
  .slot-prev { width: 100%; max-height: 260px; border-radius: 12px; overflow: hidden; background: linear-gradient(135deg, #F7E7E3, #EBD9BF); display: grid; place-items: center; color: var(--plum-2); font-size: .9rem; }
  .slot-prev img { width: 100%; height: 100%; object-fit: cover; }
  .prompt { width: 100%; font: 400 .85rem/1.45 var(--body); color: var(--plum); background: var(--rose); border: 1px solid var(--line); border-radius: 10px; padding: 10px; resize: vertical; }
  @media (max-width: 800px) { .kpis { grid-template-columns: 1fr 1fr; } .grid2 { grid-template-columns: 1fr; } }
</style>
<header class="top"><div class="wrap top-in">
  <a class="logo" href="/admin/"><?= e(setting('brand')) ?> admin</a>
  <nav class="adm-nav">
    <a href="/admin/" class="<?= $view === 'dash' ? 'on' : '' ?>">Money</a>
    <a href="/admin/?v=orders" class="<?= $view === 'orders' ? 'on' : '' ?>">Orders</a>
    <a href="/admin/?v=leads" class="<?= $view === 'leads' ? 'on' : '' ?>">Unpaid</a>
    <a href="/admin/?v=bio" class="<?= $view === 'bio' ? 'on' : '' ?>">Biodata</a>
    <a href="/admin/?v=customers" class="<?= $view === 'customers' ? 'on' : '' ?>">Customers</a>
    <a href="/admin/?v=users" class="<?= $view === 'users' ? 'on' : '' ?>">Accounts</a>
    <a href="/admin/?v=refs" class="<?= $view === 'refs' ? 'on' : '' ?>">Referrals</a>
    <?php $rfOpen = (int)$pdo->query("SELECT COUNT(*) FROM refunds WHERE status = 'requested'")->fetchColumn(); ?>
    <a href="/admin/?v=refunds" class="<?= $view === 'refunds' ? 'on' : '' ?>">Refunds<?= $rfOpen ? ' (' . $rfOpen . ')' : '' ?></a>
    <a href="/admin/?v=emails" class="<?= $view === 'emails' ? 'on' : '' ?>">Emails</a>
    <a href="/admin/?v=blog" class="<?= $view === 'blog' ? 'on' : '' ?>">Blog</a>
    <a href="/admin/?v=custom" class="<?= $view === 'custom' ? 'on' : '' ?>">Custom</a>
    <a href="/admin/?v=images" class="<?= $view === 'images' ? 'on' : '' ?>">Images</a>
    <a href="/admin/?v=settings" class="<?= $view === 'settings' ? 'on' : '' ?>">Settings</a>
    <a href="/admin/partners.php">Partners</a>
    <a href="/admin/m.php">Phone view</a>
    <a href="/admin/?logout=1">Log out</a>
  </nav>
</div></header>
<main class="wrap adm">
<?php if (!payments_live()): ?>
  <p class="demo" style="margin-bottom:18px"><b>Payments are not connected.</b> Customers get Premium free. Add your Cashfree keys in <a href="/admin/?v=settings">Settings</a> before you run ads.</p>
<?php endif; ?>

<?php if ($view === 'dash'):
    $m = metrics($ranges[$r][0]);
    $roas = $m['spend'] > 0 ? round($m['rev'] / $m['spend'], 2) . 'x' : '–';
?>
  <?php $sv = $pdo->query("SELECT * FROM invites WHERE saved_at IS NOT NULL AND preview_at IS NULL AND status != 'paid' AND is_demo = 0 AND phone IS NOT NULL AND phone != '' ORDER BY saved_at DESC LIMIT 40")->fetchAll(); if ($sv): ?>
  <div class="card" style="margin-bottom:18px">
    <h2>Saved for later: follow up</h2>
    <p class="lead" style="font-size:.92rem">These couples liked a design but weren't ready. Their free days haven't started. A friendly, helpful message works best.</p>
    <div class="scroll" style="margin-top:10px"><table class="tbl"><thead><tr><th>Couple</th><th>Saved</th><th>Wedding</th><th>Phone</th><th></th></tr></thead><tbody>
    <?php foreach ($sv as $row): $dd = invite_data($row); $wd = ''; foreach (($dd['events'] ?? []) as $ev) { if (!empty($ev['date'])) { $wd = (string)$ev['date']; break; } }
        $msg = "Hi! This is TheWedLink. You saved your wedding invitation for " . invite_title($dd) . ". Whenever you're ready, here's your page to finish it: " . base_url() . '/p/' . $row['token'] . "\n\nWant help adding the venue or photos? Just reply here and we'll set it up for you."; ?>
      <tr><td><b><?= e(invite_title($dd)) ?></b><br><a href="/p/<?= e($row['token']) ?>" target="_blank" rel="noopener">Open</a> · <?= e(THEMES[$row['theme']]['name'] ?? $row['theme']) ?></td>
      <td><?= e(date('j M, g:i a', strtotime((string)$row['saved_at']))) ?></td>
      <td><?= $wd !== '' && strtotime($wd) ? e(date('j M Y', strtotime($wd))) : '–' ?></td>
      <td><?= e($row['phone']) ?></td>
      <td><a class="btn small" style="width:auto;background:#25D366" href="https://wa.me/91<?= e($row['phone']) ?>?text=<?= rawurlencode($msg) ?>" target="_blank" rel="noopener">WhatsApp</a></td></tr>
    <?php endforeach; ?></tbody></table></div>
  </div>
  <?php endif; ?>
  <?php $tr = $pdo->query("SELECT i.*, u.email AS acct_email FROM invites i LEFT JOIN users u ON u.id = i.user_id WHERE ((i.trial = 1 AND i.expires_at > datetime('now', '-2 days')) OR (i.preview_at IS NOT NULL AND i.status != 'paid' AND i.is_demo = 0)) ORDER BY COALESCE(i.preview_at, i.trial_started_at) DESC")->fetchAll(); ?>
  <?php if ($tr): ?>
  <div class="card" style="margin-bottom:18px">
    <h2>Family previews and trials: follow these up</h2>
    <p class="lead" style="font-size:.92rem">These couples gave their WhatsApp number. A friendly message within a day works best.</p>
    <div class="scroll" style="margin-top:10px"><table class="tbl"><thead><tr><th>Couple</th><th>Status</th><th>Opens</th><th>Contact</th><th></th></tr></thead><tbody>
    <?php foreach ($tr as $row): $dd = invite_data($row); $mail = $row['email'] ?: ($row['acct_email'] ?? ''); $isPrev = $row['status'] !== 'paid'; $end = $isPrev ? (string)$row['preview_at'] : invite_expiry($row); $gone = !$isPrev && invite_expired($row);
        $seen = (int)$row['views'] > 0 ? ' ' . (int)$row['views'] . ' guests have already opened it.' : '';
        $msg = $isPrev ? "Hi! This is TheWedLink. Your wedding invitation for " . invite_title($dd) . " looks lovely." . ((int)$row['preview_opens'] ? ' ' . min(open_limit($row), (int)$row['preview_opens']) . ' of the ' . open_limit($row) . ' free preview opens are used.' : '') . " Did your family like it? Anything you'd like changed before you send it to everyone? " . (offer_active() ? "The early couple price is ₹" . price('premium') . " until " . date('j M', offer_end()) . ". " : '') . "Your page: " . base_url() . '/p/' . $row['token'] : "Hi! Hope your family loved your wedding website for " . invite_title($dd) . "." . $seen . " Your free trial " . ($gone ? 'ended' : 'ends') . " on " . date('j M', strtotime($end)) . ". Keep it live till your wedding for ₹" . price('premium') . ", once: " . base_url() . '/p/' . $row['token'] . "\n\nNeed help adding venues or photos? Just reply."; ?>
      <tr><td><b><?= e(invite_title($dd)) ?></b><br><a href="/i/<?= e($row['slug']) ?>" target="_blank" rel="noopener">View</a></td>
      <td><?= $isPrev ? '<span class="pill ok">Family preview</span> since ' : ($gone ? '<span class="pill">Trial ended</span> ' : '<span class="pill ok">Trial ends</span> ') ?><?= e(date('j M, g:i a', strtotime($end))) ?></td>
      <td><?= (int)$row['views'] ?></td><td><?= $row['phone'] ? e($row['phone']) . '<br>' : '' ?><?= e($mail) ?></td>
      <td><?php if ($row['phone']): ?><a class="btn small" style="width:auto;background:#25D366;margin-bottom:6px" href="https://wa.me/91<?= e($row['phone']) ?>?text=<?= rawurlencode($msg) ?>" target="_blank" rel="noopener">WhatsApp</a><br><?php endif; ?><?php if ($mail): ?><a class="btn small" style="width:auto" href="mailto:<?= e($mail) ?>?subject=<?= rawurlencode('Your wedding website: ' . invite_title($dd)) ?>&amp;body=<?= rawurlencode($msg) ?>">Email</a><?php endif; ?></td></tr>
    <?php endforeach; ?></tbody></table></div>
  </div>
  <?php endif; ?>
  <div class="chips2"><?php foreach ($ranges as $k => $v): ?><a class="<?= $k === $r ? 'on' : '' ?>" href="/admin/?r=<?= $k ?>"><?= $v[1] ?></a><?php endforeach; ?></div>
  <div class="kpis">
    <div class="kpi big"><span>Profit after ads and fees</span><b><?= money($m['profit']) ?></b><small>Revenue minus ad spend minus payment fees</small></div>
    <div class="kpi"><span>Revenue</span><b><?= money($m['rev']) ?></b><small><?= $m['orders'] ?> paid orders</small></div>
    <div class="kpi"><span>Ad spend</span><b><?= money($m['spend']) ?></b><small>Entered by you below</small></div>
    <div class="kpi <?= $m['spend'] > 0 ? ($m['rev'] >= $m['spend'] ? 'good' : 'bad') : '' ?>"><span>Return on ad spend</span><b><?= $roas ?></b><small>Above 1x means ads pay for themselves</small></div>
    <div class="kpi"><span>Visitors</span><b><?= $m['visits'] ?></b><small>Landing page views</small></div>
    <div class="kpi"><span>Invites started</span><b><?= $m['drafts'] ?></b><small><?= pct($m['drafts'], $m['visits']) ?> of visitors</small></div>
    <div class="kpi"><span>Opened payment</span><b><?= $m['checkouts'] ?></b><small><?= pct($m['checkouts'], $m['drafts']) ?> of invites started</small></div>
    <div class="kpi"><span>Paid</span><b><?= $m['orders'] ?></b><small><?= pct($m['orders'], $m['visits']) ?> of visitors</small></div>
    <div class="kpi"><span>Published free</span><b><?= $m['free'] ?></b><small>Free plan invites</small></div>
    <div class="kpi"><span>Biodata started</span><b><?= $m['bios'] ?></b><small>Paid ones count in Revenue</small></div>
  </div>

  <?php $src = $pdo->prepare("SELECT CASE WHEN COALESCE(utm_source,'') = '' THEN (CASE WHEN COALESCE(fbclid,'') <> '' THEN 'meta (no tag)' ELSE 'direct / other' END) ELSE lower(utm_source) END AS s,
        COALESCE(NULLIF(utm_campaign,''), '–') AS c, COUNT(*) AS started, SUM(CASE WHEN checkout_at IS NOT NULL THEN 1 ELSE 0 END) AS checkout,
        SUM(CASE WHEN status='paid' AND plan <> 'free' AND is_demo=0 AND amount > 0 THEN 1 ELSE 0 END) AS paid, SUM(CASE WHEN status='paid' AND plan='free' THEN 1 ELSE 0 END) AS free,
        COALESCE(SUM(CASE WHEN status='paid' AND is_demo=0 THEN amount ELSE 0 END),0) AS rev
      FROM invites WHERE created_at >= ? GROUP BY s, c ORDER BY started DESC LIMIT 20"); $src->execute([$ranges[$r][0] . ' 00:00:00']); $srcRows = $src->fetchAll(); ?>
  <h2 class="sub">Where they came from (<?= e($ranges[$r][1]) ?>)</h2>
  <?php if (!$srcRows): ?><p class="lead">No websites started in this period yet.</p><?php else: ?>
  <div class="scroll"><table class="tbl"><thead><tr><th>Source</th><th>Campaign</th><th class="n">Started</th><th class="n">Published free</th><th class="n">Opened payment</th><th class="n">Paid</th><th class="n">Revenue</th></tr></thead><tbody>
  <?php foreach ($srcRows as $row): ?><tr><td><?= e($row['s']) ?></td><td><?= e($row['c']) ?></td><td class="n"><?= (int)$row['started'] ?></td><td class="n"><?= (int)$row['free'] ?></td><td class="n"><?= (int)$row['checkout'] ?></td><td class="n"><?= (int)$row['paid'] ?></td><td class="n"><?= money((int)$row['rev']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>

  <?php $lt = $pdo->prepare("SELECT COALESCE(NULLIF(last_campaign,''), NULLIF(utm_campaign,''), CASE WHEN fbclid != '' THEN 'meta-ad' ELSE '(direct)' END) c,
        SUM(CASE WHEN trial_started_at IS NOT NULL THEN 1 ELSE 0 END) trials, SUM(CASE WHEN status='paid' AND is_demo=0 AND amount > 100 THEN 1 ELSE 0 END) paid,
        COALESCE(SUM(CASE WHEN status='paid' AND is_demo=0 AND amount > 100 THEN amount ELSE 0 END),0) rev
      FROM invites WHERE COALESCE(trial_started_at, paid_at, created_at) >= ? AND (trial_started_at IS NOT NULL OR (status='paid' AND amount > 100)) GROUP BY c ORDER BY paid DESC, trials DESC LIMIT 20");
    $lt->execute([$ranges[$r][0] . ' 00:00:00']); $ltRows = $lt->fetchAll(); ?>
  <h2 class="sub">Which ad brought them back to go live or pay (<?= e($ranges[$r][1]) ?>)</h2>
  <p class="lead" style="font-size:.9rem">The last ad they tapped before going live free or paying. Retargeting shows here as rt_started / rt_visitors.</p>
  <?php if (!$ltRows): ?><p class="lead">No free trials or payments in this period yet.</p><?php else: ?>
  <div class="scroll"><table class="tbl"><thead><tr><th>Last ad</th><th class="n">Went live free</th><th class="n">Paid</th><th class="n">Revenue</th></tr></thead><tbody>
  <?php foreach ($ltRows as $row): ?><tr><td><?= e($row['c']) ?></td><td class="n"><?= (int)$row['trials'] ?></td><td class="n"><?= (int)$row['paid'] ?></td><td class="n"><?= money((int)$row['rev']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>

  <div class="card">
    <h2>Add today's ad spend</h2>
    <p class="lead">Copy the amount spent from Meta Ads Manager each day, so profit stays accurate.</p>
    <form method="post" class="inline-form" style="margin-top:14px"><?= csrf_field() ?><input type="hidden" name="act" value="spend">
      <div class="field"><label for="day">Date</label><input id="day" type="date" name="day" value="<?= date('Y-m-d') ?>"></div>
      <div class="field"><label for="amount">Amount (₹)</label><input id="amount" type="number" name="amount" min="1" step="1" inputmode="numeric" required></div>
      <div class="field"><label for="note">Campaign (optional)</label><input id="note" name="note" maxlength="80"></div>
      <button class="btn">Add spend</button>
    </form>
  </div>

  <h2 class="sub">Last 14 days</h2>
  <div class="scroll"><table class="tbl"><thead><tr><th>Day</th><th class="n">Visitors</th><th class="n">Started</th><th class="n">Paid</th><th class="n">Revenue</th><th class="n">Ad spend</th><th class="n">Profit</th></tr></thead><tbody>
  <?php for ($i = 0; $i < 14; $i++):
      $day = date('Y-m-d', strtotime("-$i days"));
      $s = $pdo->prepare("SELECT COALESCE(SUM(amount),0) rev, COUNT(*) n FROM invites WHERE status='paid' AND is_demo=0 AND substr(paid_at,1,10)=?"); $s->execute([$day]); $p = $s->fetch();
      $s = $pdo->prepare("SELECT COUNT(*) FROM invites WHERE substr(created_at,1,10)=?"); $s->execute([$day]); $dr = (int)$s->fetchColumn();
      $s = $pdo->prepare("SELECT COALESCE(SUM(landing),0) FROM visits WHERE day=?"); $s->execute([$day]); $vi = (int)$s->fetchColumn();
      $s = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM adspend WHERE day=?"); $s->execute([$day]); $sp = (int)$s->fetchColumn() * 100;
      $pr = (int)$p['rev'] - (int)round($p['rev'] * 0.0236) - $sp;
  ?>
    <tr><td><?= date('D j M', strtotime($day)) ?></td><td class="n"><?= $vi ?></td><td class="n"><?= $dr ?></td><td class="n"><?= (int)$p['n'] ?></td><td class="n"><?= money((int)$p['rev']) ?></td><td class="n"><?= money($sp) ?></td><td class="n" style="color:<?= $pr >= 0 ? 'var(--leaf)' : 'var(--kumkum)' ?>"><?= money($pr) ?></td></tr>
  <?php endfor; ?>
  </tbody></table></div>

  <h2 class="sub">Ad spend entries</h2>
  <?php $rows = $pdo->query('SELECT * FROM adspend ORDER BY day DESC, id DESC LIMIT 60')->fetchAll(); ?>
  <?php if (!$rows): ?><p class="lead">No ad spend entered yet.</p><?php else: ?>
  <div class="scroll"><table class="tbl"><thead><tr><th>Day</th><th>Campaign</th><th class="n">Amount</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $row): ?>
    <tr><td><?= e($row['day']) ?></td><td><?= e($row['note']) ?></td><td class="n"><?= rupees((int)$row['amount'] * 100) ?></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="spend_del"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="linkbtn">Remove</button></form></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'orders'):
    $rows = $pdo->query("SELECT * FROM invites WHERE status='paid' ORDER BY paid_at DESC LIMIT 300")->fetchAll();
    $bioPaid = $pdo->query("SELECT * FROM biodata WHERE paid=1 ORDER BY paid_at DESC LIMIT 100")->fetchAll();
?>
  <h1 style="font-size:2.4rem">Orders</h1>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">No orders yet. They appear here the moment someone pays.</p><?php else: ?>
  <div class="scroll" style="margin-top:18px"><table class="tbl"><thead><tr><th>Paid</th><th>Couple</th><th>Plan</th><th class="n">Amount</th><th>Phone</th><th>Campaign</th><th class="n">Opens</th><th>Links</th></tr></thead><tbody>
  <?php foreach ($rows as $row): $dd = invite_data($row); ?>
    <tr><td><?= date('j M, g:i a', strtotime($row['paid_at'])) ?></td><td><b><?= e(invite_title($dd)) ?></b></td>
    <td><?= e(PLAN_NAMES[$row['plan']] ?? $row['plan']) ?> <?= $row['plan'] === 'free' ? '<span class="pill">Free</span>' : ($row['is_demo'] ? '<span class="pill">Test</span>' : '<span class="pill ok">Paid</span>') ?></td>
    <td class="n"><?= $row['is_demo'] ? '–' : rupees((int)$row['amount']) ?></td>
    <td><a href="https://wa.me/91<?= e($row['phone']) ?>" target="_blank" rel="noopener"><?= e($row['phone']) ?></a></td>
    <td><?= e($row['utm_campaign'] ?: $row['utm_source']) ?></td><td class="n"><?= (int)$row['views'] ?></td>
    <td><a href="/i/<?= e($row['slug']) ?>" target="_blank" rel="noopener">Invite</a> · <a href="/p/<?= e($row['token']) ?>" target="_blank" rel="noopener">Owner page</a></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'bio'):
    $rows = $pdo->query("SELECT * FROM biodata ORDER BY id DESC LIMIT 300")->fetchAll();
?>
  <h1 style="font-size:2.4rem">Biodata</h1>
  <p class="lead" style="margin-top:8px;max-width:44em">Everyone who made a biodata. Free ones carry the red “Created by” strip; paid ones removed it for ₹<?= price('biodata') ?>.</p>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">None yet.</p><?php else: ?>
  <div class="scroll" style="margin-top:18px"><table class="tbl"><thead><tr><th>Made</th><th>Name</th><th>Status</th><th class="n">Downloads</th><th>Phone</th><th>Links</th></tr></thead><tbody>
  <?php foreach ($rows as $row): $bd = json_decode($row['data'], true) ?: []; ?>
    <tr><td><?= date('j M, g:i a', strtotime($row['created_at'])) ?></td><td><b><?= e($bd['name'] ?? '') ?></b></td>
    <td><?= $row['paid'] ? ($row['is_demo'] ? '<span class="pill">Test</span>' : '<span class="pill ok">Paid ' . rupees((int)$row['amount']) . '</span>') : 'Free' ?></td>
    <td class="n"><?= (int)$row['downloads'] ?></td>
    <td><a href="https://wa.me/91<?= e($row['phone']) ?>" target="_blank" rel="noopener"><?= e($row['phone']) ?></a></td>
    <td><a href="/b/<?= e($row['token']) ?>" target="_blank" rel="noopener">Open</a></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'customers'):
    $q = mb_strtolower(trim((string)($_GET['q'] ?? '')));
    $rows = array_values(array_filter(customer_rows(), fn($r) => $q === '' || str_contains(mb_strtolower(implode(' ', [$r['name'], $r['phone'], $r['email'], $r['city'], $r['state'], $r['pincode']])), $q)));
?>
  <h1 style="font-size:2.4rem">Customers</h1>
  <p class="lead" style="margin-top:8px;max-width:44em">Everyone who filled in their details before buying a plan or downloading a biodata.</p>
  <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px"><input type="hidden" name="v" value="customers">
    <input name="q" value="<?= e($q) ?>" placeholder="Search name, mobile, city, PIN…" style="flex:1;min-width:200px">
    <button class="btn small">Search</button><a class="btn small alt" href="/admin/?v=customers&amp;csv=1">Download CSV</a></form>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">None yet.</p><?php else: ?>
  <p class="note" style="margin-top:10px"><?= count($rows) ?> customers</p>
  <div class="scroll" style="margin-top:8px"><table class="tbl"><thead><tr><th>Date</th><th>For</th><th>Name</th><th>Mobile</th><th>Email</th><th>Address</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= date('j M, g:i a', strtotime($r['created_at'])) ?></td><td><?= e($r['for']) ?></td><td><b><?= e($r['name']) ?></b></td>
    <td><a href="https://wa.me/91<?= e($r['phone']) ?>" target="_blank" rel="noopener"><?= e($r['phone']) ?></a></td>
    <td><?= $r['email'] ? '<a href="mailto:' . e($r['email']) . '">' . e($r['email']) . '</a>' : '' ?></td>
    <td><?= e(trim(($r['address'] ? $r['address'] . ', ' : '') . $r['city'] . ', ' . $r['state'] . ' ' . $r['pincode'])) ?></td>
    <td><?= e($r['status']) ?><?= $r['amount'] ? ' · ₹' . e((string)$r['amount']) : '' ?></td>
    <td><a href="<?= e($r['link']) ?>" target="_blank" rel="noopener">Open</a></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'users'):
    $rows = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM invites i WHERE i.user_id = u.id) AS ninv, (SELECT COUNT(*) FROM biodata b WHERE b.user_id = u.id) AS nbio FROM users u ORDER BY u.id DESC LIMIT 500")->fetchAll();
?>
  <h1 style="font-size:2.4rem">Accounts</h1>
  <p class="lead" style="margin-top:8px;max-width:44em">Everyone who signed in, with the mobile number they gave.</p>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">No accounts yet.</p><?php else: ?>
  <p class="note" style="margin-top:10px"><?= count($rows) ?> accounts</p>
  <div class="scroll" style="margin-top:8px"><table class="tbl"><thead><tr><th>Joined</th><th>Name</th><th>Email</th><th>Mobile</th><th>Signed in with</th><th class="n">Invites</th><th class="n">Biodatas</th><th>Last sign-in</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= date('j M Y', strtotime($r['created_at'])) ?></td><td><b><?= e($r['name']) ?></b></td><td><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></td>
    <td><?= $r['phone'] ? '<a href="https://wa.me/91' . e($r['phone']) . '" target="_blank" rel="noopener">' . e($r['phone']) . '</a>' : '<small>not added yet</small>' ?></td>
    <td><?= e(ucfirst((string)$r['via'])) ?></td><td class="n"><?= (int)$r['ninv'] ?></td><td class="n"><?= (int)$r['nbio'] ?></td><td><?= $r['last_login'] ? date('j M, g:i a', strtotime($r['last_login'])) : '' ?></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'refunds'): ?>
  <?php $rr = $_GET['r'] ?? ''; if ($rr): ?><p class="ok-msg"><?= ['refunded' => 'Refund done. The couple has been emailed.', 'rejected' => 'Marked as declined.', 'error' => 'Cashfree could not refund it. See the error below, or refund it in Cashfree and use "Mark refunded".', 'notfound' => 'That request was already handled.'][$rr] ?? '' ?></p><?php endif; ?>
  <h1>Refund requests</h1>
  <p class="lead">Couples can ask from their private page within <?= REFUND_DAYS ?> days of paying. "Refund via Cashfree" sends the money back straight away. Once refunded, their link turns into a preview and they get an email.</p>
  <?php $rows = $pdo->query("SELECT r.*, i.data, i.phone, i.token, i.slug, i.rzp_order_id, i.paid_at FROM refunds r JOIN invites i ON i.id = r.invite_id ORDER BY (r.status = 'requested') DESC, r.id DESC LIMIT 100")->fetchAll(); ?>
  <?php if (!$rows): ?><p class="lead">No refund requests. 🎉</p><?php else: ?>
  <div class="scroll"><table class="tbl"><thead><tr><th>Couple</th><th>Amount</th><th>Reason</th><th>Asked</th><th>Status</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $row): $dd = json_decode($row['data'], true) ?: []; ?>
    <tr><td><b><?= e(invite_title($dd)) ?></b><br><?= e($row['phone']) ?><br><a href="/p/<?= e($row['token']) ?>" target="_blank" rel="noopener">Their page</a><?php if ($row['phone']): ?> · <a href="https://wa.me/91<?= e($row['phone']) ?>?text=<?= rawurlencode('Hi! This is TheWedLink about your refund request for ' . invite_title($dd) . '. ') ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?></td>
      <td>₹<?= number_format($row['amount'] / 100) ?><br><small>Order <?= e($row['rzp_order_id'] ?: '-') ?></small></td>
      <td><?= e($row['reason']) ?><?= $row['note'] ? '<br><small>' . e($row['note']) . '</small>' : '' ?></td>
      <td><?= e(date('j M, g:i a', strtotime($row['created_at']))) ?></td>
      <td><?= $row['status'] === 'requested' ? '<span class="pill">Waiting</span>' : ($row['status'] === 'refunded' ? '<span class="pill ok">Refunded</span><br><small>' . e(date('j M', strtotime((string)$row['done_at']))) . '</small>' : '<span class="pill">Declined</span>') ?><?= $row['error'] ? '<br><small style="color:#C62828">' . e($row['error']) . '</small>' : '' ?></td>
      <td><?php if ($row['status'] === 'requested'): ?>
        <form method="post" onsubmit="return confirm('Refund ₹<?= number_format($row['amount'] / 100) ?> through Cashfree now?')"><?= csrf_field() ?><input type="hidden" name="act" value="refund_go"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn small" style="width:auto">Refund via Cashfree</button></form>
        <form method="post" style="margin-top:6px"><?= csrf_field() ?><input type="hidden" name="act" value="refund_mark"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn small alt" style="width:auto">Mark refunded</button></form>
        <form method="post" style="margin-top:6px" onsubmit="return confirm('Decline this request? Talk to the couple first.')"><?= csrf_field() ?><input type="hidden" name="act" value="refund_reject"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="linkbtn">Decline</button></form>
      <?php endif; ?></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'emails'): ?>
  <h1>Emails couples get</h1>
  <p class="lead">Each one goes out on its own, once, from <?= e(mail_from()) ?>. Shown with a sample couple. Replies come to <?= e(setting('support_email') ?: mail_from()) ?>.</p>
  <?php $GLOBALS['mail_preview'] = true;
  $sample = ['id' => 0, 'slug' => 'anu-and-rahul', 'token' => str_repeat('0', 32), 'theme' => 'olive', 'views' => 34, 'amount' => price('premium') * 100,
    'data' => json_encode(['p1' => 'Anu', 'p2' => 'Rahul']), 'expires_at' => date('Y-m-d H:i:s', time() + 3 * 86400),
    'paid_at' => now(), 'rzp_order_id' => 'order_1234567890', 'rzp_payment_id' => '5114919876', 'email' => 'couple@example.com'];
  $when = ['draft_saved' => 'When they save their invitation (if they gave an email)', 'draft_nudge' => 'A day later, if they haven\'t gone live or tried to pay', 'trial_start' => 'When the ' . TRIAL_DAYS . ' free days start', 'trial_reminder' => 'A day before the free days end', 'trial_ended' => 'When the free days end', 'preview_full' => 'When ' . PREVIEW_OPENS . ' people have opened the preview', 'pay_abandoned' => 'An hour after they tapped pay but didn\'t finish', 'receipt' => 'Right after they pay (thank you + receipt)', 'refund_requested' => 'When they ask for a refund', 'refund_done' => 'When you refund them', 'rsvp_digest' => 'When guests reply (at most once a day)'];
  foreach ($when as $k => $w): $t = mail_template($sample, $k); if (!$t) continue; ?>
    <details class="card" style="margin-top:12px"><summary style="cursor:pointer"><b><?= e($w) ?></b><br><small>Subject: <?= e($t[0]) ?></small></summary>
      <iframe title="<?= e($t[0]) ?>" style="width:100%;height:560px;border:0;margin-top:10px;border-radius:12px" srcdoc="<?= e(mail_html($t[1])) ?>"></iframe></details>
  <?php endforeach; $GLOBALS['mail_preview'] = false; ?>
  <h2 style="margin-top:28px">Emails sent</h2>
  <p class="lead">Every email the site sent, newest first. "Failed" means the server could not hand it over for delivery.</p>
  <?php $rows = $pdo->query("SELECT m.*, i.data FROM mail_log m LEFT JOIN invites i ON i.id = m.invite_id ORDER BY m.id DESC LIMIT 200")->fetchAll(); ?>
  <?php if (!$rows): ?><p class="lead">No emails yet.</p><?php else: ?>
  <div class="scroll"><table class="tbl"><thead><tr><th>When</th><th>Type</th><th>To</th><th>Subject</th><th>Sent</th></tr></thead><tbody>
  <?php $names = ['draft_saved' => 'Invitation saved', 'draft_nudge' => 'Come back nudge', 'trial_start' => 'Live free started', 'trial_reminder' => 'Free days end tomorrow', 'trial_ended' => 'Now a preview', 'preview_full' => 'Preview full', 'pay_abandoned' => 'Payment not finished', 'receipt' => 'Payment receipt', 'refund_requested' => 'Refund request received', 'refund_done' => 'Refund done', 'rsvp_digest' => 'New RSVPs', 'owner_payment' => 'To you: new payment', 'owner_refund' => 'To you: refund request', 'test' => 'Test email'];
  foreach ($rows as $row): ?>
    <tr><td><?= e(date('j M, g:i a', strtotime($row['created_at']))) ?></td><td><?= e($names[$row['kind']] ?? $row['kind']) ?></td><td><?= e($row['to_addr']) ?></td><td><?= e($row['subject']) ?></td><td><?= $row['ok'] ? '✅' : '<span style="color:#C62828">Failed</span>' ?></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'refs'):
    $rows = $pdo->query("SELECT r.*, COUNT(f.id) AS joined FROM invites r JOIN invites f ON f.referred_by = r.id GROUP BY r.id ORDER BY joined DESC, r.id DESC")->fetchAll();
?>
  <h1 style="font-size:2.4rem">Referrals</h1>
  <p class="lead" style="margin-top:8px;max-width:46em">Couples who brought friends. Friends get ₹<?= (int)setting('ref_friend_off') ?> off; each friend who pays earns the couple ₹<?= (int)setting('ref_reward') ?>. Credit is used on their own upgrade automatically. <b>Cashback due</b> is for Premium couples, who have nothing left to upgrade: send it by UPI.</p>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">No referrals yet.</p><?php else: ?>
  <div class="scroll" style="margin-top:18px"><table class="tbl"><thead><tr><th>Couple</th><th>Plan</th><th class="n">Friends joined</th><th class="n">Friends paid</th><th class="n">Earned</th><th class="n">Used</th><th class="n">Cashback due</th><th>Phone</th></tr></thead><tbody>
  <?php foreach ($rows as $r): $st = ref_stats($r); $rd = invite_data($r); ?>
    <tr><td><b><?= e(invite_title($rd)) ?></b><br><small><a href="/i/<?= e($r['slug']) ?>" target="_blank" rel="noopener">/i/<?= e($r['slug']) ?></a></small></td>
    <td><?= e(PLAN_NAMES[$r['plan']] ?? $r['plan']) ?></td><td class="n"><?= $st['joined'] ?></td><td class="n"><?= $st['paid'] ?></td>
    <td class="n">₹<?= $st['earned'] ?></td><td class="n">₹<?= $st['used'] ?></td>
    <td class="n"><?= $r['plan'] === 'premium' && $st['available'] ? '<b>₹' . $st['available'] . '</b>' : '—' ?></td>
    <td><a href="https://wa.me/91<?= e($r['phone']) ?>" target="_blank" rel="noopener"><?= e($r['phone']) ?></a></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'blog'): require_once dirname(__DIR__) . '/lib/blog.php'; $all = blog_posts(true); $pv = $all[$_GET['pv'] ?? ''] ?? null; ?>
  <?php if ($pv): ?>
    <p><a href="/admin/?v=blog">← Back to schedule</a></p>
    <div class="card" style="margin-top:14px;max-width:760px"><p class="note"><?= $pv['live'] ? 'Live' : 'Goes live on ' . date('l, j F Y', strtotime($pv['date'])) ?> · <?= e($pv['cat']) ?></p>
      <h1 style="font-size:2.2rem;margin-top:8px"><?= e($pv['title']) ?></h1><div class="post-body" style="margin-top:16px"><?= $pv['body'] ?></div></div>
  <?php else: $live = count(array_filter($all, fn($p) => $p['live'])); ?>
  <h1 style="font-size:2.4rem">Blog schedule</h1>
  <p class="lead" style="margin-top:8px;max-width:46em"><?= $live ?> of <?= count($all) ?> guides are live. A new one publishes by itself every Tuesday and Friday. Scheduled guides stay hidden from visitors and Google until their day. Add a cover image as <b>assets/img/blog/&lt;name&gt;.jpg</b> (1200 × 675).</p>
  <div class="scroll" style="margin-top:18px"><table class="tbl"><thead><tr><th>Publishes</th><th>Guide</th><th>Topic</th><th>Cover</th><th></th></tr></thead><tbody>
  <?php foreach (array_reverse($all, true) as $k => $p): ?>
    <tr><td><?= date('D, j M Y', strtotime($p['date'])) ?></td><td><b><?= e($p['title']) ?></b><br><small>/blog/<?= e($k) ?></small></td><td><?= e($p['cat']) ?></td>
    <td><?= blog_cover($k) ? '✓' : '—' ?></td>
    <td><?= $p['live'] ? '<span class="pill ok">Live</span> <a href="/blog/' . e($k) . '" target="_blank" rel="noopener">Open</a>' : '<span class="pill">Scheduled</span> <a href="/admin/?v=blog&amp;pv=' . e($k) . '">Preview</a>' ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <?php endif; ?>

<?php elseif ($view === 'custom'):
    $rows = $pdo->query("SELECT * FROM enquiries ORDER BY status = 'done', id DESC LIMIT 300")->fetchAll();
?>
  <h1 style="font-size:2.4rem">Custom website requests</h1>
  <p class="lead" style="margin-top:8px;max-width:44em">People who asked for a custom design or their own domain. Reply on WhatsApp, then mark them done.</p>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">None yet.</p><?php else: ?>
  <div class="scroll" style="margin-top:18px"><table class="tbl"><thead><tr><th>Asked</th><th>Name</th><th>Wedding</th><th>Wants</th><th>Message</th><th>Contact</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $row): $msg = "Hi " . $row['name'] . "! Thanks for asking about a custom wedding website from " . setting('brand') . ". "; ?>
    <tr style="<?= $row['status'] === 'done' ? 'opacity:.55' : '' ?>"><td><?= date('j M, g:i a', strtotime($row['created_at'])) ?></td><td><b><?= e($row['name']) ?></b></td>
    <td><?= $row['wedding_date'] ? e(date('j M Y', strtotime($row['wedding_date']))) : '–' ?></td><td><?= e($row['wants']) ?></td><td style="max-width:280px"><?= nl2br(e($row['message'])) ?></td>
    <td><a href="https://wa.me/91<?= e($row['phone']) ?>?text=<?= rawurlencode($msg) ?>" target="_blank" rel="noopener"><?= e($row['phone']) ?></a><?= $row['email'] ? '<br><a href="mailto:' . e($row['email']) . '">' . e($row['email']) . '</a>' : '' ?></td>
    <td><form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="enq_done"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="linkbtn"><?= $row['status'] === 'done' ? 'Reopen' : 'Mark done' ?></button></form></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'leads'):
    $rows = $pdo->query("SELECT i.*, u.email AS acct_email FROM invites i LEFT JOIN users u ON u.id = i.user_id WHERE i.status != 'paid' OR i.trial = 1 ORDER BY i.created_at DESC LIMIT 300")->fetchAll();
?>
  <h1 style="font-size:2.4rem">Unpaid invites</h1>
  <p class="lead" style="margin-top:8px;max-width:44em">Couples who built a website but haven't paid, and couples on a free trial. A friendly message within a day often brings them back. Trials are best followed up the day before they end.</p>
  <?php if (!$rows): ?><p class="lead" style="margin-top:12px">None yet.</p><?php else: ?>
  <div class="scroll" style="margin-top:18px"><table class="tbl"><thead><tr><th>Started</th><th>Couple</th><th>Wedding date</th><th>Contact</th><th>Status</th><th>Follow up</th></tr></thead><tbody>
  <?php foreach ($rows as $row):
      $dd = invite_data($row); $ev = sorted_events($dd)[0] ?? null;
      $isTrial = (int)$row['trial'] === 1; $tEnd = $isTrial ? invite_expiry($row) : null;
      $msg = $isTrial
          ? "Hi! Hope your family loved your wedding website for " . invite_title($dd) . ". Your free trial ends on " . date('j M', strtotime($tEnd)) . ". Keep it live till your wedding for " . '₹' . price('premium') . ", once: " . base_url() . '/p/' . $row['token'] . "\n\nNeed help adding your venues or photos? Just reply."
          : "Hi! Your wedding website for " . invite_title($dd) . " is saved and ready. Open it here to finish and publish it (free for " . TRIAL_DAYS . " days, or a whole year with Premium): " . base_url() . '/p/' . $row['token'] . "\n\nAny questions, just reply.";
      $mail = $row['email'] ?: ($row['acct_email'] ?? '');
      $subj = $isTrial ? 'Your free trial ends soon: ' . invite_title($dd) : 'Your wedding website: ' . invite_title($dd);
  ?>
    <tr><td><?= date('j M, g:i a', strtotime($row['created_at'])) ?></td><td><b><?= e(invite_title($dd)) ?></b><br><a href="/p/<?= e($row['token']) ?>" target="_blank" rel="noopener">View</a></td>
    <td><?= $ev ? e(date('j M Y', strtotime($ev['date']))) : '–' ?></td>
    <td><?= $mail ? e($mail) : '' ?><?= $mail && $row['phone'] ? '<br>' : '' ?><?= e($row['phone']) ?><?= !$mail && !$row['phone'] ? '<small>no contact</small>' : '' ?></td>
    <td><?= $isTrial ? '<span class="pill ok">Trial</span> ' . (invite_expired($row) ? 'ended ' : 'ends ') . e(date('j M', strtotime($tEnd))) : ($row['checkout_at'] ? 'Opened payment' : 'Draft') ?></td>
    <td style="white-space:nowrap"><?php if ($mail): ?><a class="btn small" style="width:auto" href="mailto:<?= e($mail) ?>?subject=<?= rawurlencode($subj) ?>&amp;body=<?= rawurlencode($msg) ?>">Email</a> <?php endif; ?><?php if ($row['phone']): ?><a class="btn small wa-btn" style="width:auto" href="https://wa.me/91<?= e($row['phone']) ?>?text=<?= rawurlencode($msg) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?></td></tr>
  <?php endforeach; ?></tbody></table></div><?php endif; ?>

<?php elseif ($view === 'images'): $groups = []; foreach (all_slots() as $k => $sl) $groups[$sl['group']][$k] = $sl; ?>
  <h1 style="font-size:2.4rem">Images</h1>
  <p class="lead" style="margin-top:8px;max-width:46em">Generate each picture with the prompt shown (ChatGPT, Gemini or Midjourney), then upload it here. Empty slots show a soft gradient, so the site never looks broken. <a href="/?slots=1" target="_blank" rel="noopener">See where each slot sits</a>.</p>
  <?php if (($_GET['ok'] ?? '') === 'uploaded'): ?><p class="note" style="margin-top:12px">Image uploaded.</p><?php elseif (($_GET['ok'] ?? '') === 'removed'): ?><p class="note" style="margin-top:12px">Image removed.</p><?php elseif (!empty($_GET['err'])): ?><p class="err" style="margin-top:12px">Upload a JPG, PNG or WebP image.</p><?php endif; ?>
  <?php foreach ($groups as $g => $items): ?>
    <h2 class="sub"><?= e($g) ?></h2>
    <?php if ($g === 'Design backdrops'): ?><p class="lead" style="margin:-4px 0 14px;max-width:46em">Optional. A backdrop sits faintly behind the names and on the opening doors of that design. The gold ornaments stay on top.</p><?php endif; ?>
    <div class="slots-grid">
    <?php foreach ($items as $k => $sl): $u = slot_url($k); ?>
      <div class="card slot-card" id="<?= e($k) ?>">
        <div class="slot-prev" style="aspect-ratio:<?= $sl['w'] ?>/<?= $sl['h'] ?>"><?= $u ? '<img src="' . e($u) . '" alt="">' : '<span>No image yet</span>' ?></div>
        <h3><?= e($sl['label']) ?> <?= $u ? '<span class="pill ok">Added</span>' : '' ?></h3>
        <p class="lead" style="font-size:.9rem;margin:2px 0 10px"><?= e($sl['where']) ?>. <?= $sl['w'] ?>×<?= $sl['h'] ?> (<?= e($sl['ratio']) ?>)</p>
        <textarea class="prompt" readonly rows="5"><?= e(slot_prompt($sl)) ?></textarea>
        <div class="inline-form" style="margin-top:10px">
          <button type="button" class="btn small alt js-copy">Copy prompt</button>
          <form method="post" enctype="multipart/form-data" class="inline-form"><?= csrf_field() ?><input type="hidden" name="act" value="slot_upload"><input type="hidden" name="slot" value="<?= e($k) ?>">
            <label class="btn small" style="cursor:pointer">Upload<input type="file" name="image" accept="image/jpeg,image/png,image/webp" hidden onchange="this.form.submit()"></label></form>
          <?php if ($u): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="slot_remove"><input type="hidden" name="slot" value="<?= e($k) ?>"><button class="linkbtn">Remove</button></form><?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  <script>
    document.querySelectorAll('.js-copy').forEach(function (b) {
      b.addEventListener('click', function () {
        var t = b.closest('.slot-card').querySelector('.prompt');
        t.select();
        (navigator.clipboard ? navigator.clipboard.writeText(t.value) : Promise.reject()).catch(function () { document.execCommand('copy'); });
        b.textContent = 'Copied'; setTimeout(function () { b.textContent = 'Copy prompt'; }, 1600);
      });
    });
  </script>

<?php else: /* settings */ ?>
  <h1 style="font-size:2.4rem">Settings</h1>
  <?php if (!empty($_GET['saved'])): ?><p class="note" style="margin-top:12px">Saved.</p><?php endif; ?>
  <?php if (($_GET['pw'] ?? '') === 'ok'): ?><p class="note" style="margin-top:12px">Password changed.</p><?php elseif (($_GET['pw'] ?? '') === 'wrong'): ?><p class="err" style="margin-top:12px">Current password was not right.</p><?php elseif (($_GET['pw'] ?? '') === 'short'): ?><p class="err" style="margin-top:12px">Use at least 10 characters.</p><?php endif; ?>
  <form method="post" style="margin-top:18px"><?= csrf_field() ?><input type="hidden" name="act" value="settings">
    <div class="card">
      <h2>Cashfree payments</h2>
      <p class="lead">From your Cashfree dashboard: <b>Developers → API Keys</b> (Payment Gateway). Copy the <b>App ID</b> and <b>Secret Key</b>. Live keys take real payments; test (sandbox) keys do not.</p>
      <p style="margin:12px 0"><?= cf_live() ? '<span class="pill ok">Connected (' . cf_mode() . '): ' . e(substr(setting('cf_app_id'), 0, 8)) . '…</span>' : '<span class="pill">Not connected. Pay shows the free launch offer until you add Cashfree.</span>' ?></p>
      <div class="grid2">
        <div class="field"><label for="cf1">App ID</label><input id="cf1" name="cf_app_id" placeholder="<?= setting('cf_app_id') ? 'Saved. Type to replace' : '' ?>" autocomplete="off"></div>
        <div class="field"><label for="cf2">Secret key</label><input id="cf2" name="cf_secret" type="password" placeholder="<?= setting('cf_secret') ? 'Saved. Type to replace' : '' ?>" autocomplete="new-password"></div>
      </div>
      <div class="field"><label for="cf3">Mode</label><select id="cf3" name="cf_mode"><option value="live"<?= cf_mode() === 'live' ? ' selected' : '' ?>>Live (real payments)</option><option value="test"<?= cf_mode() === 'test' ? ' selected' : '' ?>>Test (sandbox keys, no real money)</option></select>
        <small>Recommended: in Cashfree → Developers → Webhooks, add <b><?= e(base_url()) ?>/cashfree.php</b> for payment success. This marks the order paid even if a customer closes the page right after paying.</small></div>
    </div>
    <details class="card" style="margin-top:18px"><summary><b>PayU (not used while Cashfree is connected)</b></summary>
      <h2>PayU</h2>
      <p class="lead">From your PayU dashboard (onboarding.payu.in → Developers → API keys): copy the <b>Merchant Key</b> and <b>Merchant Salt (v1)</b>. Use test mode first, then switch to live after PayU approves your account.</p>
      <p style="margin:12px 0"><?= (setting('payu_key') !== '' && setting('payu_salt') !== '') ? '<span class="pill ok">Connected (' . (payu_mode() === 'live' ? 'live' : 'test') . '): ' . e(substr(setting('payu_key'), 0, 6)) . '…</span>' : '<span class="pill">Not connected. Everything is free until you add PayU.</span>' ?></p>
      <div class="grid2">
        <div class="field"><label for="k1">Merchant key</label><input id="k1" name="payu_key" placeholder="<?= e(setting('payu_key') ?: 'e.g. gtKFFx') ?>" autocomplete="off"></div>
        <div class="field"><label for="k2">Merchant salt</label><input id="k2" name="payu_salt" type="password" placeholder="<?= setting('payu_salt') ? 'Saved. Type to replace' : '' ?>" autocomplete="new-password"></div>
      </div>
      <div class="field"><label for="k3">Mode</label><select id="k3" name="payu_mode"><option value="test"<?= payu_mode() === 'test' ? ' selected' : '' ?>>Test (test.payu.in, no real money)</option><option value="live"<?= payu_mode() === 'live' ? ' selected' : '' ?>>Live (real payments)</option></select>
        <small>Optional: in PayU, add a webhook for successful payments to <b><?= e(base_url()) ?>/payu.php</b>. This marks the order paid even if a customer closes the page right after paying.</small></div>
    </details>
    <div class="card" style="margin-top:18px">
      <h2>Prices</h2>
      <div class="grid2">
        <div class="field"><label for="pr2">Premium (₹)</label><input id="pr2" name="price_premium" type="number" min="1" value="<?= e((string)regular_price('premium')) ?>"><small><?= time() < (int)strtotime(setting('price_next_at')) && setting('price_next') !== setting('price_premium') ? 'Changes to ₹' . e(setting('price_next')) . ' on ' . date('j M', strtotime(setting('price_next_at'))) . '.' : '' ?></small></div>
        <div class="field"><label for="pr5">Built for you (₹, fixed)</label><input id="pr5" name="price_built" type="number" min="1" value="<?= e(setting('price_built')) ?>"></div>
      </div>
      <p class="note" style="margin-top:6px">The Free plan is always free, and so is the biodata.</p>
      <h2 style="margin-top:22px">Reviews on the home page</h2>
      <label style="display:flex;gap:8px;align-items:center;margin:8px 0 6px"><input type="checkbox" name="reviews_on" value="1"<?= setting('reviews_on') === '1' ? ' checked' : '' ?>> Show the reviews section</label>
      <label style="display:flex;gap:8px;align-items:center;margin:0 0 12px"><input type="checkbox" name="reviews_real" value="1"<?= setting('reviews_real') === '1' ? ' checked' : '' ?>> These are real reviews from my customers (removes the "Sample review" label)</label>
      <?php $rvSaved = json_decode(setting('reviews'), true); $rvSaved = is_array($rvSaved) ? $rvSaved : []; for ($i = 0; $i < 6; $i++): $r = $rvSaved[$i] ?? []; ?>
      <div class="grid2" style="margin-bottom:6px">
        <div class="field"><label>Review <?= $i + 1 ?>: couple's names</label><input name="rv_name[<?= $i ?>]" maxlength="60" value="<?= e($r['name'] ?? '') ?>" placeholder="Anjali &amp; Rohit"></div>
        <div class="field"><label>City</label><input name="rv_place[<?= $i ?>]" maxlength="60" value="<?= e($r['place'] ?? '') ?>" placeholder="Kochi"></div>
      </div>
      <div class="field"><label>What they said</label><textarea name="rv_text[<?= $i ?>]" rows="2" maxlength="400"><?= e($r['text'] ?? '') ?></textarea></div>
      <?php endfor; ?>
      <p class="note">Leave all six empty to show the three sample reviews. Only tick "real reviews" once these are words your own customers sent you.</p>
      <h2 style="margin-top:22px">Launch offer (while payments are not connected)</h2>
      <?php $ls = launch_spot(); ?>
      <p class="note">Until PayU or Cashfree keys are added, tapping Pay shows "This one is on us" and publishes the website free. <b><?= $ls['taken'] ?> of <?= $ls['total'] ?></b> free spots used so far.</p>
      <div class="grid2"><div class="field"><label for="ls1">Free spots ("first N couples")</label><input id="ls1" name="launch_total" type="number" min="0" value="<?= e(setting('launch_total')) ?>"><small>After these run out, the pop-up still gives it free but says "we are just launching" instead.</small></div></div>
      <h2 style="margin-top:22px">Founding couples offer</h2>
      <label style="display:flex;gap:8px;align-items:center;margin:8px 0 12px"><input type="checkbox" name="founding_on" value="1"<?= setting('founding_on') === '1' ? ' checked' : '' ?>> Show the founding couples offer on the site</label>
      <div class="grid2">
        <div class="field"><label for="fo1">Founding price (₹)</label><input id="fo1" name="founding_price" type="number" min="1" value="<?= e(setting('founding_price')) ?>"></div>
        <div class="field"><label for="fo2">Total spots</label><input id="fo2" name="founding_total" type="number" min="0" value="<?= e(setting('founding_total')) ?>"></div>
        <div class="field"><label for="fo3">Spots taken so far</label><input id="fo3" name="founding_taken" type="number" min="0" value="<?= e(setting('founding_taken')) ?>"><small>Update this every time a founding couple pays, so "spots left" stays true. The offer hides itself when spots run out.</small></div>
        <div class="field"><label for="fo4">Offer ends</label><input id="fo4" name="founding_until" type="date" value="<?= e(date('Y-m-d', strtotime(setting('founding_until')))) ?>"></div>
      </div>
      <h2 style="margin-top:22px">Customer sign-in</h2>
      <div class="grid2">
        <div class="field"><label for="gc1">Google sign-in Client ID (optional)</label><input id="gc1" name="google_client_id" maxlength="200" placeholder="1234-abc.apps.googleusercontent.com" value="<?= e(setting('google_client_id')) ?>">
          <small>Shows "Continue with Google" on the sign-in page. Create it at console.cloud.google.com → APIs &amp; Services → Credentials → OAuth client ID → Web application. Add <b><?= e(base_url()) ?></b> under Authorised JavaScript origins.</small></div>
        <div class="field"><label for="gc2">Send sign-in codes from (email)</label><input id="gc2" name="mail_from" maxlength="120" placeholder="no-reply@thewedlink.in" value="<?= e(setting('mail_from')) ?>"><small>An email address on your domain, created in Hostinger → Emails. Leave empty to use no-reply@ your site address.</small></div>
      </div>
      <h2 style="margin-top:22px">Launch offer</h2>
      <label style="display:flex;gap:8px;align-items:center;margin:8px 0 12px"><input type="checkbox" name="offer_on" value="1"<?= setting('offer_on') === '1' ? ' checked' : '' ?>> Show the offer and countdown on the site</label>
      <div class="grid2">
        <div class="field"><label for="of1">Premium offer price (₹)</label><input id="of1" name="offer_premium" type="number" min="1" value="<?= e(setting('offer_premium')) ?>"><small>Regular Premium price stays ₹<?= regular_price('premium') ?>.</small></div>
        <div class="field"><label for="of2">Offer ends (end of this day)</label><input id="of2" name="offer_until" type="date" value="<?= e(date('Y-m-d', offer_end())) ?>"><small><?= offer_active() ? 'Running now.' : 'Not running.' ?> It switches off by itself after this date.</small></div>
      </div>
      <h2 style="margin-top:22px">Referral reward</h2>
      <div class="grid2">
        <div class="field"><label for="rf1">Friend's discount on their first plan (₹)</label><input id="rf1" name="ref_friend_off" type="number" min="0" max="1000" value="<?= e(setting('ref_friend_off')) ?>"></div>
        <div class="field"><label for="rf2">Reward per friend who pays (₹)</label><input id="rf2" name="ref_reward" type="number" min="0" max="1000" value="<?= e(setting('ref_reward')) ?>"><small>Used as credit on their own upgrade. Premium couples get it as cashback (see Referrals).</small></div>
      </div>
    </div>
    <div class="card" style="margin-top:18px">
      <h2>Meta ads tracking</h2>
      <div class="grid2">
        <div class="field"><label for="px">Pixel ID</label><input id="px" name="pixel_id" inputmode="numeric" value="<?= e(setting('pixel_id')) ?>"><small>Sends PageView, ViewContent, Lead, InitiateCheckout and Purchase with the amount.</small></div>
        <div class="field"><label for="cl">Microsoft Clarity project ID</label><input id="cl" name="clarity_id" maxlength="20" value="<?= e(setting('clarity_id')) ?>" placeholder="e.g. abcd1234ef"><small>Free recordings of real visits and heatmaps, so you can see where people get stuck. Create a project at clarity.microsoft.com, then copy the ID from Settings → Overview.</small></div>
        <div class="field"><label for="capi">Conversions API token (optional)</label><input id="capi" name="capi_token" type="password" placeholder="<?= setting('capi_token') ? 'Saved. Type to replace' : '' ?>" autocomplete="new-password"><small>Also reports purchases from the server, which survives ad blockers and iPhone tracking limits.</small></div>
      </div>
    </div>
    <div class="card" style="margin-top:18px">
      <h2>Read wedding cards</h2>
      <p style="margin:0 0 12px;color:#6b5a60;font-size:.92rem">Couples can upload a photo or PDF of their printed card on the Create page, and Claude fills in names, families and events. The box shows only when a key is saved. Each card costs about ₹2 to ₹4 on your Anthropic bill. The file is read, never stored.</p>
      <div class="grid2">
        <div class="field"><label for="ak">Anthropic API key</label><input id="ak" name="anthropic_key" type="password" placeholder="<?= setting('anthropic_key') ? 'Saved. Type to replace' : 'sk-ant-…' ?>" autocomplete="new-password"><small>Create one at console.anthropic.com → API keys. Paste it here only, never in chat.<?php if (setting('anthropic_key')): ?> <label style="display:inline"><input type="checkbox" name="anthropic_key_off" value="1"> Remove the saved key</label><?php endif; ?></small></div>
        <div class="field"><label for="cdc">Most cards per day</label><input id="cdc" name="card_daily_cap" type="number" min="1" max="5000" value="<?= e(setting('card_daily_cap') ?: '300') ?>"><small>A safety limit for your bill. Each connection can also read at most 8 cards an hour.</small></div>
      </div>
    </div>
    <div class="card" style="margin-top:18px">
      <h2>Business details</h2>
      <p class="lead">Shown on the Contact, Terms, Privacy and Refund pages. Payment gateways (Cashfree, PayU) check these pages during approval.</p>
      <div class="grid2" style="margin-top:12px">
        <div class="field"><label for="b1">Brand name</label><input id="b1" name="brand" value="<?= e(setting('brand')) ?>"></div>
        <div class="field"><label for="b6">Site domain</label><input id="b6" name="site_domain" value="<?= e(setting('site_domain')) ?>" placeholder="thewedlink.in"><small>Shown in the "Crafted by" mark on free invites.</small></div>
        <div class="field"><label for="b7">Demo video (YouTube, Vimeo or Drive link)</label><input id="b7" name="demo_video" value="<?= e(setting('demo_video')) ?>" placeholder="https://youtu.be/…"><small>Plays in the design previews on the home and Designs pages.</small></div>
        <div class="field"><label for="b2">Legal business name (exactly as registered with your payment gateway)</label><input id="b2" name="business_name" value="<?= e(setting('business_name')) ?>"></div>
        <div class="field"><label for="b3">Support WhatsApp number</label><input id="b3" name="support_phone" inputmode="tel" value="<?= e(setting('support_phone')) ?>"></div>
        <div class="field"><label for="b4">Support email</label><input id="b4" name="support_email" type="email" value="<?= e(setting('support_email')) ?>"><small>Couples' replies to our emails go here.</small></div>
        <div class="field"><label for="b4n">Notify me at (new payments, refund requests)</label><input id="b4n" name="notify_email" type="email" value="<?= e(setting('notify_email')) ?>"><small>Leave empty to use the support email.</small></div>
      </div>
      <div class="field"><label for="b5">Address</label><input id="b5" name="address" value="<?= e(setting('address')) ?>"></div>
      <h3 style="margin-top:18px" id="mailbox">Emails to couples</h3>
      <p class="lead">Every email (receipts, reminders, sign-in codes) is sent from this mailbox. With its password saved, emails go out through Hostinger's mail server, signed for thewedlink.in, so they reach the inbox and show in the mailbox's Sent folder.</p>
      <?php $mt = $_GET['mt'] ?? ''; if ($mt === 'ok'): ?><p class="ok-msg">Test email sent to <?= e(setting('notify_email') ?: setting('support_email') ?: setting('mail_from')) ?>. Check the inbox (and spam, the first time).</p><?php elseif ($mt === 'fail'): ?><p class="err">The test email could not be sent. <?= e(setting('smtp_error')) ?></p><?php endif; ?>
      <div class="grid2" style="margin-top:8px">
        <div class="field"><label for="m1">Send emails from</label><input id="m1" name="mail_from" type="email" value="<?= e(setting('mail_from')) ?>" placeholder="hello@thewedlink.in"></div>
        <div class="field"><label for="m2">Mailbox password</label><input id="m2" name="smtp_pass" type="password" autocomplete="new-password" placeholder="<?= setting('smtp_pass') !== '' ? 'Saved. Type to change' : 'Password of that mailbox' ?>"><small><?= setting('smtp_pass') !== '' ? 'Saved. ' . (setting('smtp_error') !== '' ? '<b style="color:#C62828">Last problem: ' . e(setting('smtp_error')) . '</b>' : 'Sending through the mailbox.') : 'Not saved yet: emails go out without the mailbox, and may land in spam.' ?></small></div>
      </div>
      <h3 style="margin-top:18px">Test login for payment gateway review</h3>
      <p class="lead">Give these to Cashfree, PayU or any reviewer. On the Sign in page they enter this email, then this code. No email is sent. Clear both to switch it off.</p>
      <div class="grid2" style="margin-top:8px">
        <div class="field"><label for="t1">Test email</label><input id="t1" name="test_email" type="email" value="<?= e(setting('test_email')) ?>" placeholder="reviewer@thewedlink.in"></div>
        <div class="field"><label for="t2">Test code (6 digits)</label><input id="t2" name="test_code" inputmode="numeric" maxlength="6" value="<?= e(setting('test_code')) ?>"></div>
      </div>
    </div>
    <button class="btn" style="margin-top:18px">Save settings</button>
    <button class="btn alt" style="margin-top:10px" form="mailtest">Send me a test email</button>
  </form>
  <form method="post" id="mailtest"><?= csrf_field() ?><input type="hidden" name="act" value="mail_test"></form>

  <?php if (payments_live()): ?>
  <form method="post" style="margin-top:14px"><?= csrf_field() ?><input type="hidden" name="act" value="rzp_clear"><button class="linkbtn">Disconnect payments (back to free launch mode)</button></form>
  <?php endif; ?>

  <form method="post" class="card" style="margin-top:28px"><?= csrf_field() ?><input type="hidden" name="act" value="password">
    <h2>Change admin password</h2>
    <div class="grid2" style="margin-top:12px">
      <div class="field"><label for="c1">Current password</label><input id="c1" name="current" type="password" autocomplete="current-password" required></div>
      <div class="field"><label for="c2">New password</label><input id="c2" name="new" type="password" minlength="10" autocomplete="new-password" required></div>
    </div>
    <button class="btn alt">Change password</button>
  </form>
<?php endif; ?>
</main>
</body>
</html>
