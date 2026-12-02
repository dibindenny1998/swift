<?php
require __DIR__ . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex');

$slug = (string)($_GET['s'] ?? '');
$inv = preg_match('/^[a-z0-9-]{3,60}$/', $slug) ? find_invite('slug', $slug) : null;
$expired = $inv && invite_expired($inv);
// the couple's own visits (from their private page) carry their secret token: show everything, never count it
$own = $inv && isset($_GET['k']) && is_string($_GET['k']) && hash_equals((string)$inv['token'], $_GET['k']);
// family preview: a draft the couple unlocked, or a link whose plan or trial has ended. It shows with a ribbon and closed RSVP, never a dead page.
$family = $inv && ($inv['status'] !== 'paid' || $expired);
$canShow = $inv && ($own || $inv['status'] === 'paid' || !empty($inv['preview_at']));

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

// family preview: up to PREVIEW_OPENS different people (one cookie each, so the same person can come back). Link previews and the couple don't count.
if ($family && !$own && !is_bot()) {
    $ck = 'wlpv' . (int)$inv['id'];
    if (empty($_COOKIE[$ck])) {
        if ((int)$inv['preview_opens'] >= PREVIEW_OPENS) {
            $dd = invite_data($inv); $first = sorted_events($dd)[0] ?? null;
            site_head(invite_title($dd) . ': invitation coming soon');
            echo '<body class="pv-full"><main class="wrap legal" style="text-align:center;padding-top:80px;max-width:520px">'
                . '<p style="letter-spacing:.2em;text-transform:uppercase;font-size:.75rem;color:#8a6463;margin:0">The wedding of</p>'
                . '<h1 style="margin:10px 0 6px">' . e(invite_title($dd)) . '</h1>'
                . ($first && $first['date'] ? '<p style="font-size:1.1rem;margin:0 0 26px">' . e(date('l, j F Y', strtotime($first['date']))) . '</p>' : '')
                . '<p style="margin:0 auto;max-width:30em">The couple is putting the finishing touches on their invitation. Please check back soon.</p>'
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

$title = invite_title($d) . ' are getting married';
$main = null;
foreach (sorted_events($d) as $ev) { if (preg_match('/wedding|marriage|muhurt|kalyan|vivah|nikah|thali|minnu|matrimony|shaadi/i', $ev['name'])) { $main = $ev; break; } }
$main = $main ?? (sorted_events($d)[0] ?? null);
$desc = $main ? date('l, j F Y', strtotime($main['date'])) . ($main['venue'] ? ', ' . $main['venue'] : '') . '. Tap to open the invitation.' : 'Tap to open the invitation.';
$og = $d['photos'] ? base_url() . $d['photos'][0] : base_url() . asset('assets/og/' . $d['theme'] . '.jpg');
$colors = ['satin' => '#F4E2D6', 'kayal' => '#F4F8FC', 'rosewood' => '#2A0A12', 'terra' => '#F6EEE3', 'olive' => '#F4F5EC', 'indigo' => '#F7F8FC', 'lavender' => '#F1EBF9', 'mehndi' => '#1E4A35', 'mughal' => '#F6EDD8', 'bloom' => '#FBE4E7', 'lumiere' => '#FBF8F3', 'journal' => '#FBF6EE', 'vogue' => '#F7F5F1', 'sage' => '#F6F3EA', 'seal' => '#EFE6D7', 'ink' => '#F7F2EA', 'toile' => '#F8F6F0', 'classic' => '#FBF8F2', 'blush' => '#FBE4E7', 'kasavu' => '#FBF7EC', 'sindoor' => '#6E0B1D', 'marigold' => '#FFF1C9', 'nilavu' => '#0B1533', 'mullappoo' => '#F2F8F3', 'thamara' => '#FADDE3',
    'champagne' => '#FFF8F3', 'noor' => '#0E3B2E', 'chapel' => '#FDFBF6', 'kesar' => '#172C6E', 'gopuram' => '#5E1020', 'velvet' => '#4A0A22',
    'qamar' => '#120E2E', 'grace' => '#DCE6EE', 'mayil' => '#0D4651', 'jaipur' => '#EFB9A8', 'gulmohar' => '#FFF4E6', 'mono' => '#FAFAF7', 'reel' => '#0F0D0C'];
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
<meta name="theme-color" content="<?= $colors[$inv['theme']] ?? '#ffffff' ?>">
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
