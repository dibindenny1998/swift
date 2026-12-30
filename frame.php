<?php require __DIR__ . '/lib/bootstrap.php'; header('X-Robots-Tag: noindex');
// opened in its own tab from the design preview: /frame.php?t=<design> shows that design full screen with the sample couple
$solo = preg_replace('/[^a-z]/', '', (string)($_GET['t'] ?? ''));
if ($solo !== '' && !isset(THEMES[$solo])) $solo = '';
$soloCfg = $solo ? ['theme' => $solo, 'tier' => THEMES[$solo]['tier'], 'name' => THEMES[$solo]['name'], 'brand' => setting('brand'), 'domain' => setting('site_domain'), 'video' => setting('demo_video'),
    'photos' => array_values(array_filter([slot_url('demo-1'), slot_url('demo-2'), slot_url('demo-3')])),
    'led' => slot_url((in_array($solo, PHOTO_LED_THEMES, true) ? 'theme-' : 'sample-') . $solo)] : null; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= $solo ? e(THEMES[$solo]['name']) . ' design · sample | ' . e(setting('brand')) : 'Invite preview' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="<?= asset('assets/invite.css') ?>">
<style>html,body{margin:0;background:#fff}html{scrollbar-width:none}body::-webkit-scrollbar{display:none}<?= isset($_GET['mini']) ? '.wl .wl-nav,.wl .wl-smp{display:none}' : '' ?></style>
</head>
<body>
<div id="invite"></div>
<script>window.WL_DOMAIN = <?= json_encode(setting('site_domain'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
<script>window.WL_BG = <?= json_for_script(theme_backdrops()) ?>;</script>
<script src="<?= asset('assets/invite.js') ?>"></script>
<script>
  // Parent pages call window.wlRender(data, opts) once this frame has loaded.
  window.wlRender = function (data, opts) { WL.render(document.getElementById('invite'), data, opts || {}); };
  window.wlScrollTo = function (sec) {
    var el = document.querySelector('[data-sec="' + sec + '"]');
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };
  try { parent.postMessage({ wlFrameReady: true }, location.origin); } catch (e) {}
</script>
<?php if (isset($_GET['own'])): ?>
<script>
(function () {
  // opened from the builder's Full screen button: show the couple's own invite as guests will see it
  var d = null;
  try { d = window.opener && window.opener.wlFullPayload && window.opener.wlFullPayload(); } catch (e) {}
  if (d) { window.wlRender(d, { mode: 'demo', cover: true }); document.title = (d.p1 || '') + ' & ' + (d.p2 || '') + ' · preview'; }
  else document.getElementById('invite').innerHTML = '<div style="min-height:100vh;display:grid;place-items:center;text-align:center;padding:24px;font:16px/1.5 system-ui,sans-serif;color:#4A3B33"><div><p>This preview opens from the builder.</p><p><a href="/create" style="color:#8E2E4A">Back to your invite</a></p></div></div>';
})();
</script>
<?php endif; ?>
<?php if ($solo): ?>
<a class="solo-cta" href="/create?t=<?= e($solo) ?>">Make this with your names</a>
<style>.solo-cta{position:fixed;left:50%;bottom:calc(16px + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:9000;background:rgba(43,30,24,.88);color:#FFF8EE;font:500 14px/1 system-ui,sans-serif;letter-spacing:.02em;padding:14px 22px;border-radius:999px;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,.18);white-space:nowrap;-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);opacity:0;pointer-events:none;transition:opacity .6s ease}.solo-cta.on{opacity:1;pointer-events:auto}</style>
<script src="<?= asset('assets/samples.js') ?>"></script>
<script>
(function () {
  var C = <?= json_for_script($soloCfg) ?>;
  var s = WL_SAMPLES.get(WL_SAMPLES.faith(C.theme)), plan = C.tier === 'free' ? 'free' : 'premium';
  var photos = s.photos && s.photos.length ? s.photos.slice() : (C.photos || []).slice();
  if (C.led && !(s.photos && s.photos.length)) photos.unshift(C.led);
  var d = Object.assign({}, s, { theme: C.theme, plan: plan, brand: C.brand, domain: C.domain, photos: plan === 'free' ? photos.slice(0, 1) : photos,
    video: plan === 'premium' ? (C.video || '') : '', video_kind: 'prewedding',
    gifts: plan === 'premium' ? [{ id: 'g1aaaaaa', name: 'Dinner set' }, { id: 'g2bbbbbb', name: 'Air fryer' }, { id: 'g3cccccc', name: 'Silver pooja set' }] : [] });
  window.wlRender(d, { mode: 'demo', cover: true });
  // the button waits until the invite is open, so it never sits on the opening screen's own button
  var cta = document.querySelector('.solo-cta'), t = setInterval(function () { if (!document.querySelector('.wl-cover:not(.open)')) { cta.classList.add('on'); clearInterval(t); } }, 400);
})();
</script>
<?php endif; ?>
</body>
</html>
