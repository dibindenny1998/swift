<?php
/* /real: all couples who agreed to be shown. /real/<key>: the safe copy of one website. */
require __DIR__ . '/lib/bootstrap.php';
$brand = setting('brand');
if (!isset($_GET['k'])) {
    $all = real_couples();
    if (count($all) < REAL_MIN) { header('Location: /designs', true, 302); exit; }
    header('X-Robots-Tag: noindex');
    site_head('Real wedding websites | ' . $brand, 'Wedding websites made by real couples, shown with their permission.', '/assets/og/site.jpg', '', ['path' => '/real', 'noindex' => true]);
    echo '<body>'; site_header();
    echo '<main class="home"><section class="sec real-sec real-all"><div class="wrap"><div class="sec-head"><h1>Real couples, real websites</h1><p>Shown here with their permission.</p></div>' . real_cards($all) . '</div></section></main>';
    site_footer(); echo '</body></html>'; exit;
}
header('X-Robots-Tag: noindex, noimageindex');
header('Cache-Control: no-store');
$row = is_string($_GET['k']) ? real_find($_GET['k']) : null;
if (!$row) { header('Location: /designs', true, 302); exit; }
$d = real_payload($row); $card = isset($_GET['card']);
$who = $d['p1'] . ' & ' . $d['p2'];
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($who) ?> · real wedding website | <?= e($brand) ?></title>
<meta name="robots" content="noindex,noimageindex">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="<?= asset('assets/invite.css') ?>">
<style>html,body{margin:0}.wl-lb-d{display:none!important}
.rbar{position:fixed;left:0;right:0;bottom:0;z-index:60;display:flex;align-items:center;justify-content:center;gap:12px;padding:10px 14px calc(10px + env(safe-area-inset-bottom));background:rgba(255,248,246,.96);color:#4A2A30;font:500 14px/1.3 system-ui,sans-serif;box-shadow:0 -6px 20px -12px rgba(74,42,48,.5)}
.rbar a{background:#8C2346;color:#fff;text-decoration:none;padding:11px 16px;border-radius:99px;font-weight:700;white-space:nowrap}
.wl-body{padding-bottom:74px}body:has(.wl-cover:not(.open)) .rbar{display:none}
<?= $card ? 'html{overflow:hidden}.wl .wl-nav{display:none}.wl-body{padding-bottom:0}' : '' ?></style>
</head>
<body>
<div id="invite"></div>
<?php if (!$card): ?><div class="rbar"><span>A real couple's website, shown with their permission</span><a href="/create?t=<?= e($d['theme']) ?>">Make ours</a></div><?php endif; ?>
<script>window.WL_BG = <?= json_for_script(theme_backdrops()) ?>;</script>
<script src="<?= asset('assets/invite.js') ?>"></script>
<script>WL.render(document.getElementById('invite'), <?= json_for_script($d) ?>, { mode: 'demo', cover: <?= $card ? 'false' : 'true' ?> });</script>
<?php if ($card): ?><script>
// home page card: show the names, glide to the couple's own photos, and come back
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) (function () {
  function photoY() {
    var y = null;
    document.querySelectorAll('#invite img').forEach(function (i) { var r = i.getBoundingClientRect(); if (y === null && i.getAttribute('src').indexOf('/m/') === 0 && r.width > 120 && r.height > 120) y = r.top + scrollY; });
    return y;
  }
  function glide(to) { var from = scrollY, t0 = null; requestAnimationFrame(function f(t) { t0 = t0 || t; var p = Math.min(1, (t - t0) / 1800), e = p < .5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2; scrollTo(0, from + (to - from) * e); if (p < 1) requestAnimationFrame(f); }); }
  setTimeout(function go() {
    var y = photoY(); if (y === null || y < 500) return;  // the photo is already on the first screen
    glide(y - 130); setTimeout(function () { glide(0); setTimeout(go, 5000); }, 6500);
  }, 3500);
})();
</script><?php endif; ?>
</body>
</html>
