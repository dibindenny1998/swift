(function () {
  'use strict';
  var CFG = window.WL_CFG;
  var EX = CFG.existing;
  if (!EX && /[?&]t=[a-z]/.test(location.search)) document.body.classList.add('quick-start');
  var form = document.getElementById('f');
  var panels = Array.prototype.slice.call(document.querySelectorAll('.panel'));
  var navBtns = Array.prototype.slice.call(document.querySelectorAll('.steps-nav button'));
  var TEXT = ['p1', 'p2', 'p1_family', 'p2_family', 'about_p1', 'about_p2', 'story', 'notes', 'dress', 'dress_colors', 'intro', 'line', 'message', 'closing', 'contact_name', 'contact_phone', 'gift_note', 'video'];
  var EVENT_SETS = {
    hindu: ['Muhurtham', 'Wedding', 'Engagement', 'Haldi', 'Mehendi', 'Sangeet', 'Reception'],
    christian: ['Holy Matrimony', 'Betrothal', 'Manasammatham', 'Madhuramvaypu', 'Bridal Shower', 'Reception'],
    muslim: ['Nikah', 'Walima', 'Mehendi', 'Haldi', 'Engagement', 'Reception'],
    sikh: ['Anand Karaj', 'Roka', 'Mehendi', 'Jaago', 'Milni', 'Reception'],
    modern: ['Wedding', 'Engagement', 'Sangeet', 'Mehendi', 'Cocktail', 'Reception']
  };
  var PRIMARY = { memoir: 'christian', kolam: 'hindu', satin: 'christian', kumkum: 'christian', kayal: 'christian', rosewood: 'christian', reel: 'modern', mono: 'christian', lavender: 'modern', mehndi: 'hindu', mughal: 'muslim', bloom: 'modern', lumiere: 'modern', journal: 'modern', vogue: 'modern', sage: 'modern', seal: 'modern', ink: 'modern', toile: 'modern', classic: 'modern', blush: 'modern', noor: 'muslim', qamar: 'muslim', chapel: 'christian', grace: 'christian', kesar: 'sikh', champagne: 'modern', velvet: 'modern', gulmohar: 'modern' };
  function eventNames() { return EVENT_SETS[PRIMARY[data.theme] || 'hindu']; }
  var MAX_PHOTOS = 15;

  var store = {
    get: function (k) { try { return JSON.parse(localStorage.getItem(k) || 'null'); } catch (e) { return null; } },
    set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  };

  // ---------- state ----------
  var data, photos = [], music = null, venue = null;
  if (EX) {
    data = EX.data;
    photos = EX.photos.slice();
    music = EX.music;
    venue = EX.venue || null;
  } else {
    var saved = store.get('wl_draft') || {};
    data = Object.assign({}, saved, CFG.init.p1 ? { p1: CFG.init.p1 } : {}, CFG.init.p2 ? { p2: CFG.init.p2 } : {});
    if (!saved.theme || new URLSearchParams(location.search).get('t')) data.theme = CFG.init.theme;
  }
  if (!Array.isArray(data.gifts)) data.gifts = [];
  if (!data.events || !data.events.length) data.events = [{ name: ({ noor: 'Nikah', qamar: 'Nikah', chapel: 'Holy Matrimony', grace: 'Holy Matrimony', kesar: 'Anand Karaj' })[data.theme] || 'Wedding', date: '', time: '', venue: '', address: '', map: '' }];

  // ---------- fill form ----------
  TEXT.forEach(function (k) { var el = form.elements[k]; if (el && data[k]) el.value = data[k]; });
  (form.querySelector('input[name=theme][value="' + (data.theme || 'kasavu') + '"]') || form.querySelector('input[name=theme]')).checked = true;

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  var evWrap = document.getElementById('events');
  function drawEvents() {
    evWrap.innerHTML = data.events.map(function (ev, i) {
      return '<div class="ev-card" data-i="' + i + '">' +
        (data.events.length > 1 ? '<button type="button" class="x" data-del="' + i + '" aria-label="Remove this event">&times;</button>' : '') +
        '<div class="field"><label for="ev-name-' + i + '">Event</label><input id="ev-name-' + i + '" data-k="name" maxlength="40" value="' + esc(ev.name) + '" placeholder="Wedding">' +
        '<div class="chips">' + eventNames().map(function (n) { return '<button type="button" data-chip="' + n + '">' + n + '</button>'; }).join('') + '</div></div>' +
        '<div class="row2"><div class="field"><label for="ev-date-' + i + '">Date</label><input id="ev-date-' + i + '" type="date" data-k="date" value="' + esc(ev.date) + '"></div>' +
        '<div class="field"><label for="ev-time-' + i + '">Time</label><input id="ev-time-' + i + '" type="time" data-k="time" value="' + esc(ev.time) + '"></div></div>' +
        '<div class="field"><label for="ev-venue-' + i + '">Venue</label><input id="ev-venue-' + i + '" data-k="venue" maxlength="80" value="' + esc(ev.venue) + '" placeholder="St. Mary\'s Church"></div>' +
        '<div class="field"><label for="ev-addr-' + i + '">Address</label><textarea id="ev-addr-' + i + '" data-k="address" maxlength="160" rows="2" placeholder="Area, city">' + esc(ev.address) + '</textarea></div>' +
        '<div class="field"><label for="ev-map-' + i + '">Google Maps link (optional)</label><input id="ev-map-' + i + '" data-k="map" maxlength="300" inputmode="url" value="' + esc(ev.map) + '" placeholder="Paste from Google Maps, or leave empty"><small>Empty is fine. We search the venue and address.</small></div>' +
        '</div>';
    }).join('');
    document.getElementById('add-ev').hidden = data.events.length >= 6;
  }
  drawEvents();

  evWrap.addEventListener('input', function (e) {
    var card = e.target.closest('.ev-card'); var k = e.target.dataset.k;
    if (!card || !k) return;
    data.events[+card.dataset.i][k] = e.target.value;
    changed('events');
  });
  evWrap.addEventListener('click', function (e) {
    var chip = e.target.closest('[data-chip]');
    if (chip) {
      var card = chip.closest('.ev-card');
      var inp = card.querySelector('[data-k=name]');
      inp.value = chip.dataset.chip;
      data.events[+card.dataset.i].name = chip.dataset.chip;
      changed('events');
      return;
    }
    var del = e.target.closest('[data-del]');
    if (del) { data.events.splice(+del.dataset.del, 1); drawEvents(); changed('events'); }
  });
  document.getElementById('add-ev').addEventListener('click', function () {
    var prev = data.events[data.events.length - 1] || {};
    data.events.push({ name: '', date: prev.date || '', time: '', venue: '', address: '', map: '' });
    drawEvents();
    var cards = evWrap.querySelectorAll('.ev-card');
    cards[cards.length - 1].querySelector('input').focus();
    changed('events');
  });

  form.addEventListener('input', function (e) {
    if (TEXT.indexOf(e.target.name) > -1) { data[e.target.name] = e.target.value; changed(); }
  });
  if (data.video_kind) { var vk = form.querySelector('input[name=video_kind][value="' + data.video_kind + '"]'); if (vk) vk.checked = true; }
  if (data.lang) { var lg = form.querySelector('input[name=lang][value="' + data.lang + '"]'); if (lg) lg.checked = true; var ls = form.querySelector('select[name=lang]'); if (ls) ls.value = data.lang; }
  form.addEventListener('change', function (e) {
    if (e.target.name === 'video_kind') { data.video_kind = e.target.value; changed('video'); }
    if (e.target.name === 'lang') { data.lang = e.target.value; changed('events'); }
    if (e.target.name === 'theme') { data.theme = e.target.value; drawEvents(); placeholders(); changed('hero'); }
  });

  // design filters
  var catBtns = document.querySelectorAll('.cat-chips button');
  catBtns.forEach(function (b) {
    b.addEventListener('click', function () {
      catBtns.forEach(function (x) { x.setAttribute('aria-pressed', String(x === b)); });
      document.querySelectorAll('.theme-pick label').forEach(function (l) { l.hidden = b.dataset.f !== 'all' && l.dataset.tags.split(' ').indexOf(b.dataset.f) < 0; });
    });
  });

  // a published invite can only switch to designs its plan includes
  var lockedPlan = EX && EX.plan ? EX.plan : null;
  if (lockedPlan) {
    document.querySelectorAll('.theme-pick label').forEach(function (l) {
      var tier = l.dataset.tier;
      if (CFG.rank[tier] > CFG.rank[lockedPlan]) {
        l.classList.add('locked');
        l.querySelector('input').disabled = true;
        var lk = l.querySelector('.lock'); lk.hidden = false; lk.textContent = 'Needs ' + CFG.planNames[tier] + '. Upgrade from your invite page.';
      }
    });
  }

  // ---------- gifts ----------
  var giftWrap = document.getElementById('gifts');
  function gid() { var c = 'abcdefghijklmnopqrstuvwxyz0123456789', o = ''; for (var i = 0; i < 8; i++) o += c[Math.floor(Math.random() * c.length)]; return o; }
  function drawGifts() {
    giftWrap.innerHTML = data.gifts.map(function (g, i) {
      return '<div class="ev-card gift-card" data-i="' + i + '">' +
        '<button type="button" class="x" data-gdel="' + i + '" aria-label="Remove this gift">&times;</button>' +
        '<div class="field"><label for="g-name-' + i + '">Gift ' + (i + 1) + '</label><input id="g-name-' + i + '" data-g="name" maxlength="60" value="' + esc(g.name) + '" placeholder="Dinner set"></div>' +
        '<div class="row2"><div class="field"><label for="g-note-' + i + '">Note (optional)</label><input id="g-note-' + i + '" data-g="note" maxlength="120" value="' + esc(g.note) + '" placeholder="Any brand, white or cream"></div>' +
        '<div class="field"><label for="g-link-' + i + '">Example link (optional)</label><input id="g-link-' + i + '" data-g="link" maxlength="300" inputmode="url" value="' + esc(g.link) + '" placeholder="https://www.amazon.in/…"></div></div>' +
        '</div>';
    }).join('');
    document.getElementById('add-gift').hidden = data.gifts.length >= 40;
    document.getElementById('add-gift').textContent = data.gifts.length ? 'Add another gift' : 'Add a gift';
  }
  drawGifts();
  function addGift(name) {
    data.gifts.push({ id: gid(), name: name || '', note: '', link: '' });
    drawGifts(); changed('gifts');
    if (!name) { var c = giftWrap.querySelectorAll('.gift-card'); c[c.length - 1].querySelector('input').focus(); }
  }
  document.getElementById('add-gift').addEventListener('click', function () { addGift(''); });
  document.getElementById('gift-chips').addEventListener('click', function (e) {
    var b = e.target.closest('[data-gift]'); if (!b || data.gifts.length >= 40) return;
    if (data.gifts.some(function (g) { return g.name === b.dataset.gift; })) return;
    addGift(b.dataset.gift);
  });
  giftWrap.addEventListener('input', function (e) {
    var card = e.target.closest('.gift-card'); var k = e.target.dataset.g;
    if (!card || !k) return;
    data.gifts[+card.dataset.i][k] = e.target.value;
    changed('gifts');
  });
  giftWrap.addEventListener('click', function (e) {
    var del = e.target.closest('[data-gdel]');
    if (del) { data.gifts.splice(+del.dataset.gdel, 1); drawGifts(); changed('gifts'); }
  });

  // the opening lines each design uses when left empty
  var GENERIC = { intro: 'Together with their families', line: 'invite you to celebrate their wedding' };
  function placeholders() {
    var d = {};
    try { d = (pv.contentWindow.WL.DEFAULTS || {})[data.theme] || {}; } catch (x) {}
    form.elements.intro.placeholder = d.intro || GENERIC.intro;
    form.elements.line.placeholder = d.line || GENERIC.line;
  }

  // ---------- photos ----------
  var thumbs = document.getElementById('thumbs');
  function drawPhotos() {
    thumbs.innerHTML = photos.map(function (p, i) {
      return '<figure class="' + (i >= 4 ? 'extra' : '') + '"><img src="' + esc(p.url) + '" alt="">' +
        '<button type="button" data-rm="' + i + '" aria-label="Remove photo">&times;</button>' + (i === 0 ? '<figcaption>Cover</figcaption>' : (i === 4 ? '<figcaption>Premium</figcaption>' : '')) + '</figure>';
    }).join('');
    document.querySelector('.drop[for=photo-in] b').textContent = photos.length ? 'Add more photos (' + photos.length + ' of ' + MAX_PHOTOS + ')' : 'Add photos';
  }
  drawPhotos();
  thumbs.addEventListener('click', function (e) {
    var b = e.target.closest('[data-rm]'); if (!b) return;
    var p = photos.splice(+b.dataset.rm, 1)[0];
    if (p && p.kind === 'new') URL.revokeObjectURL(p.url);
    drawPhotos(); changed('photos');
  });

  function shrink(file) {
    return new Promise(function (res, rej) {
      var u = URL.createObjectURL(file), img = new Image();
      img.onload = function () {
        var max = 1600, w = img.naturalWidth, h = img.naturalHeight, s = Math.min(1, max / Math.max(w, h));
        var c = document.createElement('canvas');
        c.width = Math.round(w * s); c.height = Math.round(h * s);
        c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
        URL.revokeObjectURL(u);
        c.toBlob(function (b) { b ? res(b) : rej(new Error('x')); }, 'image/jpeg', 0.85);
      };
      img.onerror = function () { URL.revokeObjectURL(u); rej(new Error('x')); };
      img.src = u;
    });
  }
  document.getElementById('photo-in').addEventListener('change', function (e) {
    var files = Array.prototype.slice.call(e.target.files || []);
    e.target.value = '';
    var room = MAX_PHOTOS - photos.length;
    var err = panels[3].querySelector('.err');
    err.textContent = files.length > room ? 'Only ' + MAX_PHOTOS + ' photos fit. We added the first ' + Math.max(room, 0) + '.' : '';
    files.slice(0, Math.max(room, 0)).reduce(function (p, f) {
      return p.then(function () {
        return shrink(f).then(function (blob) {
          photos.push({ kind: 'new', blob: blob, url: URL.createObjectURL(blob) });
          drawPhotos(); changed('photos');
        }).catch(function () { err.textContent = 'One photo could not be read. Try a JPG or PNG.'; });
      });
    }, Promise.resolve());
  });

  // quick photo on the names step (same list as the Photos step)
  var qPhoto = document.getElementById('q-photo');
  if (qPhoto) qPhoto.addEventListener('change', function () {
    var f = qPhoto.files[0]; qPhoto.value = ''; if (!f) return;
    var l = document.getElementById('q-photo-l');
    shrink(f).then(function (blob) {
      photos.unshift({ kind: 'new', blob: blob, url: URL.createObjectURL(blob) });
      photos = photos.slice(0, MAX_PHOTOS); drawPhotos(); changed('photos');
      l.innerHTML = 'Photo added. <small>Tap to change</small>';
      if (photos.length > 1 && photos[1].kind === 'new' && photos[1].fromQuick) { var old = photos.splice(1, 1)[0]; URL.revokeObjectURL(old.url); drawPhotos(); }
      photos[0].fromQuick = true;
    }).catch(function () { l.textContent = 'That photo could not be read. Try a JPG or PNG.'; });
  });

  // ---------- music ----------
  var musicIn = document.getElementById('music-in'), musicX = document.getElementById('music-x'), musicLabel = document.getElementById('music-label');
  function drawMusic() {
    musicLabel.textContent = music ? 'Song: ' + (music.label || 'added') : 'Add a song (MP3 or M4A)';
    musicX.hidden = !music;
  }
  drawMusic();
  musicIn.addEventListener('change', function () {
    var f = musicIn.files[0]; musicIn.value = '';
    var err = panels[3].querySelector('.err');
    if (!f) return;
    if (f.size > 10 * 1024 * 1024) { err.textContent = 'That song is over 10 MB. Pick a shorter or smaller file.'; return; }
    if (!/\.(mp3|m4a|aac|mp4)$/i.test(f.name)) { err.textContent = 'Use an MP3 or M4A file.'; return; }
    err.textContent = '';
    if (music && music.kind === 'new') URL.revokeObjectURL(music.url);
    music = { kind: 'new', file: f, url: URL.createObjectURL(f), label: f.name.replace(/\.[^.]+$/, '').slice(0, 40) };
    drawMusic(); changed();
  });
  musicX.addEventListener('click', function () { music = null; drawMusic(); changed(); });

  // ---------- venue painting (free) ----------
  var venueIn = document.getElementById('venue-in');
  function drawVenue() {
    var pvEl = document.getElementById('venue-pv');
    pvEl.hidden = !venue;
    if (venue) document.getElementById('venue-img').src = venue.url;
    document.getElementById('venue-label').textContent = venue ? 'Use a different photo' : 'Add a photo of the venue';
  }
  if (venueIn) {
    drawVenue();
    venueIn.addEventListener('change', function () {
      var f = venueIn.files[0]; venueIn.value = ''; if (!f) return;
      var err = panels[3].querySelector('.err'), lab = document.getElementById('venue-label'), drop = document.getElementById('venue-drop');
      err.textContent = ''; lab.textContent = 'Painting your venue…'; drop.classList.add('busy');
      shrink(f).then(function (blob) {
        var fd = new FormData(); fd.append('photo', blob, 'venue.jpg');
        return fetch('/api.php?a=paint_venue', { method: 'POST', body: fd }).then(function (r) { return r.json().catch(function () { return { ok: false }; }); });
      }).then(function (j) {
        if (!j.ok) throw new Error(j.error || 'That photo could not be painted. Try another one.');
        return fetch(j.img).then(function (r) { return r.blob(); });
      }).then(function (b) {
        if (venue && venue.kind === 'new') URL.revokeObjectURL(venue.url);
        venue = { kind: 'new', blob: b, url: URL.createObjectURL(b) };
        drop.classList.remove('busy'); drawVenue(); changed('venue');
      }).catch(function (x) {
        drop.classList.remove('busy'); drawVenue();
        err.textContent = x.message === 'Failed to fetch' ? 'No connection. Check your internet and try again.' : (x.message === 'x' ? 'That photo could not be read. Try a JPG or PNG.' : x.message);
      });
    });
    // a painting they made themselves (ChatGPT): used as it is, no filter
    var venueOwn = document.getElementById('venue-own');
    venueOwn.addEventListener('change', function () {
      var f = venueOwn.files[0]; venueOwn.value = ''; if (!f) return;
      var err = panels[3].querySelector('.err'); err.textContent = '';
      shrink(f).then(function (b) {
        if (venue && venue.kind === 'new') URL.revokeObjectURL(venue.url);
        venue = { kind: 'new', blob: b, url: URL.createObjectURL(b) };
        drawVenue(); changed('venue');
      }).catch(function () { err.textContent = 'That painting could not be read. Try a JPG or PNG.'; });
    });
    document.getElementById('venue-copy').addEventListener('click', function () {
      var ta = document.getElementById('venue-prompt'), btn = this;
      var done = function () { btn.textContent = 'Copied'; setTimeout(function () { btn.textContent = 'Copy prompt'; }, 1800); };
      if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(ta.value).then(done, function () { ta.select(); document.execCommand('copy'); done(); });
      else { ta.select(); document.execCommand('copy'); done(); }
    });
    document.getElementById('venue-x').addEventListener('click', function () {
      if (venue && venue.kind === 'new') URL.revokeObjectURL(venue.url);
      venue = null; drawVenue(); changed('venue');
    });
  }

  // ---------- preview ----------
  var pv = document.getElementById('pv'), pvm = document.getElementById('pv-m'), sheet = document.getElementById('sheet');
  var pvq = document.getElementById('pv-q'); // the small live preview on the quick first screen (phones)
  function payload() {
    var smp = !photos.length && CFG.samples ? CFG.samples[data.theme] : ''; // only ever in the builder's previews, never saved
    return Object.assign({}, data, { photos: smp ? [smp] : photos.map(function (p) { return p.url; }), sample_photo: !!smp, music: music ? music.url : '', venue_art: venue ? venue.url : '', plan: 'premium', brand: CFG.brand });
  }
  function paint(frame, sec) {
    try {
      if (!frame.contentWindow || !frame.contentWindow.wlRender) return;
      frame.contentWindow.wlRender(payload(), { mode: 'editor', keepScroll: !sec });
      if (sec) frame.contentWindow.wlScrollTo(sec);
    } catch (e) {}
  }
  // the first screen's preview is short: a newly picked design opens on its photo, then glides to the names; while they type, the names stay in view
  var pvqShown = '', glide = 0;
  function paintQuick() {
    var fresh = pvqShown !== data.theme, calm = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    pvqShown = data.theme; clearTimeout(glide);
    paint(pvq);
    var tag = document.getElementById('qs-smp'); if (tag) tag.hidden = !payload().sample_photo;
    function toNames(how) {
      try {
        var win = pvq.contentWindow, n = win.document.querySelector('.wl-hero .wl-names'); if (!n) return;
        var y = n.getBoundingClientRect().bottom + win.scrollY + 96 - win.innerHeight; // 96: clear of the full screen button
        win.scrollTo({ top: Math.max(0, y), behavior: how });
      } catch (e) {}
    }
    if (fresh && !calm) { try { pvq.contentWindow.scrollTo(0, 0); } catch (e) {} glide = setTimeout(function () { toNames('smooth'); }, 1700); }
    else { toNames('instant'); glide = setTimeout(function () { toNames('instant'); }, 400); }
  }
  var t, pendingSec = null;
  function changed(sec) {
    if (sec) pendingSec = sec;
    clearTimeout(t);
    t = setTimeout(function () {
      paint(pv, pendingSec); if (!sheet.hidden) paint(pvm, pendingSec); if (pvq && pvq.offsetParent) paintQuick(); pendingSec = null;
      if (!EX) { var d = Object.assign({}, data); store.set('wl_draft', d); }
    }, 140);
  }
  pv.addEventListener('load', function () { paint(pv); placeholders(); });
  if (pvq) pvq.addEventListener('load', function () { if (pvq.getAttribute('src')) paintQuick(); });
  document.getElementById('open-sheet').addEventListener('click', function () {
    sheet.hidden = false;
    var secs = ['hero', 'hero', 'events', 'photos', 'gifts', 'hero'];
    if (!pvm.src) { pvm.onload = function () { paint(pvm, secs[cur]); }; pvm.src = '/frame.php'; }
    else paint(pvm, secs[cur]);
  });
  document.getElementById('close-sheet').addEventListener('click', function () { sheet.hidden = true; });
  // full screen: a new tab shows the invite as guests will see it; it reads the current details from this page
  window.wlFullPayload = payload;
  document.querySelectorAll('.js-full').forEach(function (b) { b.addEventListener('click', function () { window.open('/frame.php?own=1', '_blank'); }); });

  // ---------- steps ----------
  var cur = 0;
  // a missing field turns red, says what is needed right under it, and gives a small shake
  function fieldErr(el, msg) {
    if (!el) return;
    var box = el.closest('.field') || el.parentNode, s = box.querySelector('.ferr');
    if (!s) { s = document.createElement('small'); s.className = 'ferr'; s.setAttribute('role', 'alert'); box.appendChild(s); }
    s.textContent = msg; el.classList.remove('bad'); void el.offsetWidth; el.classList.add('bad'); el.setAttribute('aria-invalid', 'true');
  }
  function clearErr(el) { var box = el.closest('.field') || el.parentNode, s = box && box.querySelector('.ferr'); el.classList.remove('bad'); el.removeAttribute('aria-invalid'); if (s) s.remove(); }
  form.addEventListener('input', function (e) { if (e.target.classList && e.target.classList.contains('bad') && e.target.value.trim()) clearErr(e.target); });
  function firstBad() { var b = form.querySelector('.bad'); if (b) { b.scrollIntoView({ behavior: 'smooth', block: 'center' }); setTimeout(function () { b.focus({ preventScroll: true }); }, 350); } }
  function validate(step) {
    var err = panels[step].querySelector('.err');
    var msg = '';
    if (step === 1) {
      var miss1 = !(data.p1 || '').trim(), miss2 = !(data.p2 || '').trim();
      if (miss1) fieldErr(form.elements.p1, 'Please enter the first name');
      if (miss2) fieldErr(form.elements.p2, 'Please enter the second name');
      if (miss1 || miss2) { msg = ' '; firstBad(); }
    }
    if (step === 0 && lockedPlan) {
      var t0 = THEMES_OK();
      if (!t0) msg = 'Pick a design your plan includes.';
    }
    if (step === 4) {
      var bad = data.gifts.filter(function (g) { return !(g.name || '').trim() && ((g.note || '').trim() || (g.link || '').trim()); });
      if (bad.length) msg = 'Each gift needs a name. Add one or remove the gift.';
      else if (data.gifts.some(function (g) { return g.link && !/^https:\/\/[^\s]+\.[a-z]{2,}/i.test(g.link.trim()); })) msg = 'Example links must start with https://';
    }
    if (step === 3 && (data.video || '').trim() && !/^https:\/\/(www\.|m\.|player\.)?(youtube\.com|youtu\.be|vimeo\.com|drive\.google\.com)\//i.test(data.video.trim())) {
      msg = 'Paste a YouTube, Vimeo or Google Drive link starting with https://';
    }
    if (step === 2) {
      var withDate = data.events.filter(function (e) { return e.date; });
      if (!withDate.length) { msg = 'Add a date for at least one event.'; var d = evWrap.querySelector('[data-k=date]'); if (d) d.focus(); }
      else if (data.events.some(function (e) { return !e.date && (e.name || e.venue); })) { msg = 'Each event needs a date. Add one or remove the event.'; }
    }
    if (err) err.textContent = msg;
    return !msg;
  }
  // quick start: the wedding date on the names step fills the first event
  var qdate = document.getElementById('qdate');
  if (qdate) {
    // which function is the wedding itself (-1 when no name says so); same rule as wedding_index() in lib/bootstrap.php: keep them alike
    var WED = /wedding|marriage|muhurt|muhoort|kalyan|vivah|nikah|nikkah|thali|minnu|matrimony|shaadi|karaj|maduve|thirumanam|വിവാഹ|കല്യാണ|താലി|മിന്നുകെട്ട|മുഹൂ|നിക്കാഹ|നികാഹ|വേളി|വെഡ്ഡിംഗ|വെഡ്ഡിങ|വെഡിംഗ|വെഡിങ|திருமண|கல்யாண|விவாக|முகூர்த்த|முஹூர்த்த|தாலி|மாங்கல்ய|நிக்காஹ்|వివాహ|పెళ్లి|పెళ్ళి|కళ్యాణ|కల్యాణ|ముహూర్త|మాంగల్య|నిఖా|నికాహ్|विवाह|शादी|लग्न|निकाह|मुहूर्त|आनंद कारज|फेरे|ಮದುವೆ|ವಿವಾಹ|ಕಲ್ಯಾಣ|ಮುಹೂರ್ತ|ಮಾಂಗಲ್ಯ|ಲಗ್ನ|ನಿಕಾಹ್|લગ્ન|বিবাহ|বিয়ে|বিয়ে|ਵਿਆਹ|ਕਾਰਜ/i,
      WED_PRE = /engage|betroth|nischa|nishcha|nichaya|sagai|haldi|mehendi|mehndi|mehandi|henna|mylanchi|mailanchi|manjal|sangeet|pre-?\s?wedding|\beve\b|thalen|നിശ്ചയ|മനസ്സമ്മത|മൈലാഞ്ചി|മഞ്ഞൾ|മഞ്ഞള്|ഹൽദി|മെഹന്ദി|സംഗീത|തലേ|நிச்சய|மருதாணி|மெஹந்தி|ஹல்தி|மஞ்சள்|నిశ్చ|మెహందీ|మెహెందీ|హల్దీ|పసుపు|సంగీత్|కూతురు|కొడుకు|सगाई|मंगनी|साखरपुडा|हल्दी|हळद|मेहंदी|मेहँदी|मेहेंदी|संगीत|ನಿಶ್ಚ|ಮೆಹಂದಿ|ಮೆಹೆಂದಿ|ಅರಿಶಿನ|ಹಳದಿ|ಸಂಗೀತ/i,
      WED_REC = /reception|walima|വിരുന്ന|സൽക്കാര|സല്ക്കാര|റിസപ്ഷ|വലീമ|வரவேற்பு|ரிசப்ஷன்|రిసెప్షన్|విందు|रिसेप्शन|प्रीतिभोज|स्वागत समारोह|वलीमा|ಆರತಕ್ಷತೆ|ರಿಸೆಪ್ಷನ್/i;
    function weddingIndex(evs) {
      var best = -1, rank = 9;
      (evs || []).forEach(function (e, i) {
        var n = String((e && e.name) || '').replace(/[\u200C\u200D]/g, '');
        if (!WED.test(n)) return;
        var r = WED_PRE.test(n) ? 2 : WED_REC.test(n) ? 1 : 0;
        if (r < rank) { rank = r; best = i; }
      });
      return best;
    }
    var wi = function () { return Math.max(0, weddingIndex(data.events)); };
    qdate.value = (data.events[wi()] || {}).date || '';
    qdate.addEventListener('input', function () { data.events[wi()].date = qdate.value; drawEvents(); changed('events'); });
    evWrap.addEventListener('input', function () { qdate.value = (data.events[wi()] || {}).date || ''; });
    // optional venue on the same first screen, filling the same event
    var qvenue = document.getElementById('qvenue');
    if (qvenue) {
      qvenue.value = (data.events[wi()] || {}).venue || '';
      qvenue.addEventListener('input', function () { data.events[wi()].venue = qvenue.value; drawEvents(); changed('events'); });
      evWrap.addEventListener('input', function () { qvenue.value = (data.events[wi()] || {}).venue || ''; });
    }
  }
  // ---------- upload the printed card: read on this phone (assets/cardread.js), nothing is sent ----------
  var cardIn = document.getElementById('card-in');
  if (cardIn) {
    var cardBox = document.getElementById('card-up'), cardMsg = document.getElementById('card-msg');
    var cardSay = function (t, cls) { cardMsg.hidden = false; cardMsg.className = 'card-up-msg' + (cls ? ' ' + cls : ''); cardMsg.textContent = t; };
    // the bar follows the reader's real steps and keeps creeping a little, so it never looks stuck
    var cardBar = document.getElementById('card-bar'), cardFill = cardBar.firstElementChild, cardAt = 0, cardTo = 0, cardTick = 0, cardNext = '', cardShown = 0, cardT0 = 0, cardSecs = 0, cardUrl = '';
    var cardWait = document.getElementById('card-wait'), cardNow = document.getElementById('card-now'), cardLeft = document.getElementById('card-left'), cardScan = document.getElementById('card-scan'), cardPic = document.getElementById('card-pic');
    cardPic.onload = function () { cardScan.hidden = false; }; cardPic.onerror = function () { cardScan.hidden = true; };
    // roughly how long is left, from how fast it has gone so far; it only goes back up if things turn out much slower
    var cardTime = function () {
      var gone = (Date.now() - cardT0) / 1000, sure = Math.min(1, cardAt * 1.6), left = (1 - cardAt) * (14 * (1 - sure) + gone / Math.max(cardAt, .03) * sure), step = [5, 10, 15, 20, 30, 45, 60].filter(function (s) { return left <= s * 1.15; })[0] || 60;
      if (!cardSecs || step < cardSecs || step > cardSecs * 1.9) cardSecs = step;
      cardLeft.textContent = cardAt > .9 ? 'Almost done' : cardSecs >= 60 ? 'About a minute left' : cardSecs <= 5 ? 'A few seconds left' : 'About ' + cardSecs + ' seconds left';
    };
    var cardStep = function (at, words) { if (at > cardTo) cardTo = Math.min(at, .97); if (words) cardNext = words; };
    var cardDraw = function () { cardFill.style.width = (cardAt * 100).toFixed(1) + '%'; cardBar.setAttribute('aria-valuenow', Math.round(cardAt * 100)); };
    var cardTip = 0, cardTips = ['Your photo stays on your phone. We don’t upload it.', 'You won’t have to type all this yourself.', 'You can change anything once it’s filled in.', 'It’s only this slow the first time.'];
    var cardGo = function (f) {
      cardT0 = Date.now(); cardSecs = 0; cardMsg.hidden = true; cardScan.hidden = true; if (/^image\//.test(f.type)) { cardUrl = URL.createObjectURL(f); cardPic.src = cardUrl; }
      cardAt = 0; cardTo = .03; cardShown = 0; cardNext = 'Opening your card…'; cardDraw(); cardWait.hidden = false; clearInterval(cardTick);
      var tick = function () {
        cardAt += cardAt < cardTo ? Math.max(.002, (cardTo - cardAt) * .14) : Math.max(0, Math.min(.985, cardTo + .09) - cardAt) * .012; cardDraw(); cardTime();
        if (cardNext && Date.now() - cardShown > 1100) { cardNow.textContent = cardNext; cardNext = ''; cardShown = Date.now(); }   // long enough to read each line
        else if (!cardNext && Date.now() - cardShown > 4500) { cardNow.textContent = cardTips[cardTip++ % cardTips.length]; cardShown = Date.now(); }   // a long step: say something new
      };
      tick(); cardTick = setInterval(tick, 120);
    };
    var cardEnd = function () { clearInterval(cardTick); cardNext = ''; cardWait.hidden = true; if (cardUrl) { URL.revokeObjectURL(cardUrl); cardUrl = ''; } };
    var cardJs = null, cardAuto = {};
    var cardLoad = function () { return cardJs || (cardJs = new Promise(function (ok, no) { var s = document.createElement('script'); s.src = cardBox.getAttribute('data-src'); s.onload = ok; s.onerror = function () { cardJs = null; no(new Error('load')); }; document.head.appendChild(s); })); };
    // start fetching the reader while they pick the photo
    cardIn.addEventListener('click', function () { cardLoad().then(function () { window.CardReader.warm(); }).catch(function () {}); });
    cardIn.addEventListener('change', function () {
      var f = cardIn.files[0]; cardIn.value = '';
      if (!f) return;
      if (f.size > 40 * 1024 * 1024) { cardSay('That file is very large. Try a photo or a screenshot of the card.', 'bad'); return; }
      cardBox.classList.add('busy'); cardGo(f);
      var cardStop;
      Promise.race([
        cardLoad().then(function () { return window.CardReader.read(f, { both: 'ml' }[data.lang] || String(data.lang || '').replace('both-', ''), cardStep); }),
        new Promise(function (_, no) { cardStop = setTimeout(function () { no(new Error('slow')); }, 120000); })
      ])
        .then(function (j) {
          if (!j.ok) return j;
          cardTo = cardAt = 1; clearInterval(cardTick); cardDraw(); cardNow.textContent = 'Filling in your details…'; cardLeft.textContent = 'Almost done';
          return new Promise(function (ok) { setTimeout(function () { ok(j); }, 700); });
        })
        .then(function (j) {
          cardBox.classList.remove('busy');
          cardEnd(); clearTimeout(cardStop);
          if (!j.ok) { cardSay('That photo is hard to read. Try a brighter, closer photo of the card, or type your details below.', 'bad'); return; }
          var c = j.data, n = 0, named = 0;
          // they may have typed the names in the other order from the card: keep each family with its own person
          var first = function (v) { return String(v || '').trim().toLowerCase().split(/\s+/)[0]; }, t1 = first(form.elements.p1.value), t2 = first(form.elements.p2.value);
          if ((t1 && t1 === first(c.p2) && t1 !== first(c.p1)) || (t2 && t2 === first(c.p1) && t2 !== first(c.p2))) [['p1', 'p2'], ['p1_family', 'p2_family']].forEach(function (k) { var x = c[k[0]]; c[k[0]] = c[k[1]]; c[k[1]] = x; });
          ['p1', 'p2', 'p1_family', 'p2_family', 'about_p1', 'about_p2', 'intro', 'line', 'closing', 'contact_name', 'contact_phone'].forEach(function (k) {
            var el = form.elements[k];
            if (!c[k] || (el && el.value.trim() && el.value !== cardAuto[k])) return;   // keep what they typed
            data[k] = cardAuto[k] = c[k]; n++; if (k === 'p1' || k === 'p2') named++;
            if (el) el.value = c[k];
          });
          var evs = (c.events || []).filter(function (e) { return e.date || e.venue; });
          if (evs.length) { data.events = evs; drawEvents(); evWrap.dispatchEvent(new Event('input')); }
          if (c.lang && c.lang !== 'en') { data.lang = c.lang; var lg = form.querySelector('input[name=lang][value="' + c.lang + '"]'); if (lg) lg.checked = true; var ls = form.querySelector('select[name=lang]'); if (ls) ls.value = c.lang; }
          var more = form.querySelector('details.more-opt'); if (more && (c.p1_family || c.p2_family || c.intro || c.line)) more.open = true;
          changed('hero'); changed('events');
          var bits = [];
          if (named === 2) bits.push('names');
          if (c.p1_family || c.p2_family) bits.push('families');
          if (evs.length) bits.push(evs.length === 1 ? (evs[0].date && evs[0].venue ? 'date and venue' : 'event') : evs.length + ' events (' + evs.map(function (e) { return e.name; }).join(', ') + ')');
          if (evs.length && !(c.p1 && c.p2) && !(form.elements.p1.value && form.elements.p2.value)) cardSay('Done! We filled in your ' + bits.join(', ') + '. Now add your names.', 'ok');
          else if (evs.some(function (e) { return !e.date; })) cardSay('Done! We filled in your ' + bits.join(', ') + '. Now add the date' + (evs.length > 1 ? 's' : '') + ' of your wedding.', 'ok');
          else cardSay(bits.length ? 'Done! We filled in your ' + bits.join(', ') + '. Change anything you like below.' : 'Done! Change anything you like below.', 'ok');
          try { fbq('trackCustom', 'CardRead', { fields: n, events: evs.length }); } catch (x) {}
          var p1 = form.elements.p1; if (p1) p1.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .catch(function (e) { cardEnd(); clearTimeout(cardStop); cardBox.classList.remove('busy'); cardSay(e && e.message === 'image' ? 'We could not open that file. Try a photo or a screenshot of the card.' : 'We could not read your card just now. Please type your details below.', 'bad'); });
    });
  }
  function THEMES_OK() { var i = form.querySelector('input[name=theme]:checked'); return i && !i.disabled; }
  function go(n) {
    if (n > cur) { for (var s = cur; s < n; s++) { if (!validate(s)) { show(s); return; } } }
    show(n);
  }
  function show(n) {
    // the quick first screen has its own 3-step bar; the full builder tabs appear once they go further
    if (n !== 1) document.body.classList.remove('quick-start');
    cur = n;
    panels.forEach(function (p, i) { p.hidden = i !== n; });
    navBtns.forEach(function (b, i) {
      if (i === n) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
      b.classList.toggle('done', i < n);
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
    var sec = ['hero', 'hero', 'events', 'photos', 'gifts', null][n];
    if (sec) { pendingSec = sec; changed(); }
    var first = panels[n].querySelector('input:not([type=radio]):not([type=file]), textarea');
    if (first && n > 0 && matchMedia('(min-width: 901px)').matches) setTimeout(function () { first.focus({ preventScroll: true }); }, 250);
  }
  navBtns.forEach(function (b) { b.addEventListener('click', function () { go(+b.dataset.go); }); });
  // keep the active tab in view on small screens
  var navEl = document.querySelector('.steps-nav');
  var _show = show;
  show = function (n) { _show(n); document.body.classList.toggle('qs-on', n === 0 && !EX); document.body.classList.toggle('on-quick', n === 1 && !!document.getElementById('qdate')); var b = navBtns[n]; if (b && navEl.scrollWidth > navEl.clientWidth) navEl.scrollTo({ left: b.offsetLeft - 16, behavior: 'smooth' }); };
  // a design picked on the home page (or an invite being edited) starts on the names step
  if (CFG.start) { cur = 0; show(CFG.start); window.scrollTo(0, 0); }
  form.addEventListener('click', function (e) {
    if (e.target.closest('.js-quick')) {
      quick = e.target.closest('.js-quick');
      var ok0 = validate(0), ok1 = validate(1), hasDate = data.events.some(function (x) { return x.date; });
      if (!hasDate && qdate) { fieldErr(qdate, 'Please pick your wedding date'); if (ok1) firstBad(); }
      if (ok0 && ok1 && hasDate) form.requestSubmit ? form.requestSubmit() : form.dispatchEvent(new Event('submit', { cancelable: true })); else quick = null;
      return;
    }
    if (e.target.closest('.js-next')) go(cur + 1);
    if (e.target.closest('.js-back')) show(Math.max(0, cur - 1));
  });

  // ---------- save ----------
  var quick = null; // the "See my website" button on the names step, when used
  function cookie(n) { var m = document.cookie.match('(?:^|; )' + n + '=([^;]*)'); return m ? decodeURIComponent(m[1]) : ''; }
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    for (var s = 0; s < 5; s++) if (!validate(s)) { show(s); return; }
    var err = panels[quick ? cur : 5].querySelector('.err');
    var phoneEl = form.elements.phone;
    if (phoneEl && phoneEl.value.trim() && !quick) {
      var digits = phoneEl.value.replace(/\D/g, '').replace(/^(91|0)(?=\d{10}$)/, '');
      if (digits.length !== 10) { err.textContent = 'Enter a 10-digit mobile number, or leave it empty.'; phoneEl.focus(); return; }
    }
    var btn = quick || document.getElementById('save');
    btn.disabled = true; err.textContent = '';
    btn.textContent = EX ? 'Saving…' : 'Saving your invite…';

    var fd = new FormData();
    var clean = {};
    TEXT.concat(['theme', 'video_kind']).forEach(function (k) { clean[k] = (data[k] || '').trim ? (data[k] || '').trim() : data[k]; });
    clean.events = data.events.filter(function (ev) { return ev.date; });
    clean.gifts = data.gifts.filter(function (g) { return (g.name || '').trim(); }).map(function (g) { return { id: g.id, name: g.name.trim(), note: (g.note || '').trim(), link: (g.link || '').trim() }; });
    fd.append('data', JSON.stringify(clean));
    var order = [];
    var n = 0;
    photos.forEach(function (p) {
      if (p.kind === 'old') order.push('old:' + p.name);
      else { order.push('new:' + n); fd.append('photo_' + n, p.blob, 'photo' + n + '.jpg'); n++; }
    });
    fd.append('photo_order', JSON.stringify(order));
    if (music && music.kind === 'new') { fd.append('music', music.file, music.file.name); fd.append('music_label', music.label); }
    fd.append('music_keep', music && music.kind === 'old' ? '1' : '0');
    if (venue && venue.kind === 'new') fd.append('venue_art', venue.blob, 'venue.jpg');
    fd.append('venue_keep', venue && venue.kind === 'old' ? '1' : '0');
    if (EX) fd.append('token', EX.token);
    if (phoneEl) { fd.append('phone', phoneEl.value); fd.append('email', form.elements.email.value); }
    var attr = store.get('wl_attr') || {};
    fd.append('utm_source', attr.utm_source || ''); fd.append('utm_campaign', attr.utm_campaign || ''); fd.append('fbclid', attr.fbclid || '');
    fd.append('fbp', cookie('_fbp'));

    fetch('/api.php?a=save', { method: 'POST', body: fd })
      .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'The server sent an unexpected reply (' + r.status + '). Try again.' }; }); })
      .then(function (j) {
        if (!j.ok) throw new Error(j.error || 'Could not save. Try again.');
        if (!EX) {
          store.set('wl_last', j.token);
          try { localStorage.removeItem('wl_draft'); } catch (x) {}
          try { fbq('track', 'Lead', { content_name: 'Invite preview' }, j.eid ? { eventID: j.eid } : undefined); } catch (x) {}
        }
        setTimeout(function () { location.href = '/p/' + j.token + (EX ? '?saved=1' : ''); }, 250);
      })
      .catch(function (x) {
        btn.disabled = false; btn.textContent = quick ? 'See my website' : (EX ? 'Save changes' : 'See my invite'); quick = null;
        err.textContent = x.message === 'Failed to fetch' ? 'No connection. Check your internet and try again.' : x.message;
      });
  });
})();
// "About Arjun" / "About Meera" labels follow the names as they are typed
(function () {
  var a = document.getElementById('p1'), b = document.getElementById('p2'), la = document.getElementById('about_p1_l'), lb = document.getElementById('about_p2_l');
  if (!a || !la) return;
  function sync() { la.textContent = 'About ' + (a.value.trim() || 'the first person'); lb.textContent = 'About ' + (b.value.trim() || 'the second person'); }
  a.addEventListener('input', sync); b.addEventListener('input', sync); setTimeout(sync, 300);
})();
// quick first screen: names typed here fill the real name fields, the small preview loads once the page is idle
(function () {
  var q1 = document.getElementById('q1'), q2 = document.getElementById('q2'), pvq = document.getElementById('pv-q');
  if (!q1) return;
  var p1 = document.getElementById('p1'), p2 = document.getElementById('p2');
  if (!(window.WL_CFG || {}).existing && !(window.WL_CFG || {}).start) document.body.classList.add('qs-on');
  q1.value = p1.value; q2.value = p2.value;
  function mirror(from, to) { from.addEventListener('input', function () { to.value = from.value; to.dispatchEvent(new Event('input', { bubbles: true })); from.classList.remove('bad'); var s = from.parentNode.querySelector('.ferr'); if (s) s.remove(); }); }
  mirror(q1, p1); mirror(q2, p2);
  p1.addEventListener('input', function () { if (q1.value !== p1.value) q1.value = p1.value; });
  p2.addEventListener('input', function () { if (q2.value !== p2.value) q2.value = p2.value; });
  q1.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); q2.focus(); } });
  q2.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); q2.blur(); } });
  function need(el, msg) {
    if (el.value.trim()) return false;
    var s = el.parentNode.querySelector('.ferr');
    if (!s) { s = document.createElement('small'); s.className = 'ferr'; s.setAttribute('role', 'alert'); el.parentNode.appendChild(s); }
    s.textContent = msg; el.classList.add('bad'); return true;
  }
  // the names are asked for here, so check them before moving on
  document.getElementById('qs-next').addEventListener('click', function (e) {
    if (!document.body.classList.contains('qs-on')) return;
    var a = need(q1, 'Please enter your name'), b = need(q2, "Please enter your partner's name");
    if (a || b) { e.stopPropagation(); (a ? q1 : q2).focus(); }
    else {
      // names are done: the next step only asks for the date
      document.body.classList.add('qs-done');
      var p = document.querySelector('.panel[data-step="1"]'), h = p.querySelector('h1'), l = p.querySelector('.lead');
      if (h) h.textContent = 'When is the wedding, ' + q1.value.trim() + '?';
      if (l) l.textContent = 'Add the date and see your website. You can add photos and more after.';
    }
  });
  // swiping through the strip keeps the picked design in view
  var picked = document.querySelector('.theme-pick input:checked');
  if (picked) { var lab = picked.closest('label'), strip = lab.parentNode; if (document.body.classList.contains('qs-on') && strip.clientHeight && strip.scrollHeight > strip.clientHeight + 4) strip.scrollTop = lab.getBoundingClientRect().top - strip.getBoundingClientRect().top + strip.scrollTop - 4; else if (strip.scrollWidth > strip.clientWidth) strip.scrollLeft = lab.getBoundingClientRect().left - strip.getBoundingClientRect().left + strip.scrollLeft - 16; }
  document.querySelector('.theme-pick').addEventListener('change', function (e) {
    if (pvq && !pvq.getAttribute('src') && e.target.value) pvq.style.backgroundImage = 'url(' + e.target.nextElementSibling.getAttribute('src') + ')';
  });
  if (!pvq) return;
  // the invite is drawn at a real phone's width and then scaled down, so nothing is cut off
  var shell = pvq.parentNode;
  function fit() {
    var cs = getComputedStyle(shell), w = shell.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight), h = shell.clientHeight - parseFloat(cs.paddingTop) - parseFloat(cs.paddingBottom);
    if (w < 50) return;
    var k = w / 390;
    pvq.style.width = '390px'; pvq.style.height = (h / k) + 'px'; pvq.style.transformOrigin = '0 0'; pvq.style.transform = 'scale(' + k + ')';
    pvq.style.borderRadius = (28 / k) + 'px';
  }
  fit(); addEventListener('resize', fit);
  new MutationObserver(fit).observe(document.body, { attributes: true, attributeFilter: ['class'] });
  function start() { if (!pvq.getAttribute('src') && pvq.offsetParent) pvq.setAttribute('src', pvq.dataset.src); }
  function idle() { (window.requestIdleCallback || function (f) { setTimeout(f, 300); })(start, { timeout: 2500 }); }
  if (document.readyState === 'complete') setTimeout(idle, 800); else addEventListener('load', function () { setTimeout(idle, 800); });
})();
