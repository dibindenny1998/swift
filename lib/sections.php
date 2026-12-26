<?php
/* Page sections shared by the home page and the Designs / Pricing pages. */

function page_vars(): array
{
    return [
        'brand' => setting('brand'), 'ps' => price('standard'), 'pp' => price('premium'), 'pb' => price('biodata'),
        'nThemes' => count(THEMES), 'customFrom' => trim(setting('custom_from')),
        'tick' => '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10.5l4 4 8-9" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];
}

/** Design gallery. $limit > 0 shows only that many designs and a link to the full page. */
function sec_designs(int $limit = 0): void
{
    extract(page_vars());
    // designs are ordered by score (THEME_SCORE); the home page shows the top ones
    $all = showcase_themes();
    // the home page shows the top-scored designs, with Journal always included
    $home = array_slice(array_diff_key($all, ['journal' => 1]), 0, max(0, $limit - 1), true) + ['journal' => $all['journal']];
    $themes = $limit > 0 ? $home : $all;
    $f = preg_match('/^[a-z-]{3,20}$/', $_GET['f'] ?? '') ? $_GET['f'] : 'all';
    
?>
  <section class="sec gallery-band" id="designs" data-start-filter="<?= e($f) ?>">
    <div class="wrap">
      <?php if ($limit): ?><div class="sec-head">
          <h2>Designs for every tradition</h2>
          <p>Each one opens in its own way. Tap any design to preview it.</p>
      </div><?php endif; ?>
      <?php if (!$limit): ?>
      <div class="dz-bar" id="dz-bar">
        <label class="dz-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/><path d="M20 20l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><span class="sr">Search designs</span><input type="search" id="dz-q" placeholder="Search: Kerala, peacock, gold…" autocomplete="off"><button type="button" class="dz-clear" id="dz-clear" aria-label="Clear search" hidden>&times;</button></label>
        <button type="button" class="dz-fbtn" id="dz-fbtn" aria-haspopup="dialog" aria-controls="dz-sheet"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>Filters<i id="dz-n" hidden></i></button>
      </div>
      <div class="dz-chips" role="group" aria-label="Plan">
        <button type="button" data-plan="" aria-pressed="true">All designs</button>
        <button type="button" data-plan="animated" aria-pressed="false">✨ Animated</button>
        <button type="button" data-plan="photo-led" aria-pressed="false">Photo-led</button>
      </div>
      <p class="dz-count" id="dz-count" aria-live="polite"></p>
      <?php if (!$limit) echo '<div class="wa-help-row">' . wa_help("Hi! I'm looking at the wedding website designs on " . setting('brand') . " and have a question.", 'Questions? Chat with us on WhatsApp') . '</div>'; ?>
      <div class="dz-sheet" id="dz-sheet" hidden role="dialog" aria-modal="true" aria-labelledby="dz-sheet-t"><div class="dz-sheet-box">
        <div class="dz-sheet-hd"><h3 id="dz-sheet-t">Filters</h3><button type="button" class="pv-x" id="dz-x" aria-label="Close filters">&times;</button></div>
        <p class="dz-lbl">Tradition</p>
        <div class="dz-opts" data-group="trad"><?php foreach (CATEGORIES as $k => $label): ?><button type="button" data-v="<?= $k ?>" aria-pressed="false"><?= e($label) ?></button><?php endforeach; ?></div>
        <p class="dz-lbl">Style</p>
        <div class="dz-opts" data-group="style"><button type="button" data-v="photo-led" aria-pressed="false">Photo-led</button><button type="button" data-v="animated" aria-pressed="false">Animated</button></div>
        <div class="dz-sheet-ft"><button type="button" class="btn alt" id="dz-reset">Clear all</button><button type="button" class="btn" id="dz-apply">Show designs</button></div>
      </div></div>
      <?php endif; ?>
      <div class="grid-designs<?= $limit ? ' grid-six' : ' dz-grid' ?>">
        <?php foreach ($themes as $id => $t):
            $photoLed = in_array($id, PHOTO_LED_THEMES, true); $fx = THEME_FX[$id] ?? '';
            $tags = implode(' ', $t['tags']) . ' tier-' . $t['tier'] . ($photoLed ? ' photo-led' : '') . ($fx ? ' animated' : ''); ?>
          <div class="gd<?= $t['tier'] === 'premium' ? ' gd-prem' : '' ?>" data-tags="<?= e($tags) ?>" data-q="<?= e(strtolower($t['name'] . ' ' . $t['note'] . ' ' . implode(' ', array_map(fn($x) => CATEGORIES[$x], $t['tags'])) . ($photoLed ? ' photo' : '') . ($fx ? ' animated ' . (THEME_OPEN[$id] ?? '') : ''))) ?>">
            <button type="button" class="gd-img js-preview" data-theme="<?= $id ?>" data-tier="<?= $t['tier'] ?>" data-name="<?= e($t['name']) ?>" aria-label="Preview <?= e($t['name']) ?>">
              <img src="<?= asset('assets/img/designs/' . $id . '.jpg') ?>" alt="<?= e($t['name']) ?> invite design" width="232" height="480" loading="lazy">
              <?php if ($fx): $cfx = in_array($fx, ['petals', 'confetti', 'leaves', 'blossom', 'hearts', 'marigolds', 'feathers'], true) ? 'petals' : ($fx === 'lanterns' ? 'lanterns' : 'sparkle'); ?><span class="gd-fx gd-fx-<?= $cfx ?>" aria-hidden="true"><?php for ($i = 0; $i < 9; $i++): ?><i></i><?php endfor; ?></span><?php endif; ?>
              <span class="gd-eye" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></span>
            </button>
            <b><?= e($t['name']) ?></b>
            <span class="gd-tags">
              <?php if ($t['tier'] === 'free'): ?><em class="tier tier-<?= $t['tier'] ?>"><?= TIER_NAMES[$t['tier']] ?></em><?php endif; ?>
              <?php if ($photoLed): ?><em class="feat-tag">Photo-led</em><?php endif; ?>
              <?php if ($fx): ?><em class="feat-tag">Animated</em><?php endif; ?>
            </span>
            <span class="gd-open"><?= e(THEME_OPEN[$id] ?? '') ?></span>
            <?php if ($fx || $photoLed): ?><small class="gd-price"><?= $fx ? '<i>Animated</i>' : ($photoLed ? '<i>Photo-led</i>' : '') ?></small><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (!$limit): ?><div class="dz-empty" id="dz-empty" hidden><p>No design matches that.</p><button type="button" class="btn alt" id="dz-empty-reset">Show all designs</button></div><?php endif; ?>
      <?php preview_modal(); ?>
      <?php if ($limit): ?><p style="text-align:center;margin-top:34px"><a class="x-btn x-btn-ghost" href="/designs">See all designs <svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a></p><?php endif; ?>
    </div>
  </section>
<?php
}

/** The design preview pop-up: a phone showing the full sample invite. Printed once per page. */
function preview_modal(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    $photos = array_values(array_filter([slot_url('demo-1'), slot_url('demo-2'), slot_url('demo-3')]));
    $cfg = ['ps' => price('standard'), 'pp' => price('premium'), 'offer' => offer_active(), 'photos' => $photos, 'video' => setting('demo_video'), 'brand' => setting('brand'), 'domain' => setting('site_domain'),
        'led' => array_values(array_filter(array_map(function ($id) {
            // each design leads with its own couple: photo-led designs use their cover photo, the rest their sample couple
            $u = slot_url((in_array($id, PHOTO_LED_THEMES, true) ? 'theme-' : 'sample-') . $id);
            return $u ? [$id, $u] : null;
        }, array_keys(THEMES))))];
    echo '<div class="pv-modal" id="pv-modal" hidden role="dialog" aria-modal="true" aria-labelledby="pv-title"><div class="pv-box">'
        . '<div class="pv-head"><div><small id="pv-tier"></small><h3 id="pv-title">Preview</h3></div><button type="button" class="pv-x" id="pv-x" aria-label="Close preview">&times;</button></div>'
        . '<div class="phone pv-phone"><iframe id="pv-frame" title="Design preview"></iframe></div>'
        . '<div class="pv-acts"><a class="btn" id="pv-use" href="/create">Create my invite</a>'
        . '<a class="btn alt pv-full" id="pv-full" href="/designs" target="_blank" rel="noopener" aria-label="Open this design full screen in a new tab">Full screen <svg viewBox="0 0 20 20" aria-hidden="true" width="14" height="14"><path d="M11 3h6v6M17 3l-8 8M8 5H4v11h11v-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div>'
        . '<p class="pv-note">Sample names and photos. Scroll inside the phone to see the whole invite.</p>'
        . wa_help('Hi! I have a question about a design on ' . setting('brand') . '.', 'Questions about this design? Ask on WhatsApp', 'pv-wa') . '</div></div>'
        . '<script>window.WL_PREVIEW = ' . json_for_script($cfg) . ';</script>'
        . (empty($GLOBALS['wl_samples_js']) ? '<script src="' . asset('assets/samples.js') . '"></script>' : '') . '<script src="' . asset('assets/preview.js') . '"></script>';
    $GLOBALS['wl_samples_js'] = true;
}

/** Founding-couples offer: Built for you at a lower price for the first few couples. Spots left come from admin. */
function founding(): array
{
    $total = max(0, (int)setting('founding_total')); $left = max(0, $total - (int)setting('founding_taken'));
    $end = (int)strtotime(setting('founding_until') ?: '2027-01-31 23:59:59');
    return ['on' => setting('founding_on') === '1' && $left > 0 && time() < $end, 'left' => $left, 'total' => $total, 'price' => (int)setting('founding_price'), 'end' => $end];
}

function sec_reviews(): void
{
    if (setting('reviews_on') !== '1') return;
    $real = setting('reviews_real') === '1' && trim(setting('reviews')) !== '';
    $stars = '<span class="rv-stars" aria-label="5 out of 5">' . str_repeat('<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 1.8l2.5 5.2 5.700.8-4.100 4 1 5.600L10 14.700 4.900 17.400l1-5.600-4.100-4 5.700-.8z"/></svg>', 5) . '</span>';
    $stars = str_replace(['5.700', '4.100', '5.600', '14.700', '4.900', '17.400'], ['5.7', '4.1', '5.6', '14.7', '4.9', '17.4'], $stars);
    echo '<section class="sec reviews-sec"><div class="wrap"><div class="sec-head"><h2>Loved by couples and their families</h2><p>What couples say after sending their link.</p></div><div class="reviews">';
    foreach (array_slice(site_reviews(), 0, 6) as $r) {
        $name = trim((string)($r['name'] ?? '')); $place = trim((string)($r['place'] ?? ''));
        echo '<figure class="review">' . ($real ? '' : '<em class="review-sample">Sample review</em>') . $stars
            . '<blockquote>' . e(trim((string)$r['text'])) . '</blockquote>'
            . '<figcaption><i aria-hidden="true">' . e(mb_strtoupper(mb_substr($name ?: 'C', 0, 1))) . '</i><span><b>' . e($name ?: 'A happy couple') . '</b>' . ($place !== '' ? '<small>' . e($place) . '</small>' : '') . '</span></figcaption></figure>';
    }
    echo '</div></div></section>';
}

function sec_pricing(): void
{
    extract(page_vars());
    $pb4u = (int)setting('price_built'); $fo = founding();
?>
  <section class="sec band" id="pricing">
    <div class="wrap">
      <div class="sec-head">
        <h2>Start free. Pay once if you want more.</h2>
        <p>No subscription. Build and preview your whole site first, then choose.</p>
      </div>
      <div class="plans plans3">
        <div class="plan">
          <h3>Free trial</h3>
          <p class="price">₹0 <small>free</small></p>
          <p class="who">Try it with your family first</p>
          <ul>
            <li><?= $tick ?>Any design, every function</li>
            <li><?= $tick ?>Maps, countdown, photos and RSVP</li>
            <li><?= $tick ?>Free for <?= TRIAL_DAYS ?> days</li>
            <li><?= $tick ?>Share with up to <?= TRIAL_OPENS ?> family and friends</li>
            <li class="no"><?= $tick ?>"Preview" label after <?= TRIAL_DAYS ?> days</li>
          </ul>
          <a class="btn alt js-make" href="/designs">Start free</a>
        </div>
        <div class="plan pick">
          <h3>Premium</h3>
          <p class="price"><span><?= premium_price_html() ?></span> <small>one time</small></p>
          <p class="who">Every function, every guest, one link</p>
          <ul>
            <li><?= $tick ?>All functions, with maps and countdown</li>
            <li><?= $tick ?>RSVP and headcount for each function</li>
            <li><?= $tick ?>Your story, 15 photos and a video</li>
            <li><?= $tick ?>Every design</li>
            <li><?= $tick ?>Gift list and background music</li>
            <li><?= $tick ?>Live for 1 year, no <?= e($brand) ?> mark</li>
          </ul>
          <a class="btn js-make" href="/designs">Choose Premium</a>
          <p class="guar"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 2l6 3v5c0 4-3 7-6 8-3-1-6-4-6-8V5l6-3z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7 10l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg><span><b>Love it, or your money back</b> within 7 days. No questions.</span></p>
        </div>
        <div class="plan custom">
          <h3>Built for you</h3>
          <p class="price">₹<?= number_format($pb4u) ?> <small>fixed</small></p>
          <p class="who">Send us your details, we do the rest</p>
          <ul>
            <li><?= $tick ?>Everything in Premium</li>
            <li><?= $tick ?>We fill it in from your WhatsApp message</li>
            <li><?= $tick ?>We set up every function and your photos</li>
            <li><?= $tick ?>You check it and ask for changes</li>
            <li><?= $tick ?>Live for 1 year</li>
          </ul>
          <a class="btn alt" href="/custom">Send us your details</a>
        </div>
      </div>
      <?php if ($fo['on']): ?>
      <div class="founding"><div>
        <p><b>Founding couples:</b> the first <?= $fo['total'] ?> couples get Built for you for <b>₹<?= number_format($fo['price']) ?></b> instead of ₹<?= number_format($pb4u) ?>, if they let us show their site as an example (names hidden on request).</p>
        <p class="founding-meta"><b><?= $fo['left'] ?> of <?= $fo['total'] ?> spots left</b> · Ends <?= date('j M Y', $fo['end']) ?></p>
      </div><a class="btn small" href="/custom?founding=1">Claim a founding spot</a></div>
      <?php endif; ?>
      <p class="plans-note">You choose the plan on the preview screen, after you have seen your own website.</p>
    </div>
  </section>
<?php
}

function site_faq(): array
{
    $pp = price('premium'); $pb4u = number_format((int)setting('price_built'));
    $wa = normalize_phone(setting('support_phone'));
    return [
        ['What is a wedding website?', 'One link that holds your whole wedding: every function with its date, time and venue, a Google Maps button for each place, a countdown, your photos and RSVP. Guests open it from WhatsApp on any phone, like a beautiful invitation.'],
        ['What should I put on my wedding website?', 'Your names and family lines, every function with date, time, venue and map, RSVP, a few photos, a dress code, and a contact person for directions. We guide you through each step.'],
        ['How much does a wedding website cost in India?', "Many wedding website services charge every year. Here you build it and share it with family free for " . TRIAL_DAYS . " days, then pay ₹$pp once to open it to every guest for a year, through your wedding."],
        ['Will older relatives be able to open it?', 'Yes. It opens from WhatsApp like any other link, on any phone. There is no app to install and no login.'],
        ['What if the link stops working near the wedding?', 'Every site runs on our paid hosting and we keep an eye on it. If anything looks wrong, message us' . ($wa ? ' on WhatsApp at +91 ' . $wa : ' on WhatsApp') . ' and we fix it the same day. If we can\'t, you get your money back, as set out in our refund terms.'],
        ['How long does it stay live?', 'Free for ' . TRIAL_DAYS . ' days, for up to ' . TRIAL_OPENS . ' family and friends. After that it stays as a preview with a "Preview" label. Once you pay, it is open to everyone for 1 year from that day, through your wedding.'],
        ['Can I change times or venues after sending?', 'Yes. Edit it from your private link and every guest sees the update on the same link. No corrected cards.'],
        ['Is my payment and my family\'s data safe?', 'Payments go through Cashfree, so we never see your card or UPI details. Your site is only seen by people you send the link to, and it is hidden from Google. Our privacy policy has the details.'],
        ['Can you build it for me?', "Yes. With Built for you (₹$pb4u, fixed), send us your details and photos on WhatsApp and we set up the whole site for you to check."],
        ['Is it really free?', "Yes. Build your invitation in any design and share it with up to " . TRIAL_OPENS . " family and friends, free for " . TRIAL_DAYS . " days. Pay ₹$pp once to open it to every guest for a year, with your money back in 7 days if you don't love it."],
        ['Do I still need printed cards?', 'Print cards if your family loves them. Your website goes further: every function, venue maps, photos, live updates and RSVP in one beautiful link.'],
    ];
}

function sec_faq(): void
{
    echo faq_html(site_faq(), 'Questions couples ask');
}
