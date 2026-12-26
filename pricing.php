<?php
require __DIR__ . '/lib/bootstrap.php';
$brand = setting('brand');
site_head("Pricing: Free Wedding Link, Premium ₹" . price('premium') . " | $brand", 'Free for ' . TRIAL_DAYS . ' days with your family and friends. Open it to every guest for a year for ₹' . price('premium') . ' one time, with every function, RSVP, photos and video. Or Built for you, where we set it up for you.',
    '/assets/og/site.jpg', '', ['path' => '/pricing', 'jsonld' => [ld_faq(site_faq()), ld_breadcrumb([['Home', '/'], ['Pricing', '/pricing']])]]);
?>
<body>
<?php site_header('pricing'); ?>
<main>
  <div class="wrap page-head">
    <h1>Simple, one-time prices</h1>
    <p>Make your invitation and try it free with up to <?= TRIAL_OPENS ?> family and friends for <?= TRIAL_DAYS ?> days. Open it to every guest for a whole year, through your wedding, with one payment. No subscription.</p>
  </div>
  <?php sec_pricing(); ?>
  <section class="sec vs-sec">
    <div class="wrap">
      <div class="sec-head"><h2>A video invite, or a wedding website?</h2><p>Many couples send a video invite. Here's what changes when you send a link instead.</p></div>
      <div class="vs-table" role="table" aria-label="Video invite compared with TheWedLink">
        <div class="vs-row vs-headrow" role="row"><span role="columnheader"></span><span role="columnheader">Video invite<small>₹300 to ₹1,500</small></span><span role="columnheader" class="vs-us"><?= e($brand) ?><small>Free for <?= TRIAL_DAYS ?> days · ₹<?= number_format(price('premium')) ?> for a year</small></span></div>
        <?php foreach ([
            ['Beautiful opening animation', 'Yes, plays once', 'Yes, every time a guest opens it'],
            ['Every function: date, time, venue', 'On screen for a few seconds', 'Always there, one tap away'],
            ['Directions to the venue', 'No', 'Google Maps for every function'],
            ['Know who is coming', 'No', 'RSVP and headcount'],
            ['Change a time or venue', 'Make a new video', 'Edit once, same link updates'],
            ['Photos and your story', 'A few frames', 'Gallery of up to 15 photos, plus a video'],
            ['Countdown to the day', 'No', 'Live countdown'],
        ] as [$f, $a, $b]): ?>
        <div class="vs-row" role="row"><span role="cell"><?= e($f) ?></span><span role="cell" class="vs-them"><?= e($a) ?></span><span role="cell" class="vs-us"><?= e($b) ?></span></div>
        <?php endforeach; ?>
      </div>
      <p class="vs-note">Already have a video invite? Add it to your <?= e($brand) ?> page, and guests get the video and all the details in one place.</p>
    </div>
  </section>
  <?php sec_faq(); ?>
</main>
<?php site_footer(); ?>
<?= sticky_cta() ?>
</body>
</html>
