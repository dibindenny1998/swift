<?php
/* Real couples: finished websites shown as examples, only after the couple agreed (marked in Pulse).
   Visitors see first names, city, photos and design. Never a phone, venue, date, family name or guest reply. */

const REAL_MIN = 3;  // the home page section stays hidden until this many couples agreed
const REAL_CITIES = ['Thiruvananthapuram','Trivandrum','Kollam','Pathanamthitta','Alappuzha','Alleppey','Kottayam','Idukki','Thodupuzha','Ernakulam','Kochi','Cochin','Aluva','Angamaly','Thrissur','Guruvayur','Palakkad','Malappuram','Manjeri','Tirur','Kozhikode','Calicut','Wayanad','Kalpetta','Kannur','Thalassery','Kasaragod',
    'Bengaluru','Bangalore','Mysuru','Mangaluru','Mangalore','Chennai','Coimbatore','Madurai','Salem','Tiruchirappalli','Trichy','Hyderabad','Secunderabad','Vijayawada','Visakhapatnam','Tirupati','Mumbai','Navi Mumbai','Thane','Pune','Nagpur','Nashik','Delhi','New Delhi','Gurugram','Gurgaon','Noida','Ghaziabad','Faridabad',
    'Jaipur','Udaipur','Jodhpur','Ahmedabad','Surat','Vadodara','Rajkot','Lucknow','Kanpur','Agra','Varanasi','Patna','Ranchi','Kolkata','Guwahati','Bhubaneswar','Bhopal','Indore','Raipur','Chandigarh','Ludhiana','Amritsar','Dehradun','Goa','Dubai'];

function real_schema(PDO $pdo, array $cols): void
{
    if (!in_array('real_ok_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN real_ok_at TEXT');   // when the couple said yes; empty means no
    if (!in_array('real_by', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN real_by TEXT');         // who recorded it: couple, owner (they told us), or no (the couple said no or took it back)
    if (!in_array('real_key', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN real_key TEXT');       // public key of the safe copy; never the invite link
}

function real_first(string $n): string
{
    $n = trim(preg_replace('/^(dr|mr|mrs|ms|adv|er)\.?\s+/i', '', trim($n)));
    return mb_substr(preg_split('/[\s,(]+/u', $n)[0] ?? '', 0, 24);
}

/** Only a city we recognise; anything else they typed could be a hall or a home. */
function real_city(array $d): string
{
    foreach ($d['events'] ?? [] as $ev) {
        if (!is_array($ev)) continue;
        $x = ($ev['venue'] ?? '') . ' ' . ($ev['address'] ?? ''); $hit = '';
        foreach (REAL_CITIES as $c) if (preg_match('/\b' . $c . '\b/i', $x) && strlen($c) > strlen($hit)) $hit = $c;
        if ($hit !== '') return $hit;
    }
    return '';
}

/** Fullest first: photos count most, then how much of the website they filled in. */
function real_score(array $row): array
{
    $d = invite_data($row); $n = 0;
    foreach (['story', 'about_p1', 'about_p2', 'p1_family', 'p2_family', 'message', 'notes', 'music', 'video', 'venue_art', 'dress'] as $k) if (trim((string)($d[$k] ?? '')) !== '') $n++;
    foreach ($d['events'] ?? [] as $ev) if (is_array($ev)) $n += 1 + (int)(trim((string)($ev['venue'] ?? '')) !== '');
    return [count((array)($d['photos'] ?? [])), $n, (int)($row['status'] === 'paid' && (int)$row['amount'] > 100), (int)$row['id']];
}

/** Every couple who agreed and has a photo, fullest first. */
function real_couples(): array
{
    static $out = null;
    if ($out !== null) return $out;
    $out = db()->query("SELECT * FROM invites WHERE real_ok_at IS NOT NULL AND real_key IS NOT NULL AND is_demo = 0")->fetchAll();
    $out = array_values(array_filter($out, fn($r) => !empty(invite_data($r)['photos'])));
    usort($out, fn($a, $b) => real_score($b) <=> real_score($a));
    return $out;
}

function real_find(string $key): ?array
{
    if (!preg_match('/^[a-f0-9]{16}$/', $key)) return null;
    $st = db()->prepare('SELECT * FROM invites WHERE real_key = ? AND real_ok_at IS NOT NULL AND is_demo = 0');
    $st->execute([$key]);
    $r = $st->fetch();
    return $r && !empty(invite_data($r)['photos']) ? $r : null;
}

function real_set(array $inv, bool $on, string $by): void
{
    db()->prepare('UPDATE invites SET real_ok_at = ?, real_by = ?, real_key = COALESCE(real_key, ?) WHERE id = ?')->execute([$on ? now() : null, $by, rand_hex(8), $inv['id']]);
}

/** Built from an allow-list, so a field added to invites later can never leak here. */
function real_payload(array $row): array
{
    $d = invite_data($row);
    return ['theme' => $row['theme'], 'plan' => 'premium', 'p1' => real_first((string)($d['p1'] ?? '')), 'p2' => real_first((string)($d['p2'] ?? '')),
        'photos' => array_map(fn($f) => '/m/' . (int)$row['id'] . '/' . $f, array_values((array)$d['photos'])),
        'events' => [], 'no_rsvp' => true, 'brand' => setting('brand'), 'domain' => setting('site_domain')];
}

function real_cards(array $rows): string
{
    $h = '<div class="rc-row">';
    foreach ($rows as $r) {
        $p = real_payload($r); $city = real_city(invite_data($r)); $who = $p['p1'] . ' & ' . $p['p2']; $u = '/real/' . $r['real_key'];
        $h .= '<a class="rc" href="' . e($u) . '" aria-label="See the website of ' . e($who) . '"><span class="rc-ph" data-real="' . e($u) . '?card=1"><img src="' . e($p['photos'][0]) . '" alt="" loading="lazy"></span>'
            . '<b>' . e($who) . '</b><small>' . e($city !== '' ? $city : THEMES[$r['theme']]['name'] . ' design') . '</small></a>';
    }
    // the real website loads inside a card only while that card is on screen
    return $h . '</div><script>(function(){var c=document.querySelectorAll(".rc-ph");if(!("IntersectionObserver" in window))return;'
        . 'var io=new IntersectionObserver(function(es){es.forEach(function(e){var b=e.target,f=b.querySelector("iframe");if(e.isIntersecting&&!f){f=document.createElement("iframe");f.tabIndex=-1;f.setAttribute("aria-hidden","true");f.title="";f.style.transform="scale("+b.clientWidth/390+")";f.onload=function(){setTimeout(function(){f.classList.add("on")},900)};f.src=b.dataset.real;b.appendChild(f);}else if(!e.isIntersecting&&f)f.remove();});},{threshold:.35});'
        . 'c.forEach(function(x){io.observe(x)});})();</script>';
}

/** Home page section. Shows nothing until enough couples agreed. */
function sec_real(): void
{
    $all = real_couples();
    if (count($all) < REAL_MIN) return;
    echo '<section class="sec real-sec"><div class="wrap"><div class="sec-head"><h2>Real couples, real websites</h2><p>Tap one to see the wedding website they made.</p></div>'
        . real_cards(array_slice($all, 0, 8))
        . (count($all) > 8 ? '<p class="rc-more"><a class="btn alt" href="/real">See more real weddings</a></p>' : '') . '</div></section>';
}

/** On the couple's own page once they are shown: see it, or take it off (and put it back). We ask them personally, so nothing shows before that. */
function real_card(array $inv): string
{
    if (empty(invite_data($inv)['photos']) || (int)$inv['is_demo'] === 1 || (empty($inv['real_ok_at']) && ($inv['real_by'] ?? '') !== 'no')) return '';
    $on = !empty($inv['real_ok_at']);
    return '<section class="card real-card" id="show"><h2>' . ($on ? 'Your website is shown as a real example' : 'Your website is no longer shown as an example') . '</h2>'
        . '<p class="lead">' . ($on ? 'Thank you! Other couples can see your first names, city, photos and design.' : 'You can put it back any time.') . '</p>'
        . '<ul class="real-list"><li><b>We show:</b> your first names, city, design and the photos on your website, including ones you add later.</li><li><b>We never show:</b> phone numbers, venue, date, family names or guest replies.</li><li>Please say yes only if you both agree. You can remove it here any time.</li></ul>'
        . '<div class="real-b"><button type="button" class="btn' . ($on ? ' alt' : '') . '" data-real-on="' . ($on ? '0' : '1') . '">' . ($on ? 'Remove our website' : 'Show it again') . '</button>'
        . ($on && $inv['real_key'] ? '<a class="btn alt" href="/real/' . e($inv['real_key']) . '" target="_blank" rel="noopener">See what others see</a>' : '') . '</div><p class="err" role="alert"></p></section>'
        . '<script>(function(){var b=document.querySelector("[data-real-on]");b.addEventListener("click",function(){var er=b.closest("section").querySelector(".err");b.disabled=true;er.textContent="";'
        . 'fetch("/api.php?a=real_ok",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({token:' . json_encode($inv['token']) . ',on:b.dataset.realOn==="1"})}).then(function(r){return r.json()}).then(function(j){if(!j.ok)throw 0;location.hash="show";location.reload();}).catch(function(){b.disabled=false;er.textContent="That didn\'t save. Check your internet and try again.";});});})();</script>';
}
