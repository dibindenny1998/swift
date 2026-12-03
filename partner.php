<?php
/* /partner: apply to share TheWedLink and earn. /partner/<token>: a partner's own page (link, earnings, materials). */
require __DIR__ . '/lib/bootstrap.php';
header('Cache-Control: no-store');
$brand = setting('brand');
$rate = partner_rate(); $off = partner_off_pct(); $min = partner_min_payout(); $hold = partner_hold_days();
$earn = partner_example_earning(); $price = price('premium');
$wa = normalize_phone(setting('support_phone'));

$k = (string)($_GET['k'] ?? '');
$me = preg_match('/^[a-f0-9]{48}$/', $k) ? partner_find('token', $k) : null;
if ($k !== '' && !$me) { http_response_code(404); header('Location: /partner'); exit; }

/* ---------- download one material (approved partners only) ---------- */
if ($me && isset($_GET['f'])) {
    if ($me['status'] !== 'approved') { http_response_code(403); exit('Materials open once you are approved.'); }
    $st = db()->prepare('SELECT * FROM partner_files WHERE id = ?'); $st->execute([(int)$_GET['f']]); $f = $st->fetch();
    $path = $f ? partner_files_dir() . '/' . basename((string)$f['file']) : '';
    if (!$f || !is_file($path)) { http_response_code(404); exit('Not found'); }
    header('Location: /pm/' . rawurlencode(basename((string)$f['file'])));
    exit;
}

/* ---------- the application ---------- */
$err = []; $v = [];
$done = '';
if (!$me && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = array_map(fn($x) => is_string($x) ? trim($x) : $x, $_POST);
    $s = fn($key, $len = 120) => pclip((string)($v[$key] ?? ''), $len);
    if ($s('website') !== '') { header('Location: /partner'); exit; }  // bots fill hidden fields
    $name = $s('name', 80); $phone = normalize_phone($s('phone', 20)); $whats = normalize_phone($s('whatsapp', 20));
    $email = strtolower($s('email', 120)); $city = $s('city', 60); $state = $s('state', 60);
    $job = $s('job', 60); $jobOther = $s('job_other', 80); $insta = ltrim($s('instagram', 60), '@');
    $chan = array_values(array_intersect((array)($v['channels'] ?? []), PARTNER_CHANNELS)); $aud = $s('audience', 300);
    $upi = $s('upi', 80); $accName = $s('acc_name', 80); $accNo = preg_replace('/\s/', '', $s('acc_no', 30)); $accNo2 = preg_replace('/\s/', '', $s('acc_no2', 30));
    $ifsc = strtoupper($s('ifsc', 15)); $bank = $s('bank', 60); $pan = strtoupper($s('pan', 12));
    if (mb_strlen($name) < 2) $err['name'] = 'Please enter your full name.';
    if (strlen($phone) !== 10) $err['phone'] = 'Enter your 10-digit mobile number.';
    if ($s('whatsapp') !== '' && strlen($whats) !== 10) $err['whatsapp'] = 'Enter a 10-digit WhatsApp number, or leave it empty.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err['email'] = 'Enter a valid email. Your partner page link is sent here.';
    if ($city === '') $err['city'] = 'Enter your city or town.';
    if (!in_array($state, INDIAN_STATES, true)) $err['state'] = 'Choose your state.';
    if (!in_array($job, PARTNER_JOBS, true)) $err['job'] = 'Choose what you do.';
    if ($job === 'Other' && $jobOther === '') $err['job_other'] = 'Tell us what you do.';
    if (!$chan) $err['channels'] = 'Choose at least one way you will share.';
    if (!preg_match('/^[A-Za-z0-9.\-_]{2,}@[A-Za-z]{2,}$/', $upi)) $err['upi'] = 'Enter a UPI ID like name@okicici.';
    if (mb_strlen($accName) < 2) $err['acc_name'] = 'Enter the name on your bank account.';
    if (!preg_match('/^\d{9,18}$/', $accNo)) $err['acc_no'] = 'Enter your account number (9 to 18 digits).';
    elseif ($accNo !== $accNo2) $err['acc_no2'] = 'The account numbers don\'t match.';
    if (!preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $ifsc)) $err['ifsc'] = 'Enter the 11-character IFSC, like SBIN0001234.';
    if ($pan !== '' && !preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $pan)) $err['pan'] = 'That PAN looks incomplete. Fix it, or leave it empty.';
    if (empty($v['agree'])) $err['agree'] = 'Please accept the partner rules.';
    if (!$err) {
        $dup = partner_find('phone', $phone) ?: partner_find('email', $email);
        if ($dup) {
            mail_send($dup['email'], 'Your ' . $brand . ' partner page', ['# Your partner page', 'You asked for your partner page again. Here it is. Keep this email: the link is private.', ['Open my partner page', partner_page($dup)]], 'partner_link');
            $done = 'dup';
        } else {
            $st = db()->prepare("SELECT COUNT(*) FROM partners WHERE ip = ? AND created_at > ?"); $st->execute([client_ip_any(), date('Y-m-d H:i:s', time() - 86400)]);
            if ((int)$st->fetchColumn() >= 5) $err['form'] = 'Too many applications from this connection today. Try again tomorrow.';
            else {
                $code = partner_new_code($name); $tok = rand_hex(24);
                db()->prepare("INSERT INTO partners (code, token, name, phone, whatsapp, email, city, state, job, job_other, channels, instagram, audience, upi, acc_name, acc_no, ifsc, bank, pan, status, ip, created_at, updated_at)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'pending',?,?,?)")
                    ->execute([$code, $tok, $name, $phone, $whats ?: null, $email, $city, $state, $job, $jobOther, implode(', ', $chan), $insta, $aud, $upi, $accName, $accNo, $ifsc, $bank, $pan ?: null, client_ip_any(), now(), now()]);
                $p = partner_find('token', $tok);
                mail_send($email, 'Welcome to the ' . $brand . ' partner programme', [
                    '# Thank you, ' . partner_first($p) . '!',
                    'We have your application and will review it within a day or two.',
                    'Your link and code already work: couples get ' . $off . '% off, and what you earn is held until you are approved.',
                    '[box]Your code: ' . $code . "\nYour link: " . partner_link($p),
                    ['Open my partner page', partner_page($p)],
                    'Keep this email. Your partner page link is private.',
                ], 'partner_welcome');
                notify_owner('New partner application: ' . $name, ['A new partner applied.', 'Name: ' . $name . "\nPhone: " . $phone . "\nCity: " . $city . ', ' . $state . "\nWhat they do: " . ($job === 'Other' ? $jobOther : $job) . "\nWill share on: " . implode(', ', $chan), ['Review in admin', base_url() . '/admin/partners.php']], 'partner_apply');
                header('Location: /partner/' . $tok . '?new=1'); exit;
            }
        }
    }
}
function client_ip_any(): string { return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 64); }
function fe(array $err, string $k): string { return isset($err[$k]) ? '<p class="pt-err">' . e($err[$k]) . '</p>' : ''; }
function fv(array $v, string $k): string { return e(is_string($v[$k] ?? null) ? $v[$k] : ''); }

$title = $me ? 'Your partner page | ' . $brand : 'Become a partner: earn ₹' . $earn . ' per couple | ' . $brand;
site_head($title, 'Share ' . $brand . ' with couples. They get ' . $off . '% off their wedding website, you earn ' . $rate . '% of what they pay.', '/assets/og/site.jpg', '<meta name="robots" content="' . ($me ? 'noindex,nofollow' : 'index,follow') . '">', ['path' => '/partner']);
?>
<body class="pt">
<?php site_header(); ?>
<style>
  .pt main { padding: 28px 0 70px; }
  .pt .wrap.nar { max-width: 720px; }
  .pt h1 { font-size: clamp(2rem, 7vw, 3rem); line-height: 1.08; margin: 0 0 12px; }
  .pt-lead { font-size: 1.08rem; color: var(--ink-2); margin: 0 0 22px; }
  .pt-card { background: #fff; border-radius: 22px; box-shadow: 0 0 0 1px var(--line, #EEE2DC), 0 18px 40px -30px rgba(60,20,30,.4); padding: 22px; margin: 0 0 18px; }
  .pt-card h2 { font-size: 1.35rem; margin: 0 0 12px; }
  .pt-big { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 0 0 22px; }
  .pt-big div { background: #fff; border-radius: 18px; padding: 16px 12px; text-align: center; box-shadow: 0 0 0 1px var(--line, #EEE2DC); }
  .pt-big b { display: block; font-size: 1.6rem; color: var(--plum, #7A1F2E); font-variant-numeric: tabular-nums; }
  .pt-big span { font-size: .82rem; color: var(--ink-2); line-height: 1.3; display: block; margin-top: 2px; }
  .pt-steps { counter-reset: s; list-style: none; padding: 0; margin: 0; display: grid; gap: 12px; }
  .pt-steps li { counter-increment: s; display: grid; grid-template-columns: 34px 1fr; gap: 12px; align-items: start; }
  .pt-steps li::before { content: counter(s); width: 34px; height: 34px; border-radius: 50%; background: var(--plum, #7A1F2E); color: #fff; display: grid; place-items: center; font-weight: 700; }
  .pt-steps b { display: block; }
  .pt-steps span { color: var(--ink-2); font-size: .95rem; }
  .pt-f { display: grid; gap: 14px; }
  .pt-f .two { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .pt-f label { display: block; font-weight: 600; font-size: .92rem; margin: 0 0 6px; }
  .pt-f label small { font-weight: 400; color: var(--ink-2); }
  .pt-f input[type=text], .pt-f input[type=tel], .pt-f input[type=email], .pt-f select, .pt-f textarea { width: 100%; font: inherit; font-size: 16px; padding: 12px 14px; border-radius: 12px; border: 1px solid #E3D6D0; background: #fff; color: var(--ink); }
  .pt-f textarea { min-height: 80px; resize: vertical; }
  .pt-f fieldset { border: 0; padding: 0; margin: 0; }
  .pt-f legend { font-weight: 700; font-size: 1.05rem; margin: 10px 0 4px; padding: 0; }
  .pt-f .hint { color: var(--ink-2); font-size: .88rem; margin: -2px 0 8px; }
  .pt-chk { display: flex; flex-wrap: wrap; gap: 8px; }
  .pt-chk label { display: inline-flex; align-items: center; gap: 8px; font-weight: 500; padding: 9px 12px; border-radius: 99px; border: 1px solid #E3D6D0; background: #fff; margin: 0; cursor: pointer; }
  .pt-chk input { width: 18px; height: 18px; accent-color: var(--plum, #7A1F2E); }
  .pt-agree { display: flex; gap: 10px; align-items: flex-start; font-weight: 500 !important; }
  .pt-agree input { width: 20px; height: 20px; margin-top: 2px; accent-color: var(--plum, #7A1F2E); flex: none; }
  .pt-err { color: #B3392F; font-size: .88rem; margin: 6px 0 0; }
  .pt-alert { background: #FBE7E4; color: #8A2A22; padding: 12px 14px; border-radius: 12px; }
  .pt-ok { background: #EAF5EC; color: #1F5A3B; padding: 14px 16px; border-radius: 14px; }
  .pt-hp { position: absolute; left: -9999px; }
  .pt-rules { margin: 6px 0 0; padding-left: 20px; color: var(--ink-2); font-size: .92rem; }
  .pt-rules li { margin: 4px 0; }
  details.pt-d summary { cursor: pointer; font-weight: 600; color: var(--plum, #7A1F2E); }
  .pt-status { display: flex; gap: 12px; align-items: flex-start; }
  .pt-status i { font-style: normal; font-size: 1.6rem; line-height: 1; }
  .pt-status p { margin: 4px 0 0; color: var(--ink-2); }
  .pt-code { font-size: 2.1rem; font-weight: 800; letter-spacing: .06em; color: var(--plum, #7A1F2E); margin: 2px 0 8px; }
  .pt-copy { display: flex; gap: 8px; }
  .pt-copy input { flex: 1; min-width: 0; font: inherit; font-size: .92rem; padding: 11px 12px; border-radius: 12px; border: 1px solid #E3D6D0; background: #FBF6F3; }
  .pt-btns { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
  .pt-btns .btn { flex: 1 1 140px; width: auto; }
  .btn.wa { background: #25D366; }
  .pt-qr { display: flex; gap: 14px; align-items: center; margin-top: 14px; }
  .pt-qr canvas { width: 104px; height: 104px; border-radius: 10px; box-shadow: 0 0 0 1px #EEE2DC; background: #fff; }
  .pt-qr p { margin: 0; font-size: .9rem; color: var(--ink-2); }
  .pt-money { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
  .pt-money div { background: #FBF6F3; border-radius: 14px; padding: 12px 10px; }
  .pt-money span { display: block; font-size: .76rem; color: var(--ink-2); font-weight: 600; text-transform: uppercase; letter-spacing: .03em; }
  .pt-money b { display: block; font-size: 1.3rem; font-variant-numeric: tabular-nums; margin-top: 2px; }
  .pt-money .ready b { color: #1F7A4D; }
  .pt-note { font-size: .88rem; color: var(--ink-2); margin: 10px 0 0; }
  .pt-list { margin: 0; padding: 0; list-style: none; }
  .pt-list li { display: flex; justify-content: space-between; gap: 10px; padding: 10px 0; border-bottom: 1px solid #F1E7E2; font-size: .95rem; }
  .pt-list li:last-child { border-bottom: 0; }
  .pt-list small { display: block; color: var(--ink-2); font-size: .82rem; }
  .pt-list .amt { font-weight: 700; color: #1F7A4D; white-space: nowrap; }
  .pt-mats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
  .pt-mat { background: #FBF6F3; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; }
  .pt-mat .pv { aspect-ratio: 4/5; background: #EFE4DF center/cover no-repeat; display: grid; place-items: center; color: var(--ink-2); font-weight: 700; font-size: 1.4rem; }
  .pt-mat video { width: 100%; aspect-ratio: 4/5; object-fit: cover; background: #000; display: block; }
  .pt-mat .in { padding: 10px; display: grid; gap: 6px; }
  .pt-mat b { font-size: .92rem; line-height: 1.25; }
  .pt-mat .btn { width: 100%; min-height: 40px; font-size: .88rem; padding: 0 10px; }
  .pt-mat .btn.ghost { background: #fff; color: var(--ink); box-shadow: 0 0 0 1px #E3D6D0; }
  .pt-lock { text-align: center; color: var(--ink-2); padding: 18px 8px; }
  .pt-mask { font-family: ui-monospace, monospace; }
  @media (max-width: 560px) { .pt-f .two { grid-template-columns: 1fr; } .pt-mats { grid-template-columns: 1fr 1fr; gap: 10px; } .pt-money b { font-size: 1.1rem; } .pt-big b { font-size: 1.35rem; } }
</style>
<main>
<div class="wrap nar">
<?php if (!$me): ?>
  <span class="tag" style="margin:0 0 12px">Partner programme</span>
  <h1>Earn ₹<?= $earn ?> for every couple you send.</h1>
  <p class="pt-lead">Share <?= e($brand) ?> with couples getting married. They get <b><?= $off ?>% off</b> their wedding website, and you earn <b><?= $rate ?>%</b> of what they pay. Paid to your bank or UPI every month.</p>
  <div class="pt-big">
    <div><b><?= $rate ?>%</b><span>you earn on each couple</span></div>
    <div><b><?= $off ?>%</b><span>off for the couple</span></div>
    <div><b>₹<?= $earn ?></b><span>for one Premium couple today</span></div>
  </div>

  <div class="pt-card">
    <h2>How it works</h2>
    <ol class="pt-steps">
      <li><div><b>Apply below</b><span>Takes 3 minutes. You get your own link and code straight away.</span></div></li>
      <li><div><b>Share it</b><span>On your WhatsApp status, Instagram, or with couples you meet. Once approved, you get ready-made posters and videos with your own QR code.</span></div></li>
      <li><div><b>Couples save <?= $off ?>%</b><span>They tap your link, or type your code before paying.</span></div></li>
      <li><div><b>You get paid monthly</b><span><?= $rate ?>% of their first payment, sent to your bank or UPI once you have ₹<?= number_format($min) ?> ready.</span></div></li>
    </ol>
  </div>

  <?php if ($done === 'dup'): ?>
    <div class="pt-card pt-ok"><b>You've already applied.</b> We've emailed your partner page link again. Check your inbox (and spam).</div>
  <?php endif; ?>

  <form class="pt-card pt-f" method="post" action="/partner" novalidate id="apply">
    <h2 style="margin-bottom:0">Apply to be a partner</h2>
    <?php if (isset($err['form'])): ?><p class="pt-alert"><?= e($err['form']) ?></p><?php elseif ($err): ?><p class="pt-alert">Please fix the highlighted fields below.</p><?php endif; ?>
    <input class="pt-hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

    <fieldset><legend>About you</legend>
      <div><label for="f-name">Full name</label><input id="f-name" type="text" name="name" autocomplete="name" value="<?= fv($v, 'name') ?>" required><?= fe($err, 'name') ?></div>
      <div class="two" style="margin-top:14px">
        <div><label for="f-phone">Mobile number</label><input id="f-phone" type="tel" name="phone" inputmode="numeric" autocomplete="tel-national" value="<?= fv($v, 'phone') ?>" required><?= fe($err, 'phone') ?></div>
        <div><label for="f-wa">WhatsApp <small>(if different)</small></label><input id="f-wa" type="tel" name="whatsapp" inputmode="numeric" value="<?= fv($v, 'whatsapp') ?>"><?= fe($err, 'whatsapp') ?></div>
      </div>
      <div style="margin-top:14px"><label for="f-email">Email</label><input id="f-email" type="email" name="email" autocomplete="email" value="<?= fv($v, 'email') ?>" required><?= fe($err, 'email') ?></div>
      <div class="two" style="margin-top:14px">
        <div><label for="f-city">City or town</label><input id="f-city" type="text" name="city" autocomplete="address-level2" value="<?= fv($v, 'city') ?>" required><?= fe($err, 'city') ?></div>
        <div><label for="f-state">State</label><select id="f-state" name="state" required><option value="">Choose</option><?php foreach (INDIAN_STATES as $s): ?><option<?= ($v['state'] ?? '') === $s ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select><?= fe($err, 'state') ?></div>
      </div>
    </fieldset>

    <fieldset><legend>Your work</legend>
      <div><label for="f-job">What do you do?</label><select id="f-job" name="job" required><option value="">Choose</option><?php foreach (PARTNER_JOBS as $s): ?><option<?= ($v['job'] ?? '') === $s ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select><?= fe($err, 'job') ?></div>
      <div id="f-other-w" style="margin-top:14px<?= ($v['job'] ?? '') === 'Other' ? '' : ';display:none' ?>"><label for="f-other">Tell us what you do</label><input id="f-other" type="text" name="job_other" value="<?= fv($v, 'job_other') ?>"><?= fe($err, 'job_other') ?></div>
      <div style="margin-top:14px"><label>How will you share?</label>
        <div class="pt-chk"><?php $ch = (array)($v['channels'] ?? []); foreach (PARTNER_CHANNELS as $s): ?><label><input type="checkbox" name="channels[]" value="<?= e($s) ?>"<?= in_array($s, $ch, true) ? ' checked' : '' ?>><?= e($s) ?></label><?php endforeach; ?></div><?= fe($err, 'channels') ?></div>
      <div class="two" style="margin-top:14px">
        <div><label for="f-ig">Instagram <small>(optional)</small></label><input id="f-ig" type="text" name="instagram" placeholder="@yourhandle" value="<?= fv($v, 'instagram') ?>"></div>
        <div><label for="f-aud">Roughly how many couples do you meet a year? <small>(optional)</small></label><input id="f-aud" type="text" name="audience" value="<?= fv($v, 'audience') ?>"></div>
      </div>
    </fieldset>

    <fieldset><legend>Where we pay you</legend>
      <p class="hint">We pay by UPI, or to your bank if UPI fails. Both are needed so a payment never gets stuck.</p>
      <div><label for="f-upi">UPI ID</label><input id="f-upi" type="text" name="upi" autocapitalize="off" placeholder="name@okicici" value="<?= fv($v, 'upi') ?>" required><?= fe($err, 'upi') ?></div>
      <div style="margin-top:14px"><label for="f-an">Name on bank account</label><input id="f-an" type="text" name="acc_name" value="<?= fv($v, 'acc_name') ?>" required><?= fe($err, 'acc_name') ?></div>
      <div class="two" style="margin-top:14px">
        <div><label for="f-ac">Account number</label><input id="f-ac" type="text" name="acc_no" inputmode="numeric" autocomplete="off" value="<?= fv($v, 'acc_no') ?>" required><?= fe($err, 'acc_no') ?></div>
        <div><label for="f-ac2">Account number again</label><input id="f-ac2" type="text" name="acc_no2" inputmode="numeric" autocomplete="off" value="<?= fv($v, 'acc_no2') ?>" required><?= fe($err, 'acc_no2') ?></div>
      </div>
      <div class="two" style="margin-top:14px">
        <div><label for="f-ifsc">IFSC</label><input id="f-ifsc" type="text" name="ifsc" autocapitalize="characters" placeholder="SBIN0001234" value="<?= fv($v, 'ifsc') ?>" required><?= fe($err, 'ifsc') ?></div>
        <div><label for="f-bank">Bank name <small>(optional)</small></label><input id="f-bank" type="text" name="bank" value="<?= fv($v, 'bank') ?>"></div>
      </div>
      <div style="margin-top:14px"><label for="f-pan">PAN <small>(optional, needed only if you earn a lot in a year)</small></label><input id="f-pan" type="text" name="pan" autocapitalize="characters" value="<?= fv($v, 'pan') ?>"><?= fe($err, 'pan') ?></div>
    </fieldset>

    <details class="pt-d"><summary>Partner rules</summary>
      <ul class="pt-rules">
        <li>You earn <?= $rate ?>% of a couple's first payment for a wedding website, when they came from your link or code. Biodata and later upgrades don't count.</li>
        <li>Couples get <?= $off ?>% off with your link or code. Your link counts for <?= 60 ?> days after a couple taps it. If they tap two partners' links, the last one counts.</li>
        <li>An amount becomes ready to pay <?= $hold ?> days after the couple's payment. If they get a refund, it's removed.</li>
        <li>We pay every month once you have ₹<?= number_format($min) ?> ready, to your UPI or bank account.</li>
        <li>Before you're approved, your link still works and what you earn is held. It becomes yours on approval.</li>
        <li>No spam, no fake reviews or claims, and no paid ads on the name "<?= e($brand) ?>". You can't use your own code for yourself.</li>
        <li>We can pause or end a partnership that breaks these rules. Rates may change for future sales, and we'll tell you first.</li>
      </ul>
    </details>
    <label class="pt-agree"><input type="checkbox" name="agree" value="1"<?= !empty($v['agree']) ? ' checked' : '' ?>><span>I agree to the partner rules</span></label><?= fe($err, 'agree') ?>
    <button class="btn" type="submit">Apply and get my link</button>
    <?php if ($wa): ?><p class="pt-note" style="text-align:center">Questions? <a href="https://wa.me/91<?= e($wa) ?>?text=<?= rawurlencode('Hi! I have a question about the ' . $brand . ' partner programme.') ?>" target="_blank" rel="noopener">WhatsApp us</a></p><?php endif; ?>
  </form>
  <script>
    (function () {
      var j = document.getElementById('f-job'), w = document.getElementById('f-other-w');
      j.addEventListener('change', function () { w.style.display = j.value === 'Other' ? '' : 'none'; });
      var bad = document.querySelector('.pt-err'); if (bad) bad.parentNode.scrollIntoView({ block: 'center' });
    })();
  </script>

<?php else:
    $m = partner_money($me); $c = partner_counts($me);
    $link = partner_link($me); $first = partner_first($me);
    $st = db()->prepare("SELECT * FROM invites WHERE partner_id = ? AND is_demo = 0 ORDER BY COALESCE(partner_at, created_at) DESC LIMIT 50"); $st->execute([$me['id']]); $couples = $st->fetchAll();
    $files = $me['status'] === 'approved' ? db()->query('SELECT * FROM partner_files ORDER BY sort ASC, id DESC')->fetchAll() : [];
    $pays = db()->prepare('SELECT * FROM partner_payouts WHERE partner_id = ? ORDER BY paid_at DESC'); $pays->execute([$me['id']]); $pays = $pays->fetchAll();
    $shareMsg = "Getting married? 💍 Make your wedding website on " . $brand . ": photos, venue maps, RSVP and a countdown, shared on WhatsApp.\n\nUse my code " . $me['code'] . " for " . $off . "% off 👉 " . $link;
?>
  <?php if (!empty($_GET['new'])): ?><div class="pt-card pt-ok"><b>Welcome, <?= e($first) ?>!</b> Your application is in. We've emailed you this page's link. Bookmark this page: it's private to you.</div><?php endif; ?>
  <h1 style="font-size:clamp(1.8rem,6vw,2.5rem)">Hi <?= e($first) ?> 👋</h1>

  <div class="pt-card pt-status">
    <?php if ($me['status'] === 'approved'): ?><i>✅</i><div><b>You're an approved partner.</b><p>Share your link or code. Every couple who pays earns you <?= $rate ?>%.</p></div>
    <?php elseif ($me['status'] === 'pending'): ?><i>⏳</i><div><b>We're reviewing your application.</b><p>Usually within a day or two. You can share already: couples get <?= $off ?>% off, and what you earn is held until you're approved. Posters and videos unlock on approval.</p></div>
    <?php elseif ($me['status'] === 'paused'): ?><i>⏸️</i><div><b>Your partnership is paused.</b><p>Your link doesn't give a discount right now. <?php if ($wa): ?><a href="https://wa.me/91<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp us</a> to talk about it.<?php endif; ?></p></div>
    <?php else: ?><i>✖️</i><div><b>Your application wasn't approved.</b><p><?php if ($wa): ?><a href="https://wa.me/91<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp us</a> if you have questions.<?php endif; ?></p></div><?php endif; ?>
  </div>

  <?php if (partner_active($me)): ?>
  <div class="pt-card">
    <h2>Your code and link</h2>
    <div class="pt-code"><?= e($me['code']) ?></div>
    <div class="pt-copy"><input type="text" readonly value="<?= e($link) ?>" id="pt-link" aria-label="Your link"><button class="btn" type="button" style="width:auto" data-copy="<?= e($link) ?>">Copy</button></div>
    <div class="pt-btns">
      <a class="btn wa" href="https://wa.me/?text=<?= rawurlencode($shareMsg) ?>" target="_blank" rel="noopener">Share on WhatsApp</a>
      <button class="btn alt" type="button" data-copy="<?= e($shareMsg) ?>">Copy a ready message</button>
    </div>
    <div class="pt-qr"><canvas id="pt-qr" width="208" height="208" aria-label="QR code for your link"></canvas><div><p>Your QR code. Couples scan it and the <?= $off ?>% off is applied.</p><div class="pt-btns" style="margin-top:8px"><button class="btn alt" type="button" id="pt-qr-dl" style="flex:0 1 auto">Download QR</button></div></div></div>
  </div>
  <?php endif; ?>

  <div class="pt-card">
    <h2>Your earnings</h2>
    <div class="pt-money">
      <div class="ready"><span>Ready to pay</span><b>₹<?= number_format($m['ready'] / 100) ?></b></div>
      <div><span>On hold</span><b>₹<?= number_format($m['hold'] / 100) ?></b></div>
      <div><span>Paid to you</span><b>₹<?= number_format($m['paid'] / 100) ?></b></div>
    </div>
    <p class="pt-note"><?= $c['taps'] ?> link taps · <?= $c['started'] ?> couples started · <?= $c['paid'] ?> paid. Amounts become ready <?= $hold ?> days after a couple pays<?= $me['status'] !== 'approved' ? ', once you are approved' : '' ?>. We pay monthly once ₹<?= number_format($min) ?> is ready.</p>
    <?php if ($couples): ?>
    <ul class="pt-list" style="margin-top:12px">
      <?php foreach ($couples as $row): $d = json_decode((string)$row['data'], true) ?: [];
        $t = trim(($d['p1'] ?? '') . ' & ' . ($d['p2'] ?? ''), ' &') ?: 'A couple';
        $state = (int)$row['partner_comm'] > 0 ? 'Paid ' . date('j M', strtotime((string)$row['partner_at'])) : ((int)$row['trial'] ? 'On free trial' : ($row['status'] === 'paid' ? 'Live' : 'Started ' . date('j M', strtotime((string)$row['created_at'])))); ?>
        <li><span><?= e($t) ?><small><?= e($state) ?></small></span><?php if ((int)$row['partner_comm'] > 0): ?><span class="amt">+₹<?= number_format((int)$row['partner_comm'] / 100) ?></span><?php endif; ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php if ($pays): ?>
    <h2 style="font-size:1.05rem;margin:18px 0 6px">Payments to you</h2>
    <ul class="pt-list"><?php foreach ($pays as $py): ?><li><span><?= e(date('j M Y', strtotime((string)$py['paid_at']))) ?><small><?= e(trim(($py['method'] ?: '') . ($py['ref'] ? ' · Ref ' . $py['ref'] : ''), ' ·')) ?></small></span><span class="amt">₹<?= number_format((int)$py['amount'] / 100) ?></span></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>

  <div class="pt-card" id="materials">
    <h2>Posters and videos</h2>
    <?php if ($me['status'] !== 'approved'): ?><p class="pt-lock">🔒 Unlocks once you're approved.</p>
    <?php elseif (!$files): ?><p class="pt-lock">New posters and videos are on their way. Check back soon.</p>
    <?php else: ?>
    <p class="pt-note" style="margin:0 0 12px">Posters download with your own QR code and code on them. For videos and PDFs, copy the caption: it has your link.</p>
    <div class="pt-mats">
      <?php foreach ($files as $f): $url = '/pm/' . rawurlencode(basename((string)$f['file']));
        $cap = trim((string)$f['caption']) !== '' ? strtr((string)$f['caption'], ['{link}' => $link, '{code}' => $me['code'], '{off}' => $off . '%']) : $shareMsg; ?>
        <div class="pt-mat">
          <?php if ($f['kind'] === 'poster'): ?><div class="pv" style="background-image:url('<?= e($url) ?>')"></div>
          <?php elseif ($f['kind'] === 'video'): ?><video src="<?= e($url) ?>#t=0.5" preload="metadata" controls playsinline></video>
          <?php else: ?><div class="pv"><?= strtoupper(e(pathinfo((string)$f['file'], PATHINFO_EXTENSION))) ?></div><?php endif; ?>
          <div class="in"><b><?= e($f['title']) ?></b>
            <?php if ($f['kind'] === 'poster' && (int)$f['stamp']): ?><button class="btn" type="button" data-stamp="<?= e($url) ?>" data-corner="<?= e($f['corner']) ?>" data-name="<?= e(slugify($f['title']) . '-' . strtolower($me['code'])) ?>">Download with my QR</button>
            <?php else: ?><a class="btn" href="/partner/<?= e($me['token']) ?>?f=<?= (int)$f['id'] ?>" download="<?= e(slugify($f['title']) . '.' . pathinfo((string)$f['file'], PATHINFO_EXTENSION)) ?>">Download</a><?php endif; ?>
            <button class="btn ghost" type="button" data-copy="<?= e($cap) ?>">Copy caption</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="pt-card">
    <h2>Where we pay you</h2>
    <ul class="pt-list">
      <li><span>UPI</span><span class="pt-mask"><?= e($me['upi']) ?></span></li>
      <li><span>Bank account</span><span class="pt-mask"><?= e($me['acc_name']) ?> · ••••<?= e(substr((string)$me['acc_no'], -4)) ?> · <?= e($me['ifsc']) ?></span></li>
    </ul>
    <?php if ($wa): ?><p class="pt-note">To change these, <a href="https://wa.me/91<?= e($wa) ?>?text=<?= rawurlencode('Hi! I am partner ' . $me['code'] . ' and I want to change my payment details.') ?>" target="_blank" rel="noopener">WhatsApp us</a>.</p><?php endif; ?>
  </div>
  <details class="pt-card pt-d"><summary>Partner rules</summary>
    <ul class="pt-rules">
      <li>You earn <?= $rate ?>% of a couple's first payment for a wedding website when they came from your link or code. Biodata and later upgrades don't count.</li>
      <li>Your link counts for 60 days after a couple taps it. If they tap two partners' links, the last one counts.</li>
      <li>An amount becomes ready <?= $hold ?> days after the couple pays. Refunded payments are removed.</li>
      <li>We pay monthly once ₹<?= number_format($min) ?> is ready.</li>
      <li>No spam, no fake claims, and no paid ads on the name "<?= e($brand) ?>". You can't use your own code.</li>
    </ul>
  </details>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
  <script>
  (function () {
    var LINK = <?= json_encode($link) ?>, CODE = <?= json_encode($me['code']) ?>, OFF = <?= (int)$off ?>;
    document.querySelectorAll('[data-copy]').forEach(function (b) {
      b.addEventListener('click', function () {
        var t = b.getAttribute('data-copy'), lab = b.textContent;
        function ok() { b.textContent = 'Copied ✓'; setTimeout(function () { b.textContent = lab; }, 1600); }
        if (navigator.clipboard) navigator.clipboard.writeText(t).then(ok, fb); else fb();
        function fb() { var a = document.createElement('textarea'); a.value = t; document.body.appendChild(a); a.select(); try { document.execCommand('copy'); ok(); } catch (x) {} a.remove(); }
      });
    });
    function qrMatrix(text) { if (!window.qrcode) return null; var q = qrcode(0, 'M'); q.addData(text); q.make(); return q; }
    function drawQR(ctx, q, x, y, size) {
      var n = q.getModuleCount(), quiet = 2, cell = size / (n + quiet * 2);
      ctx.fillStyle = '#fff'; ctx.fillRect(x, y, size, size); ctx.fillStyle = '#1d1216';
      for (var r = 0; r < n; r++) for (var c = 0; c < n; c++) if (q.isDark(r, c)) ctx.fillRect(Math.floor(x + (c + quiet) * cell), Math.floor(y + (r + quiet) * cell), Math.ceil(cell), Math.ceil(cell));
    }
    function save(canvas, name, type) {
      canvas.toBlob(function (b) {
        var a = document.createElement('a'); a.href = URL.createObjectURL(b); a.download = name; document.body.appendChild(a); a.click();
        setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 4000);
      }, type || 'image/png', .92);
    }
    var qc = document.getElementById('pt-qr');
    if (qc) {
      var q = qrMatrix(LINK);
      if (q) drawQR(qc.getContext('2d'), q, 0, 0, qc.width);
      document.getElementById('pt-qr-dl').addEventListener('click', function () {
        var c = document.createElement('canvas'); c.width = 900; c.height = 1040; var x = c.getContext('2d');
        x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); drawQR(x, qrMatrix(LINK), 50, 40, 800);
        x.fillStyle = '#7A1F2E'; x.font = '700 64px system-ui, sans-serif'; x.textAlign = 'center'; x.fillText(CODE + ' · ' + OFF + '% off', 450, 960);
        save(c, 'qr-' + CODE.toLowerCase() + '.png');
      });
    }
    // posters: the partner's QR code and code are drawn on in this phone, nothing heavy on the website
    function rr(x, X, Y, W, H, R) { x.beginPath(); x.moveTo(X + R, Y); x.arcTo(X + W, Y, X + W, Y + H, R); x.arcTo(X + W, Y + H, X, Y + H, R); x.arcTo(X, Y + H, X, Y, R); x.arcTo(X, Y, X + W, Y, R); x.closePath(); }
    document.querySelectorAll('[data-stamp]').forEach(function (b) {
      b.addEventListener('click', function () {
        var lab = b.textContent; b.disabled = true; b.textContent = 'Preparing…';
        var img = new Image();
        img.onload = function () {
          var W = img.naturalWidth, H = img.naturalHeight, c = document.createElement('canvas'); c.width = W; c.height = H;
          var x = c.getContext('2d'); x.drawImage(img, 0, 0);
          var s = Math.round(Math.min(W, H) * .24), pad = Math.round(s * .08), fs = Math.round(s * .13), bw = s + pad * 2, bh = s + pad * 2 + fs * 1.5;
          var m = Math.round(Math.min(W, H) * .035), cn = b.getAttribute('data-corner') || 'br';
          var bx = cn.indexOf('l') === 1 ? m : W - bw - m, by = cn.charAt(0) === 't' ? m : H - bh - m;
          x.save(); x.shadowColor = 'rgba(0,0,0,.25)'; x.shadowBlur = Math.round(s * .08); x.fillStyle = '#fff'; rr(x, bx, by, bw, bh, Math.round(s * .09)); x.fill(); x.restore();
          drawQR(x, qrMatrix(LINK), bx + pad, by + pad, s);
          x.fillStyle = '#7A1F2E'; x.font = '800 ' + fs + 'px system-ui, sans-serif'; x.textAlign = 'center'; x.textBaseline = 'middle';
          x.fillText(CODE + ' · ' + OFF + '% off', bx + bw / 2, by + pad + s + fs * .75);
          save(c, b.getAttribute('data-name') + '.jpg', 'image/jpeg');
          b.disabled = false; b.textContent = lab;
        };
        img.onerror = function () { b.disabled = false; b.textContent = lab; alert('Could not load the poster. Try again.'); };
        img.src = b.getAttribute('data-stamp');
      });
    });
  })();
  </script>
<?php endif; ?>
</div>
</main>
<?php site_footer(); ?>
</body>
</html>
