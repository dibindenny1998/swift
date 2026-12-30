<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Kolkata');
mb_internal_encoding('UTF-8');

const APP_VERSION = '1.0.0';
// bcrypt hash of the first admin password. Change it from Admin → Settings; the new one is stored in the database.
const ADMIN_DEFAULT_HASH = '$2y$11$ApuzEe1Z4lTaqYK1tTCOWurl.MtvnTE9WvLQB1nh5wtzOclMU4XNa';

const THEMES = [
    // Free plan: five simple, clean designs.
    'classic'   => ['name' => 'Classic',   'note' => 'Simple black serif on soft ivory', 'tags' => ['modern', 'hindu', 'christian', 'muslim', 'sikh'], 'tier' => 'free'],
    'blush'     => ['name' => 'Blush',     'note' => 'Soft pink with a fine rose line', 'tags' => ['modern', 'hindu', 'christian', 'muslim', 'sikh'], 'tier' => 'free'],
    'terra'     => ['name' => 'Terracotta', 'note' => 'Warm sand with a fine terracotta arch', 'tags' => ['modern', 'hindu', 'christian', 'muslim', 'sikh'], 'tier' => 'free'],
    'olive'     => ['name' => 'Olive',     'note' => 'Soft cream with olive leaf sprigs', 'tags' => ['modern', 'christian', 'hindu', 'kerala'], 'tier' => 'free'],
    'indigo'    => ['name' => 'Indigo',    'note' => 'Crisp white with deep indigo ink', 'tags' => ['modern', 'muslim', 'sikh', 'christian', 'hindu'], 'tier' => 'free'],
    // Standard and above.
    'champagne' => ['name' => 'Champagne', 'note' => 'Gold foil on blush and ivory silk', 'tags' => ['modern'], 'tier' => 'standard'],
    'kasavu'    => ['name' => 'Kasavu',    'note' => 'Ivory and gold, like a Kerala saree border', 'tags' => ['hindu', 'christian', 'kerala'], 'tier' => 'standard'],
    'noor'      => ['name' => 'Noor',      'note' => 'Emerald and gold with a mihrab arch', 'tags' => ['muslim'], 'tier' => 'standard'],
    'sindoor'   => ['name' => 'Sindoor',   'note' => 'Deep red with a gold mandala', 'tags' => ['hindu'], 'tier' => 'standard'],
    'kesar'     => ['name' => 'Kesar',     'note' => 'Royal blue, saffron and phulkari', 'tags' => ['sikh'], 'tier' => 'standard'],
    'grace'     => ['name' => 'Grace',     'note' => 'Dusty blue with a silver olive wreath', 'tags' => ['christian', 'modern'], 'tier' => 'standard'],
    'marigold'  => ['name' => 'Marigold',  'note' => 'Bright garlands for a festive day', 'tags' => ['hindu', 'sikh'], 'tier' => 'standard'],
    'nilavu'    => ['name' => 'Nilavu',    'note' => 'Moonlit navy with hanging diyas', 'tags' => ['hindu', 'muslim', 'modern'], 'tier' => 'standard'],
    'mullappoo' => ['name' => 'Mullappoo', 'note' => 'Jasmine strings on clean white', 'tags' => ['kerala', 'hindu', 'christian', 'modern'], 'tier' => 'standard'],
    'thamara'   => ['name' => 'Thamara',   'note' => 'Soft pink with lotus line art', 'tags' => ['hindu', 'modern'], 'tier' => 'standard'],
    'lavender'  => ['name' => 'Lavender',  'note' => 'Lilac watercolour flowers on soft white', 'tags' => ['modern', 'christian', 'hindu'], 'tier' => 'standard'],
    'mehndi'    => ['name' => 'Mehndi',    'note' => 'Deep green with gold henna paisleys', 'tags' => ['hindu', 'muslim', 'sikh'], 'tier' => 'standard'],
    'gulmohar'  => ['name' => 'Gulmohar',  'note' => 'A flowering branch on warm ivory', 'tags' => ['modern', 'christian', 'muslim'], 'tier' => 'standard'],
    // Premium designs (₹499 plan).
    'bloom'     => ['name' => 'Bloom',     'note' => 'Your photo in a blush floral arch window', 'tags' => ['modern', 'hindu', 'christian', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'mughal'    => ['name' => 'Mughal',    'note' => 'Ivory and gold arches with a dome', 'tags' => ['muslim', 'hindu', 'sikh'], 'tier' => 'premium'],
    'lumiere'   => ['name' => 'Lumière',   'note' => 'Your photo full screen, names in white', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'journal'   => ['name' => 'Journal',   'note' => 'A taped photo and handwritten names', 'tags' => ['modern', 'christian', 'hindu', 'kerala'], 'tier' => 'premium'],
    'vogue'     => ['name' => 'Vogue',     'note' => 'A magazine cover of the two of you', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh'], 'tier' => 'premium'],
    'sage'      => ['name' => 'Sage',      'note' => 'Olive watercolour and a timeline of your day', 'tags' => ['modern', 'christian', 'kerala'], 'tier' => 'premium'],
    'seal'      => ['name' => 'Wax Seal',  'note' => 'Opens from a sealed champagne envelope', 'tags' => ['modern', 'christian', 'hindu', 'muslim'], 'tier' => 'premium'],
    'ink'       => ['name' => 'Ink',       'note' => 'A handwritten letter with a heart on the date', 'tags' => ['modern', 'christian'], 'tier' => 'premium'],
    'satin'     => ['name' => 'Satin',     'note' => 'Blush silk drapes part on an embroidered stage', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'kumkum'    => ['name' => 'Kumkum',    'note' => 'Maroon silk, a sealed envelope and old gold paper', 'tags' => ['modern', 'hindu', 'christian', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'memoir'    => ['name' => 'Memoir',    'note' => 'Your photo in black and white, blooming into colour', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'kolam'     => ['name' => 'Kolam',     'note' => 'Carved temple doors, a gopuram at dawn and Kanjivaram silk', 'tags' => ['hindu', 'modern'], 'tier' => 'premium'],
    'kayal'     => ['name' => 'Kayal',     'note' => 'The backwaters in watercolour, a gold heart seal', 'tags' => ['modern', 'christian', 'hindu', 'kerala'], 'tier' => 'premium'],
    'rosewood'  => ['name' => 'Rosewood',  'note' => 'A velvet envelope, a wax seal and golden light', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh'], 'tier' => 'premium'],
    'toile'     => ['name' => 'Toile',     'note' => 'Navy line drawings, a gazebo and a calendar', 'tags' => ['modern', 'christian'], 'tier' => 'premium'],
    'velvet'    => ['name' => 'Velvet',    'note' => 'Wine velvet with art deco gold', 'tags' => ['modern'], 'tier' => 'premium'],
    'gopuram'   => ['name' => 'Gopuram',   'note' => 'Temple tower in gold on maroon', 'tags' => ['hindu', 'kerala'], 'tier' => 'premium'],
    'mayil'     => ['name' => 'Mayil',     'note' => 'Peacock feathers in teal and gold', 'tags' => ['hindu', 'kerala', 'modern'], 'tier' => 'premium'],
    'qamar'     => ['name' => 'Qamar',     'note' => 'Midnight lanterns and a crescent moon', 'tags' => ['muslim'], 'tier' => 'premium'],
    'chapel'    => ['name' => 'Chapel',    'note' => 'Stained-glass arch and a gold cross', 'tags' => ['christian', 'kerala'], 'tier' => 'premium'],
    'reel'      => ['name' => 'Reel', 'note' => 'Your own film plays behind your names', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'mono'      => ['name' => 'Monochrome', 'note' => 'Black and white, like a fashion editorial', 'tags' => ['modern', 'christian', 'hindu', 'muslim', 'sikh', 'kerala'], 'tier' => 'premium'],
    'jaipur'    => ['name' => 'Jaipur',    'note' => 'Pink sandstone palace arches', 'tags' => ['hindu', 'sikh'], 'tier' => 'premium'],
];

/* Showcase order and what makes each Premium design special. Must match ANIM / PHOTO_LED in assets/invite.js. */
const PHOTO_LED_THEMES = ['memoir', 'lumiere', 'vogue', 'journal', 'bloom'];
const THEME_FX = ['bloom' => 'petals', 'lumiere' => 'bokeh', 'journal' => 'confetti', 'vogue' => 'flash', 'mughal' => 'stars', 'sage' => 'leaves', 'seal' => 'blossom', 'ink' => 'hearts',
    'rosewood' => 'petals', 'kayal' => 'blossom', 'satin' => 'blossom', 'kumkum' => 'petals', 'kolam' => 'dust', 'memoir' => 'petals', 'toile' => 'butterflies', 'velvet' => 'dust', 'gopuram' => 'marigolds', 'mayil' => 'feathers', 'qamar' => 'lanterns', 'chapel' => 'light', 'jaipur' => 'kites', 'mono' => 'grain',
    'champagne' => 'bubbles', 'nilavu' => 'fireflies', 'kasavu' => 'dust', 'noor' => 'stars', 'sindoor' => 'petals', 'kesar' => 'sparkle', 'grace' => 'light', 'marigold' => 'marigolds',
    'mullappoo' => 'blossom', 'thamara' => 'petals', 'lavender' => 'petals', 'mehndi' => 'leaves', 'gulmohar' => 'petals', 'reel' => 'dust'];
/* What happens when a guest opens each design: shown on the design cards. */
const THEME_OPEN = ['classic' => 'Doors slide open', 'blush' => 'The card lifts away', 'terra' => 'The card slips away', 'olive' => 'Fades like morning mist', 'indigo' => 'Opens like a book', 'champagne' => 'Gold bubbles lift the card', 'kasavu' => 'Guests light the lamp',
    'noor' => 'Arched doors open', 'sindoor' => 'A spinning mandala', 'kesar' => 'Phulkari border opens', 'grace' => 'A wreath of light', 'marigold' => 'Garlands drop away',
    'nilavu' => 'Guests light the diyas', 'mullappoo' => 'Jasmine curtains part', 'thamara' => 'A lotus blooms open', 'lavender' => 'Blown away on a breeze', 'mehndi' => 'Henna draws itself',
    'gulmohar' => 'Falls like a petal', 'bloom' => 'Step through a flower arch', 'mughal' => 'Palace gates swing open', 'lumiere' => 'A 3-2-1 film countdown', 'journal' => 'An album cover opens',
    'vogue' => 'A magazine cover splits', 'sage' => 'Watercolour pulls away', 'seal' => 'Break the wax seal', 'rosewood' => 'The seal breaks and light pours out', 'satin' => 'Silk drapes part, take your seat', 'kayal' => 'Open the envelope, scratch to reveal the date', 'kumkum' => 'Break the seal, scratch the gold for the date', 'kolam' => 'Temple doors swing open onto the gopuram', 'memoir' => 'Your photo blooms from black and white into colour', 'ink' => 'A folded letter opens', 'toile' => 'Sketched in ink',
    'velvet' => 'Velvet curtains rise', 'gopuram' => 'Guests ring the temple bell', 'mayil' => 'Peacock feathers fan out', 'qamar' => 'Lanterns float into the night',
    'chapel' => 'Light through stained glass', 'jaipur' => 'Palace windows open', 'mono' => 'A camera shutter clicks', 'reel' => 'Your film plays in the header'];

/* Design scores out of 10 (visual review, Nov 2026). Designs are shown best first everywhere. */
const THEME_SCORE = ['satin' => 9.5, 'rosewood' => 9.4, 'kayal' => 9.3, 'kumkum' => 9.3, 'kolam' => 9.3, 'memoir' => 9.3, 'vogue' => 9.2, 'lumiere' => 9.0, 'mono' => 9.0, 'velvet' => 8.7, 'reel' => 8.6, 'gopuram' => 8.5, 'qamar' => 8.4,
    'bloom' => 8.3, 'kasavu' => 8.2, 'journal' => 8.1, 'mughal' => 8.0, 'noor' => 8.0, 'nilavu' => 7.9, 'mayil' => 7.8, 'champagne' => 7.6,
    'sindoor' => 7.5, 'mehndi' => 7.5, 'kesar' => 7.4, 'chapel' => 7.4, 'sage' => 7.3, 'ink' => 7.3, 'seal' => 7.0, 'jaipur' => 7.0, 'toile' => 7.0,
    'mullappoo' => 6.9, 'thamara' => 6.9, 'gulmohar' => 6.8, 'marigold' => 6.8, 'lavender' => 6.8, 'terra' => 6.8, 'grace' => 6.5, 'indigo' => 6.5,
    'classic' => 6.4, 'olive' => 6.4, 'blush' => 6.2];

/** All designs in showcase order: highest score first. */
function showcase_themes(): array
{
    $ids = array_keys(THEMES);
    $pos = array_flip($ids);
    usort($ids, fn($a, $b) => [-(THEME_SCORE[$a] ?? 0), $pos[$a]] <=> [-(THEME_SCORE[$b] ?? 0), $pos[$b]]);
    $out = [];
    foreach ($ids as $id) $out[$id] = THEMES[$id];
    return $out;
}

/** Designs whose picture works without a couple in it. New visitors see these first in the builder. */
const ART_FIRST = ['rosewood', 'kayal', 'kolam', 'satin', 'kumkum', 'mono', 'gopuram'];

/** All designs for a new visitor in the builder: the artwork designs first, then the rest in showcase order. */
function builder_themes(): array
{
    $all = showcase_themes();
    $out = [];
    foreach (ART_FIRST as $id) if (isset($all[$id])) $out[$id] = $all[$id];
    return $out + $all;
}

const CATEGORIES = ['hindu' => 'Hindu', 'christian' => 'Christian', 'muslim' => 'Muslim', 'sikh' => 'Sikh', 'kerala' => 'Kerala', 'modern' => 'Modern'];

/* Placeholder reviews shown (labelled as samples) until real ones are added in Admin > Settings. */
const SAMPLE_REVIEWS = [
    ['name' => 'Anjali & Rohit', 'place' => 'Kochi', 'text' => 'We sent one link to both families and stopped answering "where is the hall?" calls. The map button alone was worth it.'],
    ['name' => 'Fathima & Irfan', 'place' => 'Kozhikode', 'text' => 'Our reception time changed two days before. We updated it once and every guest saw the new time. No second card, no confusion.'],
    ['name' => 'Sneha & Karthik', 'place' => 'Bengaluru', 'text' => 'The RSVP count told the caterer exactly how many plates to plan for each function. Our parents loved the photos and the story.'],
];
function site_reviews(): array
{
    $r = json_decode(setting('reviews'), true);
    $r = is_array($r) ? array_values(array_filter($r, fn($x) => is_array($x) && trim((string)($x['text'] ?? '')) !== '')) : [];
    return $r ?: SAMPLE_REVIEWS;
}
const PLAN_NAMES = ['free' => 'Free', 'standard' => 'Standard', 'premium' => 'Premium'];
const PLAN_RANK = ['free' => 0, 'standard' => 1, 'premium' => 2];
const TIER_NAMES = ['free' => 'Free', 'standard' => 'Premium', 'premium' => 'Premium'];

const PLAN_LIMITS = [
    'free'     => ['events' => 1, 'photos' => 1,  'rsvp' => false, 'music' => false, 'gifts' => false, 'video' => false, 'badge' => true],
    'standard' => ['events' => 3, 'photos' => 5,  'rsvp' => false, 'music' => false, 'gifts' => false, 'video' => false, 'badge' => true],
    'premium'  => ['events' => 6, 'photos' => 15, 'rsvp' => true,  'music' => true,  'gifts' => true,  'video' => true,  'badge' => false],
];

const MAX_GIFTS = 40;

/** How long a published invite stays live, in months. */
const PLAN_MONTHS = ['free' => 1, 'standard' => 6, 'premium' => 12];

function plan_term(string $plan): string
{
    $m = PLAN_MONTHS[$plan] ?? 12;
    return $m === 12 ? '1 year' : ($m === 1 ? '1 month' : $m . ' months');
}

/** End date for a plan bought or upgraded now; an upgrade never shortens the time left. */
function new_expiry(string $plan, ?string $current = null): string
{
    $end = date('Y-m-d H:i:s', strtotime('+' . (PLAN_MONTHS[$plan] ?? 12) . ' months'));
    return ($current && $current > $end) ? $current : $end;
}

/** When an invite's link stops working (older invites without a stored date use paid date + plan term). */
function invite_expiry(array $inv): ?string
{
    if ($inv['status'] !== 'paid') return null;
    if (!empty($inv['expires_at'])) return $inv['expires_at'];
    return date('Y-m-d H:i:s', strtotime(($inv['paid_at'] ?: $inv['updated_at']) . ' +' . (PLAN_MONTHS[$inv['plan']] ?? 12) . ' months'));
}

function invite_expired(array $inv): bool
{
    $e = invite_expiry($inv);
    return $e !== null && $e < now();
}

function theme_tier(string $theme): string { return THEMES[$theme]['tier'] ?? 'standard'; }
/** Can an invite on $plan use $theme? Free designs work on every plan; premium designs need Premium. */
function theme_allowed(string $theme, string $plan): bool
{
    return isset(THEMES[$theme]) && (PLAN_RANK[$plan] ?? 2) >= PLAN_RANK[theme_tier($theme)];
}
/** Cheapest plan that includes a design. */
function min_plan_for(string $theme): string { return theme_tier($theme); }
function themes_by_tier(string $tier): array { return array_keys(array_filter(THEMES, fn($t) => $t['tier'] === $tier)); }

/* ---------- storage ---------- */

function data_dir(): string
{
    static $dir = null;
    if ($dir !== null) return $dir;
    // Prefer a folder outside public_html so git deploys never touch customer data.
    $candidates = [dirname(__DIR__, 2) . '/wedlink-data', dirname(__DIR__) . '/data'];
    foreach ($candidates as $c) {
        if ((is_dir($c) || @mkdir($c, 0750, true)) && is_writable($c)) { $dir = $c; break; }
    }
    if ($dir === null) {
        http_response_code(500);
        exit('Storage folder is not writable.');
    }
    if (!is_dir($dir . '/uploads')) @mkdir($dir . '/uploads', 0750, true);
    if (!file_exists($dir . '/.htaccess')) @file_put_contents($dir . '/.htaccess', "Require all denied\n");
    return $dir;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . data_dir() . '/wedlink.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA journal_mode=WAL; PRAGMA busy_timeout=5000; PRAGMA foreign_keys=ON;');
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invites (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            slug TEXT UNIQUE NOT NULL,
            token TEXT UNIQUE NOT NULL,
            theme TEXT NOT NULL,
            data TEXT NOT NULL,
            plan TEXT NOT NULL DEFAULT 'premium',
            pending_plan TEXT,
            status TEXT NOT NULL DEFAULT 'draft',
            phone TEXT, email TEXT,
            amount INTEGER NOT NULL DEFAULT 0,
            is_demo INTEGER NOT NULL DEFAULT 0,
            rzp_order_id TEXT, rzp_payment_id TEXT,
            utm_source TEXT, utm_campaign TEXT, fbclid TEXT, fbp TEXT, user_agent TEXT, ip TEXT,
            views INTEGER NOT NULL DEFAULT 0,
            purchase_tracked INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL, updated_at TEXT NOT NULL,
            checkout_at TEXT, paid_at TEXT
        );
        CREATE INDEX IF NOT EXISTS idx_inv_status ON invites(status, created_at);
        CREATE INDEX IF NOT EXISTS idx_inv_order ON invites(rzp_order_id);
        CREATE TABLE IF NOT EXISTS rsvps (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            invite_id INTEGER NOT NULL REFERENCES invites(id) ON DELETE CASCADE,
            name TEXT NOT NULL, phone TEXT, attending INTEGER NOT NULL, guests INTEGER NOT NULL DEFAULT 1,
            message TEXT, created_at TEXT NOT NULL
        );
        CREATE INDEX IF NOT EXISTS idx_rsvp_inv ON rsvps(invite_id);
        CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT);
        CREATE TABLE IF NOT EXISTS adspend (
            id INTEGER PRIMARY KEY AUTOINCREMENT, day TEXT NOT NULL, amount INTEGER NOT NULL, note TEXT, created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS visits (day TEXT PRIMARY KEY, landing INTEGER NOT NULL DEFAULT 0, create_views INTEGER NOT NULL DEFAULT 0);
        CREATE TABLE IF NOT EXISTS gift_claims (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            invite_id INTEGER NOT NULL REFERENCES invites(id) ON DELETE CASCADE,
            gift_id TEXT NOT NULL, name TEXT NOT NULL, phone TEXT, message TEXT, created_at TEXT NOT NULL
        );
        CREATE UNIQUE INDEX IF NOT EXISTS idx_gift_once ON gift_claims(invite_id, gift_id);
        CREATE TABLE IF NOT EXISTS biodata (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            token TEXT UNIQUE NOT NULL,
            template TEXT NOT NULL DEFAULT 'royal',
            data TEXT NOT NULL,
            photo TEXT,
            phone TEXT, email TEXT,
            paid INTEGER NOT NULL DEFAULT 0, is_demo INTEGER NOT NULL DEFAULT 0, amount INTEGER NOT NULL DEFAULT 0,
            rzp_order_id TEXT, rzp_payment_id TEXT,
            utm_source TEXT, utm_campaign TEXT, fbclid TEXT, ip TEXT,
            downloads INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL, updated_at TEXT NOT NULL, checkout_at TEXT, paid_at TEXT
        );
        CREATE INDEX IF NOT EXISTS idx_bio_order ON biodata(rzp_order_id);
        CREATE TABLE IF NOT EXISTS enquiries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL, phone TEXT NOT NULL, email TEXT, wedding_date TEXT, wants TEXT, message TEXT,
            status TEXT NOT NULL DEFAULT 'new', ip TEXT, created_at TEXT NOT NULL
        );
    ");
    // v2 pricing: Basic ₹199, Premium ₹499 (runs once, even if old prices were saved in admin)
    // v3: each published invite has its own end date (Free 3 months, Standard 6, Premium 12)
    $rcols = array_column($pdo->query('PRAGMA table_info(rsvps)')->fetchAll(), 'name');
    if ($rcols && !in_array('events', $rcols, true)) $pdo->exec('ALTER TABLE rsvps ADD COLUMN events TEXT');
    $cols = array_column($pdo->query('PRAGMA table_info(invites)')->fetchAll(), 'name');
    if (!in_array('expires_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN expires_at TEXT');
    // v5: referrals (who sent this couple, and how much reward credit they have used) and customer details
    if (!in_array('referred_by', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN referred_by INTEGER');
    if (!in_array('ref_used', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN ref_used INTEGER NOT NULL DEFAULT 0');
    if (!in_array('trial', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN trial INTEGER NOT NULL DEFAULT 0');
    if (!in_array('preview_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN preview_at TEXT');
    if (!in_array('last_campaign', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN last_campaign TEXT');
    if (!in_array('last_source', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN last_source TEXT');
    if (!in_array('preview_opens', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN preview_opens INTEGER NOT NULL DEFAULT 0');
    // paid couples can choose to show a small "Make yours" line (off by default: Premium promises no mark)
    if (!in_array('show_ref', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN show_ref INTEGER NOT NULL DEFAULT 0');
    if (!in_array('link_mails', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN link_mails INTEGER NOT NULL DEFAULT 0');
    if (!in_array('link_mailed_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN link_mailed_at TEXT');
    if (!in_array('trial_ip', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN trial_ip TEXT');
    if (!in_array('trial_started_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN trial_started_at TEXT');
    if (!in_array('trial_reminded', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN trial_reminded INTEGER NOT NULL DEFAULT 0');
    // a couple not ready to go live yet can save their design to WhatsApp; the free days start only when they choose
    if (!in_array('saved_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN saved_at TEXT');
    // a couple can show the family preview before giving a number; the free days still start only with the number
    if (!in_array('peek_at', $cols, true)) $pdo->exec('ALTER TABLE invites ADD COLUMN peek_at TEXT');
    $pdo->exec("CREATE TABLE IF NOT EXISTS customers (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        kind TEXT NOT NULL, ref_id INTEGER NOT NULL,
        name TEXT NOT NULL, phone TEXT NOT NULL, email TEXT,
        address TEXT, city TEXT, state TEXT, pincode TEXT,
        created_at TEXT NOT NULL, updated_at TEXT NOT NULL,
        UNIQUE(kind, ref_id)
    )");
    $pdo->exec('CREATE INDEX IF NOT EXISTS idx_inv_ref ON invites(referred_by)');
    accounts_schema($pdo);
    real_schema($pdo, $cols);
    mail_schema($pdo);
    partner_schema($pdo);
    // v4: brand renamed to TheWedLink (only if the old default was saved in admin)
    if (!$pdo->query("SELECT 1 FROM settings WHERE k = 'mig_brand_v4'")->fetchColumn()) {
        $pdo->exec("UPDATE settings SET v = 'TheWedLink' WHERE k IN ('brand', 'business_name') AND v = 'WedLink'");
        $pdo->exec("INSERT OR REPLACE INTO settings(k, v) VALUES ('mig_brand_v4', '1')");
    }
    if (!$pdo->query("SELECT 1 FROM settings WHERE k = 'mig_prices_v2'")->fetchColumn()) {
        $pdo->exec("INSERT OR REPLACE INTO settings(k, v) VALUES ('price_standard', '199'), ('price_premium', '499'), ('mig_prices_v2', '1')");
    }
    // v6 (Nov 2026 review): three plans, Premium ₹999, no strikethrough offer, free biodata
    if (!$pdo->query("SELECT 1 FROM settings WHERE k = 'mig_plans_v6'")->fetchColumn()) {
        $pdo->exec("INSERT OR REPLACE INTO settings(k, v) VALUES ('price_premium', '999'), ('offer_on', '0'), ('mig_plans_v6', '1')");
    }
    // v7: support WhatsApp number (editable in Admin > Settings)
    if (!$pdo->query("SELECT 1 FROM settings WHERE k = 'mig_wa_v7'")->fetchColumn()) {
        if (!trim((string)$pdo->query("SELECT v FROM settings WHERE k = 'support_phone'")->fetchColumn())) $pdo->exec("INSERT OR REPLACE INTO settings(k, v) VALUES ('support_phone', '8086207968')");
        $pdo->exec("INSERT OR REPLACE INTO settings(k, v) VALUES ('mig_wa_v7', '1')");
    }
    return $pdo;
}

function now(): string { return date('Y-m-d H:i:s'); }

/* ---------- settings ---------- */

/** Reviewer test login (payment gateway checks): a fixed email + 6-digit code set in Admin. Empty = off. */
function test_login_match(string $email, ?string $code = null): bool
{
    $te = strtolower(trim(setting('test_email'))); $tc = trim(setting('test_code'));
    if ($te === '' || !preg_match('/^\d{6}$/', $tc) || $email !== $te) return false;
    return $code === null || hash_equals($tc, $code);
}

/** Launch offer while online payments are not connected: the first couples get Premium free. n = this couple's number. */
function launch_spot(): array
{
    $st = db()->prepare("SELECT COUNT(*) FROM invites WHERE status = 'paid' AND is_demo = 1 AND amount > 0 AND paid_at >= ? AND email IS NOT ? ");
    $st->execute([setting('launch_from') ?: '2026-11-21 00:00:00', strtolower(trim(setting('test_email'))) ?: '-']);
    $taken = (int)$st->fetchColumn();
    $total = max(0, (int)setting('launch_total'));
    return ['n' => $taken + 1, 'total' => $total, 'taken' => $taken];
}

const SETTING_DEFAULTS = [
    'brand'           => 'TheWedLink',
    'business_name'   => 'TheWedLink',
    'site_domain'     => 'thewedlink.in',
    'demo_video'      => 'https://youtu.be/Kni0Nd76X5A',
    'support_phone'   => '',
    'support_email'   => '',
    'notify_email'    => '',
    'test_email'      => '',
    'launch_total'    => '25',
    'launch_from'     => '2026-11-21 00:00:00',
    'test_code'       => '',
    'address'         => 'Bangalore, Karnataka, India',
    'price_standard'  => '199',
    'price_premium'   => '499',
    'price_biodata'   => '399',
    'ref_friend_off'  => '50',
    'google_client_id' => '',
    'mail_from'       => '',
    'smtp_pass'       => '',
    'smtp_host'       => '',
    'smtp_error'      => '',
    'offer_on'        => '0',
    'founding_on'     => '0',
    'reviews_on'      => '1',
    'reviews_real'    => '0',
    'reviews'         => '',
    'price_built'     => '1999',
    'founding_price'  => '999',
    'founding_total'  => '25',
    'founding_taken'  => '0',
    'founding_until'  => '2027-01-31 23:59:59',
    'price_next'      => '899',                 // Premium price from price_next_at (set Dec 2026: ₹999 -> ₹899 after the ₹699 offer)
    'price_next_at'   => '2026-12-16 00:00:00',
    'offer_premium'   => '299',
    'offer_until'     => '2026-12-31 23:59:59',
    'ref_reward'      => '100',
    'custom_from'     => '',
    'cf_app_id'       => '',
    'cf_secret'       => '',
    'cf_mode'         => 'live',
    'payu_key'        => '',
    'payu_salt'       => '',
    'payu_mode'       => 'test',
    'rzp_key_id'      => '',
    'rzp_key_secret'  => '',
    'rzp_webhook_secret' => '',
    'pixel_id'        => '',
    'clarity_id'      => '',
    'capi_token'      => '',
    'admin_hash'      => '',
];

function setting(string $k): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT k, v FROM settings') as $r) $cache[$r['k']] = (string)$r['v'];
    }
    if (array_key_exists($k, $cache) && $cache[$k] !== '') return $cache[$k];
    return SETTING_DEFAULTS[$k] ?? '';
}

function set_setting(string $k, string $v): void
{
    $st = db()->prepare('INSERT INTO settings(k, v) VALUES(?, ?) ON CONFLICT(k) DO UPDATE SET v = excluded.v');
    $st->execute([$k, $v]);
}

function price(string $plan): int
{
    if ($plan === 'free') return 0;
    if ($plan === 'biodata') return max(1, (int)setting('price_biodata'));
    if ($plan === 'premium' && offer_active()) return offer_price();
    return regular_price($plan);
}
function regular_price(string $plan): int
{
    if ($plan !== 'standard' && setting('price_next') !== '' && time() >= (int)strtotime(setting('price_next_at'))) return max(1, (int)setting('price_next'));
    return max(1, (int)setting($plan === 'standard' ? 'price_standard' : 'price_premium'));
}

/* ---------- launch offer: Premium at a lower price until a set date ---------- */
function offer_end(): int { return (int)strtotime(setting('offer_until') ?: '2026-12-31 23:59:59'); }
function offer_price(): int { return max(1, (int)setting('offer_premium')); }
function offer_active(): bool { return setting('offer_on') === '1' && time() < offer_end() && offer_price() < regular_price('premium'); }
/** "₹499 ₹299" with the old price struck out while the offer runs */
function premium_price_html(?int $amount = null): string
{
    $amount = $amount ?? price('premium');
    return offer_active() ? '<s class="was">₹' . regular_price('premium') . '</s> ₹' . $amount : '₹' . $amount;
}
/** The slim bar at the top of every page with a live countdown */
function offer_bar(): string
{
    $pb = function_exists('partner_bar') ? partner_bar() : '';
    if (!offer_active()) return $pb;
    return $pb . offer_bar_inner();
}
function offer_bar_inner(): string
{
    $end = offer_end();
    return '<div class="offer-bar" id="offer-bar"><a href="/pricing"><b>Early couple offer</b><span class="ob-price">Premium <s>₹' . regular_price('premium') . '</s> ₹' . offer_price() . '</span>'
        . '<span class="ob-left">ends in <span class="ob-cd" data-end="' . ($end * 1000) . '">' . max(0, (int)ceil(($end - time()) / 86400)) . ' days</span></span><span class="ob-go">Grab it →</span></a></div>'
        . '<script>(function(){var e=document.querySelector(".ob-cd");if(!e)return;var end=+e.dataset.end;function p(n){return String(n).padStart(2,"0")}'
        . 'function t(){var s=Math.max(0,Math.floor((end-Date.now())/1000));if(!s){var b=document.getElementById("offer-bar");if(b)b.remove();document.body.classList.remove("has-offer");return}'
        . 'var d=Math.floor(s/86400),h=Math.floor(s%86400/3600),m=Math.floor(s%3600/60),x=s%60;e.textContent=(d?d+"d ":"")+p(h)+"h "+p(m)+"m "+p(x)+"s";}t();setInterval(t,1000);'
        . 'document.body.classList.add("has-offer");})();</script>';
}
/** What it costs to move an invite from its current plan to $target (₹). Drafts pay the full price. */
/** What moving an invite to $target costs, before and after referral discounts (all in ₹). */
function price_breakdown(array $inv, string $target): array
{
    $from = ($inv['status'] === 'paid' && empty($inv['trial'])) ? $inv['plan'] : null;  // a trial pays the full price
    $base = $from === null ? price($target) : max(0, price($target) - price($from));
    // a couple who came from a friend's link gets money off their first payment
    $friend = (!empty($inv['referred_by']) && (int)$inv['amount'] === 0) ? min($base, max(0, (int)setting('ref_friend_off'))) : 0;
    // a couple sent by a partner gets the partner discount instead (never both)
    $partner = function_exists('partner_discount') ? partner_discount($inv, $base) : 0;
    if ($partner > 0) $friend = 0;
    // reward credit this couple earned by sending friends who paid
    $credit = min($base - $friend - $partner, ref_stats($inv)['available']);
    return ['base' => $base, 'friend' => $friend, 'partner' => $partner, 'credit' => max(0, $credit), 'total' => max(0, $base - $friend - $partner - $credit)];
}
function upgrade_price(array $inv, string $target): int { return price_breakdown($inv, $target)['total']; }

/** Referral numbers for an invite: friends who made one from its link, how many paid, and its reward credit (₹). */
function ref_stats(array $inv): array
{
    $st = db()->prepare("SELECT COUNT(*) AS joined, SUM(CASE WHEN amount > 0 AND (is_demo = 0 OR ?) THEN 1 ELSE 0 END) AS paid FROM invites WHERE referred_by = ?");
    $st->execute([payments_live() ? 0 : 1, (int)$inv['id']]);
    $r = $st->fetch() ?: [];
    $joined = (int)($r['joined'] ?? 0); $paid = (int)($r['paid'] ?? 0);
    $earned = $paid * max(0, (int)setting('ref_reward'));
    $used = (int)($inv['ref_used'] ?? 0);
    return ['joined' => $joined, 'paid' => $paid, 'earned' => $earned, 'used' => $used, 'available' => max(0, $earned - $used)];
}

/** Contact details a customer gave before buying or downloading. $kind: invite | biodata */
function customer_get(string $kind, int $refId): ?array
{
    $st = db()->prepare('SELECT * FROM customers WHERE kind = ? AND ref_id = ?');
    $st->execute([$kind, $refId]);
    return $st->fetch() ?: null;
}
const INDIAN_STATES = ['Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala',
    'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh',
    'Uttarakhand', 'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry', 'Outside India'];
function payments_live(): bool { return cf_live() || (setting('payu_key') !== '' && setting('payu_salt') !== ''); }

/* ---------- helpers ---------- */

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    $host = preg_replace('/[^A-Za-z0-9.:-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    return ($https ? 'https' : 'http') . '://' . $host;
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function rand_hex(int $bytes = 16): string { return bin2hex(random_bytes($bytes)); }

function slugify(string $s): string
{
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s) ?? '';
    return trim($s, '-');
}

function is_bot(): bool
{
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    return $ua === '' || (bool)preg_match('/bot|crawl|spider|facebookexternalhit|whatsapp|preview|slurp|curl|wget|python|headless/', $ua);
}

function count_visit(string $col): void
{
    if (is_bot() || !in_array($col, ['landing', 'create_views'], true)) return;
    try {
        $day = date('Y-m-d');
        db()->prepare("INSERT INTO visits(day, $col) VALUES(?, 1) ON CONFLICT(day) DO UPDATE SET $col = $col + 1")->execute([$day]);
        // short-lived log of Create page opens, to tell real visitors from repeat loads (no IPs kept, only a short hash)
        if ($col === 'create_views') {
            $f = data_dir() . '/create_hits.log';
            if (!is_file($f) || filesize($f) < 400000) @file_put_contents($f, date('Y-m-d H:i:s') . "\t" . substr(sha1(($_SERVER['REMOTE_ADDR'] ?? '') . date('Y-m-d')), 0, 8) . "\t" . substr($_SERVER['QUERY_STRING'] ?? '', 0, 120) . "\t" . substr($_SERVER['HTTP_REFERER'] ?? '', 0, 80) . "\t" . substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 160) . "\n", FILE_APPEND);
        }
    } catch (Throwable $t) { /* never block a page on stats */ }
}

function normalize_phone(string $p): string
{
    $d = preg_replace('/\D+/', '', $p) ?? '';
    if (strlen($d) === 12 && str_starts_with($d, '91')) $d = substr($d, 2);
    if (strlen($d) === 11 && str_starts_with($d, '0')) $d = substr($d, 1);
    return $d;
}

function rupees(int $paise): string { return '₹' . number_format($paise / 100, 0, '.', ','); }

function find_invite(string $col, string $val): ?array
{
    if (!in_array($col, ['token', 'slug', 'rzp_order_id', 'id'], true)) return null;
    $st = db()->prepare("SELECT * FROM invites WHERE $col = ? LIMIT 1");
    $st->execute([$val]);
    $row = $st->fetch();
    return $row ?: null;
}

function invite_data(array $inv): array
{
    $d = json_decode($inv['data'], true);
    return is_array($d) ? $d : [];
}

function invite_title(array $d): string
{
    $a = trim((string)($d['p1'] ?? ''));
    $b = trim((string)($d['p2'] ?? ''));
    return trim($a . ($a && $b ? ' & ' : '') . $b) ?: 'Wedding invitation';
}

function sorted_events(array $d): array
{
    $ev = array_values(array_filter($d['events'] ?? [], fn($e) => is_array($e) && !empty($e['date'])));
    usort($ev, fn($a, $b) => strcmp(($a['date'] ?? '') . ($a['time'] ?? ''), ($b['date'] ?? '') . ($b['time'] ?? '')));
    return $ev;
}

/**
 * Which of these functions is the wedding itself? Null when no name says so. Names may be in English or an Indian language.
 * A henna night or an engagement can carry the word too ("മൈലാഞ്ചി കല്യാണം", "Kalyana Nischayam"), so those, then receptions, are only used
 * when nothing clearer is there. Same rule as weddingIndex() in assets/invite.js and assets/create.js: keep the three alike.
 */
function wedding_index(array $events): ?int
{
    $wed = '/wedding|marriage|muhurt|muhoort|kalyan|vivah|nikah|nikkah|thali|minnu|matrimony|shaadi|karaj|maduve|thirumanam|വിവാഹ|കല്യാണ|താലി|മിന്നുകെട്ട|മുഹൂ|നിക്കാഹ|നികാഹ|വേളി|വെഡ്ഡിംഗ|വെഡ്ഡിങ|വെഡിംഗ|വെഡിങ|திருமண|கல்யாண|விவாக|முகூர்த்த|முஹூர்த்த|தாலி|மாங்கல்ய|நிக்காஹ்|వివాహ|పెళ్లి|పెళ్ళి|కళ్యాణ|కల్యాణ|ముహూర్త|మాంగల్య|నిఖా|నికాహ్|विवाह|शादी|लग्न|निकाह|मुहूर्त|आनंद कारज|फेरे|ಮದುವೆ|ವಿವಾಹ|ಕಲ್ಯಾಣ|ಮುಹೂರ್ತ|ಮಾಂಗಲ್ಯ|ಲಗ್ನ|ನಿಕಾಹ್|લગ્ન|বিবাহ|বিয়ে|বিয়ে|ਵਿਆਹ|ਕਾਰਜ/iu';
    $pre = '/engage|betroth|nischa|nishcha|nichaya|sagai|haldi|mehendi|mehndi|mehandi|henna|mylanchi|mailanchi|manjal|sangeet|pre-?\s?wedding|\beve\b|thalen|നിശ്ചയ|മനസ്സമ്മത|മൈലാഞ്ചി|മഞ്ഞൾ|മഞ്ഞള്|ഹൽദി|മെഹന്ദി|സംഗീത|തലേ|நிச்சய|மருதாணி|மெஹந்தி|ஹல்தி|மஞ்சள்|నిశ్చ|మెహందీ|మెహెందీ|హల్దీ|పసుపు|సంగీత్|కూతురు|కొడుకు|सगाई|मंगनी|साखरपुडा|हल्दी|हळद|मेहंदी|मेहँदी|मेहेंदी|संगीत|ನಿಶ್ಚ|ಮೆಹಂದಿ|ಮೆಹೆಂದಿ|ಅರಿಶಿನ|ಹಳದಿ|ಸಂಗೀತ/iu';
    $rec = '/reception|walima|വിരുന്ന|സൽക്കാര|സല്ക്കാര|റിസപ്ഷ|വലീമ|வரவேற்பு|ரிசப்ஷன்|రిసెప్షన్|విందు|रिसेप्शन|प्रीतिभोज|स्वागत समारोह|वलीमा|ಆರತಕ್ಷತೆ|ರಿಸೆಪ್ಷನ್/iu';
    $best = null; $rank = 9;
    foreach ($events as $i => $e) {
        $n = str_replace(["\u{200C}", "\u{200D}"], '', (string)(is_array($e) ? ($e['name'] ?? '') : ''));
        if (!preg_match($wed, $n)) continue;
        $r = preg_match($pre, $n) ? 2 : (preg_match($rec, $n) ? 1 : 0);
        if ($r < $rank) { $rank = $r; $best = $i; }
    }
    return $best;
}

/** Public JSON for the renderer, trimmed to what the plan includes. */
function public_payload(array $inv, ?string $planOverride = null): array
{
    $d = invite_data($inv);
    $plan = $planOverride ?? $inv['plan'];
    $lim = PLAN_LIMITS[$plan] ?? PLAN_LIMITS['premium'];
    $d['theme'] = $inv['theme'];
    $d['plan'] = $plan;
    $d['slug'] = $inv['slug'];
    $d['photos'] = array_map(fn($f) => '/m/' . $inv['id'] . '/' . $f, $d['photos'] ?? []);
    $d['music'] = !empty($d['music']) ? '/m/' . $inv['id'] . '/' . $d['music'] : '';
    $d['venue_art'] = !empty($d['venue_art']) ? '/m/' . $inv['id'] . '/' . $d['venue_art'] : '';
    $d['gifts'] = array_values(array_filter($d['gifts'] ?? [], 'is_array'));
    $d['gifts_taken'] = $d['gifts'] ? array_column(gift_claims((int)$inv['id']), 'gift_id') : [];
    // Never show a design the plan does not include (e.g. after a downgrade by an admin).
    if (!theme_allowed($inv['theme'], $plan)) $d['theme'] = themes_by_tier('free')[0];
    return $d;
}

function json_for_script(array $d): string
{
    return json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

function asset(string $path): string
{
    $file = dirname(__DIR__) . '/' . ltrim($path, '/');
    $v = is_file($file) ? substr((string)filemtime($file), -6) : APP_VERSION;
    return '/' . ltrim($path, '/') . '?v=' . $v;
}

/* ---------- payments ---------- */

function mark_paid(array $inv, string $plan, int $amountPaise, ?string $paymentId, bool $demo = false): void
{
    if ($inv['status'] === 'paid') return;
    $st = db()->prepare("UPDATE invites SET status='paid', plan=?, amount=?, rzp_payment_id=?, is_demo=?, paid_at=?, expires_at=?, updated_at=? WHERE id=? AND status!='paid'");
    $st->execute([$plan, $amountPaise, $paymentId, $demo ? 1 : 0, now(), new_expiry($plan), now(), $inv['id']]);
    if ($st->rowCount() > 0 && !$demo) on_paid($inv, $amountPaise);
}

/** Applies a confirmed payment: publishes a draft, or moves a published invite up to a higher plan. */
function apply_payment(array $inv, int $amountPaise, ?string $paymentId, bool $demo = false): void
{
    $target = isset(PLAN_RANK[$inv['pending_plan'] ?? '']) ? $inv['pending_plan'] : 'premium';
    $credit = price_breakdown($inv, $target)['credit'];
    $before = $inv['plan'] . '|' . $inv['status'];
    apply_payment_inner($inv, $target, $amountPaise, $paymentId, $demo);
    $now = find_invite('token', $inv['token']);
    if ($credit > 0 && $now && $now['plan'] . '|' . $now['status'] !== $before) db()->prepare('UPDATE invites SET ref_used = ref_used + ? WHERE id = ?')->execute([$credit, $inv['id']]);
}
function apply_payment_inner(array $inv, string $target, int $amountPaise, ?string $paymentId, bool $demo): void
{
    if ($inv['status'] !== 'paid') { mark_paid($inv, $target, $amountPaise, $paymentId, $demo); return; }
    if (!empty($inv['trial'])) {  // free trial -> paid: the year starts today
        $st = db()->prepare("UPDATE invites SET plan = ?, amount = ?, rzp_payment_id = ?, is_demo = ?, trial = 0, paid_at = ?, expires_at = ?, updated_at = ? WHERE id = ? AND trial = 1");
        $st->execute([$target, $amountPaise, $paymentId, $demo ? 1 : 0, now(), new_expiry($target), now(), $inv['id']]);
        if ($st->rowCount() > 0 && !$demo) on_paid($inv, $amountPaise);
        return;
    }
    if (PLAN_RANK[$target] > (PLAN_RANK[$inv['plan']] ?? 2) && ($paymentId === null || $paymentId !== $inv['rzp_payment_id'])) {
        $st = db()->prepare("UPDATE invites SET plan = ?, amount = amount + ?, rzp_payment_id = ?, is_demo = CASE WHEN amount = 0 THEN ? ELSE is_demo END, expires_at = ?, updated_at = ? WHERE id = ? AND plan = ?");
        $st->execute([$target, $amountPaise, $paymentId, $demo ? 1 : 0, new_expiry($target, invite_expiry($inv)), now(), $inv['id'], $inv['plan']]);
        if ($st->rowCount() > 0 && !$demo && !$inv['is_demo']) on_paid($inv, $amountPaise);
    }
}

const TRIAL_DAYS = 7;
/** How many different people can open a free family preview link. After that, new visitors see "being updated". */
const PREVIEW_OPENS = 10;
/** How many different people can open a link on the free days (trials started from TRIAL_CAP_FROM; earlier ones were open to everyone). */
const TRIAL_OPENS = 20;
const TRIAL_CAP_FROM = '2026-12-26 17:30:00';
/** The total number of people who can open this link before the couple pays. */
function open_limit(array $inv): int
{
    return !empty($inv['trial_started_at']) && $inv['trial_started_at'] >= TRIAL_CAP_FROM ? TRIAL_OPENS : PREVIEW_OPENS;
}
/** Does this link count people now? Drafts and ended links always do, a running free trial only under the 20-person rule. Paid links never. */
function opens_limited(array $inv): bool
{
    if ($inv['status'] !== 'paid' || invite_expired($inv)) return true;
    return !empty($inv['trial']) && open_limit($inv) === TRIAL_OPENS;
}
/** The couple's own "free days end tomorrow" reminder: [unix time, title, text]. Morning of the day before the end. */
function trial_reminder_parts(array $inv): array
{
    $end = strtotime((string)$inv['expires_at']);
    // 10 am the day before it ends; if that has passed, 10 am on the last day; else in an hour
    $at = strtotime(date('Y-m-d', $end - 86400) . ' 10:00');
    if ($at < time() + 1800) { $at = strtotime(date('Y-m-d', $end) . ' 10:00'); if ($at < time() + 1800 || $at > $end - 3600) $at = time() + 3600; }
    $title = 'Wedding invite: free days end ' . date('j M, g:i a', $end);
    $body = 'Your wedding website for ' . invite_title(invite_data($inv)) . ' becomes a preview on ' . date('j M, g:i a', $end)
        . '. Open it to all your guests for a year, paid once: ' . base_url() . '/p/' . $inv['token'];
    return [$at, $title, $body];
}
/** Publishes a draft on a free Premium trial for TRIAL_DAYS days. */
function start_trial(array $inv): void
{
    if ($inv['status'] === 'paid') return;
    db()->prepare("UPDATE invites SET status='paid', plan='premium', amount=0, is_demo=0, trial=1, paid_at=?, expires_at=?, updated_at=? WHERE id=? AND status!='paid'")
        ->execute([now(), date('Y-m-d H:i:s', strtotime('+' . TRIAL_DAYS . ' days')), now(), $inv['id']]);
}

/** Publishes an invite on the free plan. */
function publish_free(array $inv): void
{
    if ($inv['status'] === 'paid') return;
    db()->prepare("UPDATE invites SET status='paid', plan='free', amount=0, is_demo=0, paid_at=?, expires_at=?, updated_at=? WHERE id=? AND status!='paid'")
        ->execute([now(), new_expiry('free'), now(), $inv['id']]);
}

/** Confirmed biodata payment: removes the watermark. */
function apply_bio_payment(array $bio, int $amountPaise, ?string $paymentId, bool $demo = false): void
{
    if ((int)$bio['paid'] === 1) return;
    db()->prepare('UPDATE biodata SET paid=1, amount=?, rzp_payment_id=?, is_demo=?, paid_at=?, updated_at=? WHERE id=? AND paid=0')
        ->execute([$amountPaise, $paymentId, $demo ? 1 : 0, now(), now(), $bio['id']]);
}

function find_bio(string $col, string $val): ?array
{
    if (!in_array($col, ['token', 'rzp_order_id', 'id'], true)) return null;
    $st = db()->prepare("SELECT * FROM biodata WHERE $col = ? LIMIT 1");
    $st->execute([$val]);
    return $st->fetch() ?: null;
}

function gift_claims(int $inviteId): array
{
    $st = db()->prepare('SELECT * FROM gift_claims WHERE invite_id = ? ORDER BY id');
    $st->execute([$inviteId]);
    return $st->fetchAll();
}

function rzp_request(string $method, string $path, ?array $body = null): array
{
    $ch = curl_init('https://api.razorpay.com/v1' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERPWD => setting('rzp_key_id') . ':' . setting('rzp_key_secret'),
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);
    if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    $res = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    $json = is_string($res) ? json_decode($res, true) : null;
    return ['code' => $code, 'body' => is_array($json) ? $json : [], 'error' => $err];
}

/** Server-side Meta Conversions API purchase event (optional; needs pixel id + token). */
function capi_purchase(array $inv, int $amountPaise): void
{
    capi_send($inv, 'Purchase', ['currency' => 'INR', 'value' => $amountPaise / 100, 'content_name' => 'Wedding invite'], 'inv_' . $inv['id'], false);
}

/** One id per couple per day for "went to pay", so Meta counts the browser's and the server's copy once. */
function checkout_event_id(array $inv): string
{
    return 'ic_' . $inv['id'] . '_' . date('Ymd');
}

/**
 * Send one event to the Meta Conversions API. The browser pixel sends the same event with the
 * same event_id, so Meta counts it once. Does nothing until a pixel id and CAPI token are set.
 * $later: send after the reply has gone to the visitor, so the page never waits on Meta.
 */
function capi_send(array $inv, string $event, array $custom, string $eventId, bool $later = true): void
{
    $pixel = setting('pixel_id');
    $token = setting('capi_token');
    if ($pixel === '' || $token === '' || !function_exists('curl_init') || !empty($inv['is_demo'])) return;
    $user = ['client_ip_address' => $inv['ip'] ?? client_ip(), 'client_user_agent' => $inv['user_agent'] ?? ($_SERVER['HTTP_USER_AGENT'] ?? '')];
    if (!empty($inv['phone'])) $user['ph'] = [hash('sha256', '91' . normalize_phone($inv['phone']))];
    if (!empty($inv['email'])) $user['em'] = [hash('sha256', strtolower(trim($inv['email'])))];
    if (!empty($inv['fbp'])) $user['fbp'] = $inv['fbp'];
    elseif (!empty($_COOKIE['_fbp'])) $user['fbp'] = (string)$_COOKIE['_fbp'];
    if (!empty($inv['fbclid'])) $user['fbc'] = 'fb.1.' . (strtotime($inv['created_at']) * 1000) . '.' . $inv['fbclid'];
    if (visitor_id() !== '') $user['external_id'] = [hash('sha256', visitor_id())];
    $payload = json_encode(['data' => [[
        'event_name' => $event,
        'event_time' => time(),
        'event_id' => $eventId,
        'action_source' => 'website',
        'event_source_url' => base_url() . '/p/' . $inv['token'],
        'user_data' => $user,
        'custom_data' => $custom,
    ]]]);
    $go = function () use ($pixel, $token, $payload) {
        $ch = curl_init('https://graph.facebook.com/v19.0/' . rawurlencode($pixel) . '/events?access_token=' . rawurlencode($token));
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_TIMEOUT => 8,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_POSTFIELDS => $payload]);
        @curl_exec($ch);
        curl_close($ch);
    };
    if (!$later) { $go(); return; }
    register_shutdown_function(function () use ($go) {
        if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
        $go();
    });
}

/* ---------- page chrome ---------- */

/** WhatsApp help link to our support number, with a ready message. Empty if no number is set. */
function wa_url(string $msg): string
{
    $ph = normalize_phone(setting('support_phone'));
    return $ph ? 'https://wa.me/91' . $ph . '?text=' . rawurlencode($msg) : '';
}
function wa_help(string $msg, string $label, string $id = ''): string
{
    $u = wa_url($msg);
    if ($u === '') return '';
    return '<a class="wa-help"' . ($id ? ' id="' . e($id) . '"' : '') . ' href="' . e($u) . '" target="_blank" rel="noopener">'
        . '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>'
        . '<span>' . e($label) . '</span></a>';
}

/** Microsoft Clarity: free session recordings and heatmaps (Admin > Settings > Clarity project ID). Typed fields are masked by Clarity. */
function clarity_snippet(): string
{
    $id = setting('clarity_id');
    if (!preg_match('/^[a-z0-9]{6,20}$/i', $id)) return '';
    return '<script>window.wlLater=window.wlLater||function(f){var g=function(){setTimeout(f,2000)};document.readyState===\'complete\'?g():addEventListener(\'load\',g)};(function(c,l,a,r,i,t,y){c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;y=l.getElementsByTagName(r)[0];wlLater(function(){y.parentNode.insertBefore(t,y)});})(window,document,"clarity","script","' . $id . '");</script>';
}

function pixel_snippet(bool $now = false): string
{
    $id = setting('pixel_id');
    if ($id === '' || !preg_match('/^\d{5,20}$/', $id)) return '<script>window.fbq=window.fbq||function(){};</script>';
    $id = e($id);
    $u = $GLOBALS['wl_pixel_user'] ?? [];
    if (visitor_id() !== '') $u['external_id'] = visitor_id();
    $am = $u ? ',' . json_encode($u, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) : '';
    $later = $now ? 'function(f){f()}' : 'wlLater';
    return "<script>window.wlLater=window.wlLater||function(f){var g=function(){setTimeout(f,2000)};document.readyState==='complete'?g():addEventListener('load',g)};!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];({$later})(function(){s.parentNode.insertBefore(t,s)})}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{$id}'{$am});fbq('track','PageView');</script>";
}

/**
 * Page <head>. $seo: ['path' => canonical path, 'noindex' => bool, 'jsonld' => [schema objects]]
 */
function site_head(string $title, string $desc = '', string $ogImage = '/assets/og/site.jpg', string $extraHead = '', array $seo = []): void
{
    $brand = setting('brand');
    $og = str_starts_with($ogImage, 'http') ? $ogImage : base_url() . $ogImage;
    $path = $seo['path'] ?? (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $canonical = base_url() . ($path === '' ? '/' : $path);
    $ld = '';
    foreach ($seo['jsonld'] ?? [] as $obj) {
        $ld .= '<script type="application/ld+json">' . json_encode($obj, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>';
    }
    echo '<!doctype html><html lang="en-IN"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">'
        . '<title>' . e($title) . '</title>'
        . ($desc ? '<meta name="description" content="' . e($desc) . '">' : '')
        . (!empty($seo['noindex']) ? '<meta name="robots" content="noindex, follow">' : '<meta name="robots" content="index, follow, max-image-preview:large">')
        . '<link rel="canonical" href="' . e($canonical) . '">'
        . '<meta property="og:type" content="website"><meta property="og:site_name" content="' . e($brand) . '">'
        . '<meta property="og:locale" content="en_IN"><meta property="og:url" content="' . e($canonical) . '">'
        . '<meta property="og:title" content="' . e($title) . '">'
        . ($desc ? '<meta property="og:description" content="' . e($desc) . '"><meta name="twitter:description" content="' . e($desc) . '">' : '')
        . '<meta property="og:image" content="' . e($og) . '"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="' . e($title) . '">'
        . '<meta name="theme-color" content="#FFF8F6">'
        . '<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/assets/img/favicon-96.png" sizes="96x96" type="image/png"><link rel="icon" href="/assets/img/favicon-192.png" sizes="192x192" type="image/png">'
        . '<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png">'
        . '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
        . '<link rel="stylesheet" crossorigin="anonymous" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Jost:wght@400;500;600;700&display=swap">'
        . '<link rel="stylesheet" href="' . asset('assets/site.css') . '">'
        . '<link rel="stylesheet" href="' . asset('assets/premium.css') . '">'
        . $extraHead . $ld
        // tracking scripts load 2s after the page, so early taps stay fast; their queues start now, so no event is lost.
        // someone arriving from an ad gets the pixel at once, so a quick leaver is still counted
        . pixel_snippet(!empty($_GET['fbclid']) || !empty($_GET['utm_source'])) . clarity_snippet()
        . '<script>(function(){try{var q=new URLSearchParams(location.search);if(q.get("utm_source")||q.get("utm_campaign")||q.get("fbclid"))localStorage.setItem("wl_attr",JSON.stringify({utm_source:q.get("utm_source")||"",utm_campaign:q.get("utm_campaign")||"",fbclid:q.get("fbclid")||"",t:Date.now()}))}catch(e){}})();</script>'
        . '</head>';
}

/* ---------- structured data (schema.org) ---------- */

function ld_org(): array
{
    $o = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => setting('brand'), 'url' => base_url() . '/',
        'logo' => base_url() . '/assets/img/icon-512.png', 'areaServed' => 'IN'];
    if (trim(setting('business_name')) !== '') $o['legalName'] = setting('business_name');
    if (setting('support_email')) $o['email'] = setting('support_email');
    if ($ph = normalize_phone(setting('support_phone'))) $o['telephone'] = '+91' . $ph;
    return $o;
}

function ld_website(): array
{
    return ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => setting('brand'), 'url' => base_url() . '/', 'inLanguage' => 'en-IN'];
}

/** A free-to-use web app (wedding website maker or biodata maker). */
function ld_app(string $name, string $desc, string $path, array $features, array $offers): array
{
    return ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $name, 'description' => $desc,
        'url' => base_url() . $path, 'applicationCategory' => 'LifestyleApplication', 'operatingSystem' => 'Any (web browser)',
        'inLanguage' => 'en-IN', 'isAccessibleForFree' => true, 'featureList' => $features,
        'offers' => array_map(fn($o) => ['@type' => 'Offer', 'name' => $o[0], 'price' => (string)$o[1], 'priceCurrency' => 'INR'], $offers),
        'provider' => ['@type' => 'Organization', 'name' => setting('brand'), 'url' => base_url() . '/']];
}

function ld_faq(array $qa): array
{
    return ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($x) => ['@type' => 'Question', 'name' => $x[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $x[1]]], $qa)];
}

function ld_breadcrumb(array $items): array
{
    $list = [];
    foreach (array_values($items) as $i => [$name, $path]) $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => base_url() . $path];
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}

/** Visible FAQ block; pair it with ld_faq() on the same page. */
function faq_html(array $qa, string $title = 'Questions people ask'): string
{
    $h = '<section class="sec faq-sec"><div class="wrap"><div class="sec-head"><h2>' . e($title) . '</h2></div><div class="faq">';
    foreach ($qa as [$q, $a]) $h .= '<details><summary>' . e($q) . '</summary><p>' . e($a) . '</p></details>';
    return $h . '</div></div></section>';
}

/** Main site header with the menu. $active: designs | pricing | biodata | custom | contact | '' */
function site_header(string $active = ''): void
{
    $brand = e(setting('brand'));
    $items = [
        'designs' => ['/designs', 'Designs'],
        'pricing' => ['/pricing', 'Pricing'],
        'biodata' => ['/biodata', 'Biodata'],
        'custom'  => ['/custom', 'Built for you'],
        'blog'    => ['/blog', 'Blog'],
        'contact' => ['/legal.php?p=contact', 'Contact'],
    ];
    // biodata stays reachable from the footer and its own pages, but is out of the main menu (Dec 2026: no one used it)
    if ($active !== 'biodata') unset($items['biodata']);
    $free = '<span class="free-tag">Free</span>';
    $links = '';
    foreach ($items as $k => [$href, $label]) {
        $links .= '<a href="' . $href . '"' . ($k === $active ? ' aria-current="page"' : '') . '>' . $label . ($k === 'biodata' ? $free : '') . '</a>';
    }
    echo offer_bar() . '<header class="top" id="top"><div class="wrap top-in">'
        . '<a class="logo" href="/"><svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="12" cy="16" r="8.5" fill="none" stroke="#C9727F" stroke-width="2.6"/><circle cx="20" cy="16" r="8.5" fill="none" stroke="#C9A26B" stroke-width="2.6"/></svg>' . $brand . '</a>'
        . '<nav class="menu" id="menu" aria-label="Main">' . $links
        . '<a href="/account"' . ($active === 'account' ? ' aria-current="page"' : '') . ' class="menu-acct">' . (current_user() ? 'My account' : 'Sign in') . '</a>'
        . '<a class="btn small js-make menu-cta" href="/designs">Make our website</a></nav>'
        . ($active === 'biodata' ? '<a class="bio-quick" href="/biodata">Biodata' . $free . '</a>' : '')
        . '<button type="button" class="menu-btn" id="menu-btn" aria-label="Menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>'
        . '</div></header>'
        . '<script>(function(){var b=document.getElementById("menu-btn"),m=document.getElementById("menu"),t=document.getElementById("top");'
        . 'b.addEventListener("click",function(){var o=b.getAttribute("aria-expanded")!=="true";b.setAttribute("aria-expanded",o);t.classList.toggle("menu-open",o);});'
        . 'var ly=scrollY;addEventListener("scroll",function(){var y=scrollY;t.classList.toggle("scrolled",y>8);'
        . 'if(innerWidth<=900&&!t.classList.contains("menu-open")){t.classList.toggle("tuck",y>ly&&y>140);}ly=y;},{passive:true});})();</script>';
}

/** The single bottom action bar on phones. */
function sticky_cta(string $href = '/designs', string $label = 'Create our wedding website', string $note = 'Free for 7 days · No card needed'): string
{
    $cls = $href === '/designs' ? 'btn js-make' : 'btn';
    return '<div class="sticky-cta"><a class="' . $cls . '" href="' . e($href) . '">' . e($label) . '</a><small>' . e($note) . '</small></div>';
}

function site_footer(): void
{
    $brand = e(setting('brand'));
    $wa = normalize_phone(setting('support_phone'));
    $biz = e(setting('business_name')); $mail = e(setting('support_email'));
    echo '<footer class="foot ft"><div class="wrap">'
        . '<div class="ft-top">'
        . '<div class="ft-brand"><a class="ft-logo" href="/">' . $brand . '</a><p>One link for every wedding guest. Maps, RSVP, your story and photos, sent on WhatsApp.</p>'
        . '<a class="ft-cta" href="/designs">Create our wedding website &rarr;</a></div>'
        . '<nav class="ft-col" aria-label="Wedding website"><h3>Wedding website</h3><a href="/designs">Designs</a><a href="/pricing">Pricing</a><a href="/custom">Built for you</a><a href="/sample">See a sample site</a><a href="/blog">Blog</a></nav>'
        . '<nav class="ft-col" aria-label="Free biodata"><h3>Free biodata</h3><a href="/biodata">Biodata maker</a><a href="/biodata/hindu">Hindu</a><a href="/biodata/muslim">Muslim</a><a href="/biodata/christian">Christian</a><a href="/biodata/sikh">Sikh</a><a href="/biodata/jain">Jain</a><a href="/biodata/kerala">Kerala</a></nav>'
        . '<nav class="ft-col" aria-label="Help"><h3>Help</h3><a href="/legal.php?p=contact">Contact</a>'
        . ($wa ? '<a href="https://wa.me/91' . e($wa) . '" rel="noopener">WhatsApp us</a><a href="tel:+91' . e($wa) . '">+91 ' . e($wa) . '</a>' : '')
        . ($mail ? '<a href="mailto:' . $mail . '">' . $mail . '</a>' : '')
        . '<a href="/partner">Become a partner</a><a href="/legal.php?p=terms">Terms</a><a href="/legal.php?p=privacy">Privacy</a><a href="/legal.php?p=refund">Refunds</a><a href="/legal.php?p=delivery">Service delivery</a></nav>'
        . '</div>'
        . '<div class="ft-bottom"><p>&copy; ' . date('Y') . ' ' . $brand . ($biz !== '' && strcasecmp($biz, $brand) !== 0 ? ', owned and operated by ' . $biz : '') . ' · ' . e(setting('address')) . '</p><p>Payments secured by Cashfree</p></div>'
        . '</div></footer>'
        . ($wa ? '<a class="wa-float" href="https://wa.me/91' . e($wa) . '?text=' . rawurlencode('Hi! I have a question about ' . setting('brand') . '.') . '" target="_blank" rel="noopener" aria-label="Questions? WhatsApp us"><svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 00-11.2 19.6L3 29l6.6-1.7A13 13 0 1016 3zm0 23.6c-2 0-3.9-.5-5.6-1.5l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1116 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.7 8.7 0 01-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 00-.9.4 3.6 3.6 0 00-1.1 2.7 6.3 6.3 0 001.3 3.3 14.4 14.4 0 005.5 4.9c2 .9 2.8.9 3.8.8a3.3 3.3 0 002.2-1.5 2.7 2.7 0 00.2-1.5c-.1-.1-.3-.2-.6-.4z"/></svg><span>Questions? WhatsApp us</span></a>' : '')
        // gentle scroll animations on the public pages
        . '<script>(function(){if(!("IntersectionObserver" in window)||matchMedia("(prefers-reduced-motion: reduce)").matches)return;'
        . 'var els=document.querySelectorAll(".sec-head,.gd,.plan,.quick>div,.steps li,.bio-band,.price-strip,.feat>div,.faq details,.cat,.guide-grid>*,.custom-grid>*");'
        . 'var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting||e.boundingClientRect.top<0){e.target.classList.add("rv-on");io.unobserve(e.target);}});},{threshold:.1,rootMargin:"0px 0px -5% 0px"});'
        . 'els.forEach(function(el,i){el.classList.add("rv");el.style.transitionDelay=(i%4)*70+"ms";io.observe(el);});})();</script>';
}
require __DIR__ . '/slots.php';
require __DIR__ . '/real.php';
require __DIR__ . '/biodata.php';
require __DIR__ . '/sections.php';

require_once __DIR__ . '/accounts.php';
require_once __DIR__ . '/payu.php';
require_once __DIR__ . '/cashfree.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/partners.php';

// signed-in customers: open their session before any page output
if (PHP_SAPI !== 'cli' && !empty($_COOKIE['wluser'])) current_user();
// one anonymous id per browser, shared by the pixel and the server (Meta "external_id"), so Meta can join a visitor's events
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    $vid = (string)($_COOKIE['wl_vid'] ?? '');
    if (!preg_match('/^[a-f0-9]{24}$/', $vid)) {
        $vid = rand_hex(12);
        setcookie('wl_vid', $vid, ['expires' => time() + 86400 * 400, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => false, 'samesite' => 'Lax']);
        $_COOKIE['wl_vid'] = $vid;
    }
}
/** The ad that brought the couple back most recently (sent by the page from the visitor's stored ad click). */
function note_last_touch(array $inv, array $j): void
{
    $c = clip((string)($j['src_campaign'] ?? ''), 120); $s = clip((string)($j['src_source'] ?? ''), 80);
    if ($c === '' && $s === '') return;
    db()->prepare('UPDATE invites SET last_campaign = ?, last_source = ? WHERE id = ?')->execute([$c, $s, $inv['id']]);
}
function visitor_id(): string { $v = (string)($_COOKIE['wl_vid'] ?? ''); return preg_match('/^[a-f0-9]{24}$/', $v) ? $v : ''; }

// referral links (/?ref=arjun-meera): remember who sent this visitor for 60 days
if (PHP_SAPI !== 'cli' && isset($_GET['ref']) && is_string($_GET['ref']) && preg_match('/^[a-z0-9-]{3,60}$/', $_GET['ref']) && !headers_sent()) {
    setcookie('wl_ref', $_GET['ref'], ['expires' => time() + 86400 * 60, 'path' => '/', 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'httponly' => true]);
    $_COOKIE['wl_ref'] = $_GET['ref'];
}

/** Every customer's details joined with what they bought, newest first (admin list and CSV). */
function customer_rows(): array
{
    $out = [];
    $rows = db()->query("SELECT c.*, i.slug, i.token AS itok, i.status AS istatus, i.plan, i.amount AS iamount, i.is_demo AS idemo,
            b.token AS btok, b.paid AS bpaid, b.amount AS bamount, b.is_demo AS bdemo
        FROM customers c LEFT JOIN invites i ON c.kind = 'invite' AND i.id = c.ref_id LEFT JOIN biodata b ON c.kind = 'biodata' AND b.id = c.ref_id
        ORDER BY c.id DESC")->fetchAll();
    foreach ($rows as $r) {
        $inv = $r['kind'] === 'invite';
        $paid = $inv ? ($r['istatus'] === 'paid' ? PLAN_NAMES[$r['plan']] ?? $r['plan'] : 'Not published') : ((int)$r['bpaid'] ? 'Clean copy' : 'Free download');
        if (($inv ? $r['idemo'] : $r['bdemo'])) $paid .= ' (test)';
        $out[] = ['created_at' => $r['created_at'], 'for' => $inv ? 'Wedding website' : 'Biodata', 'name' => $r['name'], 'phone' => $r['phone'], 'email' => (string)$r['email'],
            'address' => (string)$r['address'], 'city' => (string)$r['city'], 'state' => (string)$r['state'], 'pincode' => (string)$r['pincode'], 'status' => $paid,
            'amount' => (int)(($inv ? $r['iamount'] : $r['bamount']) ?? 0) / 100, 'link' => $inv ? '/p/' . $r['itok'] : '/b/' . $r['btok']];
    }
    return $out;
}

// trial reminders run after the page has been sent (throttled to every 15 minutes)
if (PHP_SAPI !== 'cli' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    register_shutdown_function(function () {
        if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
        try { run_mail_jobs(); } catch (Throwable $t) {}
    });
}

