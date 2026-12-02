<?php
/* Ad landing for couples who already started: back to their own invitation if this phone remembers it, otherwise to a live design preview. */
require __DIR__ . '/lib/bootstrap.php';
header('X-Robots-Tag: noindex');
$fallback = '/designs?see=' . (preg_match('/^[a-z]{3,20}$/', (string)($_GET['see'] ?? '')) && isset(THEMES[$_GET['see']]) ? $_GET['see'] : 'rosewood');
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Your wedding invitation | <?= e(setting('brand')) ?></title>
<meta name="robots" content="noindex"><?= pixel_snippet(true) ?>
<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#FBF3EF;font:500 16px/1.5 system-ui,sans-serif;color:#5A1420}</style></head>
<body><p>Opening your invitation…</p>
<script>
(function () {
  var q = new URLSearchParams(location.search), get = function (k) { try { return JSON.parse(localStorage.getItem(k)); } catch (e) { return null; } };
  try { if (q.get('utm_source') || q.get('fbclid')) localStorage.setItem('wl_attr', JSON.stringify({ utm_source: q.get('utm_source') || '', utm_campaign: q.get('utm_campaign') || '', fbclid: q.get('fbclid') || '', t: Date.now() })); } catch (e) {}
  var last = get('wl_last');
  setTimeout(function () { location.replace(last && /^[a-f0-9]{32}$/.test(last) ? '/p/' + last : <?= json_encode($fallback) ?>); }, 350);
})();
</script></body></html>
