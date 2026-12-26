<?php
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/ogcard.php';
header('X-Robots-Tag: noindex');

$slug = (string)($_GET['s'] ?? '');
$inv = preg_match('/^[a-z0-9-]{3,60}$/', $slug) ? find_invite('slug', $slug) : null;
$expired = $inv && invite_expired($inv);
// the couple's own visits (from their private page) carry their secret token: show everything, never count it
$own = $inv && isset($_GET['k']) && is_string($_GET['k']) && hash_equals((string)$inv['token'], $_GET['k']);
// family preview: a draft the couple unlocked, or a link whose plan or trial has ended. It shows with a ribbon and closed RSVP, never a dead page.
$family = $inv && ($inv['status'] !== 'paid' || $expired);
$canShow = $inv && ($own || $inv['status'] === 'paid' || !empty($inv['preview_at']) || !empty($inv['peek_at']));

if (!$canShow) {
    http_response_code($inv ? 200 : 404);
    site_head($inv ? 'Coming soon' : 'Invite not found');
    echo '<body><main class="wrap legal" style="text-align:center;padding-top:90px"><h1>'
        . ($inv ? e(invite_title(invite_data($inv))) . '<br><small style="font-size:.55em;font-weight:400">The invitation is on its way.</small>' : 'We could not find this invite.')
        . '</h1><p style="margin:12px auto 28px;max-width:34em">'
        . ($inv ? 'The couple is still getting it ready. Please check back soon.' : 'Check the link you were sent. It may have a typo.')
        . '</p></main></body></html>';
    exit;
}

// before paying: up to open_limit() different people (one cookie each, so the same person can come back). Link previews and the couple don't count.
if (opens_limited($inv) && !$own && !is_bot()) {
    $ck = 'wlpv' . (int)$inv['id'];
    if (empty($_COOKIE[$ck])) {
        if ((int)$inv['preview_opens'] >= open_limit($inv)) {
            $dd = invite_data($inv); $first = sorted_events($dd)[0] ?? null;
            site_head(invite_title($dd) . ': invitation coming soon');
            echo '<body class="pv-full"><main class="wrap legal" style="text-align:center;padding-top:80px;max-width:520px">'
                . '<p style="letter-spacing:.2em;text-transform:uppercase;font-size:.75rem;color:#8a6463;margin:0">The wedding of</p>'
                . '<h1 style="margin:10px 0 6px">' . e(invite_title($dd)) . '</h1>'
                . ($first && $first['date'] ? '<p style="font-size:1.1rem;margin:0 0 26px">' . e(date('l, j F Y', strtotime($first['date']))) . '</p>' : '')
                . '<p style="margin:0 auto;max-width:30em">The couple is putting the finishing touches on their invitation. Please check back soon.</p>'
                . '<a class="wl-sig" href="/?utm_source=invite&amp;utm_campaign=finishing&amp;ref=' . e($inv['slug']) . '" style="margin-top:54px">'
                . '<span class="wl-sig-fan" aria-hidden="true"><i><img src="' . asset('assets/img/designs/kayal.jpg') . '" alt=""></i><i><img src="' . asset('assets/img/designs/mayil.jpg') . '" alt=""></i><i><img src="' . asset('assets/img/designs/rosewood.jpg') . '" alt=""></i></span>'
                . '<svg class="wl-sig-rings" viewBox="0 0 64 32" aria-hidden="true"><circle cx="25" cy="16" r="11"/><circle cx="39" cy="16" r="11"/></svg>'
                . '<small>Crafted by</small><b>' . e(setting('brand')) . '</b><span style="display:block;margin:8px 0 2px;font-size:.95rem;color:#6b5256">Planning your own wedding?</span>'
                . '<span class="wl-sig-cta">Design your own invitation <span aria-hidden="true">&rarr;</span></span></a>'
                . '<link rel="stylesheet" href="' . asset('assets/invite.css') . '"><script>setTimeout(function(){document.querySelector(".wl-sig").classList.add("on")},400)</script>'
                . '</main></body></html>';
            exit;
        }
        db()->prepare('UPDATE invites SET preview_opens = preview_opens + 1 WHERE id = ?')->execute([$inv['id']]);
        setcookie($ck, '1', ['expires' => time() + 86400 * 365, 'path' => '/i/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
    }
}
if (!is_bot() && !$own) {
    try { db()->prepare('UPDATE invites SET views = views + 1 WHERE id = ?')->execute([$inv['id']]); } catch (Throwable $t) {}
}

$d = public_payload($inv, $family ? 'premium' : null);
$lim = $family ? PLAN_LIMITS['premium'] : (PLAN_LIMITS[$inv['plan']] ?? PLAN_LIMITS['premium']);
if ($family) $d['plan'] = 'premium';
$d['photos'] = array_slice($d['photos'], 0, $lim['photos']);
if (!$lim['music']) $d['music'] = '';
if (!$lim['gifts']) { $d['gifts'] = []; $d['gifts_taken'] = []; }
if (!$lim['video']) $d['video'] = '';
$d['brand'] = setting('brand');
$d['domain'] = setting('site_domain');
// small "Make yours" line at the very end: free days and preview always; paid invites only if the couple switched it on
$d['makeYours'] = $family || !empty($inv['trial']) || !empty($inv['show_ref']);
// free days and family preview carry a proper TheWedLink card and a small bar; paying removes both
$d['brandBig'] = $family || !empty($inv['trial']);

$title = invite_title($d) . ' are getting married';
$main = invite_main_event($d);
$desc = $main ? date('l, j F Y', strtotime($main['date'])) . ($main['venue'] ? ', ' . $main['venue'] : '') . '. Tap to open the invitation.' : 'Tap to open the invitation.';
// preview card with their photo, names and date (falls back to the photo for names the card font can't draw)
$og = og_card_drawable($d) ? base_url() . '/og/' . $inv['slug'] . '.jpg?v=' . og_card_key($inv, $d)
    : ($d['photos'] ? base_url() . $d['photos'][0] : base_url() . asset('assets/og/' . $d['theme'] . '.jpg'));

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="robots" content="noindex">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:image" content="<?= e($og) ?>">
<meta property="og:url" content="<?= e(base_url() . '/i/' . $inv['slug']) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="<?= e(theme_bg_color((string)$inv['theme'])) ?>">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="<?= asset('assets/invite.css') ?>">
<style>html,body{margin:0}</style>
</head>
<body>
<div id="invite"></div>
<noscript><p style="padding:40px;text-align:center"><?= e(invite_title($d)) ?>. <?= e($desc) ?></p></noscript>
<script>window.WL_BG = <?= json_for_script(theme_backdrops()) ?>;</script>
<script src="<?= asset('assets/invite.js') ?>"></script>
<script>WL.render(document.getElementById('invite'), <?= json_for_script($d) ?>, { mode: 'live', cover: true, family: <?= $family ? 'true' : 'false' ?> });</script>
</body>
</html>
