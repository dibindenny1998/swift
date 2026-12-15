<?php
require __DIR__ . '/lib/bootstrap.php';
require __DIR__ . '/lib/cardread.php';
require __DIR__ . '/lib/venueart.php';

$a = $_GET['a'] ?? '';
if ($a === 'health') {
    $ok = true; $info = ['php' => PHP_VERSION, 'sqlite' => extension_loaded('pdo_sqlite'), 'gd' => extension_loaded('gd'), 'curl' => extension_loaded('curl')];
    try { db()->query('SELECT 1'); $info['db'] = true; } catch (Throwable $t) { $info['db'] = false; $ok = false; }
    $info['outside_webroot'] = str_ends_with(data_dir(), 'wedlink-data');
    $info['payments_live'] = payments_live();
    json_out(['ok' => $ok] + $info);
}
if ($a === 'trial_ics') {
    // a calendar reminder the couple adds themselves: a day before their free days end, with the link to keep it live
    $inv = find_invite('token', (string)($_GET['t'] ?? ''));
    if (!$inv || empty($inv['trial']) || empty($inv['expires_at'])) { http_response_code(404); exit('Not found'); }
    [$at, $title, $body] = trial_reminder_parts($inv);
    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="wedding-invite-reminder.ics"');
    $esc = fn($s) => str_replace(["\\", ';', ',', "\n"], ['\\\\', '\\;', '\\,', '\\n'], $s);
    echo "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//TheWedLink//Reminder//EN\r\nBEGIN:VEVENT\r\n"
        . 'UID:trial-' . (int)$inv['id'] . '@' . ($_SERVER['HTTP_HOST'] ?? 'thewedlink.in') . "\r\n"
        . 'DTSTAMP:' . gmdate('Ymd\THis\Z') . "\r\nDTSTART:" . gmdate('Ymd\THis\Z', $at) . "\r\nDTEND:" . gmdate('Ymd\THis\Z', $at + 900) . "\r\n"
        . 'SUMMARY:' . $esc($title) . "\r\nDESCRIPTION:" . $esc($body) . "\r\nURL:" . base_url() . '/p/' . $inv['token'] . "\r\n"
        . "BEGIN:VALARM\r\nACTION:DISPLAY\r\nDESCRIPTION:" . $esc($title) . "\r\nTRIGGER:PT0M\r\nEND:VALARM\r\nEND:VEVENT\r\nEND:VCALENDAR\r\n";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'error' => 'Use POST.'], 405);

function body_json(): array
{
    $j = json_decode((string)file_get_contents('php://input'), true);
    return is_array($j) ? $j : [];
}
function clip($v, int $max): string
{
    $s = is_scalar($v) ? (string)$v : '';
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s) ?? '';
    return mb_substr(trim($s), 0, $max);
}
function sanitize_data(array $r): array
{
    $d = [];
    foreach (['p1' => 40, 'p2' => 40, 'p1_family' => 160, 'p2_family' => 160, 'intro' => 80, 'line' => 100, 'message' => 500, 'closing' => 120, 'contact_name' => 40, 'about_p1' => 400, 'about_p2' => 400, 'story' => 1200, 'notes' => 500, 'dress' => 300, 'dress_colors' => 120] as $k => $max) {
        $d[$k] = clip($r[$k] ?? '', $max);
    }
    $d['contact_phone'] = substr(preg_replace('/[^\d+]/', '', (string)($r['contact_phone'] ?? '')) ?? '', 0, 15);
    $d['events'] = [];
    foreach (array_slice(is_array($r['events'] ?? null) ? $r['events'] : [], 0, 6) as $ev) {
        if (!is_array($ev)) continue;
        $date = (string)($ev['date'] ?? '');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !checkdate((int)substr($date, 5, 2), (int)substr($date, 8, 2), (int)substr($date, 0, 4))) continue;
        $time = preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string)($ev['time'] ?? '')) ? $ev['time'] : '';
        $map = clip($ev['map'] ?? '', 300);
        if ($map !== '' && !preg_match('#^https://(maps\.app\.goo\.gl|goo\.gl|g\.co|(www\.|maps\.)?google\.[a-z.]{2,8})/#i', $map)) $map = '';
        $d['events'][] = ['name' => clip($ev['name'] ?? '', 40) ?: 'Wedding', 'date' => $date, 'time' => $time,
            'venue' => clip($ev['venue'] ?? '', 80), 'address' => clip($ev['address'] ?? '', 160), 'map' => $map];
    }
    // one video: YouTube, Vimeo or Google Drive (Premium)
    $v = clip($r['video'] ?? '', 300);
    if ($v !== '' && !preg_match('#^https://(www\.|m\.|player\.)?(youtube\.com|youtu\.be|vimeo\.com|drive\.google\.com)/#i', $v)) $v = '';
    $d['video'] = $v;
    $d['video_kind'] = in_array($r['video_kind'] ?? '', ['prewedding', 'wishes', 'story'], true) ? $r['video_kind'] : 'prewedding';
    $d['lang'] = preg_match('/^(en|ml|both|(both-)?(ta|te|hi|kn|ml))$/', (string)($r['lang'] ?? '')) ? $r['lang'] : 'en';
    $d['gift_note'] = clip($r['gift_note'] ?? '', 200);
    $d['gifts'] = [];
    $seen = [];
    foreach (array_slice(is_array($r['gifts'] ?? null) ? $r['gifts'] : [], 0, MAX_GIFTS) as $g) {
        if (!is_array($g)) continue;
        $name = clip($g['name'] ?? '', 60);
        if ($name === '') continue;
        $id = preg_match('/^[a-z0-9]{6,12}$/', (string)($g['id'] ?? '')) ? (string)$g['id'] : substr(rand_hex(5), 0, 8);
        if (isset($seen[$id])) $id = substr(rand_hex(5), 0, 8);
        $seen[$id] = true;
        $link = clip($g['link'] ?? '', 300);
        if ($link !== '' && !preg_match('#^https://[a-z0-9.-]+\.[a-z]{2,}(/|$)#i', $link)) $link = '';
        $d['gifts'][] = ['id' => $id, 'name' => $name, 'note' => clip($g['note'] ?? '', 120), 'link' => $link];
    }
    return $d;
}
function design_error(string $theme): string
{
    return THEMES[$theme]['name'] . ' is a ' . TIER_NAMES[theme_tier($theme)] . ' design. Pick another design or upgrade your plan.';
}
function save_image(array $f, string $dir): ?string
{
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK || $f['size'] > 12 * 1024 * 1024) return null;
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP, IMAGETYPE_GIF], true)) return null;
    if ($info[0] * $info[1] > 40000000) return null;
    $img = @imagecreatefromstring((string)file_get_contents($f['tmp_name']));
    if (!$img) return null;
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $o = (int)(@exif_read_data($f['tmp_name'])['Orientation'] ?? 1);
        if ($o === 3) $img = imagerotate($img, 180, 0);
        elseif ($o === 6) $img = imagerotate($img, -90, 0);
        elseif ($o === 8) $img = imagerotate($img, 90, 0);
    }
    $w = imagesx($img); $h = imagesy($img);
    $s = min(1, 1600 / max($w, $h));
    if ($s < 1) {
        $nw = (int)round($w * $s); $nh = (int)round($h * $s);
        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img); $img = $dst;
    } elseif ($info[2] !== IMAGETYPE_JPEG) {
        $dst = imagecreatetruecolor($w, $h);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopy($dst, $img, 0, 0, 0, 0, $w, $h);
        imagedestroy($img); $img = $dst;
    }
    $name = rand_hex(8) . '.jpg';
    $ok = imagejpeg($img, $dir . '/' . $name, 82);
    imagedestroy($img);
    return $ok ? $name : null;
}
function save_music(array $f, string $dir): ?string
{
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK || $f['size'] > 10 * 1024 * 1024 || $f['size'] < 1000) return null;
    $ext = strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['mp3', 'm4a', 'aac', 'mp4'], true)) return null;
    $mime = function_exists('finfo_open') ? (string)finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']) : 'audio/mpeg';
    if (!preg_match('#^(audio/|video/mp4|application/octet-stream)#', $mime)) return null;
    $name = rand_hex(8) . '.' . ($ext === 'mp3' ? 'mp3' : 'm4a');
    return move_uploaded_file($f['tmp_name'], $dir . '/' . $name) ? $name : null;
}
function client_ip(): string { return substr((string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? ''), 0, 64); }

try {
    switch ($a) {

    case 'save': {
        $raw = json_decode((string)($_POST['data'] ?? ''), true);
        if (!is_array($raw)) json_out(['ok' => false, 'error' => 'Something was missing. Refresh and try again.'], 400);
        $d = sanitize_data($raw);
        $theme = isset(THEMES[$raw['theme'] ?? '']) ? $raw['theme'] : 'kasavu';
        if ($d['p1'] === '' || $d['p2'] === '') json_out(['ok' => false, 'error' => 'Add both names.'], 422);
        if (!$d['events']) json_out(['ok' => false, 'error' => 'Add a date for at least one event.'], 422);

        $inv = null;
        if (!empty($_POST['token'])) {
            $inv = find_invite('token', (string)$_POST['token']);
            if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        }
        $pdo = db();
        if (!$inv) {
            $phone = normalize_phone((string)($_POST['phone'] ?? ''));
            if ($phone !== '' && strlen($phone) !== 10) json_out(['ok' => false, 'error' => 'Enter a 10-digit mobile number, or leave it empty.'], 422);
            $email = clip($_POST['email'] ?? '', 120);
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $email = '';
            $ip = client_ip();
            $st = $pdo->prepare("SELECT COUNT(*) FROM invites WHERE ip = ? AND created_at > ?");
            $st->execute([$ip, date('Y-m-d H:i:s', time() - 3600)]);
            if ((int)$st->fetchColumn() >= 25) json_out(['ok' => false, 'error' => 'Too many invites from this connection. Try again in an hour.'], 429);

            $base = slugify($d['p1'] . '-' . $d['p2']) ?: 'invite';
            $base = substr($base, 0, 40);
            // the cleanest link first (arjun-meera); a short code is added only if that name is taken
            $slug = $base;
            while (find_invite('slug', $slug)) $slug = $base . '-' . substr(base_convert(rand_hex(4), 16, 36), 0, 4);
            $token = rand_hex(16);
            $pdo->prepare("INSERT INTO invites (slug, token, theme, data, phone, email, utm_source, utm_campaign, fbclid, fbp, user_agent, ip, created_at, updated_at)
                           VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
                ->execute([$slug, $token, $theme, '{}', $phone, $email, clip($_POST['utm_source'] ?? '', 80), clip($_POST['utm_campaign'] ?? '', 120),
                    clip($_POST['fbclid'] ?? '', 300), clip($_POST['fbp'] ?? '', 120), clip($_SERVER['HTTP_USER_AGENT'] ?? '', 300), $ip, now(), now()]);
            $inv = find_invite('token', $token);
            attach_to_user('invites', (int)$inv['id']);
            $leadId = 'lead_' . $inv['id'];
            capi_send($inv, 'Lead', ['content_name' => 'Invite preview'], $leadId);
            // who sent them: the couple whose link they came from
            $ref = (string)($_COOKIE['wl_ref'] ?? '');
            if ($ref !== '' && ($by = find_invite('slug', $ref)) && $by['status'] === 'paid' && (int)$by['id'] !== (int)$inv['id'] && $by['phone'] !== $phone) {
                $pdo->prepare('UPDATE invites SET referred_by = ? WHERE id = ?')->execute([$by['id'], $inv['id']]);
                $inv['referred_by'] = $by['id'];
            }
            // or the partner whose link they came from
            if (($pp = partner_from_cookie()) && partner_attach($inv, $pp)) $inv['partner_id'] = $pp['id'];
        }
        if ($inv['status'] === 'paid' && !theme_allowed($theme, $inv['plan'])) json_out(['ok' => false, 'error' => design_error($theme)], 422);
        $prev = invite_data($inv);
        $dir = data_dir() . '/uploads/' . (int)$inv['id'];
        if (!is_dir($dir)) @mkdir($dir, 0750, true);

        // photos, in the order the couple arranged them
        $order = json_decode((string)($_POST['photo_order'] ?? '[]'), true);
        $oldPhotos = $prev['photos'] ?? [];
        $photos = [];
        foreach (array_slice(is_array($order) ? $order : [], 0, 15) as $o) {
            if (!is_string($o)) continue;
            if (str_starts_with($o, 'old:')) {
                $n = substr($o, 4);
                if (in_array($n, $oldPhotos, true)) $photos[] = $n;
            } elseif (preg_match('/^new:(\d{1,2})$/', $o, $m) && isset($_FILES['photo_' . $m[1]])) {
                $n = save_image($_FILES['photo_' . $m[1]], $dir);
                if ($n) $photos[] = $n;
            }
        }
        foreach (array_diff($oldPhotos, $photos) as $gone) @unlink($dir . '/' . basename($gone));
        $d['photos'] = $photos;

        $oldMusic = $prev['music'] ?? '';
        if (isset($_FILES['music'])) {
            $n = save_music($_FILES['music'], $dir);
            if (!$n) json_out(['ok' => false, 'error' => 'That song could not be used. Upload an MP3 or M4A under 10 MB.'], 422);
            if ($oldMusic) @unlink($dir . '/' . basename($oldMusic));
            $d['music'] = $n;
            $d['music_label'] = clip($_POST['music_label'] ?? '', 40);
        } elseif (($_POST['music_keep'] ?? '0') === '1' && $oldMusic) {
            $d['music'] = $oldMusic;
            $d['music_label'] = $prev['music_label'] ?? '';
        } elseif ($oldMusic) {
            @unlink($dir . '/' . basename($oldMusic));
        }

        // the venue painting, made earlier by paint_venue and sent back with the save (free on every plan)
        $oldArt = $prev['venue_art'] ?? '';
        if (isset($_FILES['venue_art'])) {
            $n = save_image($_FILES['venue_art'], $dir);
            if ($n) { if ($oldArt) @unlink($dir . '/' . basename($oldArt)); $d['venue_art'] = $n; }
            elseif ($oldArt) $d['venue_art'] = $oldArt;
        } elseif (($_POST['venue_keep'] ?? '0') === '1' && $oldArt) {
            $d['venue_art'] = $oldArt;
        } elseif ($oldArt) {
            @unlink($dir . '/' . basename($oldArt));
        }

        $pdo->prepare('UPDATE invites SET data = ?, theme = ?, updated_at = ? WHERE id = ?')
            ->execute([json_encode($d, JSON_UNESCAPED_UNICODE), $theme, now(), $inv['id']]);
        $keep = array_column($d['gifts'], 'id');
        foreach (gift_claims((int)$inv['id']) as $c) {
            if (!in_array($c['gift_id'], $keep, true)) $pdo->prepare('DELETE FROM gift_claims WHERE id = ?')->execute([$c['id']]);
        }
        json_out(['ok' => true, 'token' => $inv['token']] + (isset($leadId) ? ['eid' => $leadId] : []));
    }

    case 'login_code': {
        // step 1 of email sign-in: send a 6-digit code
        $j = body_json();
        $email = strtolower(clip($j['email'] ?? '', 120));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Enter a valid email address.'], 422);
        if (test_login_match($email)) json_out(['ok' => true]); // reviewer account: fixed code, no email sent
        $pdo = db();
        $st = $pdo->prepare('SELECT COUNT(*) FROM login_codes WHERE (email = ? OR ip = ?) AND created_at > ?');
        $st->execute([$email, client_ip(), date('Y-m-d H:i:s', time() - 3600)]);
        if ((int)$st->fetchColumn() >= 6) json_out(['ok' => false, 'error' => 'Too many codes. Try again in an hour.'], 429);
        $code = (string)random_int(100000, 999999);
        $pdo->prepare('INSERT INTO login_codes (email, code_hash, expires_at, ip, created_at) VALUES (?,?,?,?,?)')
            ->execute([$email, password_hash($code, PASSWORD_DEFAULT), time() + 900, client_ip(), now()]);
        $sent = send_login_code($email, $code);
        $local = in_array(parse_url(base_url(), PHP_URL_HOST), ['127.0.0.1', 'localhost'], true);
        if (!$sent && !$local) json_out(['ok' => false, 'error' => 'We could not send the email. Try again, or sign in with Google.'], 502);
        json_out(['ok' => true] + ($local ? ['dev_code' => $code] : []));
    }

    case 'login_verify': {
        $j = body_json();
        $email = strtolower(clip($j['email'] ?? '', 120));
        $code = preg_replace('/\D/', '', (string)($j['code'] ?? '')) ?? '';
        if (test_login_match($email, $code)) {
            $u = user_upsert($email, 'Test Reviewer');
            if (!$u['phone'] && ($ph = normalize_phone(setting('support_phone')))) db()->prepare('UPDATE users SET phone = ? WHERE id = ?')->execute([$ph, $u['id']]);
            sign_in_user((int)$u['id'], 'email');
            json_out(['ok' => true, 'need_phone' => false]);
        }
        $st = db()->prepare('SELECT * FROM login_codes WHERE email = ? AND used = 0 AND expires_at > ? ORDER BY id DESC LIMIT 1');
        $st->execute([$email, time()]);
        $row = $st->fetch();
        if (!$row) json_out(['ok' => false, 'error' => 'This code has expired. Ask for a new one.'], 422);
        if ((int)$row['tries'] >= 5) json_out(['ok' => false, 'error' => 'Too many wrong tries. Ask for a new code.'], 429);
        if (!password_verify($code, $row['code_hash'])) {
            db()->prepare('UPDATE login_codes SET tries = tries + 1 WHERE id = ?')->execute([$row['id']]);
            json_out(['ok' => false, 'error' => 'That code is not right. Check the email and try again.'], 422);
        }
        db()->prepare('UPDATE login_codes SET used = 1 WHERE id = ?')->execute([$row['id']]);
        $u = user_upsert($email);
        sign_in_user((int)$u['id'], 'email');
        db()->prepare('UPDATE invites SET user_id = ? WHERE lower(email) = ? AND user_id IS NULL')->execute([$u['id'], $email]);  // email now verified
        json_out(['ok' => true, 'need_phone' => !$u['phone']]);
    }

    case 'login_google': {
        $j = body_json();
        $g = google_verify((string)($j['credential'] ?? ''));
        if (!$g) json_out(['ok' => false, 'error' => 'Google sign-in did not work. Try again or use your email.'], 422);
        $u = user_upsert($g[0], $g[1], $g[2]);
        sign_in_user((int)$u['id'], 'google');
        json_out(['ok' => true, 'need_phone' => !$u['phone']]);
    }

    case 'profile': {
        $u = current_user();
        if (!$u) json_out(['ok' => false, 'error' => 'Please sign in again.'], 401);
        $j = body_json();
        $name = clip($j['name'] ?? '', 80);
        $phone = normalize_phone((string)($j['phone'] ?? ''));
        if (mb_strlen($name) < 2) json_out(['ok' => false, 'field' => 'name', 'error' => 'Add your name.'], 422);
        if (strlen($phone) !== 10) json_out(['ok' => false, 'field' => 'phone', 'error' => 'Enter a 10-digit mobile number.'], 422);
        db()->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?')->execute([$name, $phone, $u['id']]);
        json_out(['ok' => true]);
    }

    case 'logout': { sign_out_user(); json_out(['ok' => true]); }

    case 'claim': {
        // put invites and biodatas this browser made into the signed-in account (the private links prove ownership)
        $u = current_user();
        if (!$u) json_out(['ok' => false], 401);
        $j = body_json(); $n = 0;
        foreach (array_slice((array)($j['invites'] ?? []), 0, 20) as $t) if (is_string($t) && ($i = find_invite('token', $t))) { attach_to_user('invites', (int)$i['id']); $n++; }
        foreach (array_slice((array)($j['bios'] ?? []), 0, 20) as $t) if (is_string($t) && ($b = find_bio('token', $t))) { attach_to_user('biodata', (int)$b['id']); $n++; }
        // the builder already asked for a mobile number: reuse it so the account page does not ask again
        if (!$u['phone'] && isset($i['phone']) && strlen((string)$i['phone']) === 10) db()->prepare('UPDATE users SET phone = ? WHERE id = ? AND (phone IS NULL OR phone = \'\')')->execute([$i['phone'], $u['id']]);
        json_out(['ok' => true, 'n' => $n]);
    }

    case 'details': {
        // name, mobile and address, asked once before buying or downloading
        $j = body_json();
        $kind = ($j['kind'] ?? '') === 'biodata' ? 'biodata' : 'invite';
        $item = $kind === 'biodata' ? find_bio('token', (string)($j['t'] ?? '')) : find_invite('token', (string)($j['t'] ?? ''));
        if (!$item) json_out(['ok' => false, 'error' => 'Not found. Refresh the page and try again.'], 404);
        $name = clip($j['name'] ?? '', 80);
        $phone = normalize_phone((string)($j['phone'] ?? ''));
        $email = clip($j['email'] ?? '', 120);
        $address = clip($j['address'] ?? '', 200);
        $city = clip($j['city'] ?? '', 60);
        $state = clip($j['state'] ?? '', 60);
        $pin = preg_replace('/\D/', '', (string)($j['pincode'] ?? '')) ?? '';
        if (mb_strlen($name) < 2) json_out(['ok' => false, 'field' => 'name', 'error' => 'Add your name.'], 422);
        if (strlen($phone) !== 10) json_out(['ok' => false, 'field' => 'phone', 'error' => 'Enter a 10-digit mobile number.'], 422);
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'field' => 'email', 'error' => 'That email does not look right. You can also leave it empty.'], 422);
        // city, state and PIN are optional now: a digital product needs only a name and a mobile number
        if ($state !== '' && !in_array($state, INDIAN_STATES, true)) $state = '';
        if ($pin !== '' && !preg_match('/^[1-9]\d{5}$/', $pin)) $pin = '';
        db()->prepare('INSERT INTO customers (kind, ref_id, name, phone, email, address, city, state, pincode, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)
                       ON CONFLICT(kind, ref_id) DO UPDATE SET name=excluded.name, phone=excluded.phone, email=excluded.email, address=excluded.address, city=excluded.city, state=excluded.state, pincode=excluded.pincode, updated_at=excluded.updated_at')
            ->execute([$kind, $item['id'], $name, $phone, $email, $address, $city, $state, substr($pin, 0, 6), now(), now()]);
        $tbl = $kind === 'biodata' ? 'biodata' : 'invites';
        if ($email !== '') db()->prepare("UPDATE $tbl SET email = ? WHERE id = ? AND (email IS NULL OR email = '')")->execute([$email, $item['id']]);
        if ($kind === 'invite') db()->prepare("UPDATE invites SET phone = ? WHERE id = ? AND (phone IS NULL OR phone = '')")->execute([$phone, $item['id']]);
        json_out(['ok' => true]);
    }

    case 'order': {
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        if (!customer_get('invite', (int)$inv['id'])) json_out(['ok' => false, 'need_details' => true, 'error' => 'Add your details first.'], 428);
        note_last_touch($inv, $j);
        $plan = ($j['plan'] ?? '') === 'standard' ? 'standard' : 'premium';
        if ($inv['status'] === 'paid' && empty($inv['trial']) && PLAN_RANK[$plan] <= (PLAN_RANK[$inv['plan']] ?? 2)) json_out(['ok' => false, 'error' => 'This invite is already on ' . PLAN_NAMES[$inv['plan']] . '.'], 409);
        if (!theme_allowed($inv['theme'], $plan)) json_out(['ok' => false, 'error' => design_error($inv['theme'])], 422);
        $amount = upgrade_price($inv, $plan) * 100;
        db()->prepare('UPDATE invites SET pending_plan = ?, checkout_at = COALESCE(checkout_at, ?) WHERE id = ?')->execute([$plan, now(), $inv['id']]);
        if ($amount === 0) {
            // fully covered by referral credit: no payment needed
            apply_payment(array_merge($inv, ['pending_plan' => $plan]), 0, 'credit-' . rand_hex(3), !payments_live());
            json_out(['ok' => true, 'free' => true]);
        }
        if (!payments_live()) json_out(['ok' => true, 'demo' => true, 'amount' => $amount, 'launch' => launch_spot()]);
        // a fresh order id, then Cashfree's checkout (or PayU's signed form if only PayU is set up)
        $txnid = 'WL' . $inv['id'] . 'T' . time() . strtoupper(rand_hex(2));
        db()->prepare('UPDATE invites SET rzp_order_id = ? WHERE id = ?')->execute([$txnid, $inv['id']]);
        $c = customer_get('invite', (int)$inv['id']) ?: [];
        $d = invite_data($inv);
        if (cf_live()) {
            try { $sid = cf_create_order('invite', $inv['token'], $txnid, $amount, PLAN_NAMES[$plan] . ' wedding website: ' . invite_title($d),
                (string)($c['name'] ?? invite_title($d)), (string)($c['email'] ?? $inv['email'] ?? ''), (string)($c['phone'] ?? $inv['phone'])); }
            catch (RuntimeException $e) { json_out(['ok' => false, 'error' => $e->getMessage()], 502); }
            json_out(['ok' => true, 'cashfree' => ['session' => $sid, 'mode' => cf_mode() === 'live' ? 'production' : 'sandbox']]);
        }
        json_out(['ok' => true, 'payu' => ['action' => payu_url(), 'fields' => payu_fields('invite', $inv['token'], $txnid, $amount,
            PLAN_NAMES[$plan] . ' wedding website: ' . invite_title($d), (string)($c['name'] ?? invite_title($d)), (string)($c['email'] ?? $inv['email'] ?? ''), (string)($c['phone'] ?? $inv['phone']))]]);
    }

    case 'theme': {
        // switch design from the preview page
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $theme = (string)($j['theme'] ?? '');
        if (!isset(THEMES[$theme])) json_out(['ok' => false, 'error' => 'Unknown design.'], 422);
        if ($inv['status'] === 'paid' && !theme_allowed($theme, $inv['plan'])) json_out(['ok' => false, 'upgrade' => min_plan_for($theme), 'error' => design_error($theme)], 422);
        db()->prepare('UPDATE invites SET theme = ?, updated_at = ? WHERE id = ?')->execute([$theme, now(), $inv['id']]);
        json_out(['ok' => true]);
    }

    case 'publish_free': {
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        if ($inv['status'] === 'paid') json_out(['ok' => true]);
        if (!theme_allowed($inv['theme'], 'free')) json_out(['ok' => false, 'error' => 'The free plan includes five designs: Classic, Blush, Terracotta, Olive and Indigo. Switch to one of them, or choose Premium.'], 422);
        publish_free($inv);
        json_out(['ok' => true]);
    }

    case 'verify': {
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $oid = (string)($j['razorpay_order_id'] ?? ''); $pid = (string)($j['razorpay_payment_id'] ?? ''); $sig = (string)($j['razorpay_signature'] ?? '');
        if ($oid === '' || $oid !== $inv['rzp_order_id']) json_out(['ok' => false, 'error' => 'Payment did not match this invite. Contact us if money was taken.'], 400);
        if (!hash_equals(hash_hmac('sha256', $oid . '|' . $pid, setting('rzp_key_secret')), $sig)) {
            json_out(['ok' => false, 'error' => 'Payment could not be verified. Contact us if money was taken.'], 400);
        }
        $amount = upgrade_price($inv, $inv['pending_plan'] ?: 'premium') * 100;
        $o = rzp_request('GET', '/orders/' . rawurlencode($oid));
        if ($o['code'] === 200 && !empty($o['body']['amount'])) $amount = (int)$o['body']['amount'];
        apply_payment($inv, $amount, $pid);
        json_out(['ok' => true]);
    }

    case 'email_link': {
        // "Email me my link": saves the couple's email and sends their private link
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $email = strtolower(clip($j['email'] ?? '', 120));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'error' => 'Enter a valid email address.'], 422);
        if ((int)$inv['link_mails'] >= 5) json_out(['ok' => false, 'error' => 'We have already sent this link a few times. Check your inbox and spam folder.'], 429);
        if ($inv['link_mailed_at'] && strtotime($inv['link_mailed_at']) > time() - 60) json_out(['ok' => false, 'error' => 'Sent a moment ago. Check your inbox (and spam).'], 429);
        db()->prepare('UPDATE invites SET email = ?, link_mails = link_mails + 1, link_mailed_at = ?, updated_at = ? WHERE id = ?')->execute([$email, now(), now(), $inv['id']]);
        $sent = send_owner_link($email, $inv);
        $local = in_array(parse_url(base_url(), PHP_URL_HOST), ['127.0.0.1', 'localhost'], true);
        if (!$sent && !$local) json_out(['ok' => false, 'error' => 'We could not send the email just now. Your website is still saved on this page.'], 502);
        json_out(['ok' => true]);
    }

    case 'read_card': {
        // "Upload your wedding card": fill the form from a photo or PDF of the printed card
        if (!card_read_on()) json_out(['ok' => false, 'error' => 'This is not available right now. Please type your details.'], 503);
        $pdo = db(); card_schema_db($pdo);
        $ip = client_ip();
        $st = $pdo->prepare('SELECT COUNT(*) FROM card_reads WHERE ip = ? AND created_at > ?'); $st->execute([$ip, date('Y-m-d H:i:s', time() - 3600)]);
        if ((int)$st->fetchColumn() >= 8) json_out(['ok' => false, 'error' => 'Too many cards from this connection. Try again in an hour, or type your details.'], 429);
        $st = $pdo->prepare('SELECT COUNT(*) FROM card_reads WHERE created_at > ?'); $st->execute([date('Y-m-d H:i:s', time() - 86400)]);
        if ((int)$st->fetchColumn() >= max(1, (int)(setting('card_daily_cap') ?: 300))) json_out(['ok' => false, 'error' => 'This is busy right now. Please type your details.'], 429);
        $block = isset($_FILES['card']) ? card_block($_FILES['card']) : null;
        if (!$block) json_out(['ok' => false, 'error' => 'Use a photo (JPG or PNG) or a PDF of the card, under 10 MB.'], 422);
        $res = card_read($block);
        $pdo->prepare('INSERT INTO card_reads (ip, kind, ok, tokens_in, tokens_out, error, created_at) VALUES (?,?,?,?,?,?,?)')
            ->execute([$ip, $block['type'], $res['ok'] ? 1 : 0, $res['use']['in'], $res['use']['out'], $res['ok'] ? null : ($res['why'] ?? ''), now()]);
        if (!$res['ok']) json_out(['ok' => false, 'error' => $res['error']], 422);
        json_out(['ok' => true, 'data' => $res['data']]);
    }

    case 'paint_venue': {
        // "Your venue, painted": turn a photo of the venue into a watercolour and send it straight back
        $f = $_FILES['photo'] ?? null;
        if (!$f || ($f['error'] ?? 1) !== UPLOAD_ERR_OK || $f['size'] > 12 * 1024 * 1024) json_out(['ok' => false, 'error' => 'Choose a photo under 12 MB.'], 422);
        $info = @getimagesize($f['tmp_name']);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) || $info[0] * $info[1] > 40000000) json_out(['ok' => false, 'error' => 'Use a JPG or PNG photo.'], 422);
        // a few paintings an hour per connection is plenty; it keeps the server free for everyone
        $rl = data_dir() . '/paint_rl';
        if (!is_dir($rl)) @mkdir($rl, 0750, true);
        $rf = $rl . '/' . substr(hash('sha256', client_ip()), 0, 20);
        $hits = array_filter(array_map('intval', explode(',', (string)@file_get_contents($rf))), fn($t) => $t > time() - 3600);
        if (count($hits) >= 15) json_out(['ok' => false, 'error' => 'That is a lot of paintings. Try again in an hour.'], 429);
        $hits[] = time();
        @file_put_contents($rf, implode(',', $hits));
        @set_time_limit(90);
        $b = venue_watercolour($f['tmp_name']);
        if (!$b) json_out(['ok' => false, 'error' => 'That photo could not be painted. Try another one.'], 422);
        json_out(['ok' => true, 'img' => 'data:image/jpeg;base64,' . base64_encode($b)]);
    }

    case 'quick_photo': {
        // "Make it yours": add a cover photo from the preview page
        $inv = find_invite('token', (string)($_POST['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        if (!isset($_FILES['photo'])) json_out(['ok' => false, 'error' => 'Choose a photo.'], 422);
        $dir = data_dir() . '/uploads/' . (int)$inv['id'];
        if (!is_dir($dir)) @mkdir($dir, 0750, true);
        $n = save_image($_FILES['photo'], $dir);
        if (!$n) json_out(['ok' => false, 'error' => 'That photo could not be used. Try a JPG or PNG.'], 422);
        $d = invite_data($inv); $ph = $d['photos'] ?? [];
        array_unshift($ph, $n); $d['photos'] = array_slice($ph, 0, 15);
        db()->prepare('UPDATE invites SET data = ?, updated_at = ? WHERE id = ?')->execute([json_encode($d, JSON_UNESCAPED_UNICODE), now(), $inv['id']]);
        json_out(['ok' => true]);
    }

    case 'quick_venue': {
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $venue = clip($j['venue'] ?? '', 80); $place = clip($j['place'] ?? '', 160);
        if (mb_strlen($venue) < 2) json_out(['ok' => false, 'error' => 'Add the venue name.'], 422);
        $d = invite_data($inv); $evs = $d['events'] ?? [];
        if (!$evs) json_out(['ok' => false, 'error' => 'Add the wedding date first.'], 422);
        $k = 0; foreach ($evs as $i => $ev) if (preg_match('/wedding|nikah|matrimony|karaj|kalyan|muhurt/i', $ev['name'] ?? '')) { $k = $i; break; }
        $evs[$k]['venue'] = $venue; if ($place !== '') $evs[$k]['address'] = $place;
        $d['events'] = $evs;
        db()->prepare('UPDATE invites SET data = ?, updated_at = ? WHERE id = ?')->execute([json_encode($d, JSON_UNESCAPED_UNICODE), now(), $inv['id']]);
        json_out(['ok' => true]);
    }

    case 'show_ref': {
        // paid couple's choice: show the small "Make yours" line on their invitation
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        db()->prepare('UPDATE invites SET show_ref = ?, updated_at = ? WHERE id = ?')->execute([!empty($j['on']) ? 1 : 0, now(), $inv['id']]);
        json_out(['ok' => true]);
    }

    case 'refund_request': {
        // 7-day money-back promise: the couple asks from their private page; the owner approves in admin
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        if (!refund_eligible($inv)) json_out(['ok' => false, 'error' => 'Refunds can be requested within ' . REFUND_DAYS . ' days of payment. Message us on WhatsApp and we will help.'], 422);
        $reason = clip($j['reason'] ?? '', 80); $note = clip($j['note'] ?? '', 500);
        if ($reason === '') json_out(['ok' => false, 'error' => 'Pick a reason, so we can do better.'], 422);
        $em = strtolower(clip($j['email'] ?? '', 120));
        if ($em !== '' && filter_var($em, FILTER_VALIDATE_EMAIL) && empty($inv['email'])) db()->prepare('UPDATE invites SET email = ? WHERE id = ?')->execute([$em, $inv['id']]);
        db()->prepare('INSERT INTO refunds (invite_id, amount, reason, note, created_at) VALUES (?,?,?,?,?)')->execute([$inv['id'], (int)$inv['amount'], $reason, $note, now()]);
        $now = find_invite('id', (string)$inv['id']) ?: $inv;
        couple_mail($now, 'refund_requested');
        notify_owner('Refund request ₹' . number_format($inv['amount'] / 100) . ': ' . invite_title(invite_data($inv)), [
            'A couple has asked for a refund.', 'Couple: ' . invite_title(invite_data($inv)) . "\nPhone: " . ($inv['phone'] ?: '-') . "\nReason: $reason\nNote: " . ($note ?: '-'),
            ['Review in admin', base_url() . '/admin/?v=refunds']], 'refund', (int)$inv['id']);
        json_out(['ok' => true]);
    }

    case 'quick_event': {
        // "Add another celebration" from the couple's page
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $name = clip($j['name'] ?? '', 40); $date = (string)($j['date'] ?? '');
        if ($name === '') json_out(['ok' => false, 'error' => 'Add the name of the celebration.'], 422);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !checkdate((int)substr($date, 5, 2), (int)substr($date, 8, 2), (int)substr($date, 0, 4))) json_out(['ok' => false, 'error' => 'Pick the date.'], 422);
        $time = preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string)($j['time'] ?? '')) ? $j['time'] : '';
        $d = invite_data($inv); $evs = $d['events'] ?? [];
        $limit = (int)(PLAN_LIMITS[$inv['status'] === 'paid' ? $inv['plan'] : 'premium']['events'] ?? 6);
        if (count($evs) >= min(6, $limit)) json_out(['ok' => false, 'error' => count($evs) >= 6 ? 'You can add up to 6 celebrations.' : 'Your plan has ' . $limit . ' celebration. Keep it live with Premium to add more.'], 422);
        $evs[] = ['name' => $name, 'date' => $date, 'time' => $time, 'venue' => clip($j['venue'] ?? '', 80), 'address' => '', 'map' => ''];
        usort($evs, fn($a, $b) => strcmp($a['date'] . ($a['time'] ?? ''), $b['date'] . ($b['time'] ?? '')));
        $d['events'] = $evs;
        db()->prepare('UPDATE invites SET data = ?, updated_at = ? WHERE id = ?')->execute([json_encode($d, JSON_UNESCAPED_UNICODE), now(), $inv['id']]);
        json_out(['ok' => true]);
    }

    case 'partner_code': {
        // a couple types a partner's code before paying (they saw a status, but didn't tap the link)
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found. Refresh the page and try again.'], 404);
        if ((int)$inv['amount'] > 0) json_out(['ok' => false, 'error' => 'Codes work only on the first payment.'], 422);
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string)($j['code'] ?? '')));
        $p = $code !== '' ? partner_find('code', $code) : null;
        if (!partner_active($p)) json_out(['ok' => false, 'error' => 'That code is not valid. Check the spelling and try again.'], 422);
        if (partner_is_self($p, $inv)) json_out(['ok' => false, 'error' => 'You can\'t use your own partner code.'], 422);
        partner_attach($inv, $p);
        json_out(['ok' => true]);
    }

    case 'save_later': {
        // "not ready yet": keep the design and the WhatsApp number, without starting the free days
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found. Refresh the page and try again.'], 404);
        $phone = normalize_phone((string)($j['phone'] ?? ''));
        if (strlen($phone) !== 10) json_out(['ok' => false, 'field' => 'phone', 'error' => 'Enter your 10-digit WhatsApp number.'], 422);
        $st = db()->prepare('SELECT COUNT(*) FROM invites WHERE ip = ? AND saved_at > ?');
        $st->execute([client_ip(), date('Y-m-d H:i:s', time() - 86400)]);
        if ((int)$st->fetchColumn() >= 20) json_out(['ok' => false, 'error' => 'Too many saves from this connection today. Try again tomorrow.'], 429);
        note_last_touch($inv, $j);
        db()->prepare('UPDATE invites SET phone = ?, saved_at = COALESCE(saved_at, ?), updated_at = ? WHERE id = ?')->execute([$phone, now(), now(), $inv['id']]);
        attach_to_user('invites', (int)$inv['id']);
        $first = empty($inv['saved_at']);
        $now = find_invite('id', (string)$inv['id']) ?: $inv;
        $eid = 'save_' . $inv['id'];
        if ($first) capi_send($now, 'Contact', ['content_name' => 'Saved for later'], $eid);
        json_out(['ok' => true, 'eid' => $first ? $eid : '', 'owner' => base_url() . '/p/' . $inv['token'], 'phone' => $phone]);
    }

    case 'peek_link': {
        // family preview without a number: the same Preview link (ribbon, closed RSVP, PREVIEW_OPENS people), no free days started
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        if (empty($inv['peek_at'])) {
            $st = db()->prepare('SELECT COUNT(*) FROM invites WHERE trial_ip = ? AND peek_at > ?');
            $st->execute([client_ip(), date('Y-m-d H:i:s', time() - 86400)]);
            if ((int)$st->fetchColumn() >= 12) json_out(['ok' => false, 'error' => 'Too many previews from this connection today. Try again tomorrow.'], 429);
            note_last_touch($inv, $j);
            db()->prepare('UPDATE invites SET peek_at = ?, trial_ip = COALESCE(trial_ip, ?), updated_at = ? WHERE id = ?')->execute([now(), client_ip(), now(), $inv['id']]);
        }
        json_out(['ok' => true, 'link' => base_url() . '/i/' . $inv['slug']]);
    }

    case 'preview_link': {
        // free family preview: a private link with a "Preview" ribbon, no deadline. We ask for WhatsApp so the couple can always come back.
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $phone = normalize_phone((string)($j['phone'] ?? ''));
        if (strlen($phone) !== 10) json_out(['ok' => false, 'field' => 'phone', 'error' => 'Enter your 10-digit WhatsApp number.'], 422);
        $em = strtolower(clip($j['email'] ?? '', 120));
        if ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'field' => 'email', 'error' => 'That email looks incomplete. Fix it, or leave it empty.'], 422);
        if ($em !== '') db()->prepare('UPDATE invites SET email = ? WHERE id = ?')->execute([$em, $inv['id']]);
        $st = db()->prepare('SELECT COUNT(*) FROM invites WHERE trial_ip = ? AND preview_at > ?');
        $st->execute([client_ip(), date('Y-m-d H:i:s', time() - 86400)]);
        if ((int)$st->fetchColumn() >= 12) json_out(['ok' => false, 'error' => 'Too many previews from this connection today. Try again tomorrow.'], 429);
        $first = empty($inv['preview_at']);
        note_last_touch($inv, $j);
        // the first 3 days are fully open (a free trial), then it becomes a family preview for PREVIEW_OPENS people.
        // fair use: 3 trials per number, 5 per connection a day. Past that, it starts as a family preview straight away.
        $st = db()->prepare('SELECT COUNT(*) FROM invites WHERE trial_started_at IS NOT NULL AND phone = ? AND id != ?');
        $st->execute([$phone, $inv['id']]); $byPhone = (int)$st->fetchColumn();
        $st = db()->prepare('SELECT COUNT(*) FROM invites WHERE trial_ip = ? AND trial_started_at > ?');
        $st->execute([client_ip(), date('Y-m-d H:i:s', time() - 86400)]); $byIp = (int)$st->fetchColumn();
        $trial = $inv['status'] !== 'paid' && empty($inv['trial_started_at']) && $byPhone < 3 && $byIp < 5;
        db()->prepare('UPDATE invites SET phone = ?, preview_at = COALESCE(preview_at, ?), trial_ip = COALESCE(trial_ip, ?), updated_at = ? WHERE id = ?')->execute([$phone, now(), client_ip(), now(), $inv['id']]);
        if ($trial) {
            db()->prepare('UPDATE invites SET trial_started_at = ? WHERE id = ?')->execute([now(), $inv['id']]);
            start_trial(find_invite('id', (string)$inv['id']) ?: $inv);
        }
        attach_to_user('invites', (int)$inv['id']);
        $now = find_invite('id', (string)$inv['id']) ?: $inv;
        if ($trial) couple_mail($now, 'trial_start');
        elseif (!empty($now['email'])) couple_mail($now, 'draft_saved');
        $eid = 'trial_' . $inv['id'];
        if ($first) capi_send($now, 'StartTrial', ['currency' => 'INR', 'value' => price('premium'), 'predicted_ltv' => price('premium')], $eid);
        json_out(['ok' => true, 'trial' => $trial, 'days' => TRIAL_DAYS, 'eid' => $first ? $eid : '', 'link' => base_url() . '/i/' . $inv['slug'], 'owner' => base_url() . '/p/' . $inv['token'], 'phone' => $phone]);
    }

    case 'start_trial': {
        // free Premium trial: signed-in couples only, one per website, three per account
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        if ($inv['status'] === 'paid') json_out(['ok' => true]);
        $u = current_user();
        $phone = normalize_phone((string)($j['phone'] ?? ''));
        if (strlen($phone) !== 10) json_out(['ok' => false, 'field' => 'phone', 'error' => 'Enter your 10-digit WhatsApp number, so we can send you your website link.'], 422);
        $email = strtolower(clip($j['email'] ?? '', 120));
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) json_out(['ok' => false, 'field' => 'email', 'error' => 'That email looks incomplete. Fix it, or leave it empty.'], 422);
        if ($email === '' && $u) $email = strtolower((string)$u['email']);
        // fair use: 3 trials per number, email or account, 5 per connection per day
        $st = db()->prepare("SELECT COUNT(*) FROM invites WHERE trial_started_at IS NOT NULL AND (phone = ? OR (? != '' AND lower(email) = ?) OR (user_id IS NOT NULL AND user_id = ?))");
        $st->execute([$phone, $email, $email, $u ? (int)$u['id'] : -1]);
        if ((int)$st->fetchColumn() >= 3) json_out(['ok' => false, 'error' => 'You have used your free trials. Pay once to publish this one.'], 429);
        $st = db()->prepare('SELECT COUNT(*) FROM invites WHERE trial_ip = ? AND trial_started_at > ?');
        $st->execute([client_ip(), date('Y-m-d H:i:s', time() - 86400)]);
        if ((int)$st->fetchColumn() >= 5) json_out(['ok' => false, 'error' => 'Too many trials from this connection today. Try again tomorrow.'], 429);
        db()->prepare('UPDATE invites SET phone = ?, email = CASE WHEN ? != \'\' THEN ? ELSE email END, trial_ip = ?, trial_started_at = ? WHERE id = ?')->execute([$phone, $email, $email, client_ip(), now(), $inv['id']]);
        if ($u) attach_to_user('invites', (int)$inv['id']);
        start_trial(find_invite('id', (string)$inv['id']) ?: $inv);
        $now = find_invite('id', (string)$inv['id']);
        if ($now) couple_mail($now, 'trial_start');
        $trialId = 'trial_' . $inv['id'];
        if ($now) capi_send($now, 'StartTrial', ['currency' => 'INR', 'value' => price('premium'), 'predicted_ltv' => price('premium')], $trialId);
        json_out(['ok' => true, 'days' => TRIAL_DAYS, 'eid' => $trialId]);
    }

    case 'demo_pay': {
        if (payments_live()) json_out(['ok' => false, 'error' => 'Payments are live.'], 403);
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        $plan = ($j['plan'] ?? '') === 'standard' ? 'standard' : 'premium';
        if (!theme_allowed($inv['theme'], $plan)) json_out(['ok' => false, 'error' => design_error($inv['theme'])], 422);
        $amount = upgrade_price($inv, $plan) * 100;
        apply_payment(array_merge($inv, ['pending_plan' => $plan]), $amount, 'demo-' . rand_hex(3), true);
        json_out(['ok' => true]);
    }

    case 'gift': {
        $j = body_json();
        $inv = find_invite('slug', (string)($j['slug'] ?? ''));
        if (!$inv || $inv['status'] !== 'paid' || !(PLAN_LIMITS[$inv['plan']]['gifts'] ?? false)) json_out(['ok' => false, 'error' => 'The gift list is not open for this invite.'], 404);
        $gid = (string)($j['gift'] ?? '');
        $gifts = array_column(invite_data($inv)['gifts'] ?? [], 'name', 'id');
        if (!isset($gifts[$gid])) json_out(['ok' => false, 'error' => 'This gift is no longer on the list.'], 404);
        $name = clip($j['name'] ?? '', 80);
        if ($name === '') json_out(['ok' => false, 'error' => 'Add your name so the couple knows who it is from.'], 422);
        $st = db()->prepare('SELECT COUNT(*) FROM gift_claims WHERE invite_id = ? AND created_at > ? ');
        $st->execute([$inv['id'], date('Y-m-d H:i:s', time() - 60)]);
        if ((int)$st->fetchColumn() > 20) json_out(['ok' => false, 'error' => 'Too many requests. Try again in a minute.'], 429);
        try {
            db()->prepare('INSERT INTO gift_claims (invite_id, gift_id, name, phone, message, created_at) VALUES (?,?,?,?,?,?)')
                ->execute([$inv['id'], $gid, $name, substr(preg_replace('/[^\d+]/', '', (string)($j['phone'] ?? '')) ?? '', 0, 15), clip($j['message'] ?? '', 300), now()]);
        } catch (PDOException $x) {
            json_out(['ok' => false, 'taken' => true, 'error' => 'Someone has just picked this gift. Please choose another one.'], 409);
        }
        json_out(['ok' => true]);
    }

    case 'gift_release': {
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if (!$inv) json_out(['ok' => false, 'error' => 'This invite was not found.'], 404);
        db()->prepare('DELETE FROM gift_claims WHERE invite_id = ? AND id = ?')->execute([$inv['id'], (int)($j['claim'] ?? 0)]);
        json_out(['ok' => true]);
    }

    case 'enquiry': {
        $j = body_json();
        $name = clip($j['name'] ?? '', 80);
        $phone = normalize_phone((string)($j['phone'] ?? ''));
        if ($name === '') json_out(['ok' => false, 'error' => 'Add your name.'], 422);
        if (strlen($phone) !== 10) json_out(['ok' => false, 'error' => 'Enter a 10-digit mobile number.'], 422);
        $email = clip($j['email'] ?? '', 120);
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $email = '';
        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)($j['date'] ?? '')) ? $j['date'] : '';
        $wants = implode(', ', array_slice(array_filter(array_map(fn($x) => clip($x, 40), is_array($j['wants'] ?? null) ? $j['wants'] : [])), 0, 8));
        $ip = client_ip();
        $st = db()->prepare('SELECT COUNT(*) FROM enquiries WHERE ip = ? AND created_at > ?');
        $st->execute([$ip, date('Y-m-d H:i:s', time() - 3600)]);
        if ((int)$st->fetchColumn() >= 5) json_out(['ok' => false, 'error' => 'We already have your request. We will be in touch soon.'], 429);
        db()->prepare('INSERT INTO enquiries (name, phone, email, wedding_date, wants, message, ip, created_at) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$name, $phone, $email, $date, $wants, clip($j['message'] ?? '', 1000), $ip, now()]);
        json_out(['ok' => true]);
    }

    /* ---------- marriage biodata ---------- */

    case 'bio_save': {
        $raw = json_decode((string)($_POST['data'] ?? ''), true);
        if (!is_array($raw)) json_out(['ok' => false, 'error' => 'Something was missing. Refresh and try again.'], 400);
        $d = bio_sanitize($raw);
        if ($d['name'] === '') json_out(['ok' => false, 'error' => 'Add the full name.'], 422);
        $tpl = isset(BIO_TEMPLATES[$_POST['template'] ?? '']) ? $_POST['template'] : 'royal';
        $pdo = db();
        $bio = null;
        if (!empty($_POST['token'])) {
            $bio = find_bio('token', (string)$_POST['token']);
            if (!$bio) json_out(['ok' => false, 'error' => 'This biodata was not found.'], 404);
        } else {
            $phone = normalize_phone((string)($_POST['phone'] ?? ''));
            if (strlen($phone) !== 10) json_out(['ok' => false, 'error' => 'Enter a 10-digit mobile number.'], 422);
            $ip = client_ip();
            $st = $pdo->prepare('SELECT COUNT(*) FROM biodata WHERE ip = ? AND created_at > ?');
            $st->execute([$ip, date('Y-m-d H:i:s', time() - 3600)]);
            if ((int)$st->fetchColumn() >= 25) json_out(['ok' => false, 'error' => 'Too many from this connection. Try again in an hour.'], 429);
            $token = rand_hex(16);
            $pdo->prepare('INSERT INTO biodata (token, template, data, phone, utm_source, utm_campaign, fbclid, ip, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)')
                ->execute([$token, $tpl, '{}', $phone, clip($_POST['utm_source'] ?? '', 80), clip($_POST['utm_campaign'] ?? '', 120), clip($_POST['fbclid'] ?? '', 300), $ip, now(), now()]);
            $bio = find_bio('token', $token);
            attach_to_user('biodata', (int)$bio['id']);
        }
        $photo = $bio['photo'];
        $dir = data_dir() . '/uploads/b' . (int)$bio['id'];
        if (isset($_FILES['photo'])) {
            if (!is_dir($dir)) @mkdir($dir, 0750, true);
            $n = save_image($_FILES['photo'], $dir);
            if (!$n) json_out(['ok' => false, 'error' => 'That photo could not be used. Try a JPG or PNG.'], 422);
            if ($photo) @unlink($dir . '/' . basename($photo));
            $photo = $n;
        } elseif (($_POST['photo_keep'] ?? '1') !== '1' && $photo) {
            @unlink($dir . '/' . basename($photo));
            $photo = null;
        }
        $pdo->prepare('UPDATE biodata SET data = ?, template = ?, photo = ?, updated_at = ? WHERE id = ?')
            ->execute([json_encode($d, JSON_UNESCAPED_UNICODE), $tpl, $photo, now(), $bio['id']]);
        json_out(['ok' => true, 'token' => $bio['token']]);
    }

    case 'bio_style': {
        // change style, colour and symbol from the download page
        $j = body_json();
        $bio = find_bio('token', (string)($j['t'] ?? ''));
        if (!$bio) json_out(['ok' => false, 'error' => 'This biodata was not found.'], 404);
        $tpl = isset(BIO_TEMPLATES[$j['template'] ?? '']) ? $j['template'] : $bio['template'];
        $d = json_decode($bio['data'], true) ?: [];
        if (isset(BIO_LAYOUTS[$j['layout'] ?? ''])) $d['layout'] = $j['layout'];
        if (array_key_exists('symbol', $j)) $d['symbol'] = !empty($j['symbol']);
        db()->prepare('UPDATE biodata SET template = ?, data = ?, updated_at = ? WHERE id = ?')
            ->execute([$tpl, json_encode($d, JSON_UNESCAPED_UNICODE), now(), $bio['id']]);
        json_out(['ok' => true]);
    }

    case 'bio_order': {
        $j = body_json();
        $bio = find_bio('token', (string)($j['t'] ?? ''));
        if (!$bio) json_out(['ok' => false, 'error' => 'This biodata was not found.'], 404);
        if ((int)$bio['paid'] === 1) json_out(['ok' => false, 'error' => 'This biodata is already clean.'], 409);
        if (!customer_get('biodata', (int)$bio['id'])) json_out(['ok' => false, 'need_details' => true, 'error' => 'Add your details first.'], 428);
        $amount = price('biodata') * 100;
        db()->prepare('UPDATE biodata SET checkout_at = COALESCE(checkout_at, ?) WHERE id = ?')->execute([now(), $bio['id']]);
        if (!payments_live()) json_out(['ok' => true, 'demo' => true, 'amount' => $amount]);
        $txnid = 'WB' . $bio['id'] . 'T' . time() . strtoupper(rand_hex(2));
        db()->prepare('UPDATE biodata SET rzp_order_id = ? WHERE id = ?')->execute([$txnid, $bio['id']]);
        $c = customer_get('biodata', (int)$bio['id']) ?: [];
        $name = (json_decode($bio['data'], true) ?: [])['name'] ?? '';
        if (cf_live()) {
            try { $sid = cf_create_order('biodata', $bio['token'], $txnid, $amount, 'Biodata clean copy' . ($name ? ': ' . $name : ''),
                (string)($c['name'] ?? $name), (string)($c['email'] ?? $bio['email'] ?? ''), (string)($c['phone'] ?? $bio['phone'])); }
            catch (RuntimeException $e) { json_out(['ok' => false, 'error' => $e->getMessage()], 502); }
            json_out(['ok' => true, 'cashfree' => ['session' => $sid, 'mode' => cf_mode() === 'live' ? 'production' : 'sandbox']]);
        }
        json_out(['ok' => true, 'payu' => ['action' => payu_url(), 'fields' => payu_fields('biodata', $bio['token'], $txnid, $amount,
            'Biodata clean copy' . ($name ? ': ' . $name : ''), (string)($c['name'] ?? $name), (string)($c['email'] ?? $bio['email'] ?? ''), (string)($c['phone'] ?? $bio['phone']))]]);
    }

    case 'bio_verify': {
        $j = body_json();
        $bio = find_bio('token', (string)($j['t'] ?? ''));
        if (!$bio) json_out(['ok' => false, 'error' => 'This biodata was not found.'], 404);
        $oid = (string)($j['razorpay_order_id'] ?? ''); $pid = (string)($j['razorpay_payment_id'] ?? ''); $sig = (string)($j['razorpay_signature'] ?? '');
        if ($oid === '' || $oid !== $bio['rzp_order_id']) json_out(['ok' => false, 'error' => 'Payment did not match this biodata. Contact us if money was taken.'], 400);
        if (!hash_equals(hash_hmac('sha256', $oid . '|' . $pid, setting('rzp_key_secret')), $sig)) {
            json_out(['ok' => false, 'error' => 'Payment could not be verified. Contact us if money was taken.'], 400);
        }
        $amount = price('biodata') * 100;
        $o = rzp_request('GET', '/orders/' . rawurlencode($oid));
        if ($o['code'] === 200 && !empty($o['body']['amount'])) $amount = (int)$o['body']['amount'];
        apply_bio_payment($bio, $amount, $pid);
        json_out(['ok' => true]);
    }

    case 'bio_demo_pay': {
        if (payments_live()) json_out(['ok' => false, 'error' => 'Payments are live.'], 403);
        $j = body_json();
        $bio = find_bio('token', (string)($j['t'] ?? ''));
        if (!$bio) json_out(['ok' => false, 'error' => 'This biodata was not found.'], 404);
        apply_bio_payment($bio, price('biodata') * 100, 'demo-' . rand_hex(3), true);
        json_out(['ok' => true]);
    }

    case 'bio_download': {
        $j = body_json();
        $bio = find_bio('token', (string)($j['t'] ?? ''));
        if ($bio) db()->prepare('UPDATE biodata SET downloads = downloads + 1 WHERE id = ?')->execute([$bio['id']]);
        json_out(['ok' => true]);
    }

    case 'rsvp': {
        $j = body_json();
        $inv = find_invite('slug', (string)($j['slug'] ?? ''));
        if (!$inv || $inv['status'] !== 'paid' || $inv['plan'] !== 'premium') json_out(['ok' => false, 'error' => 'RSVPs are not open for this invite.'], 404);
        $name = clip($j['name'] ?? '', 80);
        if ($name === '') json_out(['ok' => false, 'error' => 'Add your name.'], 422);
        $att = (string)($j['attending'] ?? '1') === '0' ? 0 : 1;
        $guests = $att ? max(1, min(10, (int)($j['guests'] ?? 1))) : 0;
        $known = array_map(fn($e) => (string)($e['name'] ?? ''), invite_data($inv)['events'] ?? []);
        $fns = $att && is_array($j['events'] ?? null) ? array_values(array_intersect(array_map('strval', array_slice($j['events'], 0, 12)), $known)) : [];
        $st = db()->prepare('SELECT COUNT(*) FROM rsvps WHERE invite_id = ?');
        $st->execute([$inv['id']]);
        if ((int)$st->fetchColumn() > 2000) json_out(['ok' => false, 'error' => 'RSVPs are full.'], 429);
        db()->prepare('INSERT INTO rsvps (invite_id, name, phone, attending, guests, message, created_at, events) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$inv['id'], $name, substr(preg_replace('/[^\d+]/', '', (string)($j['phone'] ?? '')) ?? '', 0, 15), $att, $guests, clip($j['message'] ?? '', 400), now(), $fns ? json_encode($fns, JSON_UNESCAPED_UNICODE) : null]);
        json_out(['ok' => true]);
    }

    case 'webhook': {
        $body = (string)file_get_contents('php://input');
        $secret = setting('rzp_webhook_secret');
        $sig = (string)($_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '');
        if ($secret === '' || !hash_equals(hash_hmac('sha256', $body, $secret), $sig)) json_out(['ok' => false], 400);
        $ev = json_decode($body, true) ?: [];
        $type = $ev['event'] ?? '';
        $oid = ''; $pid = null; $amount = 0;
        if ($type === 'order.paid') {
            $oid = (string)($ev['payload']['order']['entity']['id'] ?? '');
            $amount = (int)($ev['payload']['order']['entity']['amount_paid'] ?? 0);
            $pid = $ev['payload']['payment']['entity']['id'] ?? null;
        } elseif ($type === 'payment.captured') {
            $oid = (string)($ev['payload']['payment']['entity']['order_id'] ?? '');
            $amount = (int)($ev['payload']['payment']['entity']['amount'] ?? 0);
            $pid = $ev['payload']['payment']['entity']['id'] ?? null;
        }
        if ($oid !== '') {
            $inv = find_invite('rzp_order_id', $oid);
            if ($inv) apply_payment($inv, $amount ?: upgrade_price($inv, $inv['pending_plan'] ?: 'premium') * 100, $pid);
            elseif ($bio = find_bio('rzp_order_id', $oid)) apply_bio_payment($bio, $amount ?: price('biodata') * 100, $pid);
        }
        json_out(['ok' => true]);
    }

    case 'tracked': {
        $j = body_json();
        $inv = find_invite('token', (string)($j['t'] ?? ''));
        if ($inv) db()->prepare('UPDATE invites SET purchase_tracked = 1 WHERE id = ?')->execute([$inv['id']]);
        json_out(['ok' => true]);
    }
    }
} catch (Throwable $t) {
    error_log('TheWedLink API error: ' . $t->getMessage() . ' @' . $t->getFile() . ':' . $t->getLine());
    json_out(['ok' => false, 'error' => 'Something went wrong on our side. Try again.'], 500);
}
json_out(['ok' => false, 'error' => 'Unknown action.'], 404);
