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
  /* ---------- partner landing ---------- */
  .ptx { padding: 0 !important; overflow: hidden; }
  .px-hero { position: relative; overflow: hidden; color: #fff; padding: 54px 0 26px; background: radial-gradient(120% 80% at 85% 10%, #C9727F 0%, rgba(201,114,127,0) 55%), radial-gradient(90% 70% at 0% 100%, #B8925A55 0%, rgba(0,0,0,0) 60%), linear-gradient(160deg, #6E3A47 0%, #3D1E27 60%, #2A1219 100%); isolation: isolate; }
  .px-glow { position: absolute; inset: -20% -10% auto auto; width: 70vmax; height: 70vmax; background: radial-gradient(circle, rgba(244,227,190,.25), rgba(244,227,190,0) 60%); animation: pxPulse 8s ease-in-out infinite; z-index: -1; }
  @keyframes pxPulse { 50% { transform: scale(1.12) translate(-4%, 4%); opacity: .7; } }
  .px-petals i { position: absolute; top: -40px; left: var(--x); width: 14px; height: 18px; border-radius: 80% 0 80% 0; background: linear-gradient(135deg, #FBD3D9, #E7A3AC); opacity: .75; transform: scale(var(--s)); animation: pxFall var(--d) linear var(--w) infinite; z-index: -1; }
  @keyframes pxFall { 0% { transform: translate(0, 0) rotate(0) scale(var(--s)); } 50% { transform: translate(40px, 50vh) rotate(200deg) scale(var(--s)); } 100% { transform: translate(-20px, 110vh) rotate(420deg) scale(var(--s)); opacity: 0; } }
  .px-hero-in { display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; }
  .px-pill { display: inline-flex; gap: 8px; align-items: center; padding: 6px 14px 6px 6px; border-radius: 99px; background: rgba(255,255,255,.1); box-shadow: inset 0 0 0 1px rgba(255,255,255,.18); font-size: .88rem; backdrop-filter: blur(6px); }
  .px-pill b { background: var(--foil); color: #3D1E27; padding: 2px 10px; border-radius: 99px; font-size: .78rem; }
  .px-hero h1 { font-size: clamp(2.6rem, 8.5vw, 4.6rem); line-height: 1.02; margin: 18px 0 16px; color: #fff; }
  .px-gold { background: var(--foil); background-size: 200% 100%; -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-fill-color: transparent; animation: pxShine 4s linear infinite; }
  @keyframes pxShine { to { background-position: -200% 0; } }
  .px-lead { font-size: 1.12rem; color: #F5DDE2; max-width: 30em; }
  .px-lead b { color: #fff; }
  .px-cta { display: flex; gap: 12px; flex-wrap: wrap; margin: 24px 0 18px; }
  .px-btn { display: inline-flex; align-items: center; gap: 10px; min-height: 54px; padding: 0 28px; border-radius: 99px; background: var(--foil); background-size: 160% 100%; color: #3D1E27; font-weight: 700; text-decoration: none; box-shadow: 0 14px 30px -12px rgba(232,190,120,.7); transition: transform .2s, background-position .6s; }
  .px-btn:hover { transform: translateY(-2px); background-position: 100% 0; }
  .px-btn span { transition: transform .2s; } .px-btn:hover span { transform: translateX(4px); }
  .px-ghost { display: inline-flex; align-items: center; min-height: 54px; padding: 0 22px; border-radius: 99px; color: #fff; text-decoration: none; box-shadow: inset 0 0 0 1.5px rgba(255,255,255,.4); font-weight: 600; }
  .px-trust { list-style: none; padding: 0; margin: 0; display: flex; gap: 8px 18px; flex-wrap: wrap; font-size: .9rem; color: #EBCFD5; }
  .px-trust li::before { content: '✓ '; color: #E6C38A; font-weight: 700; }
  .px-visual { position: relative; height: 520px; }
  .px-photo { display: block; width: 100%; height: auto; aspect-ratio: 3/2; object-fit: cover; border-radius: 26px; box-shadow: 0 0 0 1px rgba(255,255,255,.14), 0 34px 70px -24px rgba(0,0,0,.7); animation: pxZoom 14s ease-in-out infinite alternate; }
  @keyframes pxZoom { to { transform: scale(1.03); } }
  .px-visual.has-photo { height: auto; padding: 20px 0 150px; }
  .px-visual.has-photo .px-phone.small { width: 150px; height: 310px; right: -6px; bottom: 0; border-radius: 30px; padding: 8px; }
  .px-visual.has-photo .px-phone.small .px-notch { top: 13px; width: 54px; height: 14px; margin-left: -27px; }
  .px-visual.has-photo .px-phone.small .px-screen { border-radius: 23px; }
  .px-visual.has-photo .px-toast.t1 { left: -18px; top: 0; } .px-visual.has-photo .px-toast.t2 { right: auto; left: 8%; top: auto; bottom: 70px; } .px-visual.has-photo .px-toast.t3 { left: -10px; bottom: 6px; }
  .px-phone { position: absolute; left: 50%; top: 50%; width: 240px; height: 496px; margin: -248px 0 0 -120px; border-radius: 40px; background: #120A0D; padding: 10px; box-shadow: 0 0 0 2px #5A3640, 0 40px 80px -20px rgba(0,0,0,.7), 0 0 60px rgba(231,163,172,.35); animation: pxFloat 6s ease-in-out infinite; }
  .px-phone.small { width: 180px; height: 372px; margin: 0; left: auto; right: 0; top: auto; bottom: -10px; border-radius: 32px; }
  @keyframes pxFloat { 50% { transform: translateY(-14px) rotate(-1.5deg); } }
  .px-notch { position: absolute; top: 16px; left: 50%; width: 70px; height: 18px; margin-left: -35px; border-radius: 99px; background: #120A0D; z-index: 2; }
  .px-screen { position: relative; width: 100%; height: 100%; border-radius: 31px; overflow: hidden; background: #2A1219; }
  .px-phone.small .px-screen { border-radius: 24px; }
  .px-screen img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; animation: pxSlide 15s infinite; animation-delay: calc(var(--i) * 3s); }
  @keyframes pxSlide { 0% { opacity: 0; transform: scale(1.06); } 4%, 20% { opacity: 1; transform: scale(1); } 24%, 100% { opacity: 0; } }
  .px-toast { position: absolute; display: flex; gap: 10px; align-items: center; padding: 10px 14px 10px 10px; border-radius: 16px; background: rgba(255,255,255,.95); color: #2A1A21; box-shadow: 0 18px 40px -14px rgba(0,0,0,.55); font-size: .86rem; line-height: 1.25; min-width: 210px; opacity: 0; animation: pxToast 9s ease-in-out infinite; }
  .px-toast b { display: block; } .px-toast small { color: #6E5A62; }
  .px-ic { width: 36px; height: 36px; border-radius: 10px; display: grid; place-items: center; background: #FCEBEC; font-size: 1.1rem; flex: none; }
  .px-toast.t1 { left: -6%; top: 16%; } .px-toast.t2 { right: -4%; top: 46%; animation-delay: 3s; } .px-toast.t3 { left: 0; bottom: 10%; animation-delay: 6s; }
  @keyframes pxToast { 0% { opacity: 0; transform: translateY(14px) scale(.96); } 6%, 30% { opacity: 1; transform: none; } 36%, 100% { opacity: 0; transform: translateY(-10px); } }
  .px-eg { font-size: .72rem; color: rgba(255,255,255,.45); text-align: right; margin-top: 8px; }
  .px-strip { background: linear-gradient(90deg, #F4E3BE, #EBD3A0 40%, #F7E9CC); }
  .px-strip-in { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; padding: 18px 0; text-align: center; color: #3D1E27; }
  .px-strip b { display: block; font-family: var(--display); font-size: 1.9rem; line-height: 1; }
  .px-strip span { font-size: .84rem; }
  .px-sec { padding: 64px 0; }
  .px-kick { display: inline-block; font-size: .8rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--kumkum-d); margin-bottom: 10px; }
  .px-sec h2 { font-size: clamp(2rem, 6vw, 3rem); }
  .px-head { text-align: center; margin-bottom: 30px; }
  .px-calc { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center; }
  .px-calc-copy p { color: var(--plum-2); margin-top: 12px; font-size: 1.05rem; }
  .px-calc-card { border-radius: 28px; padding: 26px; color: #fff; background: linear-gradient(145deg, #A8566A, #6E3A47 60%, #4A2530); box-shadow: 0 30px 60px -28px rgba(110,58,71,.8); position: relative; overflow: hidden; }
  .px-calc-card::after { content: ''; position: absolute; inset: -40% -40% auto auto; width: 260px; height: 260px; background: radial-gradient(circle, rgba(244,227,190,.35), transparent 65%); }
  .px-calc-card label { display: flex; justify-content: space-between; align-items: baseline; font-weight: 600; }
  .px-calc-card output { font-family: var(--display); font-size: 2.4rem; line-height: 1; }
  .px-calc-card input[type=range] { width: 100%; margin: 16px 0 20px; accent-color: #EBD3A0; height: 28px; }
  .px-calc-out { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; position: relative; z-index: 1; }
  .px-calc-out div { background: rgba(255,255,255,.1); border-radius: 18px; padding: 14px; box-shadow: inset 0 0 0 1px rgba(255,255,255,.15); }
  .px-calc-out div > span { font-size: .82rem; color: #F5DDE2; }
  .px-calc-out b { display: block; font-family: var(--display); font-size: clamp(1.8rem, 6vw, 2.6rem); line-height: 1.1; background: var(--foil); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
  .px-fine { font-size: .8rem; color: #EBCFD5; margin-top: 12px; position: relative; z-index: 1; }
  .px-how { background: linear-gradient(180deg, #FDEEEF, #FFF8F6); }
  .px-steps { list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; counter-reset: s; }
  .px-steps li { counter-increment: s; position: relative; background: #fff; border-radius: 22px; padding: 22px 18px; box-shadow: 0 0 0 1px var(--line), 0 20px 40px -30px rgba(74,52,56,.5); transition: transform .3s; }
  .px-steps li:hover { transform: translateY(-4px); }
  .px-steps li::before { content: counter(s); position: absolute; top: 14px; right: 16px; font-family: var(--display); font-size: 2.6rem; line-height: 1; color: #F3DCE0; }
  .px-steps i { font-style: normal; font-size: 1.8rem; display: grid; place-items: center; width: 54px; height: 54px; border-radius: 16px; background: linear-gradient(135deg, #FCEBEC, #FBEFE0); margin-bottom: 12px; }
  .px-steps b { display: block; font-size: 1.1rem; margin-bottom: 4px; }
  .px-steps span { color: var(--plum-2); font-size: .95rem; line-height: 1.45; }
  .px-who { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
  .px-who-c { position: relative; min-height: 250px; border-radius: 22px; padding: 18px; display: flex; flex-direction: column; justify-content: flex-end; color: #fff; overflow: hidden; background: linear-gradient(160deg, #C9727F, #6E3A47); isolation: isolate; }
  .px-who-c:nth-child(2) { background: linear-gradient(160deg, #D9A066, #8C5A3A); } .px-who-c:nth-child(3) { background: linear-gradient(160deg, #6B7B54, #3D4A2E); } .px-who-c:nth-child(4) { background: linear-gradient(160deg, #7E6AA8, #3E2F60); }
  .px-who-c.has::before { content: ''; position: absolute; inset: 0; background: var(--bg) center top/cover; z-index: -2; transition: transform .6s; }
  .px-who-c.has::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, transparent 30%, rgba(30,12,18,.85)); z-index: -1; }
  .px-who-c:hover::before { transform: scale(1.06); }
  .px-who-c i { font-style: normal; font-size: 2rem; margin-bottom: auto; }
  .px-who-c.has i { display: none; }
  .px-who-c b { font-size: 1.15rem; } .px-who-c span { font-size: .9rem; opacity: .9; line-height: 1.4; margin-top: 4px; }
  .px-kit { background: radial-gradient(80% 60% at 0% 50%, #FCEBEC, transparent 70%), #FFF8F6; }
  .px-kit-in { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; }
  .px-kit-art { position: relative; height: 460px; }
  .px-poster { position: absolute; left: 8%; top: 0; width: 230px; border-radius: 20px; overflow: hidden; box-shadow: 0 30px 60px -24px rgba(74,52,56,.6); transform: rotate(-5deg); animation: pxFloat 7s ease-in-out infinite; }
  .px-poster img { width: 100%; display: block; }
  .px-qr { position: absolute; right: 10px; bottom: 10px; background: #fff; border-radius: 12px; padding: 8px; text-align: center; box-shadow: 0 6px 16px rgba(0,0,0,.25); }
  .px-qr svg { width: 62px; height: 62px; display: block; margin: 0 auto 4px; }
  .px-qr b { font-size: .62rem; color: #7A1F2E; white-space: nowrap; }
  .px-dash { position: absolute; right: 4%; bottom: 30px; background: #fff; border-radius: 20px; padding: 16px 20px; box-shadow: 0 24px 50px -20px rgba(74,52,56,.55); transform: rotate(3deg); animation: pxFloat 6s ease-in-out 1s infinite; }
  .px-dash span { font-size: .75rem; text-transform: uppercase; letter-spacing: .06em; color: var(--plum-2); font-weight: 700; }
  .px-dash b { display: block; font-family: var(--display); font-size: 2.4rem; color: #1F7A4D; line-height: 1.1; }
  .px-dash small { color: var(--plum-2); }
  .px-ticks { list-style: none; padding: 0; margin: 16px 0 24px; display: grid; gap: 10px; }
  .px-ticks li { padding-left: 32px; position: relative; }
  .px-ticks li::before { content: '✓'; position: absolute; left: 0; top: 1px; width: 22px; height: 22px; border-radius: 50%; background: var(--rosegold); color: #fff; font-size: .8rem; display: grid; place-items: center; font-weight: 700; }
  .px-faq details { background: #fff; border-radius: 16px; padding: 4px 18px; margin-bottom: 10px; box-shadow: 0 0 0 1px var(--line); }
  .px-faq summary { cursor: pointer; font-weight: 600; padding: 14px 0; list-style: none; display: flex; justify-content: space-between; gap: 10px; }
  .px-faq summary::after { content: '+'; font-size: 1.4rem; line-height: 1; color: var(--kumkum); transition: transform .2s; }
  .px-faq details[open] summary::after { transform: rotate(45deg); }
  .px-faq p { padding: 0 0 16px; color: var(--plum-2); }
  .px-form { background: linear-gradient(180deg, #FFF8F6, #FCEBEC); padding-top: 30px; }
  .px-form .pt-f { position: relative; overflow: hidden; padding-top: 0; }
  .px-form .pt-f::before { content: ''; display: block; height: 8px; margin: 0 -22px 18px; background: linear-gradient(90deg, #C9727F, #E6C38A, #A8566A); }
  .px-form .pt-f > h2 { font-size: 2rem; }
  .px-sticky { position: fixed; left: 12px; right: 12px; bottom: calc(12px + env(safe-area-inset-bottom)); z-index: 60; display: none; }
  .px-sticky a { width: 100%; justify-content: center; }
  .pxr { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s cubic-bezier(.2,.8,.2,1); }
  .pxr.px-on { opacity: 1; transform: none; }
  @media (max-width: 900px) {
    .px-hero { padding-top: 26px; }
    .px-hero-in, .px-calc, .px-kit-in { grid-template-columns: 1fr; gap: 26px; }
    .px-hero-in { gap: 4px; }
    .px-hero h1 { font-size: clamp(2.3rem, 10.5vw, 3.2rem); margin: 14px 0 10px; }
    .px-lead { font-size: 1rem; }
    .px-cta { margin: 18px 0 12px; gap: 10px; }
    .px-cta .px-btn { flex: 1 1 auto; justify-content: center; min-height: 50px; padding: 0 20px; }
    .px-ghost { display: none; }
    .px-trust { font-size: .82rem; gap: 4px 12px; }
    .px-visual { height: 400px; margin: 0 -6px; }
    .px-phone { width: 180px; height: 372px; margin: -186px 0 0 -90px; border-radius: 34px; }
    .px-visual.has-photo { margin: 6px 0 0; padding: 26px 0 120px; }
    .px-visual.has-photo .px-phone.small { width: 124px; height: 256px; right: 4px; border-radius: 26px; padding: 7px; }
    .px-visual.has-photo .px-toast.t1 { left: 0; top: 0; } .px-visual.has-photo .px-toast.t2 { left: 0; bottom: 64px; } .px-visual.has-photo .px-toast.t3 { left: 0; bottom: 4px; }
    .px-screen { border-radius: 26px; }
    .px-toast { min-width: 0; font-size: .8rem; padding: 8px 12px 8px 8px; }
    .px-toast.t1 { left: 0; top: 8%; } .px-toast.t2 { right: 0; top: 48%; } .px-toast.t3 { left: 2%; bottom: 6%; }
    .px-strip-in { grid-template-columns: repeat(2, 1fr); row-gap: 16px; }
    .px-steps { grid-template-columns: 1fr 1fr; }
    .px-who { grid-template-columns: 1fr 1fr; }
    .px-who-c { min-height: 200px; }
    .px-who-c.has { min-height: 290px; }
    .px-who-c.has::after { background: linear-gradient(180deg, transparent 38%, rgba(30,12,18,.9) 72%); }
    .px-kit-art { height: 400px; order: 2; }
    .px-sec { padding: 48px 0; }
    .px-sticky.on { display: flex; }
    body.pt .wa-float { bottom: 84px !important; }
  }
  @media (max-width: 420px) { .px-steps { grid-template-columns: 1fr; } .px-who-c b { font-size: 1rem; } }
  @media (prefers-reduced-motion: reduce) { .px-petals, .px-glow { display: none; } .px-phone, .px-poster, .px-dash, .px-gold { animation: none; } .px-toast { animation: none; opacity: 1; } .px-toast.t2, .px-toast.t3 { display: none; } .pxr { opacity: 1; transform: none; } .px-screen img { animation: none; } .px-screen img:first-child { opacity: 1; } }
  .ptx > .wrap.nar { padding: 28px 0 70px; }
  #apply, #calc { scroll-margin-top: 84px; }
</style>
<main class="ptx">
<?php if (!$me):
    $img = fn(string $n) => is_file(__DIR__ . '/assets/img/partner/' . $n) ? asset('assets/img/partner/' . $n) : '';
    $hero = $img('hero.jpg');
    $shots = array_map(fn($t) => asset('assets/img/designs/' . $t . '.jpg'), ['satin', 'kasavu', 'noor', 'marigold', 'chapel']);
?>
  <section class="px-hero">
    <div class="px-glow" aria-hidden="true"></div>
    <div class="px-petals" aria-hidden="true"><?php for ($i = 0; $i < 14; $i++): ?><i style="--x:<?= ($i * 37) % 100 ?>%;--d:<?= 9 + ($i * 7) % 9 ?>s;--w:<?= -($i * 13) % 17 ?>s;--s:<?= .6 + ($i % 4) * .18 ?>"></i><?php endfor; ?></div>
    <div class="wrap px-hero-in">
      <div class="px-copy">
        <span class="px-pill"><b>New</b> Partner programme</span>
        <h1>Earn <span class="px-gold">₹<span data-count="<?= $earn ?>"><?= $earn ?></span></span><br>for every couple you send.</h1>
        <p class="px-lead">Share beautiful wedding websites on your status. Couples save <b><?= $off ?>%</b>, you earn <b><?= $rate ?>%</b>, paid to your bank every month.</p>
        <div class="px-cta"><a class="px-btn" href="#apply">Apply in 3 minutes <span aria-hidden="true">→</span></a><a class="px-ghost" href="#calc">See what you could earn</a></div>
        <ul class="px-trust"><li>Free to join</li><li>No targets</li><li>Your own QR posters</li></ul>
      </div>
      <div class="px-visual<?= $hero ? ' has-photo' : '' ?>" aria-hidden="true">
        <?php if ($hero): ?><img class="px-photo" src="<?= e($hero) ?>" alt="" width="1400" height="933" fetchpriority="high"><?php endif; ?>
        <div class="px-phone<?= $hero ? ' small' : '' ?>"><div class="px-notch"></div><div class="px-screen"><?php foreach ($shots as $k => $s): ?><img src="<?= e($s) ?>" alt="" style="--i:<?= $k ?>" loading="<?= $k ? 'lazy' : 'eager' ?>"><?php endforeach; ?></div></div>
        <div class="px-toast t1"><span class="px-ic">🎉</span><div><b>You earned ₹<?= $earn ?></b><small>Riya &amp; Arjun just paid</small></div></div>
        <div class="px-toast t2"><span class="px-ic">👀</span><div><b>12 people tapped your link</b><small>from your WhatsApp status</small></div></div>
        <div class="px-toast t3"><span class="px-ic">💸</span><div><b>₹2,264 sent to your UPI</b><small>monthly payout</small></div></div>
      </div>
    </div>
    <p class="wrap px-eg">Example notifications, to show how it works.</p>
  </section>

  <section class="px-strip">
    <div class="wrap px-strip-in">
      <div><b><?= $rate ?>%</b><span>of what each couple pays</span></div>
      <div><b><?= $off ?>%</b><span>off for couples you send</span></div>
      <div><b>60 days</b><span>your link keeps counting</span></div>
      <div><b>Monthly</b><span>to your UPI or bank</span></div>
    </div>
  </section>

  <section class="px-sec" id="calc">
    <div class="wrap px-calc">
      <div class="px-calc-copy pxr">
        <span class="px-kick">Earnings calculator</span>
        <h2>How many couples could you send?</h2>
        <p>A photographer shoots 3 to 6 weddings a month. A WhatsApp status reaches 100+ people a day. It adds up quickly.</p>
      </div>
      <div class="px-calc-card pxr">
        <label for="px-n">Couples a month <output id="px-no">5</output></label>
        <input id="px-n" type="range" min="1" max="30" value="5" data-each="<?= $earn ?>">
        <div class="px-calc-out">
          <div><span>Every month</span><b>₹<span id="px-m"><?= number_format($earn * 5) ?></span></b></div>
          <div><span>Every year</span><b>₹<span id="px-y"><?= number_format($earn * 60) ?></span></b></div>
        </div>
        <p class="px-fine">₹<?= $earn ?> per couple at today's Premium price of ₹<?= $price ?>, after their <?= $off ?>% off.</p>
      </div>
    </div>
  </section>

  <section class="px-sec px-how">
    <div class="wrap">
      <div class="px-head pxr"><span class="px-kick">How it works</span><h2>Four steps. No selling.</h2></div>
      <ol class="px-steps">
        <li class="pxr"><i>✍️</i><b>Apply</b><span>3 minutes. Your link and code work straight away.</span></li>
        <li class="pxr"><i>📲</i><b>Share</b><span>Post our ready-made posters and videos. Your QR code is already on them.</span></li>
        <li class="pxr"><i>💍</i><b>Couples save <?= $off ?>%</b><span>They scan, tap your link, or type your code.</span></li>
        <li class="pxr"><i>💸</i><b>You get paid</b><span><?= $rate ?>% of their payment, every month, to your UPI or bank.</span></li>
      </ol>
    </div>
  </section>

  <section class="px-sec">
    <div class="wrap">
      <div class="px-head pxr"><span class="px-kick">Who it's for</span><h2>Anyone who knows couples getting married.</h2></div>
      <div class="px-who">
        <?php foreach ([['photographer.jpg', '📷', 'Photographers', 'Every couple you shoot needs an invite. Send them yours.'], ['makeup.jpg', '💄', 'Makeup artists', 'Brides ask you everything. Now you have an answer for invites.'], ['planner.jpg', '🌸', 'Planners and decorators', 'Add a wedding website to every package you sell.'], ['', '💬', 'Friends and family', 'Someone in your WhatsApp is always getting married.']] as [$f, $ic, $t, $d]): $src = $f ? $img($f) : ''; ?>
          <div class="px-who-c pxr<?= $src ? ' has' : '' ?>"<?= $src ? ' style="--bg:url(\'' . e($src) . '\')"' : '' ?>><i><?= $ic ?></i><b><?= e($t) ?></b><span><?= e($d) ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="px-sec px-kit">
    <div class="wrap px-kit-in">
      <div class="px-kit-art pxr" aria-hidden="true">
        <div class="px-poster"><img src="<?= e($shots[0]) ?>" alt=""><div class="px-qr"><svg viewBox="0 0 21 21"><path fill="#2A1A21" d="M0 0h7v7H0zM1 1v5h5V1zM2 2h3v3H2zM14 0h7v7h-7zm1 1v5h5V1zm1 1h3v3h-3zM0 14h7v7H0zm1 1v5h5v-5zm1 1h3v3H2zM8 0h1v2H8zm2 0h2v1h-2zm-2 3h3v1H8zm4 1h1v3h-1zM8 6h1v2H8zm2 2h2v1h-2zM0 8h2v1H0zm3 0h3v1H3zm11 1h2v1h-2zm4 0h3v1h-3zM8 10h3v1H8zm5 0h1v3h-1zm2 1h3v1h-3zM0 11h1v2H0zm2 0h4v1H2zm7 2h3v1H9zm6 1h1v2h-1zm2 0h4v1h-4zm-9 2h2v1H8zm3 0h1v3h-1zm3 1h3v1h-3zm4 1h3v1h-3zm-10 2h2v1H8zm7 0h2v1h-2zm4 1h2v1h-2z"/></svg><b>ANU10 · <?= $off ?>% off</b></div></div>
        <div class="px-dash"><span>Ready to pay</span><b>₹2,264</b><small>8 couples this month</small></div>
      </div>
      <div class="px-kit-copy pxr">
        <span class="px-kick">Your partner kit</span>
        <h2>Posters and videos, with your QR already on them.</h2>
        <ul class="px-ticks">
          <li>Status posters and short videos for every kind of wedding</li>
          <li>Your own QR code and code stamped on, in one tap</li>
          <li>Ready-to-send captions with your link</li>
          <li>Your own page: link taps, couples, earnings and payouts</li>
        </ul>
        <a class="px-btn" href="#apply">Get my partner kit <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </section>

  <section class="px-sec">
    <div class="wrap nar">
      <div class="px-head pxr"><span class="px-kick">Questions</span><h2>Good to know</h2></div>
      <div class="px-faq">
        <details class="pxr"><summary>Do I have to pay anything?</summary><p>No. Joining is free and there are no targets.</p></details>
        <details class="pxr"><summary>When do I get paid?</summary><p>Every month, once you have ₹<?= number_format($min) ?> ready, to your UPI or bank account. An amount becomes ready <?= $hold ?> days after the couple pays.</p></details>
        <details class="pxr"><summary>What if a couple doesn't tap my link?</summary><p>They can type your code before paying. They still get <?= $off ?>% off, and you still earn.</p></details>
        <details class="pxr"><summary>Can I share before I'm approved?</summary><p>Yes. Your link works right away. What you earn is held and becomes yours once we approve you, usually within a day or two.</p></details>
        <details class="pxr"><summary>What counts?</summary><p>A couple's first payment for their wedding website. Biodata and later upgrades don't count. If a couple gets a refund, that amount is removed.</p></details>
      </div>
    </div>
  </section>

  <section class="px-sec px-form" id="apply-wrap">
    <div class="wrap nar">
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
    </div>
  </section>
  <div class="px-sticky" id="px-sticky"><a class="px-btn" href="#apply">Apply in 3 minutes <span aria-hidden="true">→</span></a></div>
  <script>
    (function () {
      // reveal on scroll
      var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('px-on'); io.unobserve(e.target); } }); }, { threshold: .15 }) : null;
      document.querySelectorAll('.pxr').forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 80 + 'ms'; io ? io.observe(el) : el.classList.add('px-on'); });
      // earnings calculator
      var r = document.getElementById('px-n'), each = +r.dataset.each, no = document.getElementById('px-no'), m = document.getElementById('px-m'), y = document.getElementById('px-y');
      function fmt(n) { return Math.round(n).toLocaleString('en-IN'); }
      function roll(el, to) { var from = +(el.dataset.v || to), t0 = performance.now(); el.dataset.v = to; (function f(t) { var p = Math.min(1, (t - t0) / 350); el.textContent = fmt(from + (to - from) * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(f); })(t0); }
      function upd() { var n = +r.value; no.textContent = n; roll(m, n * each); roll(y, n * each * 12); r.style.background = 'linear-gradient(90deg,#EBD3A0 ' + ((n - 1) / 29 * 100) + '%,rgba(255,255,255,.25) 0)'; }
      r.addEventListener('input', upd); upd();
      // count up the hero number once
      var c = document.querySelector('[data-count]'); if (c && !matchMedia('(prefers-reduced-motion: reduce)').matches) { var to = +c.dataset.count, t0 = performance.now(); (function f(t) { var p = Math.min(1, (t - t0) / 1400); c.textContent = fmt(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(f); })(t0); }
      // sticky apply button on phones, hidden near the form
      var st = document.getElementById('px-sticky'), form = document.getElementById('apply'), hero = document.querySelector('.px-cta');
      function chk() { var fr = form.getBoundingClientRect(), hr = hero.getBoundingClientRect(); st.classList.toggle('on', hr.bottom < 0 && fr.top > innerHeight * .9); }
      addEventListener('scroll', chk, { passive: true }); chk();
      var j = document.getElementById('f-job'), w = document.getElementById('f-other-w');
      j.addEventListener('change', function () { w.style.display = j.value === 'Other' ? '' : 'none'; });
      var bad = document.querySelector('.pt-err, .pt-ok'); if (bad) bad.scrollIntoView({ block: 'center' });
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
<div class="wrap nar">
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
</div>
<?php endif; ?>
</main>
<?php site_footer(); ?>
</body>
</html>
