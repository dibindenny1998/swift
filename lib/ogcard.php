<?php
/**
 * Link-preview card for a couple's invite (what WhatsApp shows when the link is shared):
 * their photo, their names, the date and venue, drawn in their design's colours. 1200x630 JPEG, cached per content.
 */

const OG_CARD_VERSION = 3;
const OG_ML = '/[\x{0D00}-\x{0D7F}]/u'; // Malayalam letters

/** Page colour per design (also the browser bar colour on the invite). */
function theme_bg_color(string $theme): string
{
    static $c = ['satin' => '#F4E2D6', 'kayal' => '#F4F8FC', 'kumkum' => '#3A0A12', 'kolam' => '#5C0F17', 'memoir' => '#FBF8F1', 'rosewood' => '#2A0A12', 'terra' => '#F6EEE3', 'olive' => '#F4F5EC', 'indigo' => '#F7F8FC', 'lavender' => '#F1EBF9', 'mehndi' => '#1E4A35', 'mughal' => '#F6EDD8', 'bloom' => '#FBE4E7', 'lumiere' => '#FBF8F3', 'journal' => '#FBF6EE', 'vogue' => '#F7F5F1', 'sage' => '#F6F3EA', 'seal' => '#EFE6D7', 'ink' => '#F7F2EA', 'toile' => '#F8F6F0', 'classic' => '#FBF8F2', 'blush' => '#FBE4E7', 'kasavu' => '#FBF7EC', 'sindoor' => '#6E0B1D', 'marigold' => '#FFF1C9', 'nilavu' => '#0B1533', 'mullappoo' => '#F2F8F3', 'thamara' => '#FADDE3',
        'champagne' => '#FFF8F3', 'noor' => '#0E3B2E', 'chapel' => '#FDFBF6', 'kesar' => '#172C6E', 'gopuram' => '#5E1020', 'velvet' => '#4A0A22',
        'qamar' => '#120E2E', 'grace' => '#DCE6EE', 'mayil' => '#0D4651', 'jaipur' => '#EFB9A8', 'gulmohar' => '#FFF4E6', 'mono' => '#FAFAF7', 'reel' => '#0F0D0C'];
    return $c[$theme] ?? '#FFFFFF';
}

/** The wedding itself if there is one, else the first event. */
function invite_main_event(array $d): ?array
{
    $ev = sorted_events($d);
    foreach ($ev as $e) {
        if (preg_match('/wedding|marriage|muhurt|kalyan|vivah|nikah|thali|minnu|matrimony|shaadi/i', (string)($e['name'] ?? ''))) return $e;
    }
    return $ev[0] ?? null;
}

/** Everything drawn on the card, so a change to any of it makes a new card (and a new URL WhatsApp has not cached). */
function og_card_parts(array $inv, array $d): array
{
    $main = invite_main_event($d);
    return [
        'v' => OG_CARD_VERSION,
        'p1' => trim((string)($d['p1'] ?? '')), 'p2' => trim((string)($d['p2'] ?? '')),
        'date' => $main && $main['date'] ? date('l, j F Y', strtotime($main['date'])) : '',
        'venue' => $main ? trim((string)($main['venue'] ?? '')) : '',
        'photo' => $d['photos'][0] ?? '',
        'theme' => (string)$d['theme'],
    ];
}

function og_card_key(array $inv, array $d): string { return substr(md5(json_encode(og_card_parts($inv, $d))), 0, 10); }

/** Text the card can draw: Latin, plus Malayalam where the server can join its letters. */
function og_supported(string $t): bool
{
    $other = preg_replace('/[\x{20}-\x{24F}\x{2000}-\x{20CF}\x{0D00}-\x{0D7F}\x{200C}\x{200D}]/u', '', $t);
    if ($other !== '') return false;
    return !preg_match(OG_ML, $t) || og_can_shape();
}

/** Malayalam needs shaping (joined letters and vowel signs): ImageMagick with raqm does it, GD alone does not. */
function og_can_shape(): bool
{
    static $ok = null;
    if ($ok === null) {
        $ok = false;
        try { $ok = class_exists('Imagick') && str_contains((string)(Imagick::getConfigureOptions()['DELEGATES'] ?? ''), 'raqm'); } catch (Throwable $e) {}
    }
    return $ok;
}

/** Names in a script the card can't draw fall back to the plain photo preview. */
function og_card_drawable(array $d): bool
{
    $txt = ($d['p1'] ?? '') . ($d['p2'] ?? '');
    return trim($txt) !== '' && og_supported($txt);
}

function og_hex(GdImage $im, string $hex, int $alpha = 0): int
{
    $h = ltrim($hex, '#');
    return imagecolorallocatealpha($im, hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2)), $alpha);
}

function og_lum(string $hex): float
{
    $h = ltrim($hex, '#');
    return (0.299 * hexdec(substr($h, 0, 2)) + 0.587 * hexdec(substr($h, 2, 2)) + 0.114 * hexdec(substr($h, 4, 2))) / 255;
}

/** Malayalam text drawn by ImageMagick: [GD image with alpha, ink width, baseline from the top]. Cached per call. */
function og_shaped(string $text, float $size, string $hex): ?array
{
    static $cache = [];
    $k = $text . '|' . $size . '|' . $hex;
    if (isset($cache[$k])) return $cache[$k];
    try {
        $dr = new ImagickDraw();
        $dr->setFont(dirname(__DIR__) . '/assets/fonts/malayalam-semibold.ttf');
        $dr->setFontSize($size * 96 / 72); // GD sizes are points at 96 dpi
        $dr->setFillColor('#' . ltrim($hex, '#'));
        $dr->setTextAntialias(true);
        $m = new Imagick();
        $fm = $m->queryFontMetrics($dr, $text);
        $pad = (int)ceil($size);
        $w = (int)ceil($fm['textWidth'] * 1.25) + 2 * $pad; $h = (int)ceil($fm['ascender'] - $fm['descender']) + 2 * $pad;
        $m->newImage($w, $h, new ImagickPixel('transparent'));
        $m->setImageFormat('png');
        $base = $pad + $fm['ascender'];
        $m->annotateImage($dr, $pad, $base, 0, $text);
        $m->trimImage(0);
        $pg = $m->getImagePage();
        $img = imagecreatefromstring($m->getImageBlob());
        if (!$img) return $cache[$k] = null;
        imagesavealpha($img, true);
        return $cache[$k] = [$img, imagesx($img), $base - $pg['y']];
    } catch (Throwable $e) {
        return $cache[$k] = null;
    }
}

function og_width(float $size, string $font, string $text, float $track = 0): float
{
    if (preg_match(OG_ML, $text) && ($r = og_shaped($text, $size, '#000000'))) return $r[1];
    $b = imagettfbbox($size, 0, $font, $text);
    return ($b[2] - $b[0]) + $track * max(0, mb_strlen($text) - 1);
}

/** Text centred on $cx at baseline $y; $track adds letter spacing (for small caps lines). Malayalam goes through og_shaped. */
function og_text(GdImage $im, float $size, string $font, string $hex, float $cx, float $y, string $text, float $track = 0): void
{
    if (preg_match(OG_ML, $text)) {
        if ($r = og_shaped($text, $size, $hex)) {
            imagealphablending($im, true);
            imagecopy($im, $r[0], (int)round($cx - $r[1] / 2), (int)round($y - $r[2]), 0, 0, $r[1], imagesy($r[0]));
        }
        return;
    }
    $color = og_hex($im, $hex);
    if ($track <= 0) {
        imagettftext($im, $size, 0, (int)round($cx - og_width($size, $font, $text) / 2), (int)$y, $color, $font, $text);
        return;
    }
    $x = $cx - og_width($size, $font, $text, $track) / 2;
    foreach (mb_str_split($text) as $ch) {
        imagettftext($im, $size, 0, (int)round($x), (int)$y, $color, $font, $ch);
        $x += og_width($size, $font, $ch) + $track;
    }
}

function og_fit(string $text, string $font, float $max, float $from, float $min): float
{
    for ($s = $from; $s > $min; $s -= 2) if (og_width($s, $font, $text) <= $max) return $s;
    return $min;
}

function og_clip(string $text, string $font, float $size, float $max): string
{
    if (og_width($size, $font, $text) <= $max) return $text;
    while (mb_strlen($text) > 3 && og_width($size, $font, $text . '…') > $max) $text = mb_substr($text, 0, -1);
    return rtrim($text, " ,") . '…';
}

/** Draw the card to $out. Returns false if it could not be made (the caller falls back to the photo). */
function og_card_render(array $inv, array $d, string $out): bool
{
    if (!function_exists('imagettftext')) return false;
    $p = og_card_parts($inv, $d);
    $serif = dirname(__DIR__) . '/assets/fonts/cormorant-bold.ttf';
    $sans = dirname(__DIR__) . '/assets/fonts/jost-medium.ttf';
    $W = 1200; $H = 630; $PW = 500; // photo panel width

    $bgHex = theme_bg_color($p['theme']);
    $dark = og_lum($bgHex) < 0.45;
    $im = imagecreatetruecolor($W, $H);
    imagefilledrectangle($im, 0, 0, $W, $H, og_hex($im, $bgHex));
    $inkHex = $dark ? '#FBF3E4' : '#3A1E24';
    $softHex = $dark ? '#E9DCC8' : '#6B4A4F';
    $goldHex = $dark ? '#E8C77A' : '#A87A2E';
    $gold = og_hex($im, $goldHex);

    // left: the couple's first photo, or the design itself
    $src = null;
    if ($p['photo'] !== '') {
        $f = data_dir() . '/uploads/' . (int)$inv['id'] . '/' . basename($p['photo']);
        if (is_file($f)) $src = @imagecreatefromstring((string)file_get_contents($f));
    }
    // no photo: never borrow a design preview here, those show sample couples' names and faces
    if ($src) {
        $sw = imagesx($src); $sh = imagesy($src);
        $scale = max($PW / $sw, $H / $sh);
        $cw = (int)round($PW / $scale); $ch = (int)round($H / $scale);
        $sx = (int)round(($sw - $cw) / 2);
        $sy = $sh > $sw ? (int)round(($sh - $ch) * 0.25) : (int)round(($sh - $ch) / 2); // portraits: keep faces, which sit high
        imagecopyresampled($im, $src, 0, 0, $sx, $sy, $PW, $H, $cw, $ch);
        imagedestroy($src);
        // soft fade from the photo into the page colour
        $base = ltrim($bgHex, '#');
        for ($i = 0; $i < 90; $i++) {
            $a = (int)round(127 - 127 * ($i / 89) ** 1.6);
            imagefilledrectangle($im, $PW - 90 + $i, 0, $PW - 90 + $i, $H, og_hex($im, $base, $a));
        }
    } else {
        $PW = 0;
        // a simple double gold frame instead
        imagesetthickness($im, 2);
        imagerectangle($im, 34, 34, $W - 35, $H - 35, $gold);
        imagesetthickness($im, 1);
        imagerectangle($im, 46, 46, $W - 47, $H - 47, $gold);
    }

    // right: names, date, venue
    $cx = $PW + ($W - $PW) / 2;
    $max = $W - $PW - ($PW ? 120 : 220);
    og_text($im, 17, $sans, $goldHex, $cx, 150, 'THE WEDDING OF', 6);

    $one = $p['p1'] && $p['p2'] ? $p['p1'] . ' & ' . $p['p2'] : ($p['p1'] ?: $p['p2']);
    $big = preg_match(OG_ML, $one) ? 0.72 : 1; // Malayalam letters stand taller than Cormorant's
    $s1 = og_fit($one, $serif, $max, 84 * $big, 30 * $big);
    if ($s1 >= 60 * $big || !($p['p1'] && $p['p2'])) {
        og_text($im, $s1, $serif, $inkHex, $cx, 290, $one);
        $y = 290;
    } else {
        $s2 = min(og_fit($p['p1'], $serif, $max, 76 * $big, 30 * $big), og_fit($p['p2'], $serif, $max, 76 * $big, 30 * $big));
        og_text($im, $s2, $serif, $inkHex, $cx, 235, $p['p1']);
        og_text($im, 44, $serif, $goldHex, $cx, 290, '&');
        og_text($im, $s2, $serif, $inkHex, $cx, 360, $p['p2']);
        $y = 360;
    }

    // small ornament: line, diamond, line
    $oy = $y + 45;
    imagesetthickness($im, 2);
    imageline($im, (int)($cx - 90), $oy, (int)($cx - 14), $oy, $gold);
    imageline($im, (int)($cx + 14), $oy, (int)($cx + 90), $oy, $gold);
    imagefilledpolygon($im, [(int)$cx, $oy - 7, (int)$cx + 7, $oy, (int)$cx, $oy + 7, (int)$cx - 7, $oy], $gold);

    if ($p['date']) og_text($im, 27, $sans, $inkHex, $cx, $oy + 62, $p['date']);
    if ($p['venue'] && og_supported($p['venue'])) og_text($im, preg_match(OG_ML, $p['venue']) ? 20 : 22, $sans, $softHex, $cx, $oy + 104, og_clip($p['venue'], $sans, preg_match(OG_ML, $p['venue']) ? 20 : 22, $max));

    // the nudge to open it
    $label = 'Tap to open the invitation';
    $lw = og_width(19, $sans, $label, 1.5);
    $bx = (int)round($cx - $lw / 2 - 30); $bw = (int)round($lw + 60); $by = $H - 92;
    imagefilledrectangle($im, $bx + 24, $by, $bx + $bw - 24, $by + 50, $gold);
    imagefilledellipse($im, $bx + 25, $by + 25, 50, 51, $gold);
    imagefilledellipse($im, $bx + $bw - 25, $by + 25, 50, 51, $gold);
    og_text($im, 19, $sans, $dark ? '#1C1410' : '#FFFFFF', $cx, $by + 33, $label, 1.5);

    $dir = dirname($out);
    if (!is_dir($dir)) @mkdir($dir, 0750, true);
    $ok = imagejpeg($im, $out . '.tmp', 86) && rename($out . '.tmp', $out);
    imagedestroy($im);
    return $ok;
}
