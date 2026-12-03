<?php
if (!defined('APP_LOCAL_MAIL')) define('APP_LOCAL_MAIL', PHP_SAPI === 'cli-server' || PHP_SAPI === 'cli');
/* Emails: one sender for everything (plain text + a simple branded HTML version), a log so each
   once-only email goes out once, and the jobs that send reminders after a page has been served. */

function mail_schema(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS mail_log (
            id INTEGER PRIMARY KEY AUTOINCREMENT, invite_id INTEGER, kind TEXT NOT NULL, to_addr TEXT NOT NULL,
            subject TEXT, ok INTEGER NOT NULL DEFAULT 0, created_at TEXT NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_mail_inv ON mail_log(invite_id, kind);
        CREATE TABLE IF NOT EXISTS refunds (
            id INTEGER PRIMARY KEY AUTOINCREMENT, invite_id INTEGER NOT NULL, amount INTEGER NOT NULL, reason TEXT, note TEXT,
            status TEXT NOT NULL DEFAULT 'requested', cf_refund_id TEXT, error TEXT, created_at TEXT NOT NULL, done_at TEXT
        );
        CREATE INDEX IF NOT EXISTS idx_refund_inv ON refunds(invite_id);
    ");
}

function mail_from(): string
{
    return setting('mail_from') ?: ('no-reply@' . preg_replace('/^www\./', '', parse_url(base_url(), PHP_URL_HOST) ?: 'localhost'));
}

/** Sends one email. $lines: paragraphs of plain text; a line starting with "http" becomes a button-style link in HTML. */
function mail_send(string $to, string $subject, array $lines, string $kind, ?int $inviteId = null): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;
    $brand = setting('brand');
    $host = preg_replace('#^https?://#', '', base_url());
    $from = mail_from();
    $text = implode("\r\n\r\n", array_map(fn($l) => is_array($l) ? $l[0] . ":\r\n    " . $l[1] : preg_replace('/^(# |\[box\])/', '', $l), $lines)) . "\r\n\r\n$brand · $host";
    $html = mail_html($lines);
    $b = 'b' . bin2hex(random_bytes(8));
    $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($text))
        . "--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($html)) . "--$b--";
    $headers = "From: $brand <$from>\r\nReply-To: " . (setting('support_email') ?: $from) . "\r\nMIME-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=\"$b\"";
    $ok = APP_LOCAL_MAIL ? true : mail_deliver($to, $subject, $body, $headers, $from);
    try {
        db()->prepare('INSERT INTO mail_log (invite_id, kind, to_addr, subject, ok, created_at) VALUES (?,?,?,?,?,?)')
            ->execute([$inviteId, $kind, $to, mb_substr($subject, 0, 200), $ok ? 1 : 0, now()]);
    } catch (Throwable $t) {}
    return (bool)$ok;
}

/** The branded HTML body for a list of lines. */
function mail_html(array $lines): string
{
    $brand = setting('brand');
    $host = preg_replace('#^https?://#', '', base_url());
    $html = '';
    foreach ($lines as $l) {
        if (is_array($l)) {  // [label, url] -> a button
            $html .= '<p style="margin:22px 0"><a href="' . htmlspecialchars($l[1]) . '" style="display:inline-block;background:#7A1F2E;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600">' . htmlspecialchars($l[0]) . '</a></p>';
        } else {
            if (str_starts_with($l, '# ')) $html .= '<h1 style="margin:0 0 16px;font-family:Georgia,serif;font-weight:normal;font-size:26px;line-height:1.25;color:#3E1A20">' . htmlspecialchars(substr($l, 2)) . '</h1>';
            elseif (str_starts_with($l, '[box]')) {  // label: value rows
                $rows = '';
                foreach (explode("\n", trim(substr($l, 5))) as $i => $r) {
                    [$k, $v] = array_pad(explode(': ', $r, 2), 2, '');
                    $rows .= $v === '' ? '<tr><td colspan="2" style="padding:0 0 8px;font-weight:700;color:#7A1F2E;letter-spacing:.06em;text-transform:uppercase;font-size:12px">' . htmlspecialchars($k) . '</td></tr>'
                        : '<tr><td style="padding:6px 12px 6px 0;color:#8A6463;border-top:1px solid #F0E2DD;white-space:nowrap">' . htmlspecialchars($k) . '</td><td style="padding:6px 0;border-top:1px solid #F0E2DD;font-weight:600;text-align:right">' . htmlspecialchars($v) . '</td></tr>';
                }
                $html .= '<table role="presentation" style="width:100%;border-collapse:collapse;background:#FBF3EF;border-radius:12px;margin:6px 0 18px;padding:14px 16px;display:block"><tbody style="display:table;width:100%">' . $rows . '</tbody></table>';
            }
            else $html .= '<p style="margin:0 0 14px">' . nl2br(htmlspecialchars($l)) . '</p>';
        }
    }
    $html = '<!doctype html><html><body style="margin:0;background:#FBF3EF;padding:24px 12px;font-family:Arial,Helvetica,sans-serif;color:#3E1A20;font-size:15px;line-height:1.55">'
        . '<div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;padding:28px 26px">'
        . '<p style="margin:0 0 18px;font-family:Georgia,serif;font-size:20px;color:#7A1F2E">' . htmlspecialchars($brand) . '</p>' . $html
        . '<p style="margin:26px 0 0;font-size:12px;color:#8A6463">Questions? Just reply to this email. · ' . htmlspecialchars($host) . '</p></div></body></html>';
    return $html;
}

/** Hands one message over: through the hello@ mailbox (SMTP) when its password is saved, else PHP mail(). */
function mail_deliver(string $to, string $subject, string $body, string $headers, string $from): bool
{
    if (setting('smtp_pass') !== '' && setting('mail_from') !== '') {
        $err = '';
        if (smtp_send($to, $subject, $body, $headers, $err)) return true;
        set_setting('smtp_error', date('Y-m-d H:i') . ' ' . mb_substr($err, 0, 180));
    }
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers, '-f' . $from);
}

/** Minimal SMTP over SSL (Hostinger: smtp.hostinger.com:465) with AUTH LOGIN. */
function smtp_send(string $to, string $subject, string $body, string $headers, string &$err): bool
{
    $user = setting('mail_from'); $pass = setting('smtp_pass');
    $host = setting('smtp_host') ?: 'smtp.hostinger.com';
    $s = @stream_socket_client('ssl://' . $host . ':465', $no, $str, 12);
    if (!$s) { $err = "connect: $str"; return false; }
    stream_set_timeout($s, 15);
    $read = function () use ($s) { $out = ''; while (($l = fgets($s, 1024)) !== false) { $out .= $l; if (strlen($l) < 4 || $l[3] === ' ') break; } return $out; };
    // $step names the stage in error messages; the command itself is never logged (it can hold the password)
    $cmd = function (string $c, string $want, string $step) use ($s, $read, &$err) { if ($c !== '') fwrite($s, $c . "\r\n"); $r = $read(); if (strncmp($r, $want, strlen($want)) !== 0) { $err = $step . ': ' . trim($r); return false; } return true; };
    $domain = substr(strrchr($user, '@'), 1);
    $msg = 'Date: ' . date('r') . "\r\nTo: <$to>\r\nSubject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\nMessage-ID: <" . bin2hex(random_bytes(12)) . "@$domain>\r\n" . $headers . "\r\n\r\n" . $body;
    $msg = preg_replace('/^\./m', '..', str_replace(["\r\n", "\n"], ["\n", "\r\n"], $msg));
    $ok = $cmd('', '220', 'connect') && $cmd('EHLO ' . $domain, '250', 'hello') && $cmd('AUTH LOGIN', '334', 'login') && $cmd(base64_encode($user), '334', 'login') && $cmd(base64_encode($pass), '235', 'password')
        && $cmd("MAIL FROM:<$user>", '250', 'sender') && $cmd("RCPT TO:<$to>", '250', 'recipient') && $cmd('DATA', '354', 'message') && $cmd($msg . "\r\n.", '250', 'message');
    @fwrite($s, "QUIT\r\n"); fclose($s);
    return $ok;
}

/** True if this kind of email already went to this invite. */
function mail_sent(int $inviteId, string $kind): bool
{
    $st = db()->prepare('SELECT 1 FROM mail_log WHERE invite_id = ? AND kind = ? LIMIT 1');
    $st->execute([$inviteId, $kind]);
    return (bool)$st->fetchColumn();
}

/** Where the business owner gets notified (new payments, refund requests). */
function notify_owner(string $subject, array $lines, string $kind, ?int $inviteId = null): void
{
    $to = setting('notify_email') ?: setting('support_email');
    if ($to) mail_send($to, $subject, $lines, 'owner_' . $kind, $inviteId);
}

function invite_mail_to(array $inv): string
{
    if (!empty($inv['email'])) return (string)$inv['email'];
    if (!empty($inv['user_id'])) { $st = db()->prepare('SELECT email FROM users WHERE id = ?'); $st->execute([$inv['user_id']]); return (string)$st->fetchColumn(); }
    $c = customer_get('invite', (int)$inv['id']);
    return (string)($c['email'] ?? '');
}

/** Sends an email about an invitation to the couple. $once: skip if this kind was already sent. */
function couple_mail(array $inv, string $kind, bool $once = true): bool
{
    if (!empty($inv['is_demo'])) return false;
    $to = invite_mail_to($inv);
    if ($to === '' || ($once && mail_sent((int)$inv['id'], $kind))) return false;
    $t = mail_template($inv, $kind);
    return $t ? mail_send($to, $t[0], $t[1], $kind, (int)$inv['id']) : false;
}

/** [subject, lines] for each email a couple can get. */
function mail_template(array $inv, string $kind): ?array
{
    $d = invite_data($inv);
    $title = invite_title($d);
    $guest = base_url() . '/i/' . $inv['slug'];
    $owner = base_url() . '/p/' . $inv['token'];
    $price = '₹' . number_format(price('premium'));
    $offer = offer_active() ? ' (early couple price, till ' . date('j M', offer_end()) . ')' : '';
    $ends = $inv['expires_at'] ? date('l, j F, g:i a', strtotime((string)$inv['expires_at'])) : '';
    switch ($kind) {
        case 'draft_saved':
            return ["Your wedding invitation is saved: $title", [
                "# Your invitation is saved",
                "Hi! Your wedding invitation for $title is saved. Open it any time to add photos, venues and more functions.",
                ['Open my invitation', $owner],
                "Go live free for " . TRIAL_DAYS . " days, open to all your guests. After that it stays as a preview for " . PREVIEW_OPENS . " people until you keep it live for $price$offer.",
                "This is your private link, so keep it safe."]];
        case 'draft_nudge':
            return ["Your wedding invitation is waiting, $title", [
                "# Your invitation is waiting for you",
                "Hi! Your invitation for $title is still waiting for you. It takes about 2 minutes to finish.",
                ['Finish my invitation', $owner],
                "Go live free for " . TRIAL_DAYS . " days with all your guests. No card needed."]];
        case 'trial_start':
            return ["Your wedding invitation is live: $title", [
                "# You're live, $title!",
                "Congratulations! Your wedding invitation is live for everyone until $ends. Send the link to all your guests now, on WhatsApp or anywhere.",
                ['Share this link with your guests', $guest],
                ['Your private page (edit, photos, RSVPs)', $owner],
                "After that it becomes a preview that " . PREVIEW_OPENS . " more people can open. Keep it live for everyone for a whole year for $price$offer, once. Love it, or your money back in 7 days."]];
        case 'trial_reminder':
            $rs = db()->prepare('SELECT COUNT(*) n, COALESCE(SUM(CASE WHEN attending = 1 THEN guests ELSE 0 END), 0) g FROM rsvps WHERE invite_id = ?'); $rs->execute([$inv['id']]); $rs = $rs->fetch();
            $views = (int)$inv['views'];
            if (!empty($GLOBALS['mail_preview'])) { $views = 34; $rs = ['n' => 12, 'g' => 41]; }
            $act = $views || $rs['n'] ? "Your guests are already using it: $views " . ($views === 1 ? 'open' : 'opens') . ($rs['n'] ? ", {$rs['n']} RSVP" . ($rs['n'] == 1 ? '' : 's') . " ({$rs['g']} coming)" : '') . '.' : '';
            return [($views ? "$views guests opened your invitation. " : '') . "Your free days end tomorrow", array_values(array_filter([
                "# Your free days end tomorrow",
                "Hi! $act",
                "Your free days end on $ends. After that, your link becomes a preview: only " . PREVIEW_OPENS . " more people can open it, with a \"Preview\" label.",
                "Keep it live for everyone for a whole year, through your wedding, for $price$offer, once. Same link, nothing to redo.",
                ['Keep it live', $owner . '#plans']]))];
        case 'trial_ended':
            return ["Your invitation is now a preview: $title", [
                "# Your free days are over",
                "Hi! Your " . TRIAL_DAYS . " free days have ended. Your link still works as a preview: " . PREVIEW_OPENS . " more people can open it, then new guests see \"the couple is putting the finishing touches\".",
                "Keep it live for everyone for a year for $price$offer. Same link, RSVP open, no \"Preview\" label.",
                ['Keep it live for everyone', $owner],
                "Love it, or your money back in 7 days."]];
        case 'preview_full':
            return ["New guests can't open your invitation yet: $title", [
                "# Your preview is full",
                "Hi! " . PREVIEW_OPENS . " people have opened your preview, so new guests now see \"the couple is putting the finishing touches\" instead of your invitation.",
                "Keep it live for everyone for $price$offer and it opens for all your guests again, on the same link.",
                ['Open it for everyone', $owner]]];
        case 'pay_abandoned':
            return ["Your payment didn't finish: $title", [
                "# Your payment didn't finish",
                "Hi! It looks like your payment for $title didn't go through. No money was taken.",
                "If GPay or PhonePe didn't open, try again in Chrome, or pay with a UPI ID or card. It takes a minute.",
                ['Finish payment', $owner . '#plans'],
                "Stuck? Reply to this email or message us on WhatsApp and we'll help."]];
        case 'receipt':
            $amt = '₹' . number_format(((int)$inv['amount']) / 100);
            $paidOn = date('j F Y, g:i a', strtotime((string)$inv['paid_at']));
            $until = date('j F Y', strtotime((string)$inv['expires_at']));
            return ["Payment received, $title is live for everyone", [
                "# Thank you, $title!",
                "We've received your payment. Your wedding invitation is now live for everyone, with RSVP open and no preview label.",
                "[box]Receipt\nAmount paid: $amt\nPaid on: $paidOn\nOrder: " . ($inv['rzp_order_id'] ?: '-') . "\nPayment ID: " . ($inv['rzp_payment_id'] ?: '-') . "\nPlan: Premium, live until $until\nSold by: " . (setting('business_name') ?: setting('brand')),
                ['Share with your guests', $guest],
                ['Your private page (edit, RSVPs, QR for cards)', $owner],
                "Love it, or your money back: if you're not happy, you can request a full refund from your private page within 7 days of payment.",
                ...mail_referral_lines($inv)]];
        case 'refund_requested':
            return ["We've got your refund request: $title", [
                "# We've got your request",
                "Hi! We've received your refund request for $title. We'll process it within 1 working day and email you when it's done.",
                "The money goes back to the account or UPI you paid from, usually in 5 to 7 working days after we process it.",
                "Changed your mind? Just reply to this email."]];
        case 'refund_done':
            $rf = db()->prepare("SELECT amount FROM refunds WHERE invite_id = ? AND status = 'refunded' ORDER BY id DESC LIMIT 1"); $rf->execute([$inv['id']]);
            $ra = '₹' . number_format(((int)(!empty($GLOBALS['mail_preview']) ? $inv['amount'] : $rf->fetchColumn())) / 100);
            return ["Your refund of $ra is on its way", [
                "# Your refund is on its way",
                "Hi! We've refunded $ra for $title. It should reach the account or UPI you paid from within 5 to 7 working days.",
                "Your link now works as a preview. If you'd like to use it again later, you can keep it live from your private page any time.",
                "Thank you for trying " . setting('brand') . ". If anything could have been better, just reply and tell us."]];
        case 'rsvp_digest':
            $st = db()->prepare("SELECT name, attending, guests FROM rsvps WHERE invite_id = ? AND created_at > ? ORDER BY id");
            $since = db()->prepare("SELECT MAX(created_at) FROM mail_log WHERE invite_id = ? AND kind = 'rsvp_digest'"); $since->execute([$inv['id']]);
            $st->execute([$inv['id'], (string)($since->fetchColumn() ?: '1970-01-01')]);
            $new = !empty($GLOBALS['mail_preview']) ? [['name' => 'Anitha Joseph', 'attending' => 1, 'guests' => 4], ['name' => 'Rahul Menon', 'attending' => 1, 'guests' => 2], ['name' => 'Fathima', 'attending' => 0, 'guests' => 0]] : $st->fetchAll();
            if (!$new) return null;
            $coming = array_sum(array_map(fn($r) => $r['attending'] ? (int)$r['guests'] : 0, $new));
            $list = implode("\n", array_map(fn($r) => '• ' . $r['name'] . ': ' . ($r['attending'] ? 'coming, ' . (int)$r['guests'] : "can't come"), array_slice($new, 0, 25)));
            return [count($new) . ' new ' . (count($new) === 1 ? 'reply' : 'replies') . " to your invitation ($coming coming)", [
                "# New replies are in",
                "Hi! New replies to your wedding invitation:", $list . (count($new) > 25 ? "\n…and " . (count($new) - 25) . ' more' : ''),
                ['See all replies and headcount', $owner]]];
    }
    return null;
}

/** "Know another couple?" lines with the couple's own referral link (empty if referrals are switched off). */
function mail_referral_lines(array $inv): array
{
    $off = (int)setting('ref_friend_off'); $reward = (int)setting('ref_reward');
    if ($off <= 0 && $reward <= 0) return [];
    $link = base_url() . '/?ref=' . $inv['slug'] . '&utm_source=email&utm_campaign=referral';
    $msg = "We made our wedding invitation on " . setting('brand') . " and guests love it. Make yours" . ($off > 0 ? " and get ₹$off off with my link" : '') . ":\n" . $link;
    return [
        'Know another couple getting married?' . ($off > 0 ? " They get ₹$off off with your link" : '') . ($reward > 0 ? ", and you get ₹$reward back for each couple who pays." : '.'),
        ['Share with a friend on WhatsApp', 'https://wa.me/?text=' . rawurlencode($msg)],
    ];
}

/** Everything that happens once a real payment lands: Meta purchase, receipt to the couple, a note to the owner. */
function on_paid(array $inv, int $amountPaise): void
{
    capi_purchase($inv, $amountPaise);
    $now = find_invite('id', (string)$inv['id']) ?: $inv;
    if ((int)$now['amount'] <= 100 || !empty($now['is_demo'])) return;
    try { partner_on_paid($inv, $amountPaise); } catch (Throwable $t) {}
    $later = function () use ($now, $amountPaise) {
        couple_mail($now, 'receipt', true);
        $d = invite_data($now); $c = customer_get('invite', (int)$now['id']);
        notify_owner('New payment ₹' . number_format($amountPaise / 100) . ': ' . invite_title($d), [
            'New payment received.',
            'Couple: ' . invite_title($d) . "\nDesign: " . (THEMES[$now['theme']]['name'] ?? $now['theme']) . "\nName: " . ($c['name'] ?? '-') . "\nPhone: " . ($now['phone'] ?: ($c['phone'] ?? '-')) . "\nEmail: " . invite_mail_to($now) . "\nFirst ad: " . ($now['utm_campaign'] ?: '-') . "\nLast ad: " . ($now['last_campaign'] ?? '-'),
            ['Open in admin', base_url() . '/admin/?v=orders']], 'payment', (int)$now['id']);
    };
    register_shutdown_function(function () use ($later) { if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request(); try { $later(); } catch (Throwable $t) {} });
}

/** Background emails, run after a page is served (at most every 10 minutes). */
function run_mail_jobs(): void
{
    if ((int)setting('mailjobs_at') > time() - 600) return;
    set_setting('mailjobs_at', (string)time());
    $pdo = db();
    $now = now();
    // the day before free days end
    $st = $pdo->prepare("SELECT * FROM invites WHERE trial = 1 AND is_demo = 0 AND trial_reminded = 0 AND expires_at > ? AND expires_at <= ?");
    $st->execute([$now, date('Y-m-d H:i:s', time() + 26 * 3600)]);
    foreach ($st->fetchAll() as $inv) { $pdo->prepare('UPDATE invites SET trial_reminded = 1 WHERE id = ?')->execute([$inv['id']]); couple_mail($inv, 'trial_reminder'); }
    // free days have ended (within the last 3 days)
    $st = $pdo->prepare("SELECT * FROM invites WHERE trial = 1 AND is_demo = 0 AND expires_at <= ? AND expires_at > ?");
    $st->execute([$now, date('Y-m-d H:i:s', time() - 3 * 86400)]);
    foreach ($st->fetchAll() as $inv) couple_mail($inv, 'trial_ended');
    // the free preview is full
    $st = $pdo->prepare("SELECT * FROM invites WHERE is_demo = 0 AND preview_opens >= ? AND (status != 'paid' OR expires_at <= ?)");
    $st->execute([PREVIEW_OPENS, $now]);
    foreach ($st->fetchAll() as $inv) couple_mail($inv, 'preview_full');
    // tapped pay but didn't finish: 1 to 48 hours ago
    $st = $pdo->prepare("SELECT * FROM invites WHERE is_demo = 0 AND checkout_at IS NOT NULL AND checkout_at <= ? AND checkout_at > ? AND (status != 'paid' OR trial = 1 OR amount <= 100)");
    $st->execute([date('Y-m-d H:i:s', time() - 3600), date('Y-m-d H:i:s', time() - 48 * 3600)]);
    foreach ($st->fetchAll() as $inv) couple_mail($inv, 'pay_abandoned');
    // made an invitation, gave an email, didn't go live: a nudge after a day (within a week)
    $st = $pdo->prepare("SELECT * FROM invites WHERE is_demo = 0 AND status != 'paid' AND preview_at IS NULL AND checkout_at IS NULL AND created_at <= ? AND created_at > ?");
    $st->execute([date('Y-m-d H:i:s', time() - 86400), date('Y-m-d H:i:s', time() - 7 * 86400)]);
    foreach ($st->fetchAll() as $inv) couple_mail($inv, 'draft_nudge');
    // new RSVPs: at most one summary email a day per couple
    $st = $pdo->query("SELECT DISTINCT i.* FROM invites i JOIN rsvps r ON r.invite_id = i.id WHERE i.is_demo = 0 AND r.created_at > datetime('now', '-2 days')");
    foreach ($st->fetchAll() as $inv) {
        $last = $pdo->prepare("SELECT MAX(created_at) FROM mail_log WHERE invite_id = ? AND kind = 'rsvp_digest'"); $last->execute([$inv['id']]);
        $l = (string)$last->fetchColumn();
        if ($l !== '' && strtotime($l) > time() - 20 * 3600) continue;
        couple_mail($inv, 'rsvp_digest', false);
    }
}

/* ---------- refunds (7-day money-back promise) ---------- */

const REFUND_DAYS = 7;

/** A real payment made in the last 7 days that has no refund yet. */
function refund_eligible(array $inv): bool
{
    if (empty($inv['paid_at']) || (int)$inv['amount'] <= 100 || !empty($inv['is_demo']) || !empty($inv['trial'])) return false;
    if (strtotime((string)$inv['paid_at']) < time() - REFUND_DAYS * 86400) return false;
    return refund_latest((int)$inv['id']) === null;
}
function refund_latest(int $inviteId): ?array
{
    $st = db()->prepare('SELECT * FROM refunds WHERE invite_id = ? ORDER BY id DESC LIMIT 1');
    $st->execute([$inviteId]);
    return $st->fetch() ?: null;
}

/** Refunds through Cashfree. Returns [ok, message]. */
function refund_process(array $refund): array
{
    $inv = find_invite('id', (string)$refund['invite_id']);
    if (!$inv) return [false, 'Invite not found'];
    $order = (string)$inv['rzp_order_id'];
    if ($order === '' || !cf_live()) return [false, 'No Cashfree order on this invite. Refund it from your Cashfree dashboard, then use "Mark refunded".'];
    $rid = 'RF' . $refund['id'] . 'T' . time();
    $r = cf_request('POST', '/orders/' . rawurlencode($order) . '/refunds', ['refund_amount' => round($refund['amount'] / 100, 2), 'refund_id' => $rid, 'refund_note' => 'Money-back request', 'refund_speed' => 'STANDARD']);
    if ($r['code'] !== 200) {
        $msg = (string)($r['body']['message'] ?? ('Cashfree error ' . $r['code']));
        db()->prepare('UPDATE refunds SET error = ? WHERE id = ?')->execute([$msg, $refund['id']]);
        return [false, $msg];
    }
    refund_mark_done($refund, (string)($r['body']['cf_refund_id'] ?? $rid));
    return [true, 'Refunded through Cashfree'];
}
function refund_mark_done(array $refund, string $ref): void
{
    db()->prepare("UPDATE refunds SET status = 'refunded', cf_refund_id = ?, error = NULL, done_at = ? WHERE id = ?")->execute([$ref, now(), $refund['id']]);
    // the link becomes a preview again
    db()->prepare('UPDATE invites SET expires_at = ?, updated_at = ? WHERE id = ?')->execute([now(), now(), $refund['invite_id']]);
    $inv = find_invite('id', (string)$refund['invite_id']);
    if ($inv) couple_mail($inv, 'refund_done', true);
}
