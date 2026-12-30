<?php
require __DIR__ . '/lib/bootstrap.php';
$brand = setting('brand');
$token = preg_match('/^[a-f0-9]{32}$/', $_GET['t'] ?? '') ? $_GET['t'] : '';
$editing = null;
if ($token) {
    $editing = find_invite('token', $token);
    if (!$editing) { header('Location: /create'); exit; }
}
if (!$editing) count_visit('create_views');

$init = ['theme' => isset(THEMES[$_GET['t'] ?? '']) ? $_GET['t'] : 'rosewood'];
if (!empty($_GET['n1'])) $init['p1'] = mb_substr(trim((string)$_GET['n1']), 0, 40);
if (!empty($_GET['n2'])) $init['p2'] = mb_substr(trim((string)$_GET['n2']), 0, 40);
$existing = null;
if ($editing) {
    $d = invite_data($editing);
    $existing = [
        'token' => $editing['token'],
        'paid' => $editing['status'] === 'paid',
        'data' => array_merge($d, ['theme' => $editing['theme']]),
        'photos' => array_map(fn($f) => ['kind' => 'old', 'name' => $f, 'url' => '/m/' . $editing['id'] . '/' . $f], $d['photos'] ?? []),
        'venue' => !empty($d['venue_art']) ? ['kind' => 'old', 'url' => '/m/' . $editing['id'] . '/' . $d['venue_art']] : null,
        'music' => !empty($d['music']) ? ['kind' => 'old', 'name' => $d['music'], 'url' => '/m/' . $editing['id'] . '/' . $d['music'], 'label' => $d['music_label'] ?? 'Your song'] : null,
    ];
}
if ($existing) $existing['plan'] = $editing['status'] === 'paid' ? $editing['plan'] : null;
// new visitors start on the quick first screen (names, design strip, live preview), with a design picked on the home or designs page already selected
$startStep = $editing ? 1 : 0;
$cfg = ['brand' => $brand, 'init' => $init, 'existing' => $existing, 'start' => $startStep, 'rank' => PLAN_RANK, 'planNames' => PLAN_NAMES,
    'themes' => array_map(fn($t) => ['name' => $t['name'], 'tags' => $t['tags'], 'tier' => $t['tier']], THEMES)];
if (!$editing) {
    // designs that show a couple in their picture keep a labelled sample photo in the preview until the couple adds their own
    $cfg['samples'] = [];
    foreach (THEMES as $id => $t) {
        if ($t['tier'] === 'free' || in_array($id, ART_FIRST, true)) continue;
        $u = $id === 'memoir' ? asset('assets/img/couple/aj-1.jpg') : slot_url((in_array($id, PHOTO_LED_THEMES, true) ? 'theme-' : 'sample-') . $id);
        if ($u) $cfg['samples'][$id] = $u;
    }
}
$nThemes = count(THEMES);

site_head(($editing ? 'Edit your invite' : 'Make your wedding website free') . ' | ' . $brand, 'Build your wedding website step by step and preview it free.', '/assets/og/site.jpg', '', ['path' => '/create', 'noindex' => true]);
?>
<body>
<?= offer_bar() ?><header class="top">
  <div class="wrap top-in">
    <a class="logo" href="/"><svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="12" cy="16" r="8.5" fill="none" stroke="#C9727F" stroke-width="2.6"/><circle cx="20" cy="16" r="8.5" fill="none" stroke="#B8913A" stroke-width="2.6"/></svg><?= e($brand) ?></a>
    <?php if ($editing): ?><span class="top-acts"><button type="button" class="btn small alt js-full">Full screen <svg viewBox="0 0 20 20" aria-hidden="true" width="14" height="14"><path d="M11 3h6v6M17 3l-8 8M8 5H4v11h11v-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button><a class="btn small alt" href="/p/<?= e($editing['token']) ?>">Back<span class="hide-s"> to my invite</span></a></span><?php endif; ?>
  </div>
</header>

<main class="wrap builder">
  <form id="f" novalidate>
    <nav class="steps-nav" aria-label="Steps">
      <button type="button" data-go="0" aria-current="step">Design</button>
      <button type="button" data-go="1">Names</button>
      <button type="button" data-go="2">Events</button>
      <button type="button" data-go="3">Photos</button>
      <button type="button" data-go="4">Gifts</button>
      <button type="button" data-go="5"><?= $editing ? 'Save' : 'Finish' ?></button>
    </nav>

    <section class="panel" data-step="0">
      <?php if (!$editing): ?>
      <div class="qs-head">
        <h1>Your wedding website in 30 seconds</h1>
        <p class="lead">Type your names and pick a design. Watch it change as you go.</p>
      </div>
      <div class="qs-pv" aria-label="Live preview"><div class="phone"><iframe id="pv-q" title="Live preview" data-src="/frame.php?mini=1" style="background:#fff url(<?= asset('assets/img/designs/' . $init['theme'] . '.jpg') ?>) center top/cover no-repeat"></iframe></div><span class="qs-smp" id="qs-smp" hidden>Sample photo, add yours</span><button type="button" class="btn alt small js-full qs-full" aria-label="Open the preview full screen">Full screen <svg viewBox="0 0 20 20" aria-hidden="true" width="14" height="14"><path d="M11 3h6v6M17 3l-8 8M8 5H4v11h11v-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button></div>
      <p class="qs-swipe">Designs</p>
      <?php endif; ?>
      <h1 class="qs-old">Pick a design</h1>
      <p class="lead qs-old">Designs for every tradition. Five are free, and Premium unlocks all of them. You can switch any time before you share.</p>
      <div class="chips cat-chips" role="group" aria-label="Filter designs">
        <button type="button" data-f="all" aria-pressed="true">All</button>
        <button type="button" data-f="tier-free" aria-pressed="false">Free</button>
        <button type="button" data-f="tier-premium" aria-pressed="false">Premium</button>
        <?php foreach (CATEGORIES as $k => $label): ?><button type="button" data-f="<?= $k ?>" aria-pressed="false"><?= e($label) ?></button><?php endforeach; ?>
      </div>
      <div class="theme-pick">
        <?php foreach (($editing ? showcase_themes() : builder_themes()) as $id => $t): ?>
          <label data-tags="<?= e(implode(' ', $t['tags']) . ' tier-' . $t['tier']) ?>" data-tier="<?= $t['tier'] ?>"><input type="radio" name="theme" value="<?= $id ?>"><img src="<?= asset('assets/img/designs/' . $id . '.jpg') ?>" alt="" width="232" height="480" loading="lazy"><button type="button" class="tp-eye js-preview" data-theme="<?= $id ?>" data-tier="<?= $t['tier'] ?>" data-name="<?= e($t['name']) ?>" aria-label="Preview <?= e($t['name']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg><span>Preview</span></button><b><?= e($t['name']) ?><?php if ($t['tier'] !== 'standard'): ?> <span class="tier tier-<?= $t['tier'] ?>"><?= TIER_NAMES[$t['tier']] ?></span><?php endif; ?></b><small class="tp-open"><?= e(THEME_OPEN[$id] ?? '') ?></small><small class="lock" hidden></small></label>
        <?php endforeach; ?>
      </div>
      <?php if (!$editing): ?>
      <div class="row2 qs-names">
        <div class="field"><label for="q1">Your name</label><input id="q1" maxlength="40" placeholder="Arjun" autocomplete="off" enterkeyhint="next"></div>
        <div class="field"><label for="q2">Your partner's name</label><input id="q2" maxlength="40" placeholder="Meera" autocomplete="off" enterkeyhint="done"></div>
      </div>
      <?php endif; ?>
      <p class="err" role="alert"></p>
      <div class="nav-btns qs-btns" style="margin-top:26px"><?php if (!$editing): ?><p class="qs-promise"><b>Free for <?= TRIAL_DAYS ?> days.</b> ₹<?= price('premium') ?> only if you love it.</p><?php endif; ?><button type="button" class="btn js-next" id="qs-next"><?= $editing ? 'Next: your names' : 'Next: your wedding date' ?></button></div>
      <?php if (!$editing): ?><p class="note qs-note">Free to try. Nothing is shared until you publish.</p><?php endif; ?>
    </section>

    <section class="panel" data-step="1" hidden>
      <?php if (!$editing): ?><ol class="journey" aria-label="Your progress"><li class="on"><b>1</b>Your details</li><li class=""><b>2</b>Your photo</li><li class=""><b>3</b>Get your link</li></ol><?php endif; ?>
      <h1>Who is getting married?</h1>
      <p class="lead"><?= $editing ? 'Names appear in the order you type them. Write in any language.' : 'Just your names and the date. Your website is ready in seconds, and you can add the rest later.' ?></p>
      <?php if (!$editing): ?>
      <div class="card-up" id="card-up" data-src="<?= e(asset('assets/cardread.js')) ?>">
        <label class="card-up-btn"><input type="file" id="card-in" accept="image/*,application/pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><span><b>Have your wedding card? Upload it</b><small>A photo or PDF. We fill in the families, dates and venues for you.</small></span></label>
        <div class="card-wait" id="card-wait" hidden><span class="card-scan" id="card-scan" hidden><img alt="" id="card-pic"></span><div><div class="card-bar" id="card-bar" role="progressbar" aria-label="Reading your card" aria-valuemin="0" aria-valuemax="100"><i></i></div><p class="card-now" id="card-now" role="status"></p><p class="card-left" id="card-left"></p></div></div>
        <p class="card-up-msg" id="card-msg" role="status" hidden></p>
      </div>
      <p class="card-or" id="card-or"><span>or type them</span></p>
      <?php endif; ?>
      <div class="row2 qs-p">
        <div class="field"><label for="p1">First name</label><input id="p1" name="p1" maxlength="40" required placeholder="Arjun" autocomplete="off"></div>
        <div class="field"><label for="p2">Second name</label><input id="p2" name="p2" maxlength="40" required placeholder="Meera" autocomplete="off"></div>
      </div>
      <?php if (!$editing): ?><div class="field qdate"><label for="qdate">Wedding date</label><input id="qdate" type="date"></div>
      <div class="field qvenue"><label for="qvenue">Venue <small>(optional)</small></label><input id="qvenue" maxlength="80" placeholder="Hall or venue, city" autocomplete="off"></div>
      <div class="field q-photo"><label class="q-photo-btn"><input type="file" id="q-photo" accept="image/*"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h3l2-2h6l2 2h3v12H4z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="13" r="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg><span id="q-photo-l">Add your photo <small>(optional)</small></span></label></div><?php endif; ?>
      <?= $editing ? '' : '<details class="more-opt"><summary>Add family names and a few lines about you <small>(optional)</small></summary>' ?>
      <div class="row2">
        <div class="field"><label for="p1_family">Family line for the first name</label><textarea id="p1_family" name="p1_family" maxlength="160" rows="2" placeholder="Son of Rajan &amp; Latha Menon, Thrissur"></textarea></div>
        <div class="field"><label for="p2_family">Family line for the second name</label><textarea id="p2_family" name="p2_family" maxlength="160" rows="2" placeholder="Daughter of Suresh &amp; Anitha Nair, Kochi"></textarea></div>
      </div>
      <div class="row2">
        <div class="field"><label for="about_p1" id="about_p1_l">About the first person</label><textarea id="about_p1" name="about_p1" maxlength="400" rows="3" placeholder="A software engineer in Bengaluru who loves cricket, filter coffee and long drives."></textarea></div>
        <div class="field"><label for="about_p2" id="about_p2_l">About the second person</label><textarea id="about_p2" name="about_p2" maxlength="400" rows="3" placeholder="A doctor in Kochi who paints on weekends and can't say no to a good biryani."></textarea></div>
      </div>
      <div class="field"><label for="intro">Line above the names</label><input id="intro" name="intro" maxlength="80" placeholder="Together with their families"><small>Leave empty to use the text shown.</small></div>
      <div class="field"><label for="line">Line below the names</label><input id="line" name="line" maxlength="100" placeholder="invite you to celebrate their wedding"></div>
      <?= $editing ? '' : '</details>' ?>
      <p class="err" role="alert"></p>
      <?php if ($editing): ?>
      <div class="nav-btns"><button type="button" class="btn js-next">Next: events</button><button type="button" class="btn alt js-back">Back</button></div>
      <?php else: ?>
      <p class="quick-next">Next you'll see your invitation. Share it with family free for <?= TRIAL_DAYS ?> days.</p><div class="nav-btns quick-btns"><button type="button" class="btn js-quick">See my website</button><button type="button" class="btn alt js-next">Add photos, times and more</button></div>
      <p class="note quick-note">Free to preview. Nothing is shared until you publish.</p>
      <?php endif; ?>
    </section>

    <section class="panel" data-step="2" hidden>
      <h1>When and where?</h1>
      <p class="lead">Add each function. The one called Wedding shows at the top with the countdown.</p>
      <div id="events"></div>
      <button type="button" class="btn alt small" id="add-ev">Add another event</button>
      <p class="err" role="alert"></p>
      <div class="nav-btns" style="margin-top:22px"><button type="button" class="btn js-next">Next: photos</button><button type="button" class="btn alt js-back">Back</button></div>
    </section>

    <section class="panel" data-step="3" hidden>
      <h1>Photos, music and a message</h1>
      <p class="lead">All optional. The first photo is shown large under the countdown.</p>
      <div class="field">
        <span>Photos</span>
        <label class="drop" for="photo-in"><b>Add photos</b><small>The first photo is your cover. Free: 1 photo · Premium: up to 15, plus a video. Guests can view and save them.</small></label>
        <input type="file" id="photo-in" accept="image/*" multiple hidden>
        <div class="thumbs" id="thumbs"></div>
      </div>
      <div class="field" id="venue-f">
        <span>Your venue, painted <span class="tag">Free</span></span>
        <label class="drop" for="venue-in" id="venue-drop"><b id="venue-label">Add a photo of the venue</b><small>The temple, church, hall or resort where you marry. We turn it into a watercolour painting for your invite.</small></label>
        <input type="file" id="venue-in" accept="image/*" hidden>
        <details class="venue-ai"><summary>Want it hand-painted? Use ChatGPT, free</summary>
          <ol><li>Open ChatGPT and attach your venue photo.</li><li>Copy this prompt and send it with the photo.</li><li>Save the painting it makes, then upload it below. We use it as it is.</li></ol>
          <textarea id="venue-prompt" rows="5" readonly>Turn the attached photo of our wedding venue into a delicate, hand-painted watercolour illustration for a luxury wedding invitation. Keep the building's real shape, details and proportions exactly as in the photo, viewed from the same angle. Soft, translucent washes of colour, fine loose ink lines, warm golden light, gentle sky. Remove people, cars, signboards, wires and clutter. Paint it on cream textured watercolour paper with soft, uneven painted edges that fade into the paper. No text, no letters, no frame, no border, no watermark. Same aspect ratio as the photo.</textarea>
          <div class="venue-ai-b"><button type="button" class="btn alt small" id="venue-copy">Copy prompt</button><label class="btn alt small" for="venue-own">Upload my ChatGPT painting</label></div>
          <input type="file" id="venue-own" accept="image/*" hidden>
        </details>
        <div class="venue-pv" id="venue-pv" hidden><img id="venue-img" alt="Your venue, painted"><button type="button" class="btn alt small" id="venue-x">Remove painting</button></div>
      </div>
      <div class="field">
        <span>Background music <span class="tag">Premium</span></span>
        <label class="drop" for="music-in" id="music-drop"><b id="music-label">Add a song (MP3 or M4A)</b><small>Plays when guests open the invite. Up to 10 MB.</small></label>
        <input type="file" id="music-in" accept="audio/mpeg,audio/mp3,audio/mp4,audio/x-m4a,audio/aac,.mp3,.m4a" hidden>
        <button type="button" class="btn alt small" id="music-x" hidden>Remove song</button>
      </div>
      <div class="field">
        <label for="video">Video link <span class="tag">Premium</span></label>
        <input id="video" name="video" inputmode="url" maxlength="300" placeholder="YouTube, Vimeo or Google Drive link">
        <div class="chips" id="video-kind" role="radiogroup" aria-label="Video type">
          <label class="chip-r"><input type="radio" name="video_kind" value="prewedding" checked><span>Pre-wedding film</span></label>
          <label class="chip-r"><input type="radio" name="video_kind" value="wishes"><span>Wishes from family</span></label>
          <label class="chip-r"><input type="radio" name="video_kind" value="story"><span>Our story</span></label>
        </div>
        <small>Paste a YouTube (Unlisted is fine), Vimeo or Google Drive link (set to "Anyone with the link"). YouTube and Vimeo videos start playing by themselves, muted; guests tap to hear them. Leave empty for no video.</small>
      </div>
      <div class="field"><label for="story">Our story</label><textarea id="story" name="story" maxlength="1200" rows="5" placeholder="How you met, the proposal, a funny moment... A few lines are enough."></textarea><small>Shown as its own section. Leave empty to skip it.</small></div>
      <div class="field"><label for="notes">Good to know</label><textarea id="notes" name="notes" maxlength="500" rows="3" placeholder="Dress code: traditional. Parking at the temple. Rooms booked at Hotel Raviz for outstation guests."></textarea><small>Dress code, parking, stay or anything guests should know.</small></div>
      <div class="field"><label for="lang">Invitation language</label><select id="lang" name="lang">
          <option value="en" selected>English</option>
          <option value="both">English + മലയാളം (Malayalam)</option><option value="ml">മലയാളം only</option>
          <option value="both-ta">English + தமிழ் (Tamil)</option><option value="ta">தமிழ் only</option>
          <option value="both-te">English + తెలుగు (Telugu)</option><option value="te">తెలుగు only</option>
          <option value="both-hi">English + हिन्दी (Hindi)</option><option value="hi">हिन्दी only</option>
          <option value="both-kn">English + ಕನ್ನಡ (Kannada)</option><option value="kn">ಕನ್ನಡ only</option></select>
        <small>Optional. Headings, buttons, dates and the RSVP form change. The names and lines you type stay as you write them.</small></div>
      <div class="field"><label for="dress">Dress code (optional)</label><textarea id="dress" name="dress" maxlength="300" rows="2" placeholder="Traditional wear in rich wine and gold tones. Kasavu welcome."></textarea></div>
      <div class="field"><label for="dress_colors">Dress code colours (optional)</label><input id="dress_colors" name="dress_colors" maxlength="120" placeholder="Wine, blush, gold, ivory"><small>Separate with commas. Guests see these as colour swatches.</small></div>
      <div class="field"><label for="message">A message for your guests</label><textarea id="message" name="message" maxlength="500" rows="3" placeholder="With the blessings of our elders, we warmly invite you and your family to share our joy."></textarea></div>
      <div class="field"><label for="closing">Closing line</label><input id="closing" name="closing" maxlength="120" placeholder="Your presence is the blessing we look forward to."></div>
      <div class="row2">
        <div class="field"><label for="contact_name">Contact person for guests</label><input id="contact_name" name="contact_name" maxlength="40" placeholder="Rajan Menon"></div>
        <div class="field"><label for="contact_phone">Their phone</label><input id="contact_phone" name="contact_phone" inputmode="tel" maxlength="15" placeholder="98765 43210"></div>
      </div>
      <p class="err" role="alert"></p>
      <div class="nav-btns"><button type="button" class="btn js-next">Next: gift list</button><button type="button" class="btn alt js-back">Back</button></div>
    </section>

    <section class="panel" data-step="4" hidden>
      <h1>Gift list <span class="tag">Premium</span></h1>
      <p class="lead">List the gifts you would love. Guests pick one and type their name, so nobody brings the same thing. You see who picked what. Optional, and you can skip this.</p>
      <div class="field"><label for="gift_note">A line above the list</label><textarea id="gift_note" name="gift_note" maxlength="200" rows="2" placeholder="Your blessings are the best gift. If you would like to give something, here are a few things we would love."></textarea></div>
      <div class="field"><span>Quick add</span>
        <div class="chips" id="gift-chips">
          <?php foreach (['Dinner set', 'Mixer grinder', 'Pressure cooker set', 'Air fryer', 'Bedsheet set', 'Microwave oven', 'Coffee maker', 'Wall clock', 'Silver pooja set', 'Honeymoon fund'] as $g): ?><button type="button" data-gift="<?= e($g) ?>"><?= e($g) ?></button><?php endforeach; ?>
        </div>
      </div>
      <div id="gifts"></div>
      <button type="button" class="btn alt small" id="add-gift">Add a gift</button>
      <p class="err" role="alert"></p>
      <div class="nav-btns" style="margin-top:22px"><button type="button" class="btn js-next">Next</button><button type="button" class="btn alt js-back">Back</button></div>
    </section>

    <section class="panel" data-step="5" hidden>
      <?php if ($editing): ?>
        <h1>Save your changes</h1>
        <p class="lead"><?= $editing['status'] === 'paid' ? 'Your shared link updates as soon as you save.' : 'Your preview updates as soon as you save.' ?></p>
      <?php else: ?>
        <h1>See your invite</h1>
        <p class="lead">Your website is saved as soon as you tap below. Add your number if you'd like our help on WhatsApp.</p>
        <div class="field"><label for="phone">Your WhatsApp number <small>(optional)</small></label><input id="phone" name="phone" inputmode="tel" autocomplete="tel" maxlength="15" placeholder="98765 43210"></div>
        <div class="field"><label for="email">Email (optional)</label><input id="email" name="email" type="email" autocomplete="email" maxlength="120" placeholder="you@example.com"><small>For your receipt and edit link.</small></div>
      <?php endif; ?>
      <p class="err" role="alert"></p>
      <div class="nav-btns"><button type="submit" class="btn" id="save"><?= $editing ? 'Save changes' : 'See my invite' ?></button><button type="button" class="btn alt js-back">Back</button></div>
      <?php if (!$editing): ?><p class="note" style="margin-top:20px">Free to preview. Publish free with the Classic or Blush design, or pick a paid plan for more designs and features.</p><?php endif; ?>
    </section>
  </form>

  <aside class="stage" aria-label="Live preview">
    <div class="phone"><iframe id="pv" src="/frame.php" title="Live preview"></iframe></div>
    <button type="button" class="btn alt small js-full">Full screen <svg viewBox="0 0 20 20" aria-hidden="true" width="14" height="14"><path d="M11 3h6v6M17 3l-8 8M8 5H4v11h11v-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
  </aside>
</main>

<button type="button" class="btn prev-fab" id="open-sheet">Preview</button>
<div class="sheet" id="sheet" hidden><div class="sheet-in"><div class="sheet-bar"><b>Preview</b><span class="sheet-acts"><button type="button" class="btn alt small js-full">Full screen <svg viewBox="0 0 20 20" aria-hidden="true" width="14" height="14"><path d="M11 3h6v6M17 3l-8 8M8 5H4v11h11v-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button><button type="button" class="btn small alt" id="close-sheet">Close</button></span></div><iframe id="pv-m" title="Live preview"></iframe></div></div>

<script>window.WL_CFG = <?= json_for_script($cfg) ?>;</script>
<script src="<?= asset('assets/create.js') ?>"></script>
<?php preview_modal(); ?>
<script>fbq('track', 'ViewContent', { content_name: 'Invite builder' });</script>
</body>
</html>
