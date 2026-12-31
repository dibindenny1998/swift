<?php
require __DIR__ . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');

$token = (string)($_GET['t'] ?? '');
$inv = preg_match('/^[a-f0-9]{32}$/', $token) ? find_invite('token', $token) : null;
if (!$inv) { http_response_code(404); header('Location: /'); exit; }

attach_to_user('invites', (int)$inv['id']);
// came back through a partner's link before paying: that partner gets the couple (last link wins)
if (($pcx = partner_from_cookie()) && (int)$inv['amount'] === 0 && (int)($inv['partner_id'] ?? 0) !== (int)$pcx['id'] && partner_attach($inv, $pcx)) $inv = find_invite('id', (string)$inv['id']) ?: $inv;
$brand = setting('brand');
$d = public_payload($inv);
// the parents' WhatsApp message adds a Malayalam line for Malayalam invites and Kerala designs
$mlNote = in_array($d['lang'] ?? 'en', ['ml', 'both'], true) || in_array($inv['theme'], ['kasavu', 'mullappoo', 'kayal', 'mayil', 'gopuram', 'nilavu', 'thamara'], true);
$d['brand'] = $brand;
$paid = $inv['status'] === 'paid';
$names = invite_title($d);
$live = base_url() . '/i/' . $inv['slug'];
$ownerUrl = base_url() . '/p/' . $inv['token'];
$bdS = price_breakdown($inv, 'standard'); $bdP = price_breakdown($inv, 'premium');
$ps = $paid ? price('standard') : $bdS['total']; $pp = $paid ? price('premium') : $bdP['total'];
$offFriend = $bdP['friend']; $offCredit = $bdP['credit']; $offPartner = $bdP['partner'] ?? 0;
$ptn = !empty($inv['partner_id']) ? partner_find('id', (string)$inv['partner_id']) : null;
$refs = ref_stats($inv);
$refLink = base_url() . '/?ref=' . $inv['slug'];
$refOff = (int)setting('ref_friend_off'); $refReward = (int)setting('ref_reward');
$cust = customer_get('invite', (int)$inv['id']);
$justPublished = !empty($_GET['published']);
$tick = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10.5l4 4 8-9" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';

$rsvps = [];
if ($paid) {
    $st = db()->prepare('SELECT * FROM rsvps WHERE invite_id = ? ORDER BY id DESC');
    $st->execute([$inv['id']]);
    $rsvps = $st->fetchAll();
}
$coming = array_sum(array_map(fn($r) => $r['attending'] ? (int)$r['guests'] : 0, $rsvps));
$declined = count(array_filter($rsvps, fn($r) => !$r['attending']));
// only a real payment is a Purchase: never a free trial, a free plan or a ₹1 test
$trackPurchase = $paid && !$inv['purchase_tracked'] && !$inv['is_demo'] && empty($inv['trial']) && (int)$inv['amount'] > 100;
// advanced matching: the pixel hashes these in the browser before sending, so Meta can match the couple to the ad they saw
$GLOBALS['wl_pixel_user'] = array_filter(['ph' => $inv['phone'] ? '91' . normalize_phone($inv['phone']) : '', 'em' => strtolower(trim((string)$inv['email']))]);
$upgradeDiff = max(0, $pp - $ps);
$theme = $inv['theme'];
$themeName = THEMES[$theme]['name'] ?? $theme;
$planOpts = [
    'premium' => ['Live for 1 year. All functions, RSVP and headcount, your story, 15 photos, a video, gift list, music and all designs. No ' . $brand . ' mark', $pp],
    'free' => ['Live for 1 month. 1 event with maps and countdown, a cover photo, Classic or Blush design. Shows a "Crafted by ' . $brand . '" mark', 0],
];
$defaultPlan = 'premium';
$gifts = $d['gifts'] ?? [];
$claims = [];
foreach (gift_claims((int)$inv['id']) as $c) $claims[$c['gift_id']] = $c;
$upgrades = [];
if ($paid) foreach (['premium'] as $up) {
    if (PLAN_RANK[$up] > PLAN_RANK[$inv['plan']] || !empty($inv['trial'])) $upgrades[$up] = upgrade_price($inv, $up);
}

$cfg = [
    't' => $inv['token'], 'icid' => checkout_event_id($inv), 'paid' => $paid, 'plan' => $inv['plan'], 'data' => $d,
    'prices' => ['free' => 0, 'standard' => $ps, 'premium' => $pp], 'upgrade' => $upgradeDiff, 'upgrades' => $upgrades, 'defaultPlan' => $defaultPlan,
    'rank' => PLAN_RANK, 'tierNames' => TIER_NAMES, 'live' => payments_live(),
    'signedIn' => (bool)current_user(), 'hasEmail' => !empty($inv['email']), 'hasPhone' => !empty($inv['phone']), 'trialDays' => TRIAL_DAYS, 'hasDetails' => (bool)$cust, 'prefill' => ['phone' => $inv['phone'] ?: '', 'email' => $inv['email'] ?: '', 'name' => ''], 'states' => INDIAN_STATES,
    'refLink' => $refLink, 'showUpsell' => $justPublished && $paid && $inv['plan'] !== 'premium', 'purchase' => $trackPurchase ? ['value' => $inv['amount'] / 100, 'id' => 'inv_' . $inv['id']] : null,
];
site_head(($paid ? 'Your invite is live' : 'Your invite preview') . ' | ' . $brand);
?>
<body>
<?= $paid && $inv['plan'] === 'premium' ? '' : offer_bar() ?><header class="top">
  <div class="wrap top-in">
    <a class="logo" href="/"><svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="12" cy="16" r="8.5" fill="none" stroke="#C9727F" stroke-width="2.6"/><circle cx="20" cy="16" r="8.5" fill="none" stroke="#B8913A" stroke-width="2.6"/></svg><?= e($brand) ?></a>
    <a class="btn small alt" href="/create?t=<?= e($inv['token']) ?>">Edit details</a>
  </div>
</header>

<main class="wrap owner<?= $paid ? "" : " ow-draft" ?>">
<?php if (!$paid): ?>
  <?php $hasPreview = !empty($inv['preview_at']); $ownView = $live . '?k=' . $inv['token'];
  $hasPhoto = !empty($d['photos']); $hasVenue = false; foreach (($d['events'] ?? []) as $ev) if (trim($ev['venue'] ?? '') !== '') $hasVenue = true;
  ob_start(); ?>
  <?php if (!$hasPhoto || !$hasVenue): ?>
  <section class="card keep-card mk-card<?= $hasPhoto ? '' : ' mk-first' ?>" id="keep">
    <h2><?= $hasPhoto ? 'Add your venue' : 'Now put your photo on it' ?></h2>
    <p class="lead"><?= $hasPhoto ? 'Guests get directions in one tap.' : 'One photo of you two, and it stops looking like a sample.' ?></p>
    <?php if (!$hasPhoto): ?>
    <label class="mk-photo"><input type="file" id="mk-photo" accept="image/*"><span class="btn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h3l2-2h6l2 2h3v12H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="13" r="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>Add your photo</span><small>From your gallery. You can change it any time.</small></label>
    <?php endif; ?>
    <?php if (!$hasVenue): ?>
    <form class="mk-venue" id="mk-venue" novalidate>
      <label for="mk-v">Wedding venue <small>(guests get directions)</small></label>
      <div class="mk-row"><input id="mk-v" maxlength="80" autocomplete="off" placeholder="Hall or venue, city"><button class="btn alt">Save</button></div>
    </form>
    <?php endif; ?>
    <p class="keep-msg" id="mk-msg" role="status"></p>
  </section>
  <?php endif; ?>
  <?php $keepHtml = ob_get_clean(); ?>
  <section class="card intro">
    <?php if ($hasPreview): ?><ol class="journey" aria-label="Your progress"><li class="done"><b>1</b>Your details</li><li class="done"><b>2</b>Free <?= TRIAL_DAYS ?> days</li><li class="on"><b>3</b>Send to all</li></ol>
    <?php else: ?><ol class="journey" aria-label="Your progress"><li class="done"><b>1</b>Your details</li><li class="<?= $hasPhoto ? 'done' : 'on' ?>"><b>2</b>Your photo</li><li class="<?= $hasPhoto ? 'on' : '' ?>"><b>3</b>Get your link</li></ol><?php endif; ?>
    <h1>Your wedding website is ready, <?= e($names) ?>.</h1>
    <p class="lead" id="intro-lead">Open it now, the way your guests will see it.</p>
    <a class="btn open-full" id="open-full" href="<?= e($ownView) ?>" target="_blank" rel="noopener"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M6 4l10 6-10 6z" fill="currentColor"/></svg>Open your invitation</a>
    <?php if (!$hasPreview && !$hasPhoto): ?><a class="btn alt to-link" id="to-link" href="#fam"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z" fill="currentColor"/></svg>Get my link on WhatsApp</a>
    <script>document.getElementById('to-link').addEventListener('click', function (e) { e.preventDefault(); var f = document.getElementById('fam-phone'); f.focus({ preventScroll: true }); document.getElementById('fam').scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' }); });</script><?php endif; ?>
  </section>

  <?php if (!$hasPhoto) echo $keepHtml; ?>
  <section class="card fam-card" id="fam">
    <?php if (!$hasPreview): ?>
    <h2>Send my website to my WhatsApp</h2>
    <p class="lead">So you never lose it, and your family can see it. <b>Free for <?= TRIAL_DAYS ?> days</b>, for up to <?= TRIAL_OPENS ?> people. Open it to every guest later for ₹<?= $pp ?>, only if you love it.</p>
    <form class="fam-form" id="fam-form" novalidate>
      <label class="trial-lbl" for="fam-phone">Your WhatsApp number</label>
      <div class="trial-ph"><span>+91</span><input id="fam-phone" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="14" placeholder="10-digit mobile number" value="<?= e($inv['phone'] ?? '') ?>"></div>
      <?php if (empty($inv['email'])): ?><input id="fam-email" class="fam-email" type="email" inputmode="email" autocomplete="email" maxlength="120" placeholder="Email for reminders and receipt (optional)"><?php endif; ?>
      <button class="btn" id="fam-go"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2z" fill="currentColor"/></svg>Get my link on WhatsApp</button>
      <p class="err" id="fam-err" role="alert"></p>
      <p class="trial-note">No payment. We only message you about your invite, never your guests.</p>
    </form>
    <div class="peek" id="peek">
      <?php if (empty($inv['peek_at'])): ?>
      <p class="peek-or"><span>or</span></p>
      <button type="button" class="linkbtn peek-go" id="peek-go">Show my family first, no number needed</button>
      <p class="trial-note">Up to <?= PREVIEW_OPENS ?> people can open it, with a "Preview" label. Your free days don't start.</p>
      <p class="err" id="peek-err" role="alert"></p>
      <?php else: $po = min(PREVIEW_OPENS, (int)$inv['preview_opens']); $full = $po >= PREVIEW_OPENS; ?>
      <p class="peek-or"><span>or show your family first</span></p>
      <div class="pv-meter<?= $full ? ' full' : '' ?>"><div class="pv-bar"><i style="width:<?= round($po / PREVIEW_OPENS * 100) ?>%"></i></div>
        <p><b><?= $po ?> of <?= PREVIEW_OPENS ?></b> family opens used<?= $full ? '. <strong>Your preview is full.</strong> Give your number above to open it to ' . TRIAL_OPENS . ' people, free for ' . TRIAL_DAYS . ' days.' : '' ?></p></div>
      <div class="linkbox"><input id="link" value="<?= e($live) ?>" readonly aria-label="Your family preview link"><button type="button" class="btn small" id="copy">Copy</button></div>
      <a class="btn wa-btn" href="https://wa.me/?text=<?= rawurlencode("Here is a first look at our wedding invitation. Tell us what you think!\n" . $live) ?>" target="_blank" rel="noopener">Share with family on WhatsApp</a>
      <?php endif; ?>
    </div>
    <?php if (empty($inv['saved_at'])): ?><details class="later-more"><summary>Wedding still a few months away?</summary><?php endif; ?>
    <div class="later<?= !empty($inv['saved_at']) ? ' saved' : '' ?>" id="later">
      <?php if (empty($inv['saved_at'])): ?>
      <p class="later-h">Save this design to your WhatsApp and come back any time. Your <?= TRIAL_DAYS ?> free days start only when you're ready.</p>
      <form class="later-form" novalidate>
        <div class="trial-ph"><span>+91</span><input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="14" placeholder="Your WhatsApp number" aria-label="Your WhatsApp number" value="<?= e($inv['phone'] ?? '') ?>"></div>
        <button class="btn alt" type="submit">Save it for later</button>
        <p class="err" role="alert"></p>
      </form>
      <?php else: ?>
      <p class="later-h"><b>Saved.</b> Your design is safe, and so is the link to this page. Your <?= TRIAL_DAYS ?> free days start whenever you go live.</p>
      <?php endif; ?>
    </div>
    <?php if (empty($inv['saved_at'])): ?></details><?php endif; ?>
    <?php else: ?>
    <h2>Your family preview link</h2>
    <?php $ol = open_limit($inv); $po = min($ol, (int)$inv['preview_opens']); $full = $po >= $ol; ?>
    <p class="lead">Send it to your parents and close family. <b>Up to <?= $ol ?> people</b> can open your free preview. After that, new people see "the couple is putting the finishing touches".</p>
    <div class="pv-meter<?= $full ? ' full' : '' ?>"><div class="pv-bar"><i style="width:<?= round($po / $ol * 100) ?>%"></i></div>
      <p><b><?= $po ?> of <?= $ol ?></b> free opens used<?= $full ? '. <strong>Your preview is full.</strong> Send it to all your guests to open it for everyone.' : '' ?></p></div>
    <div class="linkbox"><input id="link" value="<?= e($live) ?>" readonly aria-label="Your family preview link"><button type="button" class="btn small" id="copy">Copy</button></div>
    <a class="btn wa-btn" href="https://wa.me/?text=<?= rawurlencode("Here is a first look at our wedding invitation. Tell us what you think!\n" . $live) ?>" target="_blank" rel="noopener">Share with family on WhatsApp</a>
    <a class="linkbtn fam-self" href="https://wa.me/91<?= e($inv['phone']) ?>?text=<?= rawurlencode("Our wedding invitation ($names)\nFamily preview: $live\nMy private edit page (keep safe): $ownerUrl") ?>" target="_blank" rel="noopener">Send the links to my WhatsApp again</a>
    <?php endif; ?>
  </section>

  <?php if ($hasPhoto) echo $keepHtml; ?>
  <?php $evNames = array_map(fn($e) => strtolower((string)($e['name'] ?? '')), $d['events'] ?? []);
  $evs = array_values($d['events'] ?? []); $mainDate = $evs ? ($evs[wedding_index($evs) ?? count($evs) - 1]['date'] ?? '') : '';
  $chips = array_values(array_filter(['Engagement', 'Haldi', 'Mehendi', 'Sangeet', 'Reception'], fn($c) => !in_array(strtolower($c), $evNames, true)));
  if (count($d['events'] ?? []) < 3 && $chips && (!$paid || $inv['plan'] === 'premium')): ?>
  <section class="card ev-add" id="ev-add">
    <h2>Add another celebration?</h2>
    <p class="lead">Most couples have 3 or 4 functions. Guests see them all in one link, with RSVP for each.</p>
    <div class="chips ev-chips"><?php foreach ($chips as $c): ?><button type="button" class="ev-chip" data-name="<?= e($c) ?>">+ <?= e($c) ?></button><?php endforeach; ?></div>
    <form class="ev-form" id="ev-form" hidden novalidate>
      <div class="ev-row"><label>Celebration<input id="ev-name" maxlength="40"></label></div>
      <div class="ev-row two"><label>Date<input id="ev-date" type="date" value="<?= e($mainDate) ?>"></label><label>Time<input id="ev-time" type="time"></label></div>
      <div class="ev-row"><label>Venue <small>(optional)</small><input id="ev-venue" maxlength="80" placeholder="Hall or home, and town"></label></div>
      <button class="btn">Add to my website</button>
      <p class="keep-msg" id="ev-msg" role="status"></p>
    </form>
  </section>
  <?php endif; ?>

<?= real_card($inv) ?>
  <section class="card design-card" id="design">
    <div class="design-head"><h2>Change design</h2><small id="design-msg" role="status"></small></div>
    <div class="design-strip">
      <?php foreach (showcase_themes() as $id => $t): $lock = $paid && !theme_allowed($id, $inv['plan']); ?>
        <button type="button" class="ds<?= $id === $theme ? ' on' : '' ?><?= $lock ? ' locked' : '' ?>" data-theme="<?= $id ?>" data-tier="<?= $t['tier'] ?>" aria-pressed="<?= $id === $theme ? 'true' : 'false' ?>">
          <img src="<?= asset('assets/img/designs/' . $id . '.jpg') ?>" alt="" width="232" height="480" loading="lazy"><span><?= e($t['name']) ?></span>
          <?php if ($t['tier'] === 'free'): ?><em class="tier tier-<?= $t['tier'] ?>"><?= TIER_NAMES[$t['tier']] ?></em><?php endif; ?>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="card plans-card" id="plans">
    <p class="journey-k"><?= $hasPreview ? 'Step 3 of 3' : 'When you love it' ?></p>
    <h2>Send it to all your guests</h2>
    <p class="pay-price"><?= premium_price_html($pp) ?> <small>once</small></p>
    <?php if (offer_active()): ?><p class="trial-offer">Early couple price until <?= date('j M', offer_end()) ?></p><?php endif; ?>
    <p class="guar"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2l6 3v5c0 4-3 7-6 8-3-1-6-4-6-8V5l6-3z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7 10l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><span><b>Love it, or your money back</b> within 7 days. No questions.</span></p>
    <ul class="pay-list">
      <li><?= $tick ?><span><b>Unlimited guests.</b> Send it to every WhatsApp group</span></li>
      <li><?= $tick ?><span><b>No "Preview" label.</b> Your real invitation</span></li>
      <li><?= $tick ?><span><b>Change times or venues anytime.</b> Everyone sees it on the same link, no reprinting</span></li>
      <li><?= $tick ?><span><b>QR code for your printed card</b>, for elders who love a card</span></li>
      <li><?= $tick ?><span><b>Live for a year.</b> Add your wedding photos after, for family abroad</span></li>
      <li><?= $tick ?><span>RSVP and headcount for each function, if you want it</span></li>
    </ul>
    <input type="radio" name="plan" value="premium" checked hidden>
    <?php if ($offPartner && $ptn): ?><p class="ref-applied">🎁 ₹<?= $offPartner ?> off (<?= partner_off_pct() ?>%) with <?= e(partner_first($ptn)) ?>'s code <b><?= e($ptn['code']) ?></b><?= $offCredit ? ' + ₹' . $offCredit . ' referral credit' : '' ?></p>
    <?php elseif ($offFriend || $offCredit): ?><p class="ref-applied">🎁 <?= $offFriend ? '₹' . $offFriend . ' friend discount' : '' ?><?= $offFriend && $offCredit ? ' + ' : '' ?><?= $offCredit ? '₹' . $offCredit . ' referral credit' : '' ?> applied</p><?php endif; ?>
    <?php if (!$offPartner && (int)$inv['amount'] === 0): ?>
    <details class="pcode"><summary>Have a partner code?</summary>
      <form class="pcode-f" id="pcode-f" novalidate><input name="code" maxlength="20" autocapitalize="characters" autocomplete="off" placeholder="e.g. ANU10" aria-label="Partner code"><button class="btn alt" type="submit">Apply</button></form>
      <p class="err" id="pcode-err" role="alert"></p>
    </details>
    <?php endif; ?>
    <button type="button" class="btn pay-btn" id="pay">Pay ₹<?= $pp ?> and send to guests</button>
    <p class="value-line">Less than printing 50 cards, and it reaches every guest with maps and RSVP.</p>
    <p class="err" id="pay-err" role="alert" style="margin-top:10px"></p>
    <p class="safe"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2l6 3v5c0 4-3 7-6 8-3-1-6-4-6-8V5l6-3z" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>One-time payment, no subscription. GPay, PhonePe, Paytm, cards or net banking via <?= cf_live() ? 'Cashfree' : 'secure checkout' ?></p>
    <?= wa_help('Hi! We made our wedding invitation on ' . setting('brand') . ' (' . (THEMES[$theme]['name'] ?? $theme) . ' design, ' . invite_title($d) . '). We have a question before we pay.', 'Questions before you pay? Chat with us on WhatsApp') ?>
  </section>
<?php else: ?>
  <section class="card intro">
    <?php $onTrial = !empty($inv['trial']); $isLim = $onTrial && opens_limited($inv); $ol = open_limit($inv); $po = min($ol, (int)$inv['preview_opens']); $isFull = $isLim && $po >= $ol; $capped = $ol === TRIAL_OPENS; ?>
    <h1><?= invite_expired($inv) ? 'Your invite is in family preview.' : 'Your invite is live.' ?></h1>
    <p class="lead"><?= $onTrial && $capped ? 'Share this link with your family and close friends first. Up to ' . $ol . ' people can open it.' : 'Share this link with your guests.' ?> Changes you make later show up on the same link.</p>
    <div class="linkbox"><input id="link" value="<?= e($live) ?>" readonly aria-label="Your invite link"><button type="button" class="btn small" id="copy">Copy</button></div>
    <a class="btn wa-btn" href="https://wa.me/?text=<?= rawurlencode("We're getting married! Here is our invitation, with the dates, venues and directions:\n" . $live) ?>" target="_blank" rel="noopener">Share on WhatsApp</a>
    <a class="btn alt wa-parents" href="https://wa.me/?text=<?= rawurlencode("Here is our wedding invitation. Just tap the link to open it. The date, time, venue and directions are all inside, and you can forward it to our relatives.\n\n" . ($mlNote ? "ഞങ്ങളുടെ വിവാഹ ക്ഷണക്കത്ത് ഇതാ. ലിങ്കിൽ തൊട്ടാൽ തുറക്കും. തീയതി, സമയം, സ്ഥലം, വഴി എല്ലാം ഇതിലുണ്ട്. ബന്ധുക്കൾക്കും ഇത് അയയ്ക്കാം.\n\n" : "") . $live) ?>" target="_blank" rel="noopener">Send to my parents</a>
    <?php if ($mlNote): ?><p class="print-note" style="margin-top:6px">Comes with a short Malayalam note, so elders know to tap the link.</p><?php endif; ?>
    <p class="print-note">Printing cards too? Put the QR on them, and send this one link to relatives abroad.</p>
    <div class="nav-btns" style="margin-top:12px"><a class="btn alt small" href="<?= e($live . '?k=' . $inv['token']) ?>" target="_blank" rel="noopener">Open invite</a><a class="btn alt small" href="/create?t=<?= e($inv['token']) ?>">Edit details</a><button type="button" class="btn alt small" id="qr-open">QR for printed cards</button></div>
    <?php $exp = invite_expiry($inv); $isExp = invite_expired($inv); ?>
    <?php if (!empty($inv['trial'])): ?>
    <div class="trial-box<?= $isExp ? ' ended' : '' ?>">
      <b><?= $isExp ? 'Your free ' . TRIAL_DAYS . ' days have ended' : 'Free for ' . TRIAL_DAYS . ' days: ' . ($isLim ? 'up to ' . $ol . ' people' : 'open to everyone') ?></b>
      <?php if ($isLim): ?><div class="pv-meter<?= $isFull ? ' full' : '' ?>"><div class="pv-bar"><i style="width:<?= round($po / $ol * 100) ?>%"></i></div><p><b><?= $po ?> of <?= $ol ?></b> <?= $isExp ? 'preview' : 'free' ?> opens used<?= $isFull ? '. <strong>New guests now see "finishing touches".</strong>' : '' ?></p></div><?php endif; ?>
      <?php $hrsLeft = max(0, (int)ceil((strtotime($exp) - time()) / 3600)); $act = []; if ((int)$inv['views'] > 0) $act[] = '<b>' . (int)$inv['views'] . '</b> ' . ((int)$inv['views'] === 1 ? 'open' : 'opens') . ' by your guests'; if (count($rsvps)) $act[] = '<b>' . count($rsvps) . '</b> RSVP' . (count($rsvps) === 1 ? '' : 's') . ($coming ? ' (' . $coming . ' coming)' : ''); ?>
      <?php if ($act): ?><p class="trial-act"><?= implode(' · ', $act) ?><?= $isFull ? '' : '<br>' . ($isExp ? 'New guests now see "finishing touches" instead of your invitation.' : 'Your guests are already using it.') ?></p><?php endif; ?>
      <span><?= $isExp ? 'Your link is now a preview: only ' . $ol . ' people ' . ($capped ? 'in all ' : '') . 'can open it, with a "Preview" label. New guests see "the couple is putting the finishing touches". Pay once and it opens for everyone again, for a year.' : ($hrsLeft <= 30 ? 'It pauses in ' . ($hrsLeft <= 1 ? 'less than an hour' : $hrsLeft . ' hours') . ' (' . date('j F, g:i a', strtotime($exp)) . ').' : ($capped ? 'Free until ' : 'Live for everyone until ') . date('j F, g:i a', strtotime($exp)) . '.') . ($capped ? ($isFull ? ' All ' . $ol . ' free opens are used. The people who already opened it still can.' : '') . ' Pay once and every guest can open it, for a whole year.' : ' After that, only ' . PREVIEW_OPENS . ' more people can open it, with a "Preview" label. Pay once to keep it open to everyone for a whole year.') ?></span>
      <button type="button" class="btn pay-btn js-up" data-plan="premium">Send to all guests: ₹<?= (int)($upgrades['premium'] ?? $pp) ?></button>
      <p class="guar"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2l6 3v5c0 4-3 7-6 8-3-1-6-4-6-8V5l6-3z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7 10l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><span><b>Love it, or your money back</b> within 7 days. No questions.</span></p>
      <p class="trial-note">While it's free, your invite shows a "Made with <?= e($brand) ?>" note to guests. Paying removes it.</p>
      <?php if (offer_active()): ?><p class="trial-offer">Early couple price until <?= date('j M', offer_end()) ?>: <s>₹<?= regular_price('premium') ?></s> ₹<?= offer_price() ?></p><?php endif; ?>
      <p class="err" id="pay-err" role="alert"></p>
      <?php if (!$isExp && strtotime($exp) - time() > 3 * 3600): [$remAt, $remT, $remB] = trial_reminder_parts($inv);
        $gcal = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' . rawurlencode($remT) . '&dates=' . gmdate('Ymd\THis\Z', $remAt) . '/' . gmdate('Ymd\THis\Z', $remAt + 900) . '&details=' . rawurlencode($remB);
        $isApple = (bool)preg_match('/iPhone|iPad|Macintosh/', $_SERVER['HTTP_USER_AGENT'] ?? ''); ?>
      <a class="btn alt small remind-me" href="<?= e($isApple ? '/api.php?a=trial_ics&t=' . rawurlencode($inv['token']) : $gcal) ?>"<?= $isApple ? '' : ' target="_blank" rel="noopener"' ?>>🔔 Remind me a day before it ends</a>
      <?php endif; ?>
      <?php if ($inv['phone'] && !$isExp): ?><a class="btn alt small wa-self" href="https://wa.me/91<?= e($inv['phone']) ?>?text=<?= rawurlencode("Our wedding website ($names)\nShare with guests: $live\nMy private edit page (keep safe): $ownerUrl") ?>" target="_blank" rel="noopener">Save my links in my WhatsApp</a><?php endif; ?>
    </div>
    <?php else: ?>
    <p class="live-until<?= $isExp ? ' ended' : '' ?>"><?= $isExp ? 'This link ended on ' : 'Live until ' ?><b><?= date('j F Y', strtotime($exp)) ?></b> · <?= PLAN_NAMES[$inv['plan']] ?> plan (<?= plan_term($inv['plan']) ?>)<?php if ($isExp && $inv['plan'] !== 'premium'): ?>. Upgrade below to switch it back on.<?php elseif ($isExp): ?>. Message us on WhatsApp to renew it.<?php endif; ?></p>
    <?php endif; ?>
    <div class="stats"><div><b><?= (int)$inv['views'] ?></b><span>Opens</span></div><div><b><?= $coming ?></b><span>Guests coming</span></div><div><b><?= $declined ?></b><span>Can't come</span></div></div>
    <p class="note" style="margin-top:18px">This page is your private edit link. Keep it safe and don't forward it.
      <?php if ($inv['phone']): ?><a href="https://wa.me/91<?= e($inv['phone']) ?>?text=<?= rawurlencode("My $brand edit link (private): $ownerUrl\nShare this one with guests: $live") ?>" target="_blank" rel="noopener">Send it to my WhatsApp</a><?php endif; ?></p>
    
  </section>

  <?php $evNames = array_map(fn($e) => strtolower((string)($e['name'] ?? '')), $d['events'] ?? []);
  $evs = array_values($d['events'] ?? []); $mainDate = $evs ? ($evs[wedding_index($evs) ?? count($evs) - 1]['date'] ?? '') : '';
  $chips = array_values(array_filter(['Engagement', 'Haldi', 'Mehendi', 'Sangeet', 'Reception'], fn($c) => !in_array(strtolower($c), $evNames, true)));
  if (count($d['events'] ?? []) < 3 && $chips && (!$paid || $inv['plan'] === 'premium')): ?>
  <section class="card ev-add" id="ev-add">
    <h2>Add another celebration?</h2>
    <p class="lead">Most couples have 3 or 4 functions. Guests see them all in one link, with RSVP for each.</p>
    <div class="chips ev-chips"><?php foreach ($chips as $c): ?><button type="button" class="ev-chip" data-name="<?= e($c) ?>">+ <?= e($c) ?></button><?php endforeach; ?></div>
    <form class="ev-form" id="ev-form" hidden novalidate>
      <div class="ev-row"><label>Celebration<input id="ev-name" maxlength="40"></label></div>
      <div class="ev-row two"><label>Date<input id="ev-date" type="date" value="<?= e($mainDate) ?>"></label><label>Time<input id="ev-time" type="time"></label></div>
      <div class="ev-row"><label>Venue <small>(optional)</small><input id="ev-venue" maxlength="80" placeholder="Hall or home, and town"></label></div>
      <button class="btn">Add to my website</button>
      <p class="keep-msg" id="ev-msg" role="status"></p>
    </form>
  </section>
  <?php endif; ?>
  <?php $rfLast = refund_latest((int)$inv['id']); if ($paid && (refund_eligible($inv) || $rfLast)): ?>
  <section class="card refund-card" id="refund">
    <?php if ($rfLast && $rfLast['status'] === 'refunded'): ?>
      <h2>Refund done</h2><p class="lead">We refunded ₹<?= number_format($rfLast['amount'] / 100) ?> on <?= date('j F', strtotime($rfLast['done_at'])) ?>. It reaches your account in 5 to 7 working days.</p>
    <?php elseif ($rfLast): ?>
      <h2>Refund requested</h2><p class="lead">We got your request on <?= date('j F, g:i a', strtotime($rfLast['created_at'])) ?>. We'll process it within 1 working day and let you know.</p>
    <?php else: ?>
      <details><summary>Not happy? Request a refund</summary>
      <p class="lead">Our promise: love it, or your money back within <?= REFUND_DAYS ?> days of payment (until <?= date('j F', strtotime($inv['paid_at']) + REFUND_DAYS * 86400) ?>). Tell us what went wrong. Often we can fix it the same day.</p>
      <form id="rf-form" class="rf-form" novalidate>
        <label>Reason<select id="rf-reason"><option value="">Choose</option><option>Something isn't working</option><option>Didn't like how it looks</option><option>Our plans changed</option><option>Paid by mistake</option><option>Other</option></select></label>
        <label>Anything else? <small>(optional)</small><textarea id="rf-note" rows="2" maxlength="500"></textarea></label>
        <?php if (!invite_mail_to($inv)): ?><label>Email for the confirmation <small>(optional)</small><input id="rf-email" type="email" maxlength="120"></label><?php endif; ?>
        <button class="btn alt">Request refund of ₹<?= number_format($inv['amount'] / 100) ?></button>
        <p class="err" id="rf-err" role="alert"></p>
      </form>
      <?= wa_help('Hi! I have a problem with our wedding invitation (' . invite_title($d) . ') and would like help before asking for a refund.', 'Or chat with us on WhatsApp first') ?>
      </details>
    <?php endif; ?>
  </section>
  <?php endif; ?>
  <?php if (!current_user()): ?><section class="card acct-nudge"><h2>Keep it safe in your account</h2><p class="lead">Sign in once and find this invite on any phone, any time, without this link.</p><a class="btn small" href="/account">Sign in or create an account</a></section><?php endif; ?>

  <?php if (empty($inv['trial'])): /* refer & earn only after a real payment */ ?>
  <section class="card ref-card" id="refer">
    <span class="tag">Refer &amp; earn</span>
    <h2>Give ₹<?= $refOff ?>, get ₹<?= $refReward ?></h2>
    <p class="lead">Friends who make their wedding website from your link get ₹<?= $refOff ?> off. Each friend who buys a plan earns you ₹<?= $refReward ?><?= $inv['plan'] === 'premium' ? ' cashback' : ' off your own upgrade' ?>.</p>
    <div class="linkbox"><input id="ref-link" value="<?= e($refLink) ?>" readonly aria-label="Your referral link"><button type="button" class="btn small" id="ref-copy">Copy</button></div>
    <a class="btn wa-btn" href="https://wa.me/?text=<?= rawurlencode("We made our wedding website on $brand and it's beautiful! Make yours and get ₹$refOff off with my link:
" . $refLink) ?>" target="_blank" rel="noopener">Share on WhatsApp</a>
    <div class="stats"><div><b><?= $refs['joined'] ?></b><span>Friends joined</span></div><div><b><?= $refs['paid'] ?></b><span>Bought a plan</span></div><div><b>₹<?= $refs['available'] ?></b><span><?= $inv['plan'] === 'premium' ? 'Cashback due' : 'Credit to use' ?></span></div></div>
    <label class="ref-switch"><input type="checkbox" id="show-ref"<?= !empty($inv['show_ref']) ? ' checked' : '' ?>><span><b>Show a small "Make yours" line at the very bottom of my invitation</b><small>It sits below everything else, in small grey text. Friends who make theirs from it count as your referrals. Off unless you turn it on.</small></span></label>
    <?php if ($inv['plan'] === 'premium' && $refs['available'] > 0): ?><p class="note">We send your cashback by UPI to <?= e($inv['phone']) ?>. Message us on WhatsApp to claim it.</p><?php endif; ?>
  </section>
  <?php endif; ?>

<?= real_card($inv) ?>
  <section class="card design-card" id="design">
    <div class="design-head"><h2>Change design</h2><small id="design-msg" role="status"></small></div>
    <div class="design-strip">
      <?php foreach (showcase_themes() as $id => $t): $lock = $paid && !theme_allowed($id, $inv['plan']); ?>
        <button type="button" class="ds<?= $id === $theme ? ' on' : '' ?><?= $lock ? ' locked' : '' ?>" data-theme="<?= $id ?>" data-tier="<?= $t['tier'] ?>" aria-pressed="<?= $id === $theme ? 'true' : 'false' ?>">
          <img src="<?= asset('assets/img/designs/' . $id . '.jpg') ?>" alt="" width="232" height="480" loading="lazy"><span><?= e($t['name']) ?></span>
          <?php if ($t['tier'] === 'free'): ?><em class="tier tier-<?= $t['tier'] ?>"><?= TIER_NAMES[$t['tier']] ?></em><?php endif; ?>
        </button>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="card plans-card">
    <?php if ($upgrades && empty($inv['trial'])): ?>
      <h2>Get more from your website</h2>
      <p class="lead">You are on <?= PLAN_NAMES[$inv['plan']] ?>. Upgrade any time. Your link stays the same.</p>
      <div class="nav-btns" style="margin-top:18px">
        <?php if (isset($upgrades['premium'])): ?><button type="button" class="btn pay-btn js-up" data-plan="premium">Premium for ₹<?= $upgrades['premium'] ?></button><?php endif; ?>

      </div>
      <p class="note" style="margin-top:14px">Premium adds every function, RSVP and headcount, 15 photos, a video, a gift list, music and all designs.</p>
      <p class="err" id="pay-err" role="alert" style="margin-top:10px"></p>
    <?php endif; ?>
    <?php if ($inv['plan'] === 'premium'): ?>
      <h2>RSVPs</h2>
      <?php if (!$rsvps): ?>
        <p class="lead">Replies from guests will appear here.</p>
      <?php else: ?>
        <?php $fnNames = array_map(fn($e) => (string)($e['name'] ?? ''), $d['events'] ?? []); if (count($fnNames) > 1): $per = array_fill_keys($fnNames, 0);
          foreach ($rsvps as $r) { if (!$r['attending']) continue; $got = json_decode((string)($r['events'] ?? ''), true); foreach ($fnNames as $fn) if (!is_array($got) || in_array($fn, $got, true)) $per[$fn] += (int)$r['guests']; } ?>
        <div class="fn-counts"><?php foreach ($per as $fn => $n): ?><div><b><?= $n ?></b><span><?= e($fn) ?></span></div><?php endforeach; ?></div>
        <?php endif; ?>
        <table class="rsvp-list"><thead><tr><th>Guest</th><th>Reply</th><th>Note</th></tr></thead><tbody>
        <?php foreach ($rsvps as $r): ?>
          <tr><td><b><?= e($r['name']) ?></b><?= $r['phone'] ? '<br><a href="tel:' . e($r['phone']) . '">' . e($r['phone']) . '</a>' : '' ?></td>
          <td><?= $r['attending'] ? 'Coming, ' . (int)$r['guests'] . (($g = json_decode((string)($r['events'] ?? ''), true)) ? '<br><small>' . e(implode(', ', $g)) . '</small>' : '') : 'Can\'t come' ?></td><td><?= e($r['message']) ?></td></tr>
        <?php endforeach; ?></tbody></table>
      <?php endif; ?>

      <h2 style="margin-top:30px">Gift list</h2>
      <?php if (!$gifts): ?>
        <p class="lead">Add gifts you would love, and guests can reserve them. <a href="/create?t=<?= e($inv['token']) ?>">Add a gift list</a></p>
      <?php else: ?>
        <p class="lead"><?= count($claims) ?> of <?= count($gifts) ?> gifts reserved.</p>
        <table class="gift-table"><tbody>
        <?php foreach ($gifts as $g): $c = $claims[$g['id']] ?? null; ?>
          <tr><td><b><?= e($g['name']) ?></b><?= $g['note'] ? '<br><small>' . e($g['note']) . '</small>' : '' ?></td>
          <td><?php if ($c): ?><b><?= e($c['name']) ?></b><?= $c['phone'] ? '<br><a href="tel:' . e($c['phone']) . '">' . e($c['phone']) . '</a>' : '' ?><?= $c['message'] ? '<br><small>' . e($c['message']) . '</small>' : '' ?>
            <br><button type="button" class="linkbtn js-release" data-claim="<?= (int)$c['id'] ?>">Make available again</button>
          <?php else: ?><span class="free">Not picked yet</span><?php endif; ?></td></tr>
        <?php endforeach; ?></tbody></table>
      <?php endif; ?>
    <?php endif; ?>
  </section>
<?php endif; ?>

  <aside class="stage" aria-label="Invite preview">
    <div class="phone"><iframe id="pv" src="/frame.php" title="Your invite"<?= $paid ? '' : ' tabindex="-1"' ?>></iframe><?php if (!$paid): ?><a class="pv-open" href="<?= e($ownView) ?>" target="_blank" rel="noopener" data-open aria-label="Open your invitation full screen"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Tap to open full screen</span></a><?php endif; ?></div>
  </aside>
</main>
<?php $barNote = '<p class="mp-note">Love it, or your money back in ' . REFUND_DAYS . ' days</p>'; ?>
<?php if (!$paid && empty($inv['preview_at'])): ?><div class="mobile-pay step-bar off" id="step-bar" data-photo="<?= $hasPhoto ? 1 : 0 ?>">
  <div data-step="open" hidden><div class="mp-row"><a class="btn" href="<?= e($live . '?k=' . $inv['token']) ?>" target="_blank" rel="noopener" data-open>Open your invitation</a></div></div>
  <div data-step="photo" hidden><div class="mp-row"><a class="btn" href="#keep" data-go="keep">Add your photo</a><a class="btn alt" href="#fam" data-go="fam">Get my link</a></div></div>
  <div data-step="link" hidden><p class="mp-note">Free for <?= TRIAL_DAYS ?> days. No payment now.</p><div class="mp-row"><a class="btn" href="#fam" data-go="fam">Get my link on WhatsApp</a></div></div>
</div>
<?php elseif (!$paid): ?><div class="mobile-pay"><?= $barNote ?><div class="mp-row"><a class="btn" href="#plans" data-to="plans">Send to all guests: ₹<?= $pp ?></a></div></div>
<?php elseif (!empty($inv['trial'])): ?><div class="mobile-pay"><?= $barNote ?><div class="mp-row"><button type="button" class="btn js-up" data-plan="premium">Send to all guests: ₹<?= (int)($upgrades['premium'] ?? $pp) ?></button></div></div><?php endif; ?>
<?php if (!empty($_GET['saved'])): ?><div class="toast" role="status" id="toast">Changes saved</div><?php endif; ?>

<?php if ($paid && $inv['plan'] !== 'premium'): $upP = $upgrades['premium'] ?? null; $upS = $upgrades['standard'] ?? null; ?>
<div class="up-modal" id="upsell" hidden role="dialog" aria-modal="true" aria-labelledby="up-h"><div class="up-box">
  <button type="button" class="dt-x" id="up-x" aria-label="Close">&times;</button>
  <p class="up-yay">🎉 Your invite is live!</p>
  <h2 id="up-h">Make it unforgettable</h2>
  <ul class="up-list">
    <li><?= $tick ?>Your photos and a gallery guests can save</li>
    <li><?= $tick ?>RSVPs with a guest count</li>
    <li><?= $tick ?>A gift list, music and your video</li>
    <li><?= $tick ?>Every function, all designs, no <?= e($brand) ?> mark</li>
    <li><?= $tick ?>Live for a whole year</li>
  </ul>
  <?php if ($upP !== null): ?><button type="button" class="btn js-up" data-plan="premium" style="width:100%">Get Premium for ₹<?= $upP ?></button><?php endif; ?>
  <button type="button" class="linkbtn up-later" id="up-later">Maybe later</button>
</div></div>
<?php endif; ?>
<script>window.WL_OWNER = <?= json_for_script($cfg) ?>;</script>
<script src="<?= asset('assets/details.js') ?>"></script>
<script src="<?= asset('assets/owner.js') ?>"></script>
<?php if ($inv['status'] === 'paid'): ?>
<div class="qr-modal" id="qr-modal" hidden role="dialog" aria-modal="true" aria-labelledby="qr-h">
  <div class="qr-box">
    <button type="button" class="qr-x" id="qr-x" aria-label="Close">&times;</button>
    <h2 id="qr-h">QR code for your printed cards</h2>
    <p class="lead">Print it on your wedding card. Guests scan it and your website opens, with maps, photos and RSVP.</p>
    <img id="qr-img" alt="QR code for <?= e($names) ?>'s wedding website">
    <a class="btn" id="qr-dl" download="<?= e(slugify($names) ?: 'wedding') ?>-qr.png">Download QR (PNG)</a>
    <p class="note" id="qr-tip">On a phone, you can also press and hold the image to save it.</p>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js" defer></script>
<script>
(function () {
  var open = document.getElementById('qr-open'), m = document.getElementById('qr-modal');
  if (!open || !m) return;
  var Q = <?= json_for_script(["url" => $live, "names" => $names]) ?>, url = Q.url, names = Q.names, made = false;
  function draw() {
    if (made || typeof qrcode !== 'function') return made;
    var q = qrcode(0, 'M'); q.addData(url); q.make();
    var n = q.getModuleCount(), cell = 18, pad = 70, size = n * cell, W = size + pad * 2, H = W + 210;
    var c = document.createElement('canvas'); c.width = W; c.height = H; var x = c.getContext('2d');
    x.fillStyle = '#FFFDF9'; x.fillRect(0, 0, W, H);
    x.fillStyle = '#5B1A2B'; x.textAlign = 'center';
    x.font = '600 48px Georgia, serif'; x.fillText(names, W / 2, 92, W - 60);
    x.fillStyle = '#7A6A5E'; x.font = '30px system-ui, sans-serif'; x.fillText('Scan to open our wedding invitation', W / 2, 142, W - 60);
    x.fillStyle = '#fff'; x.fillRect(pad - 20, 180, size + 40, size + 40);
    x.fillStyle = '#2A1A16';
    for (var r = 0; r < n; r++) for (var k = 0; k < n; k++) if (q.isDark(r, k)) x.fillRect(pad + k * cell, 200 + r * cell, cell, cell);
    x.fillStyle = '#9A8A7E'; x.font = '26px system-ui, sans-serif'; x.fillText(url.replace(/^https?:\/\//, ''), W / 2, H - 40, W - 60);
    var png = c.toDataURL('image/png');
    document.getElementById('qr-img').src = png; document.getElementById('qr-dl').href = png;
    return (made = true);
  }
  function show() { m.hidden = false; document.body.style.overflow = 'hidden'; if (!draw()) { var t = setInterval(function () { if (draw()) clearInterval(t); }, 150); setTimeout(function () { clearInterval(t); }, 8000); } try { fbq('trackCustom', 'QRDownload'); } catch (e) {} }
  function hide() { m.hidden = true; document.body.style.overflow = ''; }
  open.addEventListener('click', show);
  document.getElementById('qr-x').addEventListener('click', hide);
  m.addEventListener('click', function (e) { if (e.target === m) hide(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !m.hidden) hide(); });
})();
</script>
<?php endif; ?>
</body>
</html>
