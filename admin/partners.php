<?php
/* Admin: partner applications, approvals, payouts, materials and settings. Works on a phone. */
require dirname(__DIR__) . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
$secure = str_starts_with(base_url(), 'https');
session_name('wladmin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/admin', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['admin'])) { header('Location: /admin/'); exit; }
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = rand_hex(16);
$pdo = db();
$brand = setting('brand');
$flash = (string)($_SESSION['pt_flash'] ?? ''); unset($_SESSION['pt_flash']);
function back(string $msg, string $anchor = ''): void { $_SESSION['pt_flash'] = $msg; header('Location: /admin/partners.php' . ($anchor ? '#' . $anchor : '')); exit; }
function csrf(): string { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }

/* ---------- actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Session expired. Go back and try again.'); }
    $do = (string)($_POST['do'] ?? '');
    $p = isset($_POST['id']) ? partner_find('id', (string)(int)$_POST['id']) : null;

    if (in_array($do, ['approve', 'reject', 'pause', 'resume'], true) && $p) {
        $to = ['approve' => 'approved', 'reject' => 'rejected', 'pause' => 'paused', 'resume' => 'approved'][$do];
        $pdo->prepare('UPDATE partners SET status = ?, approved_at = CASE WHEN ? = \'approved\' THEN COALESCE(approved_at, ?) ELSE approved_at END, updated_at = ? WHERE id = ?')->execute([$to, $to, now(), now(), $p['id']]);
        if ($do === 'approve') {
            $held = partner_money(partner_find('id', (string)$p['id']));
            mail_send($p['email'], 'You\'re approved: welcome to the ' . $brand . ' partners', [
                '# You\'re approved, ' . partner_first($p) . '!',
                'Your posters and videos are ready on your partner page, each with your own QR code and code ' . $p['code'] . '.',
                $held['earned'] > 0 ? 'Amounts you earned while we reviewed (₹' . number_format($held['earned'] / 100) . ') are now yours, and become ready to pay ' . partner_hold_days() . ' days after each couple\'s payment.' : 'Every couple who pays through your link or code earns you ' . partner_rate() . '%.',
                ['Open my partner page', partner_page($p)],
            ], 'partner_approved');
        }
        back(['approve' => 'Approved ' . $p['name'] . ' and emailed them.', 'reject' => 'Rejected ' . $p['name'] . '.', 'pause' => 'Paused ' . $p['name'] . '.', 'resume' => 'Resumed ' . $p['name'] . '.'][$do], 'p' . $p['id']);
    }
    if ($do === 'edit' && $p) {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($_POST['code'] ?? '')));
        if (strlen($code) < 3 || strlen($code) > 20) back('A code needs 3 to 20 letters or numbers.', 'p' . $p['id']);
        $other = partner_find('code', $code);
        if ($other && (int)$other['id'] !== (int)$p['id']) back('Code ' . $code . ' is already used by ' . $other['name'] . '.', 'p' . $p['id']);
        $pdo->prepare('UPDATE partners SET code = ?, note = ?, upi = ?, acc_name = ?, acc_no = ?, ifsc = ?, bank = ?, pan = ?, updated_at = ? WHERE id = ?')->execute([
            $code, pclip((string)($_POST['note'] ?? ''), 500), pclip((string)($_POST['upi'] ?? ''), 80), pclip((string)($_POST['acc_name'] ?? ''), 80),
            preg_replace('/\s/', '', pclip((string)($_POST['acc_no'] ?? ''), 30)), strtoupper(pclip((string)($_POST['ifsc'] ?? ''), 15)), pclip((string)($_POST['bank'] ?? ''), 60),
            strtoupper(pclip((string)($_POST['pan'] ?? ''), 12)) ?: null, now(), $p['id']]);
        back('Saved ' . $p['name'] . '.', 'p' . $p['id']);
    }
    if ($do === 'payout' && $p) {
        $amt = (int)round((float)($_POST['amount'] ?? 0) * 100);
        if ($amt <= 0) back('Enter the amount you paid.', 'due');
        $method = in_array($_POST['method'] ?? '', ['UPI', 'Bank transfer'], true) ? $_POST['method'] : 'UPI';
        $ref = pclip((string)($_POST['ref'] ?? ''), 60);
        $pdo->prepare('INSERT INTO partner_payouts (partner_id, amount, ref, method, note, paid_at) VALUES (?,?,?,?,?,?)')->execute([$p['id'], $amt, $ref, $method, pclip((string)($_POST['note'] ?? ''), 200), now()]);
        mail_send($p['email'], '₹' . number_format($amt / 100) . ' sent to you by ' . $brand, [
            '# ₹' . number_format($amt / 100) . ' is on its way',
            'We sent your partner earnings by ' . $method . '.' . ($ref !== '' ? ' Reference: ' . $ref . '.' : ''),
            'Thank you for sharing ' . $brand . ' with couples!',
            ['See your earnings', partner_page($p)],
        ], 'partner_payout');
        back('Recorded ₹' . number_format($amt / 100) . ' to ' . $p['name'] . ' and emailed them.', 'due');
    }
    if ($do === 'unpay') {
        $pdo->prepare('DELETE FROM partner_payouts WHERE id = ?')->execute([(int)($_POST['pid'] ?? 0)]);
        back('Removed that payment record.', 'hist');
    }
    if ($do === 'settings') {
        foreach (['partner_rate' => [0, 90], 'partner_off' => [0, 50], 'partner_min' => [0, 100000], 'partner_hold' => [0, 60]] as $k => [$lo, $hi]) {
            set_setting($k, (string)max($lo, min($hi, (int)($_POST[$k] ?? 0))));
        }
        back('Settings saved. New rates apply to future payments only.', 'set');
    }
    if ($do === 'upload') {
        $f = $_FILES['file'] ?? null;
        if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK) back('The upload did not arrive. Try again' . (($f['error'] ?? 0) === UPLOAD_ERR_INI_SIZE ? ' with a smaller file' : '') . '.', 'mat');
        $ext = strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION));
        if (!isset(PARTNER_EXT[$ext])) back('Use JPG, PNG or WebP for posters, MP4 or MOV for videos, or PDF.', 'mat');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $okMime = ['poster' => ['image/jpeg', 'image/png', 'image/webp'], 'video' => ['video/mp4', 'video/quicktime', 'video/webm', 'application/octet-stream'], 'pdf' => ['application/pdf']];
        $kind = PARTNER_EXT[$ext];
        if (!in_array($mime, $okMime[$kind], true)) back('That file doesn\'t look like a real ' . $kind . '.', 'mat');
        $dir = partner_files_dir(); if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $name = rand_hex(8) . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) back('Could not save the file on the server.', 'mat');
        @chmod($dir . '/' . $name, 0644);
        $title = pclip((string)($_POST['title'] ?? ''), 80) ?: pathinfo((string)$f['name'], PATHINFO_FILENAME);
        $sort = (int)$pdo->query('SELECT COALESCE(MIN(sort),0) - 1 FROM partner_files')->fetchColumn();
        $pdo->prepare('INSERT INTO partner_files (title, kind, file, orig, size, caption, stamp, corner, sort, created_at) VALUES (?,?,?,?,?,?,?,?,?,?)')->execute([
            $title, $kind, $name, pclip((string)$f['name'], 120), (int)$f['size'], pclip((string)($_POST['caption'] ?? ''), 1000),
            $kind === 'poster' && !empty($_POST['stamp']) ? 1 : 0, in_array($_POST['corner'] ?? '', ['br', 'bl', 'tr', 'tl'], true) ? $_POST['corner'] : 'br', $sort, now()]);
        back('Uploaded "' . $title . '". Approved partners can see it now.', 'mat');
    }
    if ($do === 'mat_edit' || $do === 'mat_del') {
        $st = $pdo->prepare('SELECT * FROM partner_files WHERE id = ?'); $st->execute([(int)($_POST['fid'] ?? 0)]); $mf = $st->fetch();
        if (!$mf) back('That file is gone already.', 'mat');
        if ($do === 'mat_del') {
            @unlink(partner_files_dir() . '/' . basename((string)$mf['file']));
            $pdo->prepare('DELETE FROM partner_files WHERE id = ?')->execute([$mf['id']]);
            back('Deleted "' . $mf['title'] . '".', 'mat');
        }
        $pdo->prepare('UPDATE partner_files SET title = ?, caption = ?, stamp = ?, corner = ?, sort = ? WHERE id = ?')->execute([
            pclip((string)($_POST['title'] ?? ''), 80) ?: $mf['title'], pclip((string)($_POST['caption'] ?? ''), 1000), $mf['kind'] === 'poster' && !empty($_POST['stamp']) ? 1 : 0,
            in_array($_POST['corner'] ?? '', ['br', 'bl', 'tr', 'tl'], true) ? $_POST['corner'] : 'br', (int)($_POST['sort'] ?? 0), $mf['id']]);
        back('Saved "' . $mf['title'] . '".', 'mat');
    }
    back('Nothing changed.');
}

/* ---------- data ---------- */
$all = $pdo->query("SELECT * FROM partners ORDER BY CASE status WHEN 'pending' THEN 0 WHEN 'approved' THEN 1 WHEN 'paused' THEN 2 ELSE 3 END, id DESC")->fetchAll();
$rows = []; $tot = ['earned' => 0, 'ready' => 0, 'hold' => 0, 'paid' => 0];
foreach ($all as $p) { $p['m'] = partner_money($p); $p['c'] = partner_counts($p); $rows[] = $p; foreach ($tot as $k => $_) $tot[$k] += $p['m'][$k]; }
$pending = array_filter($rows, fn($p) => $p['status'] === 'pending');
$due = array_filter($rows, fn($p) => $p['status'] === 'approved' && $p['m']['ready'] >= partner_min_payout() * 100);
$files = $pdo->query('SELECT * FROM partner_files ORDER BY sort ASC, id DESC')->fetchAll();
$hist = $pdo->query('SELECT y.*, p.name, p.code FROM partner_payouts y JOIN partners p ON p.id = y.partner_id ORDER BY y.paid_at DESC LIMIT 40')->fetchAll();
$sales = $pdo->query("SELECT i.*, p.name AS pname, p.code AS pcode FROM invites i JOIN partners p ON p.id = i.partner_id WHERE i.partner_comm > 0 ORDER BY i.partner_at DESC LIMIT 30")->fetchAll();
function rs(int $paise): string { return '₹' . number_format($paise / 100); }
function wa_link(string $phone, string $msg = ''): string { $p = substr(preg_replace('/\D/', '', $phone), -10); return strlen($p) === 10 ? 'https://wa.me/91' . $p . ($msg !== '' ? '?text=' . rawurlencode($msg) : '') : ''; }
$stLabel = ['pending' => 'Waiting', 'approved' => 'Approved', 'paused' => 'Paused', 'rejected' => 'Rejected'];
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="robots" content="noindex,nofollow">
<title>Partners · Admin</title><link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<style>
  :root { --bg: #FBF6F3; --ink: #2A1A21; --ink2: #6E5A62; --line: #EFE4DF; --plum: #8C2346; --green: #1F7A4D; --red: #B3392F; }
  * { box-sizing: border-box; }
  body { margin: 0; background: var(--bg); color: var(--ink); font: 15px/1.45 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding-bottom: 60px; }
  .top { background: var(--ink); color: #fff; padding: calc(12px + env(safe-area-inset-top)) 16px 0; position: sticky; top: 0; z-index: 5; }
  .top-in { display: flex; justify-content: space-between; align-items: center; gap: 10px; max-width: 900px; margin: 0 auto; }
  .top h1 { margin: 0; font-size: 1.1rem; }
  .top a { color: #EBDDE2; font-size: .88rem; }
  .tabs { display: flex; gap: 6px; overflow-x: auto; padding: 10px 0 12px; max-width: 900px; margin: 0 auto; scrollbar-width: none; }
  .tabs a { flex: none; padding: 7px 13px; border-radius: 99px; background: rgba(255,255,255,.09); color: #EBDDE2; text-decoration: none; font-weight: 600; font-size: .86rem; }
  main { max-width: 900px; margin: 0 auto; padding: 14px 16px; }
  h2 { font-size: 1.05rem; margin: 26px 2px 10px; scroll-margin-top: 110px; }
  h2 em { font-style: normal; color: var(--ink2); font-weight: 500; font-size: .85rem; }
  .flash { background: #EAF5EC; color: #1F5A3B; padding: 12px 14px; border-radius: 12px; margin: 0 0 6px; }
  .kp { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
  .kp div { background: #fff; border-radius: 14px; padding: 12px; box-shadow: 0 0 0 1px var(--line); }
  .kp span { display: block; font-size: .72rem; text-transform: uppercase; letter-spacing: .04em; color: var(--ink2); font-weight: 600; }
  .kp b { font-size: 1.3rem; font-variant-numeric: tabular-nums; }
  .card { background: #fff; border-radius: 16px; box-shadow: 0 0 0 1px var(--line); padding: 14px; margin-bottom: 10px; scroll-margin-top: 110px; }
  .card h3 { margin: 0; font-size: 1rem; display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
  .meta { color: var(--ink2); font-size: .88rem; margin: 4px 0 0; }
  .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 4px 14px; font-size: .9rem; margin: 10px 0 0; }
  .grid2 span { color: var(--ink2); }
  .tag { font-size: .72rem; font-weight: 700; padding: 2px 8px; border-radius: 99px; background: #F4ECE8; color: var(--ink2); }
  .tag.approved { background: #E8F5EE; color: var(--green); } .tag.pending { background: #FFF3D6; color: #8A6100; } .tag.rejected, .tag.paused { background: #FBE7E4; color: var(--red); }
  .row { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
  .row form { display: contents; }
  .btn { min-height: 40px; border: 0; border-radius: 10px; background: var(--ink); color: #fff; font: inherit; font-weight: 700; padding: 0 14px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; font-size: .9rem; }
  .btn.ok { background: var(--green); } .btn.no { background: #fff; color: var(--red); box-shadow: 0 0 0 1px #F0C9C4; } .btn.ghost { background: #F4ECE8; color: var(--ink); } .btn.wa { background: #25D366; }
  .money { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 10px; }
  .money div { background: var(--bg); border-radius: 10px; padding: 8px; font-size: .78rem; color: var(--ink2); }
  .money b { display: block; color: var(--ink); font-size: 1rem; }
  .money .ready b { color: var(--green); }
  details summary { cursor: pointer; color: var(--plum); font-weight: 600; margin-top: 10px; }
  label { display: block; font-size: .82rem; font-weight: 600; color: var(--ink2); margin: 8px 0 4px; }
  input[type=text], input[type=number], input[type=file], select, textarea { width: 100%; font: inherit; font-size: 16px; padding: 9px 11px; border-radius: 10px; border: 1px solid #E3D6D0; background: #fff; }
  textarea { min-height: 70px; }
  .f2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 10px; }
  .chk { display: flex; align-items: center; gap: 8px; font-weight: 600; color: var(--ink); font-size: .9rem; margin-top: 10px; }
  .chk input { width: 18px; height: 18px; }
  table { width: 100%; border-collapse: collapse; font-size: .88rem; }
  th, td { text-align: left; padding: 8px 6px; border-bottom: 1px solid var(--line); vertical-align: top; }
  th { font-size: .72rem; text-transform: uppercase; color: var(--ink2); letter-spacing: .04em; }
  td.n { text-align: right; font-variant-numeric: tabular-nums; }
  .scroll { overflow-x: auto; }
  .mats { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 10px; }
  .mat .pv { aspect-ratio: 4/5; border-radius: 10px; background: #EFE4DF center/cover no-repeat; display: grid; place-items: center; font-weight: 800; color: var(--ink2); overflow: hidden; }
  .mat video { width: 100%; height: 100%; object-fit: cover; }
  .empty { color: var(--ink2); margin: 0; }
  .note { color: var(--ink2); font-size: .84rem; margin: 6px 2px 0; }
  @media (max-width: 600px) { .kp { grid-template-columns: 1fr 1fr; } .money { grid-template-columns: 1fr 1fr; } .grid2 { grid-template-columns: 1fr; } }
</style></head>
<body>
<header class="top"><div class="top-in"><h1>Partners</h1><span><a href="/admin/">Admin</a> · <a href="/admin/m.php">Pulse</a> · <a href="/partner" target="_blank" rel="noopener">Sign-up page</a></span></div>
  <nav class="tabs"><a href="#apps">Applications<?= $pending ? ' (' . count($pending) . ')' : '' ?></a><a href="#due">Pay now<?= $due ? ' (' . count($due) . ')' : '' ?></a><a href="#all">All partners</a><a href="#sales">Sales</a><a href="#mat">Materials</a><a href="#hist">Payments made</a><a href="#set">Settings</a></nav></header>
<main>
  <?php if ($flash): ?><p class="flash"><?= e($flash) ?></p><?php endif; ?>
  <div class="kp"><div><span>Partners</span><b><?= count(array_filter($rows, fn($p) => $p['status'] === 'approved')) ?></b></div><div><span>Earned in all</span><b><?= rs($tot['earned']) ?></b></div><div><span>Ready to pay</span><b><?= rs($tot['ready']) ?></b></div><div><span>Paid out</span><b><?= rs($tot['paid']) ?></b></div></div>
  <p class="note">Share this page to find partners: <b><?= e(base_url()) ?>/partner</b></p>

  <h2 id="apps">Applications <em>waiting for you</em></h2>
  <?php if (!$pending): ?><div class="card"><p class="empty">No applications waiting.</p></div><?php endif; ?>
  <?php foreach ($pending as $p): ?>
    <div class="card" id="p<?= (int)$p['id'] ?>">
      <h3><?= e($p['name']) ?> <span class="tag pending">Waiting</span></h3>
      <p class="meta"><?= e($p['job'] === 'Other' ? $p['job_other'] : $p['job']) ?> · <?= e($p['city']) ?>, <?= e($p['state']) ?> · applied <?= e(date('j M, g:i a', strtotime((string)$p['created_at']))) ?></p>
      <div class="grid2">
        <div><span>Mobile</span> <?= e($p['phone']) ?><?= $p['whatsapp'] ? ' · WA ' . e($p['whatsapp']) : '' ?></div><div><span>Email</span> <?= e($p['email']) ?></div>
        <div><span>Shares on</span> <?= e($p['channels']) ?></div><div><span>Instagram</span> <?= $p['instagram'] ? '<a href="https://instagram.com/' . e($p['instagram']) . '" target="_blank" rel="noopener">@' . e($p['instagram']) . '</a>' : '–' ?></div>
        <div><span>Couples a year</span> <?= e($p['audience'] ?: '–') ?></div><div><span>Code</span> <b><?= e($p['code']) ?></b></div>
        <div><span>Already</span> <?= (int)$p['c']['taps'] ?> taps · <?= (int)$p['c']['started'] ?> started · <?= (int)$p['c']['paid'] ?> paid (<?= rs($p['m']['earned']) ?> held)</div>
      </div>
      <div class="row">
        <form method="post"><?= csrf() ?><input type="hidden" name="do" value="approve"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn ok">Approve</button></form>
        <form method="post" onsubmit="return confirm('Reject <?= e(addslashes($p['name'])) ?>? Their link stops giving a discount.')"><?= csrf() ?><input type="hidden" name="do" value="reject"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn no">Reject</button></form>
        <?php if ($w = wa_link($p['whatsapp'] ?: $p['phone'], 'Hi ' . partner_first($p) . '! This is ' . $brand . '. Thanks for applying to our partner programme.')): ?><a class="btn wa" href="<?= e($w) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>

  <h2 id="due">Pay now <em>approved, ₹<?= number_format(partner_min_payout()) ?> or more ready</em></h2>
  <?php if (!$due): ?><div class="card"><p class="empty">Nobody has reached ₹<?= number_format(partner_min_payout()) ?> yet.</p></div><?php endif; ?>
  <?php foreach ($due as $p): ?>
    <div class="card">
      <h3><?= e($p['name']) ?> · <?= e($p['code']) ?> <span class="tag approved"><?= rs($p['m']['ready']) ?> ready</span></h3>
      <div class="grid2"><div><span>UPI</span> <b><?= e($p['upi']) ?></b></div><div><span>Bank</span> <?= e($p['acc_name']) ?> · <?= e($p['acc_no']) ?> · <?= e($p['ifsc']) ?><?= $p['bank'] ? ' · ' . e($p['bank']) : '' ?></div><?php if ($p['pan']): ?><div><span>PAN</span> <?= e($p['pan']) ?></div><?php endif; ?></div>
      <form method="post" style="margin-top:10px"><?= csrf() ?><input type="hidden" name="do" value="payout"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <div class="f2"><div><label>Amount paid (₹)</label><input type="number" name="amount" min="1" step="1" value="<?= (int)floor($p['m']['ready'] / 100) ?>"></div><div><label>Paid by</label><select name="method"><option>UPI</option><option>Bank transfer</option></select></div></div>
        <label>UPI or bank reference (UTR)</label><input type="text" name="ref" placeholder="e.g. 412345678901">
        <div class="row"><button class="btn ok">I've paid this. Record it and email them</button></div>
      </form>
    </div>
  <?php endforeach; ?>

  <h2 id="all">All partners</h2>
  <?php if (!$rows): ?><div class="card"><p class="empty">No partners yet. Share <?= e(base_url()) ?>/partner</p></div><?php endif; ?>
  <?php foreach ($rows as $p): if ($p['status'] === 'pending') continue; ?>
    <div class="card" id="p<?= (int)$p['id'] ?>">
      <h3><?= e($p['name']) ?> · <?= e($p['code']) ?> <span class="tag <?= e($p['status']) ?>"><?= e($stLabel[$p['status']] ?? $p['status']) ?></span></h3>
      <p class="meta"><?= e($p['job'] === 'Other' ? $p['job_other'] : $p['job']) ?> · <?= e($p['city']) ?> · <?= (int)$p['c']['taps'] ?> taps · <?= (int)$p['c']['started'] ?> started · <?= (int)$p['c']['paid'] ?> paid</p>
      <div class="money"><div><b><?= rs($p['m']['earned']) ?></b>earned</div><div><b><?= rs($p['m']['hold']) ?></b>on hold</div><div class="ready"><b><?= rs($p['m']['ready']) ?></b>ready</div><div><b><?= rs($p['m']['paid']) ?></b>paid</div></div>
      <div class="row">
        <?php if ($p['status'] === 'approved'): ?><form method="post" onsubmit="return confirm('Pause <?= e(addslashes($p['name'])) ?>? Their link stops giving a discount.')"><?= csrf() ?><input type="hidden" name="do" value="pause"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn no">Pause</button></form>
        <?php else: ?><form method="post"><?= csrf() ?><input type="hidden" name="do" value="<?= $p['status'] === 'rejected' ? 'approve' : 'resume' ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn ok"><?= $p['status'] === 'rejected' ? 'Approve' : 'Resume' ?></button></form><?php endif; ?>
        <?php if ($w = wa_link($p['whatsapp'] ?: $p['phone'])): ?><a class="btn wa" href="<?= e($w) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
        <a class="btn ghost" href="<?= e(partner_page($p)) ?>" target="_blank" rel="noopener">Their page</a>
      </div>
      <details><summary>Details and edit</summary>
        <div class="grid2"><div><span>Mobile</span> <?= e($p['phone']) ?><?= $p['whatsapp'] ? ' · WA ' . e($p['whatsapp']) : '' ?></div><div><span>Email</span> <?= e($p['email']) ?></div><div><span>Shares on</span> <?= e($p['channels']) ?></div><div><span>Instagram</span> <?= e($p['instagram'] ?: '–') ?></div><div><span>Joined</span> <?= e(date('j M Y', strtotime((string)$p['created_at']))) ?></div><div><span>Approved</span> <?= $p['approved_at'] ? e(date('j M Y', strtotime((string)$p['approved_at']))) : '–' ?></div></div>
        <form method="post"><?= csrf() ?><input type="hidden" name="do" value="edit"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <div class="f2"><div><label>Code</label><input type="text" name="code" value="<?= e($p['code']) ?>"></div><div><label>UPI</label><input type="text" name="upi" value="<?= e($p['upi']) ?>"></div>
            <div><label>Account name</label><input type="text" name="acc_name" value="<?= e($p['acc_name']) ?>"></div><div><label>Account number</label><input type="text" name="acc_no" value="<?= e($p['acc_no']) ?>"></div>
            <div><label>IFSC</label><input type="text" name="ifsc" value="<?= e($p['ifsc']) ?>"></div><div><label>Bank</label><input type="text" name="bank" value="<?= e($p['bank']) ?>"></div>
            <div><label>PAN</label><input type="text" name="pan" value="<?= e($p['pan']) ?>"></div></div>
          <label>Your private note</label><textarea name="note"><?= e($p['note']) ?></textarea>
          <p class="note">Changing the code makes the old link and code stop working.</p>
          <div class="row"><button class="btn">Save</button></div>
        </form>
      </details>
    </div>
  <?php endforeach; ?>

  <h2 id="sales">Sales through partners <em>latest 30</em></h2>
  <div class="card"><?php if (!$sales): ?><p class="empty">No partner sales yet.</p><?php else: ?><div class="scroll"><table><thead><tr><th>Couple</th><th>Partner</th><th>Paid</th><th class="n">Couple paid</th><th class="n">Partner earns</th></tr></thead><tbody>
    <?php foreach ($sales as $s): ?><tr><td><?= e(invite_title(json_decode((string)$s['data'], true) ?: [])) ?></td><td><?= e($s['pname']) ?> · <?= e($s['pcode']) ?></td><td><?= e(date('j M', strtotime((string)$s['partner_at']))) ?></td><td class="n"><?= rs((int)$s['amount']) ?></td><td class="n"><?= rs((int)$s['partner_comm']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?></div>

  <h2 id="mat">Materials <em>posters, videos and PDFs for approved partners</em></h2>
  <form class="card" method="post" enctype="multipart/form-data" id="upf"><?= csrf() ?><input type="hidden" name="do" value="upload">
    <h3>Upload a new file</h3>
    <label>File</label><input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.webm,.pdf" required>
    <label>Title partners see</label><input type="text" name="title" placeholder="e.g. Status poster: Satin">
    <label>Caption <small>(optional; {link}, {code} and {off} become the partner's own)</small></label><textarea name="caption" placeholder="Getting married? Make your wedding website. Use my code {code} for {off} off 👉 {link}"></textarea>
    <label class="chk"><input type="checkbox" name="stamp" value="1" checked> Posters: add each partner's QR code and code</label>
    <label>Where on the poster</label><select name="corner"><option value="br">Bottom right</option><option value="bl">Bottom left</option><option value="tr">Top right</option><option value="tl">Top left</option></select>
    <div class="row"><button class="btn" id="upb">Upload</button></div>
    <p class="note" id="upn">Posters: JPG, PNG or WebP, phone-shaped (1080×1920) works best for status. Videos: MP4. Big videos take a minute; keep this page open.</p>
  </form>
  <?php if (!$files): ?><div class="card"><p class="empty">No materials yet.</p></div><?php endif; ?>
  <div class="mats">
  <?php foreach ($files as $f): $url = '/pm/' . rawurlencode(basename((string)$f['file'])); ?>
    <div class="card mat">
      <?php if ($f['kind'] === 'poster'): ?><div class="pv" style="background-image:url('<?= e($url) ?>')"></div><?php elseif ($f['kind'] === 'video'): ?><div class="pv"><video src="<?= e($url) ?>#t=0.5" preload="metadata" controls playsinline></video></div><?php else: ?><div class="pv"><?= strtoupper(e(pathinfo((string)$f['file'], PATHINFO_EXTENSION))) ?></div><?php endif; ?>
      <p class="meta"><?= e(ucfirst($f['kind'])) ?> · <?= number_format($f['size'] / 1048576, 1) ?> MB · <?= e(date('j M', strtotime((string)$f['created_at']))) ?></p>
      <form method="post"><?= csrf() ?><input type="hidden" name="do" value="mat_edit"><input type="hidden" name="fid" value="<?= (int)$f['id'] ?>">
        <label>Title</label><input type="text" name="title" value="<?= e($f['title']) ?>">
        <label>Caption</label><textarea name="caption"><?= e($f['caption']) ?></textarea>
        <?php if ($f['kind'] === 'poster'): ?><label class="chk"><input type="checkbox" name="stamp" value="1"<?= (int)$f['stamp'] ? ' checked' : '' ?>> Add partner QR</label>
        <select name="corner" aria-label="Where"><?php foreach (['br' => 'Bottom right', 'bl' => 'Bottom left', 'tr' => 'Top right', 'tl' => 'Top left'] as $ck => $cl): ?><option value="<?= $ck ?>"<?= $f['corner'] === $ck ? ' selected' : '' ?>><?= $cl ?></option><?php endforeach; ?></select><?php endif; ?>
        <label>Order <small>(smaller shows first)</small></label><input type="number" name="sort" value="<?= (int)$f['sort'] ?>">
        <div class="row"><button class="btn">Save</button></div>
      </form>
      <form method="post" onsubmit="return confirm('Delete this file for every partner?')"><?= csrf() ?><input type="hidden" name="do" value="mat_del"><input type="hidden" name="fid" value="<?= (int)$f['id'] ?>"><div class="row"><button class="btn no">Delete</button></div></form>
    </div>
  <?php endforeach; ?>
  </div>

  <h2 id="hist">Payments made <em>latest 40</em></h2>
  <div class="card"><?php if (!$hist): ?><p class="empty">No payments recorded yet.</p><?php else: ?><div class="scroll"><table><thead><tr><th>Date</th><th>Partner</th><th>How</th><th class="n">Amount</th><th></th></tr></thead><tbody>
    <?php foreach ($hist as $h): ?><tr><td><?= e(date('j M Y', strtotime((string)$h['paid_at']))) ?></td><td><?= e($h['name']) ?> · <?= e($h['code']) ?></td><td><?= e($h['method']) ?><?= $h['ref'] ? '<br><small>' . e($h['ref']) . '</small>' : '' ?></td><td class="n"><?= rs((int)$h['amount']) ?></td>
      <td><form method="post" onsubmit="return confirm('Remove this payment record? Use only if you recorded it by mistake.')"><?= csrf() ?><input type="hidden" name="do" value="unpay"><input type="hidden" name="pid" value="<?= (int)$h['id'] ?>"><button class="btn no" style="min-height:32px;padding:0 10px">Undo</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?></div>

  <h2 id="set">Settings</h2>
  <form class="card" method="post"><?= csrf() ?><input type="hidden" name="do" value="settings">
    <div class="f2">
      <div><label>Partner earns (% of first payment)</label><input type="number" name="partner_rate" min="0" max="90" value="<?= partner_rate() ?>"></div>
      <div><label>Couple's discount (%)</label><input type="number" name="partner_off" min="0" max="50" value="<?= partner_off_pct() ?>"></div>
      <div><label>Minimum payout (₹)</label><input type="number" name="partner_min" min="0" value="<?= partner_min_payout() ?>"></div>
      <div><label>Days before an amount is ready</label><input type="number" name="partner_hold" min="0" max="60" value="<?= partner_hold_days() ?>"></div>
    </div>
    <p class="note">Today a Premium couple pays ₹<?= price('premium') - (int)round(price('premium') * partner_off_pct() / 100) ?> with a code, and the partner earns about ₹<?= partner_example_earning() ?>.</p>
    <div class="row"><button class="btn">Save settings</button></div>
  </form>
</main>
<script>
  (function () {
    var f = document.getElementById('upf'), b = document.getElementById('upb'), n = document.getElementById('upn');
    if (!f || !window.FormData) return;
    f.addEventListener('submit', function (e) {
      var inp = f.querySelector('input[type=file]'); if (!inp.files.length) return;
      e.preventDefault(); b.disabled = true;
      var x = new XMLHttpRequest(); x.open('POST', f.action || location.pathname);
      x.upload.onprogress = function (ev) { if (ev.lengthComputable) { var p = Math.round(ev.loaded * 100 / ev.total); b.textContent = 'Uploading ' + p + '%'; } };
      x.onload = function () { location.href = x.responseURL || (location.pathname + '#mat'); setTimeout(function () { location.reload(); }, 50); };
      x.onerror = function () { b.disabled = false; b.textContent = 'Upload'; n.textContent = 'Upload failed. Check your connection and try again.'; };
      x.send(new FormData(f));
    });
  })();
</script>
</body></html>
