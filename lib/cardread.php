<?php
/* "Upload your wedding card": read a photo or PDF of a printed invitation with Claude and
   return the details in the shape the Create form uses. The file is only read, never kept. */

const CARD_MODEL = 'claude-opus-5-5';
const CARD_MAX_BYTES = 10 * 1024 * 1024;

function card_read_on(): bool { return setting('anthropic_key') !== '' && function_exists('curl_init'); }

function card_schema_db(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS card_reads (
        id INTEGER PRIMARY KEY AUTOINCREMENT, ip TEXT, kind TEXT, ok INTEGER NOT NULL DEFAULT 0,
        tokens_in INTEGER NOT NULL DEFAULT 0, tokens_out INTEGER NOT NULL DEFAULT 0, error TEXT, created_at TEXT NOT NULL)");
}

/** The upload as an API content block: images shrunk to 1600px JPEG, PDFs passed as they are. */
function card_block(array $f): ?array
{
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK || $f['size'] > CARD_MAX_BYTES || $f['size'] < 500) return null;
    $mime = function_exists('finfo_open') ? (string)finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']) : '';
    if ($mime === 'application/pdf') {
        return ['type' => 'document', 'source' => ['type' => 'base64', 'media_type' => 'application/pdf', 'data' => base64_encode((string)file_get_contents($f['tmp_name']))]];
    }
    if (!preg_match('#^image/(jpeg|png|webp|gif)$#', $mime)) return null;
    $img = @imagecreatefromstring((string)file_get_contents($f['tmp_name']));
    if (!$img) return null;
    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $o = (int)(@exif_read_data($f['tmp_name'])['Orientation'] ?? 1);
        if ($o === 3) $img = imagerotate($img, 180, 0); elseif ($o === 6) $img = imagerotate($img, -90, 0); elseif ($o === 8) $img = imagerotate($img, 90, 0);
    }
    $w = imagesx($img); $h = imagesy($img); $s = min(1, 1600 / max($w, $h));
    if ($s < 1) {
        $dst = imagecreatetruecolor((int)round($w * $s), (int)round($h * $s));
        imagecopyresampled($dst, $img, 0, 0, 0, 0, imagesx($dst), imagesy($dst), $w, $h);
        imagedestroy($img); $img = $dst;
    }
    ob_start(); imagejpeg($img, null, 85); $jpg = (string)ob_get_clean(); imagedestroy($img);
    return ['type' => 'image', 'source' => ['type' => 'base64', 'media_type' => 'image/jpeg', 'data' => base64_encode($jpg)]];
}

function card_json_schema(): array
{
    $s = ['type' => 'string'];
    $ev = ['type' => 'object', 'additionalProperties' => false, 'required' => ['name', 'date', 'time', 'venue', 'address'],
        'properties' => ['name' => $s, 'date' => $s, 'time' => $s, 'venue' => $s, 'address' => $s]];
    $props = ['is_card' => ['type' => 'boolean'], 'lang' => ['type' => 'string', 'enum' => ['en', 'ml', 'both']], 'events' => ['type' => 'array', 'items' => $ev]];
    foreach (['p1', 'p2', 'p1_family', 'p2_family', 'about_p1', 'about_p2', 'intro', 'line', 'closing', 'contact_name', 'contact_phone'] as $k) $props[$k] = $s;
    return ['type' => 'object', 'additionalProperties' => false, 'required' => array_keys($props), 'properties' => $props];
}

function card_prompt(): string
{
    return "This is a photo or PDF of a printed wedding invitation, usually from Kerala (Hindu, Christian or Muslim). "
        . "Fill in the fields for a wedding website form from what is printed on it. Copy text, don't invent it: leave a field as an empty string if the card doesn't show it.\n\n"
        . "- p1, p2: the two people getting married, in the order the card names them. Full names as printed, without titles like Mr, Dr or Er.\n"
        . "- p1_family, p2_family: each person's parents line, e.g. \"Son of Rajan & Latha Menon, Thrissur\" or \"D/o Mr. X and Mrs. Y, Kannur\". Keep house name and place if printed. Under 160 characters.\n"
        . "- about_p1, about_p2: other lines about that person only if printed, such as \"Grandson of ...\". Otherwise empty.\n"
        . "- intro: the short line above the names (e.g. \"With the blessings of the Almighty\", \"Together with their families\"). Under 80 characters.\n"
        . "- line: the line below the names (e.g. \"request the pleasure of your company at the wedding\"). Under 100 characters.\n"
        . "- closing: a closing blessing or welcome line, if any. Under 120 characters.\n"
        . "- contact_name, contact_phone: the first RSVP or contact person and number printed. Phone as digits only.\n"
        . "- events: one item per function on the card (Wedding, Nikah, Holy Matrimony, Muhurtham, Reception, Mehendi, Haldi, Engagement, Betrothal...). "
        . "date as YYYY-MM-DD; if the year is missing, use the next such date after " . date('Y-m-d') . ". time as 24-hour HH:MM (\"11.30 am\" is 11:30); empty if not printed. "
        . "venue is the hall, church, mosque, temple or auditorium name (under 80 characters); address is the rest of the location (under 160 characters).\n"
        . "- lang: \"ml\" if the card is only in Malayalam, \"both\" if it has Malayalam and English, otherwise \"en\".\n"
        . "- If a card has the same details in Malayalam and English, use the English text. If only Malayalam, copy the Malayalam text.\n"
        . "- is_card: false if this is not a wedding or engagement invitation at all; then leave everything else empty.";
}

/** Sends one request. Returns [http code, decoded body]. */
function card_call(array $body, bool $fallback): array
{
    $h = ['content-type: application/json', 'x-api-key: ' . setting('anthropic_key'), 'anthropic-version: 2026-10-21'];
    if ($fallback) { $h[] = 'anthropic-beta: server-side-fallback-2026-07-01'; $body['fallbacks'] = 'default'; }
    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_HTTPHEADER => $h,
        CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE), CURLOPT_TIMEOUT => 100, CURLOPT_CONNECTTIMEOUT => 10]);
    $raw = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE); curl_close($ch);
    return [$code, is_string($raw) ? (json_decode($raw, true) ?: []) : []];
}

/** Reads the card. Returns ['ok' => true, 'data' => [...]] or ['ok' => false, 'error' => text for the couple, 'why' => log text]. */
function card_read(array $block): array
{
    @set_time_limit(120);
    $body = ['model' => CARD_MODEL, 'max_tokens' => 8000,
        'output_config' => ['effort' => 'low', 'format' => ['type' => 'json_schema', 'schema' => card_json_schema()]],
        'messages' => [['role' => 'user', 'content' => [$block, ['type' => 'text', 'text' => card_prompt()]]]]];
    [$code, $r] = card_call($body, true);
    // if the fallback option is ever refused, ask again without it
    if ($code === 400 && stripos((string)($r['error']['message'] ?? ''), 'fallback') !== false) [$code, $r] = card_call($body, false);
    $use = ['in' => (int)($r['usage']['input_tokens'] ?? 0), 'out' => (int)($r['usage']['output_tokens'] ?? 0)];
    $busy = "We couldn't read your card right now. Please type your details, or try again in a minute.";
    if ($code !== 200) return ['ok' => false, 'error' => $busy, 'why' => 'http ' . $code . ': ' . mb_substr((string)($r['error']['message'] ?? ''), 0, 200), 'use' => $use];
    if (($r['stop_reason'] ?? '') !== 'end_turn') return ['ok' => false, 'error' => $busy, 'why' => 'stop ' . ($r['stop_reason'] ?? '?'), 'use' => $use];
    $text = '';
    foreach (($r['content'] ?? []) as $b) if (($b['type'] ?? '') === 'text') $text .= $b['text'];
    $d = json_decode($text, true);
    if (!is_array($d)) return ['ok' => false, 'error' => $busy, 'why' => 'bad json', 'use' => $use];
    if (empty($d['is_card'])) return ['ok' => false, 'error' => "This doesn't look like a wedding card. Try a clear photo of the front of the card.", 'why' => 'not a card', 'use' => $use];

    $cut = fn($v, $n) => mb_substr(trim((string)$v), 0, $n);
    $out = [];
    foreach (['p1' => 40, 'p2' => 40, 'p1_family' => 160, 'p2_family' => 160, 'about_p1' => 400, 'about_p2' => 400, 'intro' => 80, 'line' => 100, 'closing' => 120, 'contact_name' => 40] as $k => $n) $out[$k] = $cut($d[$k] ?? '', $n);
    $out['contact_phone'] = substr(preg_replace('/[^\d+]/', '', (string)($d['contact_phone'] ?? '')) ?? '', 0, 15);
    $out['lang'] = in_array($d['lang'] ?? '', ['en', 'ml', 'both'], true) ? $d['lang'] : 'en';
    $out['events'] = [];
    foreach (array_slice(is_array($d['events'] ?? null) ? $d['events'] : [], 0, 6) as $ev) {
        if (!is_array($ev)) continue;
        $date = (string)($ev['date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !checkdate((int)substr($date, 5, 2), (int)substr($date, 8, 2), (int)substr($date, 0, 4))) $date = '';
        $time = preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string)($ev['time'] ?? '')) ? $ev['time'] : '';
        $out['events'][] = ['name' => $cut($ev['name'] ?? '', 40) ?: 'Wedding', 'date' => $date, 'time' => $time,
            'venue' => $cut($ev['venue'] ?? '', 80), 'address' => $cut($ev['address'] ?? '', 160), 'map' => ''];
    }
    if ($out['p1'] === '' && $out['p2'] === '' && !$out['events']) return ['ok' => false, 'error' => "We couldn't find the names or dates on this card. Try a clearer photo, or type them in.", 'why' => 'empty', 'use' => $use];
    return ['ok' => true, 'data' => $out, 'use' => $use];
}
