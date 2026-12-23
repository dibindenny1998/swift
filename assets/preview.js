/* Design preview pop-up: renders a full sample invite for any design in a phone frame. */
(function () {
  'use strict';
  var C = window.WL_PREVIEW || {}, modal = document.getElementById('pv-modal');
  if (!modal) return;
  var frame = document.getElementById('pv-frame'), ready = false, pending = null, last = null;
  var LED = {}; (C.led || []).forEach(function (x) { LED[x[0]] = x[1]; });
  function data(theme, tier) {
    var s = window.WL_SAMPLES ? WL_SAMPLES.get(WL_SAMPLES.faith(theme)) : { p1: 'Arjun', p2: 'Meera', events: [] };
    var plan = tier === 'free' ? 'free' : 'premium';
    // a sample couple with their own photo set (Joel & Anna) keeps it; the rest use the demo photos led by the design's own couple
    var photos = s.photos && s.photos.length ? s.photos.slice() : (C.photos || []).slice();
    if (LED[theme] && !(s.photos && s.photos.length)) photos.unshift(LED[theme]);
    return Object.assign({}, s, { theme: theme, plan: plan, brand: C.brand, domain: C.domain, photos: plan === 'free' ? photos.slice(0, 1) : photos,
      video: plan === 'premium' ? (C.video || '') : '', video_kind: 'prewedding',
      gifts: plan === 'premium' ? [{ id: 'g1aaaaaa', name: 'Dinner set' }, { id: 'g2bbbbbb', name: 'Air fryer' }, { id: 'g3cccccc', name: 'Silver pooja set' }] : [] });
  }
  function paint() {
    if (!ready || !pending) return;
    try { frame.contentWindow.scrollTo(0, 0); frame.contentWindow.wlRender(data(pending.theme, pending.tier), { mode: 'demo', cover: true, autoOpen: 1100 }); } catch (e) {}
  }
  frame.addEventListener('load', function () { ready = true; paint(); });
  function open(btn) {
    pending = { theme: btn.dataset.theme, tier: btn.dataset.tier };
    document.getElementById('pv-title').textContent = btn.dataset.name;
    document.getElementById('pv-tier').textContent = { free: 'Free design', standard: 'Free for 7 days · then ₹' + (C.pp || 899), premium: 'Free for 7 days · then ₹' + (C.pp || 899) }[pending.tier] || '';
    document.getElementById('pv-use').href = '/create?t=' + pending.theme;
    var full = document.getElementById('pv-full'); if (full) full.href = '/frame.php?t=' + pending.theme;
    var wa = document.getElementById('pv-wa');
    if (wa) wa.href = wa.href.split('?')[0] + '?text=' + encodeURIComponent('Hi! I like the ' + btn.dataset.name + ' design on ' + (C.brand || 'TheWedLink') + '. I have a question before we make our wedding website.');
    last = btn; modal.hidden = false; document.documentElement.style.overflow = 'hidden';
    if (!frame.src) frame.src = '/frame.php'; else paint();
    document.getElementById('pv-x').focus();
  }
  document.getElementById('pv-use').addEventListener('click', function (e) {
    // on the create page, "Use this design" picks it right here instead of reloading
    var r = pending && document.querySelector('input[name=theme][value="' + pending.theme + '"]');
    if (r) { e.preventDefault(); r.click(); r.dispatchEvent(new Event('change', { bubbles: true })); close(); r.closest('label').scrollIntoView({ block: 'center', behavior: 'smooth' }); }
  });
  function close() { modal.hidden = true; document.documentElement.style.overflow = ''; if (last) last.focus(); }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.js-preview'); if (b) { e.preventDefault(); open(b); return; }
    if (e.target === modal || e.target.closest('#pv-x')) close();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });
  // ad landing: /designs?see=rosewood opens that design's live preview straight away
  var see = (location.search.match(/[?&]see=([a-z]+)/) || [])[1];
  if (see) { var sb = document.querySelector('.js-preview[data-theme="' + see + '"]'); if (sb) setTimeout(function () { open(sb); }, 400); }
})();
