(function () {
  'use strict';
  var C = window.WL_OWNER;
  if (/[?&]payfail=1/.test(location.search)) setTimeout(function () { var e = document.getElementById('pay-err'); if (e) { e.textContent = 'The payment did not go through, and no money was taken. Please try again.'; e.scrollIntoView({ block: 'center' }); } history.replaceState(null, '', location.pathname); }, 400);
  window.WL_STATES = C.states;
  function done() { location.href = location.pathname + '?published=1'; }
  // the last ad click on this phone (kept for 14 days), so admin can see which ad brought them back to go live or pay
  function src() { try { var a = JSON.parse(localStorage.getItem('wl_attr') || 'null'); if (a && Date.now() - (a.t || 0) < 14 * 864e5) return { src_campaign: a.utm_campaign || (a.fbclid ? 'meta-ad' : ''), src_source: a.utm_source || '' }; } catch (e) {} return {}; }
  var pv = document.getElementById('pv');
  var plan = C.paid ? C.plan : (C.defaultPlan || 'premium');
  var first = true;

  function paint() {
    try {
      var d = Object.assign({}, C.data, { plan: plan });
      pv.contentWindow.wlRender(d, first ? { mode: C.paid ? 'demo' : 'preview', cover: true } : { mode: C.paid ? 'demo' : 'preview', keepScroll: true });
      first = false;
    } catch (e) {}
  }
  pv.addEventListener('load', paint);

  // change design right here: repaint now, save in the background, update which plans fit
  var dmsg = document.getElementById('design-msg');
  function fitPlans(tier) {
    document.querySelectorAll('.plan-opt').forEach(function (o) {
      var inp = o.querySelector('input'), ok = C.rank[inp.value] >= C.rank[tier];
      inp.disabled = !ok; o.classList.toggle('off', !ok);
      var why = o.querySelector('.why'); if (why) { why.hidden = ok; why.querySelector('.why-tier').textContent = C.tierNames[tier]; }
      if (!ok && inp.checked) { var p = document.querySelector('input[name=plan][value=premium]'); p.checked = true; p.dispatchEvent(new Event('change')); }
    });
  }
  document.querySelectorAll('.ds').forEach(function (b) {
    b.addEventListener('click', function () {
      if (b.classList.contains('locked')) { dmsg.textContent = 'Upgrade to use this design.'; var up = document.querySelector('.js-up'); if (up) up.scrollIntoView({ behavior: 'smooth', block: 'center' }); return; }
      var prev = C.data.theme;
      document.querySelectorAll('.ds').forEach(function (x) { x.classList.toggle('on', x === b); x.setAttribute('aria-pressed', String(x === b)); });
      C.data.theme = b.dataset.theme; first = true; paint();
      if (!C.paid) fitPlans(b.dataset.tier);
      dmsg.textContent = 'Saving…';
      post('/api.php?a=theme', { t: C.t, theme: b.dataset.theme }).then(function (r) {
        if (r.ok) { dmsg.textContent = 'Saved'; setTimeout(function () { if (dmsg.textContent === 'Saved') dmsg.textContent = ''; }, 1500); }
        else { dmsg.textContent = r.error || 'Could not save.'; C.data.theme = prev; first = true; paint(); }
      }).catch(function () { dmsg.textContent = 'No connection. Try again.'; });
    });
  });

  var toast = document.getElementById('toast');
  if (toast) setTimeout(function () { toast.remove(); }, 2600);

  function post(url, body) {
    return fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) })
      .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'Unexpected reply from the server (' + r.status + ').' }; }); });
  }

  if (C.purchase) {
    try { fbq('track', 'Purchase', { value: C.purchase.value, currency: 'INR', content_name: 'Wedding invite' }, { eventID: C.purchase.id }); } catch (e) {}
    post('/api.php?a=tracked', { t: C.t });
  }

  // copy link
  var copy = document.getElementById('copy');
  if (copy) copy.addEventListener('click', function () {
    var inp = document.getElementById('link');
    inp.select();
    (navigator.clipboard ? navigator.clipboard.writeText(inp.value) : Promise.reject()).catch(function () { document.execCommand('copy'); });
    copy.textContent = 'Copied';
    setTimeout(function () { copy.textContent = 'Copy'; }, 1800);
  });

  // plan choice
  var payBtn = document.getElementById('pay');
  document.querySelectorAll('input[name=plan]').forEach(function (r) {
    r.addEventListener('change', function () {
      plan = r.value;
      var label = plan === 'free' ? 'Publish free' : 'Pay ₹' + C.prices[plan] + ' and publish';
      payBtn.textContent = label;
      paint();
    });
  });
  document.querySelectorAll('.mobile-pay [data-to]').forEach(function (mPay) { mPay.addEventListener('click', function (e) {
    e.preventDefault();
    var to = document.getElementById(mPay.dataset.to || 'plans');
    to.scrollIntoView({ behavior: 'smooth', block: 'start' });
    setTimeout(function () { var fp = document.getElementById('fam-phone'); (mPay.dataset.to === 'fam' && fp ? fp : payBtn).focus({ preventScroll: true }); }, 500);
  }); });

  // draft page: one next step at a time. First open it, then the photo, then the link
  var bar = document.getElementById('step-bar'), openKey = 'wl_open_' + C.t;
  function opened() { try { return !!localStorage.getItem(openKey); } catch (x) { return !!window._wlOpened; } }
  if (bar) {
    var targets = { open: document.getElementById('open-full'), photo: document.getElementById('keep'), link: document.getElementById('fam') }, inView = {};
    var paintBar = function () {
      var step = !opened() ? 'open' : bar.dataset.photo === '1' ? 'link' : 'photo';
      bar.querySelectorAll('[data-step]').forEach(function (x) { x.hidden = x.dataset.step !== step; });
      // no second copy of a button that is already on screen
      bar.classList.toggle('off', !!(inView[step] || inView.photo || inView.link));
    };
    var markOpen = function () {
      if (!opened()) { try { fbq('trackCustom', 'OpenedInvite'); } catch (x) {} }
      window._wlOpened = 1; try { localStorage.setItem(openKey, '1'); } catch (x) {}
      setTimeout(paintBar, 600);
    };
    document.querySelectorAll('#open-full, [data-open]').forEach(function (a) { a.addEventListener('click', markOpen); });
    // opening it inside the phone on this page counts too
    var pf = document.getElementById('pv'), hear = function () { try { pf.contentDocument.addEventListener('click', markOpen, { once: true }); } catch (x) {} };
    if (pf) { pf.addEventListener('load', hear); hear(); }
    if ('IntersectionObserver' in window) Object.keys(targets).forEach(function (k) {
      if (targets[k]) new IntersectionObserver(function (es) { inView[k] = es[es.length - 1].isIntersecting; paintBar(); }, { threshold: 0, rootMargin: k === 'open' ? '-70px 0px 0px 0px' : '-90px 0px -35% 0px' }).observe(targets[k]);
    });
    bar.querySelectorAll('[data-go]').forEach(function (a) { a.addEventListener('click', function (e) {
      e.preventDefault(); var to = document.getElementById(a.dataset.go); if (!to) return;
      to.scrollIntoView({ behavior: 'smooth', block: 'start' });
      if (a.dataset.go === 'fam') setTimeout(function () { var fp = document.getElementById('fam-phone'); if (fp) fp.focus({ preventScroll: true }); }, 500);
    }); });
    window.addEventListener('pageshow', paintBar);
    paintBar();
    var added = false; try { added = !!sessionStorage.getItem('wl_ph'); sessionStorage.removeItem('wl_ph'); } catch (x) {}
    if (added) { var il = document.getElementById('intro-lead'); if (il) { il.className = 'lead photo-in'; il.setAttribute('role', 'status'); il.textContent = 'Your photo is on it now. Open it and see.'; } }
  }

  // free family preview: the WhatsApp number brings the couple back, then their own chat gets both links
  var famF = document.getElementById('fam-form');
  if (famF) famF.addEventListener('submit', function (e) {
    e.preventDefault();
    var fp = document.getElementById('fam-phone'), ferr = document.getElementById('fam-err'), go = document.getElementById('fam-go'), label = go.innerHTML;
    var phone = fp.value.replace(/\D/g, '').replace(/^(91|0)(?=\d{10}$)/, '');
    ferr.textContent = ''; fp.classList.remove('bad');
    if (phone.length !== 10) { ferr.textContent = 'Please enter your 10-digit WhatsApp number'; fp.classList.add('bad'); fp.focus(); return; }
    go.disabled = true; go.textContent = 'Getting your link…';
    // open the WhatsApp window now, inside the tap, so in-app browsers don't block it
    var names = (C.data.p1 || '') + ' & ' + (C.data.p2 || '');
    post('/api.php?a=preview_link', Object.assign({ t: C.t, phone: phone, email: (document.getElementById('fam-email') || {}).value || '' }, src())).then(function (r) {
      if (!r.ok) { go.disabled = false; go.innerHTML = label; ferr.textContent = r.error || 'Could not get your link. Try again.'; return; }
      if (r.eid) try { fbq('track', 'StartTrial', { value: C.prices.premium, currency: 'INR', predicted_ltv: C.prices.premium }, { eventID: r.eid }); } catch (x) {}
      var msg = 'Our wedding invitation (' + names + ')\nLink to share with guests: ' + r.link + '\nMy private edit page, keep it safe: ' + r.owner;
      try { sessionStorage.setItem('wl_fam_wa', 'https://wa.me/91' + r.phone + '?text=' + encodeURIComponent(msg)); } catch (x) {}
      location.href = location.pathname + (r.trial ? '?published=1&fam=1' : '?fam=1#fam');
    }).catch(function () { go.disabled = false; go.innerHTML = label; ferr.textContent = 'No connection. Try again.'; });
  });
  // show the family first, without a number: unlocks the Preview link only (no free days)
  var peekGo = document.getElementById('peek-go');
  if (peekGo) peekGo.addEventListener('click', function () {
    var perr = document.getElementById('peek-err'), label = peekGo.innerHTML;
    peekGo.disabled = true; peekGo.textContent = 'Getting your link…'; perr.textContent = '';
    post('/api.php?a=peek_link', Object.assign({ t: C.t }, src())).then(function (r) {
      if (!r.ok) { peekGo.disabled = false; peekGo.innerHTML = label; perr.textContent = r.error || 'Could not get your link. Try again.'; return; }
      try { fbq('trackCustom', 'FamilyPeek'); } catch (x) {}
      location.href = location.pathname + '?peek=1#peek';
    }).catch(function () { peekGo.disabled = false; peekGo.innerHTML = label; perr.textContent = 'No connection. Try again.'; });
  });
  // not ready yet: save the design to WhatsApp without starting the free days (inline card and a gentle sheet)
  var famTouched = false;
  if (famF) famF.addEventListener('input', function () { famTouched = true; });
  function wireLater(form, box) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var inp = form.querySelector('input[name=phone]'), err = form.querySelector('.err'), btn = form.querySelector('button[type=submit]'), label = btn.innerHTML;
      var phone = inp.value.replace(/\D/g, '').replace(/^(91|0)(?=\d{10}$)/, '');
      err.textContent = ''; inp.classList.remove('bad');
      if (phone.length !== 10) { err.textContent = 'Please enter your 10-digit WhatsApp number'; inp.classList.add('bad'); inp.focus(); return; }
      btn.disabled = true; btn.textContent = 'Saving…';
      post('/api.php?a=save_later', Object.assign({ t: C.t, phone: phone }, src())).then(function (r) {
        if (!r.ok) { btn.disabled = false; btn.innerHTML = label; err.textContent = r.error || 'Could not save. Try again.'; return; }
        if (r.eid) try { fbq('track', 'Contact', { content_name: 'Saved for later' }, { eventID: r.eid }); } catch (x) {}
        try { localStorage.setItem('wl_later_' + C.t, '1'); } catch (x) {}
        var names = (C.data.p1 || '') + ' & ' + (C.data.p2 || '');
        var msg = 'Our wedding invitation design (' + names + '), saved for later.\nOpen it any time to finish and share: ' + r.owner;
        var wa = 'https://wa.me/91' + r.phone + '?text=' + encodeURIComponent(msg);
        box.innerHTML = '<div class="later-ok"><p><b>Saved.</b> Your ' + (C.trialDays || 3) + ' free days start only when you go live.</p><a class="btn" style="background:#25D366" href="' + wa + '" target="_blank" rel="noopener">Send the link to my WhatsApp</a></div>';
        var inline = document.getElementById('later'); if (inline && inline !== box && !inline.contains(box)) inline.classList.add('saved'), inline.innerHTML = '<p class="later-h"><b>Saved.</b> Your design is safe. Your free days start whenever you go live.</p>';
      }).catch(function () { btn.disabled = false; btn.innerHTML = label; err.textContent = 'No connection. Try again.'; });
    });
  }
  var laterMore = document.querySelector('.later-more');
  if (laterMore) laterMore.addEventListener('toggle', function () { var a = document.getElementById('fam-phone'), b = laterMore.querySelector('input[name=phone]'); if (laterMore.open && a && b && a.value && !b.value) b.value = a.value; });
  var laterBox = document.getElementById('later');
  if (laterBox) { var lf = laterBox.querySelector('.later-form'); if (lf) wireLater(lf, laterBox); }
  // a gentle sheet after ~25 seconds, once per invite, only for drafts with no number yet
  if (laterBox && laterBox.querySelector('.later-form') && !/[?&](fam|published)=1/.test(location.search)) {
    var seen = false; try { seen = !!localStorage.getItem('wl_later_' + C.t); } catch (x) {}
    var nudge = function (tries) {
      // only after they have looked at it, and never on top of the same question
      var fr = famF ? famF.getBoundingClientRect() : null, asking = fr && fr.top < window.innerHeight && fr.bottom > 0;
      if ((!opened() || asking || document.hidden) && tries) { setTimeout(function () { nudge(tries - 1); }, 10000); return; }
      if (!opened() || asking) return;
      if (famTouched || !laterBox.querySelector('.later-form') || document.querySelector('.later-sheet')) return;
      var ae = document.activeElement; if (ae && /INPUT|TEXTAREA/.test(ae.tagName)) return;
      try { localStorage.setItem('wl_later_' + C.t, '1'); } catch (x) {}
      var sh = document.createElement('div'); sh.className = 'later-sheet'; sh.setAttribute('role', 'dialog'); sh.setAttribute('aria-label', 'Save your design for later');
      sh.innerHTML = '<button class="later-x" type="button" aria-label="Close">×</button><h3>Not ready to share yet?</h3><div class="later-body"><p class="later-h">Save this design to your WhatsApp and finish it whenever you like. Nothing to pay, and your free days don\'t start.</p>' +
        '<form class="later-form" novalidate><div class="trial-ph"><span>+91</span><input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" maxlength="14" placeholder="Your WhatsApp number" aria-label="Your WhatsApp number"></div><button class="btn" type="submit">Save it for later</button><p class="err" role="alert"></p></form></div>';
      document.body.appendChild(sh);
      requestAnimationFrame(function () { requestAnimationFrame(function () { sh.classList.add('on'); }); });
      sh.querySelector('.later-x').addEventListener('click', function () { sh.classList.remove('on'); setTimeout(function () { sh.remove(); }, 500); });
      wireLater(sh.querySelector('.later-form'), sh.querySelector('.later-body'));
    };
    if (!seen) setTimeout(function () { nudge(12); }, 25000);
  }

  // a partner's code, typed before paying
  var pcf = document.getElementById('pcode-f');
  if (pcf) pcf.addEventListener('submit', function (e) {
    e.preventDefault();
    var inp = pcf.querySelector('input'), err = document.getElementById('pcode-err'), btn = pcf.querySelector('button');
    var code = inp.value.replace(/[^A-Za-z0-9]/g, '');
    err.textContent = '';
    if (code.length < 3) { err.textContent = 'Enter the code you were given'; inp.focus(); return; }
    btn.disabled = true; btn.textContent = '…';
    post('/api.php?a=partner_code', { t: C.t, code: code }).then(function (r) {
      if (!r.ok) { btn.disabled = false; btn.textContent = 'Apply'; err.textContent = r.error || 'Could not apply the code.'; return; }
      location.href = location.pathname + '#pay';
      location.reload();
    }).catch(function () { btn.disabled = false; btn.textContent = 'Apply'; err.textContent = 'No connection. Try again.'; });
  });

  // after unlocking: offer to save the links in their own WhatsApp chat
  if (/[?&]fam=1/.test(location.search)) {
    var waSelf = null; try { waSelf = sessionStorage.getItem('wl_fam_wa'); sessionStorage.removeItem('wl_fam_wa'); } catch (x) {}
    var fc = document.getElementById('fam') || document.querySelector('.trial-box') || document.querySelector('.intro');
    if (fc && waSelf) {
      var tip = document.createElement('div'); tip.className = 'fam-ok';
      tip.innerHTML = '<b>Your invitation is ready.</b><span>Save your links in your WhatsApp so you can always come back.</span><a class="btn" href="' + waSelf + '" target="_blank" rel="noopener">Save in my WhatsApp</a>';
      fc.insertBefore(tip, fc.firstChild);
    }
    if (fc) setTimeout(function () { fc.scrollIntoView({ block: 'start' }); }, 300);
  }

  // payment: PayU hosted checkout (the customer goes to PayU's page and comes back here)
  function goPayU(pu) {
    var f = document.createElement('form'); f.method = 'POST'; f.action = pu.action;
    Object.keys(pu.fields).forEach(function (k) { var i = document.createElement('input'); i.type = 'hidden'; i.name = k; i.value = pu.fields[k]; f.appendChild(i); });
    document.body.appendChild(f); f.submit();
  }

  // Inside Instagram or Facebook, UPI apps often don't open. Offer Chrome / Safari before paying.
  var UA = navigator.userAgent || '', IN_APP = /Instagram|FBAN|FBAV|FB_IAB|FBIOS|Line\/|Snapchat/i.test(UA), IS_IOS = /iPhone|iPad|iPod/i.test(UA);
  function payHere(chosen) {
    return new Promise(function (resolve, reject) {
      var url = location.origin + location.pathname + '?pay=' + encodeURIComponent(chosen);
      var box = document.createElement('div'); box.className = 'dt-modal';
      box.innerHTML = '<div class="dt-box ia-box" role="dialog" aria-modal="true" aria-labelledby="ia-h"><button type="button" class="dt-x" aria-label="Close">&times;</button>' +
        '<h2 id="ia-h">Pay with GPay, PhonePe or any UPI app</h2>' +
        '<p class="dt-lead">You are inside ' + (/FBAN|FBAV|FB_IAB|FBIOS/.test(UA) ? 'Facebook' : 'Instagram') + '. Its browser often can\'t open UPI apps, so open this page in ' + (IS_IOS ? 'Safari' : 'Chrome') + ' to pay in one tap.</p>' +
        (IS_IOS
          ? '<ol class="ia-steps"><li>Tap <b>•••</b> at the top right</li><li>Tap <b>Open in external browser</b></li><li>Tap <b>Pay</b> again there</li></ol><button type="button" class="btn ia-copy" style="width:100%">Copy the link instead</button>'
          : '<a class="btn ia-go" style="width:100%" href="intent://' + location.host + location.pathname + '?pay=' + encodeURIComponent(chosen) + '#Intent;scheme=https;package=com.android.chrome;S.browser_fallback_url=' + encodeURIComponent(url) + ';end">Open in Chrome to pay</a>') +
        '<button type="button" class="linkbtn ia-here">Pay here with card, net banking or UPI ID</button></div>';
      document.body.appendChild(box); document.documentElement.style.overflow = 'hidden';
      function close() { box.remove(); document.documentElement.style.overflow = ''; }
      box.querySelector('.dt-x').addEventListener('click', function () { close(); reject(new Error('cancelled')); });
      box.querySelector('.ia-here').addEventListener('click', function () { close(); resolve(); });
      var cp = box.querySelector('.ia-copy');
      if (cp) cp.addEventListener('click', function () { (navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject()).then(function () { cp.textContent = 'Copied. Paste it in Safari'; }, function () { prompt('Copy this link and open it in Safari:', url); }); });
      var go = box.querySelector('.ia-go');
      if (go) go.addEventListener('click', function () { try { fbq('trackCustom', 'OpenInChrome'); } catch (x) {} });
    });
  }

  var icSent = false;
  function startPay(btn, chosen, skipInApp) {
    // tell Meta once that this couple went to pay, signed in or not; the server repeats it with the same id
    if (chosen !== 'free' && !icSent) {
      icSent = true;
      try { fbq('track', 'InitiateCheckout', { value: C.paid ? (C.upgrades[chosen] || 0) : C.prices[chosen], currency: 'INR', content_name: 'Wedding invite' }, { eventID: C.icid }); } catch (e) {}
    }
    if (IN_APP && !skipInApp && chosen !== 'free') return payHere(chosen).then(function () { startPay(btn, chosen, true); }, function () {});
    var err = document.getElementById('pay-err');
    var original = btn.textContent;
    err.textContent = '';
    btn.disabled = true; btn.textContent = 'Opening payment…';
    function reset(msg) { btn.disabled = false; btn.textContent = original; if (msg) err.textContent = msg; }

    // sign in first, so the couple can always come back to their website
    if (false) { // no sign-in code before paying: the details form takes the mobile number
      return WLSignin.ask({ t: C.t, kind: 'invite', email: (C.prefill || {}).email }).then(function (email) {
        C.signedIn = true; if (C.prefill && !C.prefill.email) C.prefill.email = email;
        btn.disabled = false; btn.textContent = original; startPay(btn, chosen, true);
      }, function () { reset(); });
    }

    if (chosen === 'free') {
      btn.textContent = 'Publishing…';
      return post('/api.php?a=publish_free', { t: C.t }).then(function (r) {
        if (r.ok) { try { fbq('track', 'CompleteRegistration', { content_name: 'Free invite' }); } catch (e) {} done(); }
        else reset(r.error);
      }).catch(function () { reset('No connection. Try again.'); });
    }

    // name, mobile and address first (asked once)
    WLDetails.ask({ kind: 'invite', t: C.t, have: C.hasDetails, prefill: C.prefill }).then(function () {
      C.hasDetails = true; btn.textContent = 'Opening payment…';
      return post('/api.php?a=order', Object.assign({ t: C.t, plan: chosen }, src()));
    }, function () { reset(); throw null; }).then(function (o) {
      if (!o) return;
      if (o.need_details) { C.hasDetails = false; return reset('Add your details to continue.'); }
      if (!o.ok) return reset(o.error);
      if (o.free) return done();
      if (o.demo) {
        // payments not connected yet: tell the couple it is free for them, then publish
        var L = o.launch || {}, worth = Math.round((o.amount || 0) / 100);
        return WLGift.show({ n: L.n, total: L.total, worth: worth, what: 'your Premium wedding website', go: 'Publish my website' }).then(function () {
          btn.textContent = 'Publishing…';
          return post('/api.php?a=demo_pay', { t: C.t, plan: chosen }).then(function (r) {
            if (!r.ok) return reset(r.error);
            try { fbq('track', 'CompleteRegistration', { content_name: 'Launch offer: free Premium', value: worth, currency: 'INR' }); } catch (e) {}
            done();
          });
        }, function () { reset(); });
      }
      if (o.cashfree) { btn.textContent = 'Opening payment…'; return WLPay.cashfree(o.cashfree).catch(function (e) { reset(e.message); }); }
      if (o.payu) { btn.textContent = 'Opening PayU…'; return goPayU(o.payu); }
      reset('Payment could not start. Try again.');
    }).catch(function (x) { if (x) reset(x.message ? x.message : 'No connection. Try again.'); });
  }

  // after publishing: a gentle prompt to upgrade (once)
  var up = document.getElementById('upsell');
  if (up && C.showUpsell) {
    up.hidden = false; document.documentElement.style.overflow = 'hidden';
    var closeUp = function () { up.hidden = true; document.documentElement.style.overflow = ''; };
    document.getElementById('up-x').addEventListener('click', closeUp);
    document.getElementById('up-later').addEventListener('click', closeUp);
    up.addEventListener('click', function (e) { if (e.target === up) closeUp(); });
  }
  if (C.showUpsell) history.replaceState(null, '', location.pathname);

  // referral link
  var sr = document.getElementById('show-ref');
  if (sr) sr.addEventListener('change', function () {
    post('/api.php?a=show_ref', { t: C.t, on: sr.checked }).then(function (r) { if (!r.ok) sr.checked = !sr.checked; }, function () { sr.checked = !sr.checked; });
  });
  var rc = document.getElementById('ref-copy');
  if (rc) rc.addEventListener('click', function () {
    var inp = document.getElementById('ref-link'); inp.select();
    (navigator.clipboard ? navigator.clipboard.writeText(inp.value) : Promise.reject()).catch(function () { document.execCommand('copy'); });
    rc.textContent = 'Copied'; setTimeout(function () { rc.textContent = 'Copy'; }, 1800);
  });

  if (payBtn) payBtn.addEventListener('click', function () { startPay(payBtn, plan); });

  // "Email me my link"
  var kf = document.getElementById('keep-form');
  if (kf) kf.addEventListener('submit', function (e) {
    e.preventDefault();
    var em = document.getElementById('keep-email'), go = document.getElementById('keep-go'), msg = document.getElementById('keep-msg'), v = em.value.trim();
    msg.className = 'keep-msg';
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) { msg.textContent = 'Enter a valid email address.'; msg.classList.add('bad'); em.focus(); return; }
    go.disabled = true; go.textContent = 'Sending…';
    post('/api.php?a=email_link', { t: C.t, email: v }).then(function (r) {
      go.disabled = false; go.textContent = 'Email me my link';
      if (!r.ok) { msg.textContent = r.error || 'Could not send. Try again.'; msg.classList.add('bad'); return; }
      msg.textContent = 'Sent to ' + v + '. Check your inbox (and spam).'; msg.classList.add('good');
      if (C.prefill && !C.prefill.email) C.prefill.email = v;
      try { fbq('track', 'Contact', { content_name: 'Emailed private link' }); } catch (x) {}
    }).catch(function () { go.disabled = false; go.textContent = 'Email me my link'; msg.textContent = 'No connection. Try again.'; msg.classList.add('bad'); });
  });

  // free Premium trial: one tap with an email, no sign-in code
  var tf = document.getElementById('trial-form');
  if (tf) tf.addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = document.getElementById('trial'), err = document.getElementById('pay-err'), te = document.getElementById('trial-email'), tp = document.getElementById('trial-phone'), label = btn.textContent;
    var email = te ? te.value.trim() : '', phone = tp ? tp.value.replace(/\D/g, '').replace(/^(91|0)(?=\d{10}$)/, '') : '';
    err.textContent = '';
    if (phone.length !== 10) { err.textContent = 'Enter your 10-digit WhatsApp number, so we can send you your website link.'; if (tp) tp.focus(); return; }
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { err.textContent = 'That email looks incomplete. Fix it, or leave it empty.'; te.focus(); return; }
    btn.disabled = true; btn.textContent = 'Publishing…';
    post('/api.php?a=start_trial', { t: C.t, phone: phone, email: email }).then(function (r) {
      if (!r.ok) { btn.disabled = false; btn.textContent = label; err.textContent = r.error || 'Could not start. Try again.'; if (r.field === 'email' && te) te.focus(); if (r.field === 'phone' && tp) tp.focus(); return; }
      try { fbq('track', 'StartTrial', { value: C.prices.premium, currency: 'INR', predicted_ltv: C.prices.premium }, r.eid ? { eventID: r.eid } : undefined); } catch (x) {}
      location.href = location.pathname + '?published=1';
    }).catch(function () { btn.disabled = false; btn.textContent = label; err.textContent = 'No connection. Try again.'; });
  });

  // "Make it yours": cover photo and venue, saved from this page
  var mkMsg = document.getElementById('mk-msg');
  function mkSay(t, bad) { if (mkMsg) { mkMsg.textContent = t; mkMsg.className = 'keep-msg ' + (bad ? 'bad' : 'good'); } }
  function shrinkImg(file) {
    return new Promise(function (res, rej) {
      var u = URL.createObjectURL(file), img = new Image();
      img.onload = function () {
        var s = Math.min(1, 1600 / Math.max(img.naturalWidth, img.naturalHeight)), c = document.createElement('canvas');
        c.width = Math.round(img.naturalWidth * s); c.height = Math.round(img.naturalHeight * s);
        c.getContext('2d').drawImage(img, 0, 0, c.width, c.height); URL.revokeObjectURL(u);
        c.toBlob(function (b) { b ? res(b) : rej(new Error('x')); }, 'image/jpeg', 0.85);
      };
      img.onerror = function () { URL.revokeObjectURL(u); rej(new Error('x')); };
      img.src = u;
    });
  }
  var mkPhoto = document.getElementById('mk-photo');
  if (mkPhoto) mkPhoto.addEventListener('change', function () {
    var f = mkPhoto.files[0]; if (!f) return;
    mkSay('Adding your photo…');
    shrinkImg(f).then(function (blob) {
      var fd = new FormData(); fd.append('t', C.t); fd.append('photo', blob, 'cover.jpg');
      return fetch('/api.php?a=quick_photo', { method: 'POST', body: fd }).then(function (r) { return r.json(); });
    }).then(function (r) {
      if (!r || !r.ok) { mkSay((r && r.error) || 'That photo could not be used. Try a JPG or PNG.', true); return; }
      try { sessionStorage.setItem('wl_ph', '1'); } catch (x) {}
      location.href = location.pathname + '?p=' + Date.now();
    }).catch(function () { mkSay('That photo could not be read. Try a JPG or PNG.', true); });
  });
  var mkV = document.getElementById('mk-venue');
  if (mkV) mkV.addEventListener('submit', function (e) {
    e.preventDefault();
    var v = document.getElementById('mk-v').value.trim();
    if (v.length < 2) { mkSay('Add the venue name.', true); return; }
    mkSay('Saving…');
    post('/api.php?a=quick_venue', { t: C.t, venue: v }).then(function (r) {
      if (!r.ok) { mkSay(r.error || 'Could not save. Try again.', true); return; }
      location.href = location.pathname + '#keep'; location.reload();
    }).catch(function () { mkSay('No connection. Try again.', true); });
  });

  document.querySelectorAll('.js-up').forEach(function (b) {
    b.addEventListener('click', function () { startPay(b, b.dataset.plan); });
  });

  // money-back request
  var rf = document.getElementById('rf-form');
  if (rf) rf.addEventListener('submit', function (e) {
    e.preventDefault();
    var er = document.getElementById('rf-err'), b = rf.querySelector('button'), em = document.getElementById('rf-email');
    var reason = document.getElementById('rf-reason').value;
    if (!reason) { er.textContent = 'Please pick a reason.'; return; }
    if (!confirm('Request a full refund? Your link will go back to being a preview once it is refunded.')) return;
    b.disabled = true; er.textContent = '';
    post('/api.php?a=refund_request', { t: C.t, reason: reason, note: document.getElementById('rf-note').value, email: em ? em.value : '' }).then(function (r) {
      if (!r.ok) { b.disabled = false; er.textContent = r.error || 'Could not send. Try again.'; return; }
      location.href = location.pathname + '#refund'; location.reload();
    }).catch(function () { b.disabled = false; er.textContent = 'No connection. Try again.'; });
  });

  // "Add another celebration" chips
  var evF = document.getElementById('ev-form'), evMsg = document.getElementById('ev-msg');
  document.querySelectorAll('.ev-chip').forEach(function (c) {
    c.addEventListener('click', function () {
      document.querySelectorAll('.ev-chip').forEach(function (x) { x.classList.toggle('on', x === c); });
      evF.hidden = false; var n = document.getElementById('ev-name'); n.value = c.dataset.name;
      var dt = document.getElementById('ev-date');
      if (dt.value && c.dataset.name !== 'Reception' && !dt.dataset.moved) { var d0 = new Date(dt.value + 'T12:00:00'); d0.setDate(d0.getDate() - 1); dt.value = d0.toISOString().slice(0, 10); dt.dataset.moved = '1'; }
      document.getElementById('ev-time').focus();
    });
  });
  if (evF) evF.addEventListener('submit', function (e) {
    e.preventDefault();
    var body = { t: C.t, name: document.getElementById('ev-name').value.trim(), date: document.getElementById('ev-date').value, time: document.getElementById('ev-time').value, venue: document.getElementById('ev-venue').value.trim() };
    if (!body.name) { evMsg.textContent = 'Add the name of the celebration.'; evMsg.className = 'keep-msg bad'; return; }
    if (!body.date) { evMsg.textContent = 'Pick the date.'; evMsg.className = 'keep-msg bad'; return; }
    evMsg.textContent = 'Adding…'; evMsg.className = 'keep-msg';
    post('/api.php?a=quick_event', body).then(function (r) {
      if (!r.ok) { evMsg.textContent = r.error || 'Could not add. Try again.'; evMsg.className = 'keep-msg bad'; return; }
      location.reload();
    }).catch(function () { evMsg.textContent = 'No connection. Try again.'; evMsg.className = 'keep-msg bad'; });
  });

  // opened in Chrome / Safari from the "Open in Chrome to pay" button: start paying straight away
  var autoPay = (location.search.match(/[?&]pay=(\w+)/) || [])[1];
  if (autoPay && !IN_APP) {
    history.replaceState(null, '', location.pathname);
    setTimeout(function () {
      var up = document.querySelector('.js-up[data-plan="' + autoPay + '"]') || document.querySelector('.js-up');
      if (up) return startPay(up, up.dataset.plan, true);
      var r = document.querySelector('input[name=plan][value="' + autoPay + '"]');
      if (r && !r.disabled) { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }
      if (payBtn) { payBtn.scrollIntoView({ block: 'center' }); startPay(payBtn, r && !r.disabled ? autoPay : plan, true); }
    }, 600);
  }

  // gift list: let the couple free up a reserved gift
  document.querySelectorAll('.js-release').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!confirm('Make this gift available to other guests again?')) return;
      b.disabled = true;
      post('/api.php?a=gift_release', { t: C.t, claim: +b.dataset.claim }).then(function (r) { if (r.ok) location.reload(); else { b.disabled = false; alert(r.error || 'Could not update.'); } });
    });
  });
})();
