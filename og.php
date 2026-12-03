<?php
// The link-preview card for a couple's invite: /og/<slug>.jpg (see lib/ogcard.php)
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/ogcard.php';

$slug = (string)($_GET['s'] ?? '');
$inv = preg_match('/^[a-z0-9-]{3,60}$/', $slug) ? find_invite('slug', $slug) : null;
// same rule as the invite page: only invites that are open to guests
if (!$inv || ($inv['status'] !== 'paid' && empty($inv['preview_at']))) { http_response_code(404); exit; }

$family = $inv['status'] !== 'paid' || invite_expired($inv);
$d = public_payload($inv, $family ? 'premium' : null);
if (!og_card_drawable($d)) {
    // names we can't draw: send the plain photo instead
    header('Location: ' . ($d['photos'][0] ?? asset('assets/og/' . $d['theme'] . '.jpg')), true, 302);
    exit;
}

$key = og_card_key($inv, $d);
$dir = data_dir() . '/og';
$file = $dir . '/' . (int)$inv['id'] . '-' . $key . '.jpg';
if (!is_file($file)) {
    foreach (glob($dir . '/' . (int)$inv['id'] . '-*.jpg') ?: [] as $old) @unlink($old); // older versions of this card
    if (!og_card_render($inv, $d, $file)) {
        header('Location: ' . ($d['photos'][0] ?? asset('assets/og/' . $d['theme'] . '.jpg')), true, 302);
        exit;
    }
}

header('Content-Type: image/jpeg');
header('Content-Length: ' . filesize($file));
header('Cache-Control: public, max-age=86400');
header('X-Robots-Tag: noindex');
readfile($file);
