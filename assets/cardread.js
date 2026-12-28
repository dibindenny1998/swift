/* "Upload your wedding card": reads a photo or PDF of a printed invitation on the visitor's own phone
   (Tesseract OCR, files in assets/ocr) and returns the details in the shape the Create form uses.
   Nothing is uploaded. parse() is plain text work and is also used by the tests. */
(function (root) {
  'use strict';
  var EN_M = { jan: 1, feb: 2, mar: 3, apr: 4, may: 5, jun: 6, jul: 7, aug: 8, sep: 9, oct: 10, nov: 11, dec: 12 };
  var ML_M = [['ജനുവരി', 1], ['ഫെബ്രുവരി', 2], ['ഫിബ്രുവരി', 2], ['മാർച്ച്', 3], ['ഏപ്രിൽ', 4], ['മെയ്', 5], ['മേയ്', 5], ['ജൂൺ', 6], ['ജൂലൈ', 7], ['ജൂലായ്', 7], ['ആഗസ്റ്റ്', 8], ['ആഗസ്ത്', 8], ['ഓഗസ്റ്റ്', 8], ['ഓഗസ്ത്', 8], ['സെപ്റ്റംബർ', 9], ['സെപ്തംബർ', 9], ['ഒക്ടോബർ', 10], ['ഒക്‌ടോബർ', 10], ['നവംബർ', 11], ['ഡിസംബർ', 12]];
  var MON = '(jan(?:uary)?|feb(?:ruary|uary)?|mar(?:ch)?|apr(?:il)?|may|june?|july?|aug(?:ust)?|sept?(?:ember)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?)';
  var MMON = '(' + ML_M.map(function (m) { return m[0]; }).join('|') + ')';
  var EV = [
    ['Reception', 'റിസപ്ഷൻ', /reception|റിസപ്ഷൻ|റിസപ്ഷ|വിവാഹ\s*സൽക്കാര|സൽക്കാര|വിരുന്ന/gi],
    ['Engagement', 'വിവാഹനിശ്ചയം', /engagement|ring\s+ceremony|വിവാഹ\s*നിശ്ചയ|നിശ്ചയം|നിശ്ചയ/gi],
    ['Betrothal', 'മനസ്സമ്മതം', /betrothal|മനസ്സ?മ്മത|മനഃസമ്മത/gi],
    ['Haldi', 'ഹൽദി', /haldi|ഹൽദി/gi],
    ['Mehendi', 'മെഹന്ദി', /meh[ea]?ndi|മെഹ[ന്]*ദി|മൈലാഞ്ചി/gi],
    ['Sangeet', 'സംഗീത്', /sangeet|സംഗീത്/gi],
    ['Nikah', 'നിക്കാഹ്', /nik+a+h|നിക്കാഹ/gi],
    ['Holy Matrimony', 'വിവാഹ കൂദാശ', /(?:holy\s+)?matrimony|holy\s+mass|വിവാഹ\s*കൂദാശ|വിവാഹകൂദാശ/gi],
    ['Wedding', 'വിവാഹം', /wedding|marriage|muh[uo]*rth?[ha]*m|വിവാഹ|കല്യാണ|മുഹൂർത്ത|താലികെട്ട/gi]
  ];
  var VEN = /\b(auditorium|convention|church|cathedral|basilica|chapel|temple|ks?hethram|kshetram|masjid|mosque|juma|hall|resorts?|hotel|palace|mahal|mandap(?:am)?|mantapam|banquet|lawns?|gardens?|pavilion|residency|ballroom|gurudwara|club|cent(?:re|er)|ashram|beach|farm|regency|grand hyatt|marriott|le meridien|taj)\b|ഓഡിറ്റോറിയ|ആഡിറ്റോറിയ|കൺവെൻഷൻ|കൺവൻഷൻ|ഹാൾ|ഹാളി|പള്ളി|ദേവാലയ|ദൈവാലയ|ക്ഷേത്ര|മണ്ഡപ|മസ്ജിദ്|റിസോർട്ട|ഹോട്ടൽ|പാലസ്|സെന്റർ|സെന്ററി/i;
  var FAM = /\b(s\s*\/\s*o|d\s*\/\s*o|(?:grand)?(?:son|daughter)\s+of|only\s+(?:son|daughter)|(?:elder|younger|eldest|youngest|second)\s+(?:son|daughter)\s+of|[sd]\s*[\/\\|]\s*[o0])(?![a-z])|മകൻ|മകൾ|പുത്രൻ|പുത്രി/i;
  var STOP = /\b(together|families|family|blessings?|almighty|god|grace|invitation|invites?|invited|cordially|request|pleasure|honou?r|company|presence|solemni[sz]e\w*|occasion|auspicious|wedding|marriage|nikk?ah|reception|engagement|betrothal|matrimony|haldi|mehn?endi|sangeet|ceremony|celebrat\w*|weds?|with|and|of|to|the|at|on|for|join|us|our|your|you|their|mr|mrs|rsvp|contact|compliments|best|save|date|time|venue|sunday|monday|tuesday|wednesday|thursday|friday|saturday|am|pm|son|daughter|name|love|beginning|happy|heart|hearts|two|as|we|in|is|be|by|from|road|near|followed|lunch|dinner|bismillah\w*|sri|shri|ganesh\w*|namah\w*|photo|muh[uo]*rth?[ha]*m)\b|കുടുംബ|അനുഗ്രഹ|ക്ഷണി|ആശീർവാദ|വിവാഹ|വിശ്വാസ|സാന്നിധ്യ|സ്നേഹ|പ്രിയ|ബഹുമാന|എന്നിവ|നിങ്ങ|ഞങ്ങ|വധു|വരൻ|റിസപ്ഷ|നിക്കാഹ|മകൻ|മകൾ|ദൈവ|ഞായർ|തിങ്കൾ|ചൊവ്വ|ബുധൻ|വ്യാഴ|വെള്ളി|ശനി|മണി|രാവിലെ|വൈക|സഹിത|സാദര|ഹൃദയ|നിശ്ചയ|സ്വാഗത|സകുടുംബ|മംഗള|ശുഭ/i;
  var JOIN = /^\s*(?:&|and|weds?|with|\+|♥|❤|8|§|©|&amp;|ഉം|യും)\s*$/i;

  var isMl = function (s) { return /[\u0D00-\u0D7F]/.test(s); };
  function clean(s) {
    s = String(s || '').normalize('NFC').replace(/[\u200B\u2060\uFEFF]/g, '');
    // older Malayalam spelling of the final letters (base + virama + joiner) to the single letters
    [['ന', 'ൻ'], ['ര', 'ർ'], ['ല', 'ൽ'], ['ള', 'ൾ'], ['ണ', 'ൺ']].forEach(function (p) { s = s.replace(new RegExp(p[0] + '\u0D4D\u200D', 'g'), p[1]); });
    s = s.replace(/ൻറെ/g, 'ന്റെ').replace(/ൻറ/g, 'ന്റ').replace(/[\u200C\u200D]/g, '');
    // letters this reader often mixes up
    s = s.replace(/ഫാൾ/g, 'ഹാൾ').replace(/\bTA\)/g, 'TAJ').replace(/\b([0-3])[oO](?=th\b)/g, '$10').replace(/\b[lI](?=\d(?:st|nd|rd|th)\b)/g, '1').replace(/ഹാശ(?![\u0D3E-\u0D4D])/g, 'ഹാൾ').replace(/കൃല്ല/g, 'കൃഷ്ണ').replace(/(^|\s)ട(?=\s*മണി|\s?[.:]\s?\d{2})/g, '$15').replace(/\b(\d{1,2})[oO](?=\s*(?:am|pm)\b)/gi, '$10');
    s = s.replace(/¢\s*&|&\s*¢|\b8&/g, '&').replace(/[‘’`´]/g, "'").replace(/[“”]/g, '"').replace(/[—–]/g, '-').replace(/[|¦\[\]{}<>~_=*•°^]+/g, ' ');
    s = s.replace(/\s+/g, ' ').trim();
    return s.replace(/^[^A-Za-z0-9\u0D00-\u0D7F(&+♥❤]+/, '').replace(/[^A-Za-z0-9\u0D00-\u0D7F).&+♥❤]+$/, '').trim();
  }
  var pad = function (n) { return (n < 10 ? '0' : '') + n; };
  function iso(y, m, d, today) {
    if (m < 1 || m > 12 || d < 1 || d > 31) return '';
    if (y !== null && y < 100) y += 2000;
    if (y === null) { y = today.getFullYear(); if (new Date(y, m - 1, d) < new Date(today.getFullYear(), today.getMonth(), today.getDate())) y++; }
    var t = new Date(y, m - 1, d);
    if (y < 2020 || y > 2045 || t.getMonth() !== m - 1) return '';
    return y + '-' + pad(m) + '-' + pad(d);
  }
  function dates(s, today) {
    var out = [], add = function (re, f) { var m; re.lastIndex = 0; while ((m = re.exec(s))) { var v = f(m); if (v) out.push({ k: 'D', a: m.index, b: m.index + m[0].length, v: v }); } };
    var y = function (v) { return v ? parseInt(v, 10) : null; }, mon = function (t) { return EN_M[t.toLowerCase().slice(0, 3)]; }, mm = function (t) { for (var i = 0; i < ML_M.length; i++) if (ML_M[i][0] === t) return ML_M[i][1]; return 0; };
    add(new RegExp('\\b(\\d{1,2})\\s*(?:st|nd|rd|th)?\\s*(?:day\\s+)?(?:of\\s+)?[-,.\\s]*' + MON + '\\b[-,.\'\\s]*(20\\d{2})?', 'gi'), function (m) { return iso(y(m[3]), mon(m[2]), +m[1], today); });
    add(new RegExp('\\b' + MON + '\\b[-,.\\s]*(\\d{1,2})(?![\\d:])(?!\\.\\d)\\s*(?:st|nd|rd|th)?[-,.\\s]*(20\\d{2})?', 'gi'), function (m) { return iso(y(m[3]), mon(m[1]), +m[2], today); });
    add(/\b(\d{1,2})\s?[.\/-]\s?(\d{1,2})\s?[.\/-]\s?(20\d{2}|\d{2})\b/g, function (m) { return iso(+m[3], +m[2], +m[1], today); });
    add(new RegExp('(20\\d{2})\\s*-?\\s*' + MMON + '(?:\\s*മാസം)?[-,.\\s]*(\\d{1,2})(?![\\d\\u0D3E-\\u0D4D])', 'g'), function (m) { return iso(+m[1], mm(m[2]), +m[3], today); });
    add(new RegExp('(\\d{1,2})\\s*(?:-?ാം)?\\s*' + MMON + '[-,.\\s]*(20\\d{2})?', 'g'), function (m) { return iso(y(m[3]), mm(m[2]), +m[1], today); });
    add(new RegExp(MMON + '(?:\\s*മാസം)?[-,.\\s]*(\\d{1,2})(?![\\d:])(?!\\.\\d)(?:\\s*-?ാ?ം?\\s*(?:തീയതി|തിയ്യതി|തിയതി)?)?[-,.\\s]*(20\\d{2})?', 'g'), function (m) { return iso(y(m[3]), mm(m[1]), +m[2], today); });
    // keep the longest reading when two overlap
    out.sort(function (p, q) { return (q.b - q.a) - (p.b - p.a); });
    var keep = []; out.forEach(function (o) { if (!keep.some(function (k) { return o.a < k.b && k.a < o.b; })) keep.push(o); });
    return keep.sort(function (p, q) { return p.a - q.a; });
  }
  function times(s) {
    var out = [], m, re, h24 = function (h, mi, ap) { h = +h; mi = +(mi || 0); if (h > 23 || mi > 59) return ''; if (ap === 'p' && h < 12) h += 12; if (ap === 'a' && h === 12) h = 0; return pad(h) + ':' + pad(mi); };
    var put = function (a, b, v) { if (v && !out.some(function (o) { return a < o.b && o.a < b; })) out.push({ k: 'T', a: a, b: b, v: v }); };
    re = /\b(\d{1,2})(?:(?:\s?[.:]\s?)?(\d{2}))?\s*(a\.?\s?m\.?|p\.?\s?m\.?|noon)?\s*(?:-|to|and|&|8:?(?=\s)|till|until)\s*(\d{1,2})(?:\s?[.:]\s?(\d{2}))?\s*(a\.?\s?m\b\.?|p\.?\s?m\b\.?|noon)/gi;
    while ((m = re.exec(s))) {
      var ap2 = /^p|noon/i.test(m[6]) ? 'p' : 'a', ap = m[3] ? (/^p|noon/i.test(m[3]) ? 'p' : 'a') : (ap2 === 'p' && (+m[1] % 12) > (+m[4] % 12) ? 'a' : ap2);
      put(m.index, m.index + m[0].length, h24(m[1], m[2], ap));
    }
    re = /\b(\d{1,2}?)([0-5]\d)\s*([ap])\.?\s?m\b\.?/gi;   // "330 PM": the dot was missed
    while ((m = re.exec(s))) if (+m[1] > 0 && +m[1] < 13 && !/[.:]\s?$/.test(s.slice(0, m.index))) put(m.index, m.index + m[0].length, h24(m[1], m[2], m[3].toLowerCase()));
    re = /(\d{1,2})(?:\s?[.:]\s?(\d{2}))?\s*(a\.?\s?m\b\.?|p\.?\s?m\b\.?|noon|o'?\s?clock)/gi;
    while ((m = re.exec(s))) put(m.index, m.index + m[0].length, h24(m[1], m[2], /^p|noon/i.test(m[3]) ? 'p' : /^a/i.test(m[3]) ? 'a' : (+m[1] >= 7 && +m[1] < 12 ? 'a' : 'p')));
    re = /(രാവിലെ|പകൽ|പുലർച്ചെ|ഉച്ച\S*|വൈകിട്ട്?|വൈകീട്ട്?|വൈകുന്നേരം|സന്ധ്യ\S*|രാത്രി)\s*(\d{1,2})(?:\s?[.:]\s?(\d{2}))?/g;
    while ((m = re.exec(s))) { var am = /രാവിലെ|പുലർ/.test(m[1]) || (/പകൽ|ഉച്ച/.test(m[1]) && +m[2] >= 9 && +m[2] < 12); put(m.index, m.index + m[0].length, h24(m[2], m[3], am ? 'a' : 'p')); }
    re = /(?:\bat|\btime\s*:?|@)\s*(\d{1,2})\s?[.:]\s?(\d{2})(?!\d)/gi;
    while ((m = re.exec(s))) put(m.index, m.index + m[0].length, h24(m[1], m[2], +m[1] >= 7 && +m[1] < 12 ? 'a' : 'p'));
    return out;
  }
  /* the weekday printed with a date tells when a digit was misread */
  var DAYS = [/\bsun(?:day)?\b|ഞായ/i, /\bmon(?:day)?\b|തിങ്ക/i, /\btue(?:s(?:day)?)?\b|ചൊവ്/i, /\bwed(?:nesday)?\b|ബുധ/i, /\bthu(?:rs(?:day)?)?\b|വ്യാഴ/i, /\bfri(?:day)?\b|വെള്ളി/i, /\bsat(?:urday)?\b|ശനി/i];
  function weekday(s) { var f = -1; for (var i = 0; i < 7; i++) if (DAYS[i].test(s)) { if (f >= 0) return -1; f = i; } return f; }
  function dayOf(v) { var a = v.split('-'); return new Date(+a[0], a[1] - 1, +a[2]).getDay(); }
  function mend(v, wd) {
    var a = v.split('-'), d = String(+a[2]), last = new Date(+a[0], +a[1], 0).getDate(), ok = [];
    for (var n = 1; n <= last; n++) { var t = String(n), diff = 0; if (t.length !== d.length) continue; for (var i = 0; i < t.length; i++) if (t[i] !== d[i]) diff++; if (diff === 1 && dayOf(a[0] + '-' + a[1] + '-' + pad(n)) === wd) ok.push(n); }
    return ok.length === 1 ? a[0] + '-' + a[1] + '-' + pad(ok[0]) : '';
  }
  function title(s) { return s === s.toUpperCase() && /[A-Z]{3}/.test(s) ? s.toLowerCase().replace(/(^|[\s.'-])([a-z])/g, function (m, a, b) { return a + b.toUpperCase(); }) : s; }
  /* a couple's name as printed, or '' when it does not look like a name (blank is quicker to fill than a wrong one is to fix) */
  function asName(s, conf) {
    s = clean(s).replace(/(^|\s)\S?[()]\S?(?=\s|$)/g, ' ').replace(/\(.*?\)?$/, '').replace(/\b(?:mr|mrs|ms|miss|dr|er|adv|chi|sow|selvan|selvi)\b\.?\s*/gi, '').replace(/^(?:ചി|സൗ|ഡോ)\.?\s+/, '').replace(/[^A-Za-z\u0D00-\u0D7F.' -]/g, ' ').replace(/\s+/g, ' ').replace(/^[.' -]+|[' -]+$/g, '').trim();
    if (s.length < 2 || s.length > 40 || (conf !== undefined && conf < 68)) return '';
    if (isMl(s)) return /[A-Za-z]/.test(s) || s.replace(/[^\u0D00-\u0D7F]/g, '').length < 2 || /^[\u0D3E-\u0D4D]/.test(s) ? '' : s;
    s = title(s);
    var w = s.split(' ');
    if (w.length > 5) return '';
    for (var i = 0; i < w.length; i++) {
      var x = w[i].replace(/[.']/g, '');
      if (!x) continue;
      if (!/^[A-Z]/.test(x)) return '';                       // names start with a capital
      if (x.length > 2 && !/[aeiouy]/i.test(x)) return '';     // "Cgnsn"
      if (/[a-z][A-Z]/.test(x) && !/^(Mc|Mac|De|Al)[A-Z]/.test(x)) return '';
      if (x.length > 3 && /^[A-Z]{2,}[a-z]/.test(x)) return '';
      if (x.length > 1 && x.length < 4 && x === x.toUpperCase() && w.length > 1 && !/^[A-Z]{1,2}$/.test(x)) return '';
    }
    return /[A-Za-z]{3}/.test(s) ? s : '';
  }

  /* lines: [{t: text, h: letter height, c: confidence 0-100}] from top to bottom */
  function parse(lines, today) {
    today = today || new Date();
    lines = lines.map(function (l) { return { t: clean(l.t), h: l.h || 0, c: l.c === undefined ? 90 : l.c }; }).filter(function (l) { return /[A-Za-z0-9&\u0D00-\u0D7F]/.test(l.t); });
    var d = { p1: '', p2: '', p1_family: '', p2_family: '', about_p1: '', about_p2: '', intro: '', line: '', closing: '', contact_name: '', contact_phone: '', lang: 'en', events: [] };
    var all = '', at = [];
    lines.forEach(function (l) { at.push(all.length); all += l.t + '\n'; });
    var lineOf = function (i) { var n = 0; while (n + 1 < at.length && at[n + 1] <= i) n++; return n; };
    var ml = (all.match(/[\u0D00-\u0D7F]/g) || []).length, en = (all.match(/[A-Za-z]/g) || []).length;
    d.lang = ml > 40 && en > 60 ? 'both' : (ml > en ? 'ml' : 'en');

    // ---- couple
    var hs = lines.filter(function (l) { return l.t.length > 8; }).map(function (l) { return l.h; }).sort(function (a, b) { return a - b; }), med = hs.length ? hs[hs.length >> 1] : 0;
    var used = {}, fam = lines.map(function (l) { return FAM.test(l.t); });
    var dt = dates(all, today).filter(function (x) { var l = lines[lineOf(x.a)]; return /20\d{2}/.test(all.slice(x.a, x.b)) || !(l.h > med * 2 && l.c < 80); }), blank = all.split('');
    dt = dt.filter(function (x) {
      var k = lineOf(x.a), wd = weekday(lines[k].t);
      [k - 1, k + 1].forEach(function (n) { if (wd < 0 && lines[n] && !dates(lines[n].t, today).length && lines[n].t.length < 26) wd = weekday(lines[n].t); });
      if (wd < 0 || dayOf(x.v) === wd) return true;
      if (!/20\d{2}/.test(all.slice(x.a, x.b))) for (var n = 1; n < 3; n++) { var a = x.v.split('-'), v = iso(+a[0] + n, +a[1], +a[2], today); if (v && dayOf(v) === wd) { x.v = v; return true; } }
      x.v = mend(x.v, wd); return !!x.v;
    });
    dt.forEach(function (x) { for (var i = x.a; i < x.b; i++) if (blank[i] !== '\n') blank[i] = ' '; });
    var tm = times(blank.join('')), busy = {};
    dt.concat(tm).forEach(function (x) { for (var i = lineOf(x.a); i <= lineOf(Math.max(x.a, x.b - 1)); i++) busy[i] = 1; });
    var free = function (i) { var l = lines[i]; return l && !used[i] && !busy[i] && !fam[i] && !STOP.test(l.t.replace(/\b(and|with|weds?)\b/gi, '')) && !VEN.test(l.t) && !/\d{4}/.test(l.t) && l.t.length < 60; };
    var split = function (s) { var m = s.split(/\s*(?:&|\+|♥|❤|\bweds?\b|\band\b|\bwith\b)\s*/i); return m.length === 2 && m[0].trim().length > 1 && m[1].trim().length > 1 ? m : null; };
    var got = [], pi = [-1, -1], i, m;
    // both names on one line, larger than the rest
    for (i = 0; i < lines.length && !got.length; i++) if (free(i) && lines[i].h >= med * 1.25 && (m = split(lines[i].t))) { got = [asName(m[0], lines[i].c), asName(m[1], lines[i].c)]; pi = [i, i]; used[i] = 1; }
    if (!got.length) {
      // the two largest lines, best when a small "&" or "weds" sits between them
      var big = []; for (i = 0; i < lines.length; i++) if (free(i) && !JOIN.test(lines[i].t) && lines[i].t.replace(/[^A-Za-z\u0D00-\u0D7F]/g, '').length > 1 && lines[i].h >= med * 1.22) big.push(i);
      var top = big.slice().sort(function (a, b) { return lines[b].h - lines[a].h; }).slice(0, 2).sort(function (a, b) { return a - b; });
      if (top.length === 2 && lines[top[1]].h > lines[top[0]].h * .55 && lines[top[0]].h > lines[top[1]].h * .55) { pi = top; got = top.map(function (k) { used[k] = 1; return asName(lines[k].t.replace(/^\s*(?:&|and|weds|with)\s+|\s+(?:&|and|weds|with)\s*$/i, ''), lines[k].c); }); }
      else {
        // same size as the rest: the line around "weds" / "&", or right above "Son of" / "Daughter of"
        for (i = 1; i < lines.length - 1 && !got.length; i++) if (JOIN.test(lines[i].t)) {
          var u = i - 1, v = i + 1; while (u > 0 && fam[u]) u--;
          if (free(u) && free(v)) { var A = asName(lines[u].t, lines[u].c), B = asName(lines[v].t, lines[v].c); if (A || B) { got = [A, B]; pi = [u, v]; used[u] = used[v] = 1; } }
        }
        if (!got.length) { for (i = 1; i < lines.length && got.length < 2; i++) if (fam[i] && free(i - 1)) { var n = asName(lines[i - 1].t, lines[i - 1].c); if (n) { got.push(n); pi[got.length - 1] = i - 1; used[i - 1] = 1; } } }
        if (!got.length && big.length) {
          // only one of the two could be read: first or second, going by where the "&" / "weds" is
          var o = top[0], jo = lines.findIndex(function (l) { return JOIN.test(l.t); }), sec = /^\s*(?:&|and\b|weds\b|with\b)/i.test(lines[o].t) || (jo >= 0 && jo < o);
          var only = asName(lines[o].t.replace(/^\s*(?:&|and|weds|with)\s+|\s+(?:&|and|weds|with)\s*$/i, ''), lines[o].c); got = sec ? ['', only] : [only, '']; pi = sec ? [-1, o] : [o, -1]; used[o] = 1;
        }
      }
    }
    // a stray Malayalam scrap is not a name on an English card
    if (d.lang === 'en') got = got.map(function (g) { return isMl(g) ? '' : g; });
    if (got[0] && got[0] === got[1]) got[1] = '';
    d.p1 = got[0] || ''; d.p2 = got[1] || '';

    // ---- families
    var fams = [];
    for (i = 0; i < lines.length; i++) if (fam[i] && !busy[i]) {
      if (/\b(?:their|our|my)\s+(?:\w+\s+)?(?:son|daughter)\b/i.test(lines[i].t)) continue;
      var t = lines[i].t.replace(/^\(|\)$/g, ''), e = i;
      // the line goes on: "Son of" / "Mr. Rajan & Mrs. Latha" / "Menon House, Thrissur"
      while (e + 1 < lines.length && e < i + 2 && !fam[e + 1] && !busy[e + 1] && !used[e + 1] && !JOIN.test(lines[e + 1].t) && !VEN.test(lines[e + 1].t) && !/\b(request|invite|cordially|rsvp|weds?|at|on|wedding|reception|together|solicit)\b|ക്ഷണി|വിവാഹ|റിസപ്ഷ/i.test(lines[e + 1].t) && lines[e + 1].h < med * 1.22 && (/(?:of|o|&|,|and)\.?$/i.test(t) || /\b(house|villa|bhavan|nivas|veedu|tharavad|p\.?\s?o)\b|വീട്|ഹൗസ്|ഭവൻ/i.test(lines[e + 1].t))) { e++; t += (/,$/.test(t) ? ' ' : /(?:of|o|&|and)\.?$/i.test(t) ? ' ' : ', ') + lines[e].t; }
      var both = !isMl(t) && t.match(/^(.*?(?:s\s*\/\s*o|son\s+of).+?)[,;\s]+((?:d\s*\/\s*o|daughter\s+of).+)$/i);
      if (both) { fams.push([i, both[1]], [i, both[2]]); } else fams.push([i, t]);
      used[i] = 1; i = e;
    }
    // parents who host: "Mr. Suresh & Mrs. Bindu ... invite you to the wedding of their daughter"
    var host = lines.findIndex(function (l) { return /\b(?:their|our)\s+(?:\w+\s+)?(son|daughter)\b/i.test(l.t); });
    if (host > 0) {
      var who = /daughter/i.test(lines[host].t) ? 'Daughter' : 'Son';
      for (i = host - 1; i >= 0; i--) if (/\bmrs?\b\.?|\bsmt\b|\bshri\b|\bsri\b/i.test(lines[i].t) && !busy[i]) { d.p1_family = who + ' of ' + lines[i].t; used[i] = 1; break; }
    }
    fams.slice(0, 2).forEach(function (f, n) {
      var side = d.p1_family && !d.p2_family && fams.length === 1 ? 'p2' : (n === 0 ? 'p1' : 'p2');
      if (fams.length === 1 && !d.p1_family && pi[1] >= 0 && pi[1] < f[0] && f[0] - pi[1] <= 1 && pi[0] !== pi[1]) side = 'p2';
      if (!d[side + '_family']) d[side + '_family'] = f[1].replace(/\bs\s*[\/\\]\s*[o0]\b\.?/i, 'S/o').replace(/\bd\s*[\/\\]\s*[o0]\b\.?/i, 'D/o').slice(0, 160);
    });

    // ---- functions
    var tok = dt.concat(tm), ek = [];
    EV.forEach(function (x) { x[2].lastIndex = 0; var q; while ((q = x[2].exec(all))) { var a = q.index, b = a + q[0].length; if (!ek.some(function (o) { return a < o.b + 2 && o.a < b + 2; }) && !/^\s*(?:invitation|website|day|bells|card)/i.test(all.slice(b, b + 14))) ek.push({ k: 'E', a: a, b: b, v: x[0], ml: x[1] }); } });
    tok = tok.concat(ek);
    var ln = blank.join('').split('\n');
    tm.forEach(function (x) { var k = lineOf(x.a), o = x.a - at[k]; ln[k] = ln[k].slice(0, o) + new Array(Math.min(x.b, at[k] + ln[k].length) - x.a + 1).join(' ') + ln[k].slice(x.b - at[k]); });
    lines.forEach(function (l, k) {
      if (used[k] || fam[k] || !VEN.test(ln[k]) || /https?:|www\.|\.com/i.test(ln[k])) return;
      var s = ln[k].replace(/^.*?\b(?:venue|place)\b\s*[:.-]?\s*/i, '').replace(/^.*?(?:സ്ഥലം|വേദി)\s*[:.-]\s*/, ''), kw = s.search(VEN);
      if (kw < 0) return;
      var cut = s.slice(0, kw).match(/^.*(?:\bat\b|\bin\b|@|:|ന്\s|മുതൽ\s)\s*/i); if (cut) { s = s.slice(cut[0].length); }
      ek.forEach(function (x) { if (lineOf(x.a) === k) { var w = all.slice(x.a, x.b); if (s.indexOf(w) === 0) s = s.slice(w.length); } });
      s = s.replace(/^\s*(?:the\s+)?(?:sunday|monday|tuesday|wednesday|thursday|friday|saturday)\b/i, '').replace(/^\s*(?:from|onwards?|at|on|മുതൽ|മണിക്ക്|മണി|ന്)\s+/i, '').replace(/\s*(?:വെച്ച്|വച്ച്).*$/, '').replace(/\s+/g, ' ');
      s = clean(s).replace(/\.$/, '');
      if (s.split(' ')[0].search(VEN) === 0 && s.split(/[ ,]/).length < 3 && k > 0 && !busy[k - 1] && !fam[k - 1] && !used[k - 1] && !STOP.test(lines[k - 1].t)) s = lines[k - 1].t + ' ' + s;
      if (s.length < 5) return;
      var parts = s.split(/\s*,\s*/), n = 0; while (n < parts.length - 1 && !VEN.test(parts[n])) n++;
      var v = parts.slice(0, n + 1).join(', '), ad = parts.slice(n + 1).join(', '), q = k + 1;
      if (q < lines.length && !busy[q] && !fam[q] && !used[q] && !VEN.test(lines[q].t) && !EV.some(function (x) { return lines[q].t.search(x[2]) >= 0; }) && !STOP.test(lines[q].t.replace(/\b(road|near|the|at|of)\b/gi, '')) && !JOIN.test(lines[q].t) && !/\d{6,}/.test(lines[q].t.replace(/\b\d{3}\s?\d{3}\b/, '')) && lines[q].t.length < 70 && lines[q].t.length > 2 && lines[q].c > 45) ad = (ad ? ad + ', ' : '') + lines[q].t;
      tok.push({ k: 'V', a: at[k] + Math.max(0, lines[k].t.search(VEN)), b: at[k] + lines[k].t.length, v: v.slice(0, 80), ad: ad.replace(/\s*(?:വെച്ച്|വച്ച്)\.?$/, '').slice(0, 160) });
    });
    tok.sort(function (a, b) { return a.a - b.a; });
    var evs = [], cur = null, has = function (e) { return e && (e.date || e.time || e.venue); };
    var neu = function (name, m) { cur = { name: name || '', ml: m || '', date: '', time: '', venue: '', address: '' }; evs.push(cur); };
    tok.forEach(function (x, n) {
      var nx = tok[n + 1];
      if (x.k === 'E') { if (!cur || (cur.date && !cur.name && nx && nx.k === 'D' && lineOf(nx.a) > lineOf(x.a)) || (has(cur) && cur.name && cur.name !== x.v)) neu(x.v, x.ml); else if (has(cur) && cur.name === x.v) { if (cur.date && cur.venue) neu(x.v, x.ml); } else { cur.name = has(cur) && cur.name ? cur.name : x.v; cur.ml = cur.name === x.v ? x.ml : cur.ml; } }
      else if (x.k === 'D') { if (!cur || (cur.date && cur.date !== x.v)) neu(); cur.date = x.v; }
      else if (x.k === 'T') { if (!cur) neu(); if (!cur.time) cur.time = x.v; else if (cur.venue && !evs.some(function (e) { return e.time === x.v; })) { var dd = cur.date; neu(); cur.date = dd; cur.time = x.v; } }
      else { if (!cur) neu(); if (!cur.venue) { cur.venue = x.v; cur.address = x.ad; } }
    });
    evs = evs.filter(has);
    var first = '';
    evs.forEach(function (e) { if (e.date) first = first || e.date; });
    var out = [], seen = {}, prev = '';
    evs.forEach(function (e, n) {
      if (!e.date) e.date = prev || first; prev = e.date;
      if (!e.name && /masjid|mosque|juma|മസ്ജിദ്|ജുമാ/i.test(e.venue) && !evs.some(function (o) { return o.name === 'Nikah'; })) { e.name = 'Nikah'; e.ml = 'നിക്കാഹ്'; }
      if (!e.name) { e.name = evs.some(function (o) { return /^(Wedding|Nikah|Holy Matrimony)$/.test(o.name); }) ? 'Function' : 'Wedding'; e.ml = e.name === 'Wedding' ? 'വിവാഹം' : 'ചടങ്ങ്'; }
      var key = e.name + e.date, o = seen[key];
      if (o) { ['time', 'venue', 'address'].forEach(function (k) { if (!o[k]) o[k] = e[k]; }); return; }
      seen[key] = e; out.push(e);
    });
    d.events = out.slice(0, 6).map(function (e) { return { name: d.lang === 'ml' ? e.ml : e.name, date: e.date, time: e.time, venue: title(e.venue), address: title(e.address), map: '' }; });

    // ---- small lines
    for (i = 0; i < lines.length; i++) {
      var s = lines[i].t;
      if (!d.intro && (pi[0] < 0 || i < pi[0]) && i < 8 && lines[i].c > 65 && s.length < 80 && !busy[i] && /blessing|together with (?:their|our)|grace of|in the name of|അനുഗ്രഹ|ആശീർവാദ|കുടുംബാംഗ|ദൈവനാമ/i.test(s)) d.intro = s.replace(/[.,]$/, '');
      if (!d.line && lines[i].c > 65 && !/\b(?:their|our)\s+(?:\w+\s+)?(?:son|daughter)/i.test(s + ' ' + ((lines[i + 1] || {}).t || '')) && /\b(?:request|cordially|solicit)\b.*|pleasure of|honou?r of|ക്ഷണിക്കുന്നു|ക്ഷണിച്ചു/i.test(s) && !busy[i]) {
        var nx = lines[i + 1]; d.line = (/(?:of|the|your|at|to|and)$/i.test(s) && nx && !busy[i + 1] ? s + ' ' + nx.t : s).slice(0, 100);
      }
      if (!d.contact_phone && (m = s.match(/(?:\+?91[\s-]?)?([6-9]\d{4}[\s-]?\d{5}|[6-9]\d{2}[\s-]?\d{3}[\s-]?\d{4})(?!\d)/))) {
        d.contact_phone = m[1].replace(/\D/g, '');
        var nm = asName(s.slice(0, m.index).replace(/r\.?\s?s\.?\s?v\.?\s?p\.?|contact|ph(?:one)?|mob(?:ile)?|call/gi, ' ').replace(/[:.,-]+/g, ' '));
        d.contact_name = nm;
      }
    }
    return d;
  }
  var score = function (d) { return (d.p1 ? 2 : 0) + (d.p2 ? 2 : 0) + (d.p1_family ? 1 : 0) + (d.p2_family ? 1 : 0) + d.events.reduce(function (n, e) { return n + (e.date ? 2 : 0) + (e.time ? 1 : 0) + (e.venue ? 1 : 0); }, 0); };

  if (typeof module !== 'undefined' && module.exports) { module.exports = { parse: parse, score: score, clean: clean, asName: asName }; return; }

  // ================= in the browser =================
  var BASE = root.CARD_OCR_BASE || '/assets/ocr/', libs = {}, workers = {};
  function script(src) { return libs[src] || (libs[src] = new Promise(function (ok, no) { var s = document.createElement('script'); s.src = src; s.onload = ok; s.onerror = function () { delete libs[src]; no(new Error('load ' + src)); }; document.head.appendChild(s); })); }
  function worker(lang) {
    return workers[lang] || (workers[lang] = script(BASE + 'tesseract.min.js').then(function () {
      return root.Tesseract.createWorker(lang.split('+'), 1, { workerPath: BASE + 'worker.min.js', corePath: BASE.replace(/\/$/, ''), langPath: BASE + 'lang', workerBlobURL: false });
    }).catch(function (e) { delete workers[lang]; throw e; }));
  }
  function canvas(w, h) { var c = document.createElement('canvas'); c.width = Math.max(1, Math.round(w)); c.height = Math.max(1, Math.round(h)); return c; }
  function fit(src, w, h) { var s = Math.min(2200 / Math.max(w, h), Math.max(1, 1500 / Math.max(w, h))), c = canvas(w * s, h * s), x = c.getContext('2d'); x.imageSmoothingQuality = 'high'; x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height); x.drawImage(src, 0, 0, c.width, c.height); return c; }
  function open(file) {
    if (file.type === 'application/pdf' || /\.pdf$/i.test(file.name || '')) {
      return import(BASE + 'pdf.min.js').then(function (P) {
        P.GlobalWorkerOptions.workerSrc = BASE + 'pdf.worker.min.js';
        return file.arrayBuffer().then(function (b) { return P.getDocument({ data: b, isEvalSupported: false }).promise; });
      }).then(function (pdf) {
        var pages = [], one = function (n) {
          return pdf.getPage(n).then(function (p) { var v = p.getViewport({ scale: 1 }), s = 1900 / Math.max(v.width, v.height), w = p.getViewport({ scale: s }), c = canvas(w.width, w.height); return p.render({ canvas: c, canvasContext: c.getContext('2d'), viewport: w }).promise.then(function () { pages.push(c); }); });
        }, q = Promise.resolve();
        for (var n = 1; n <= Math.min(4, pdf.numPages); n++) (function (n) { q = q.then(function () { return one(n); }); })(n);
        return q.then(function () { return pages; });
      });
    }
    return new Promise(function (ok, no) { var u = URL.createObjectURL(file), i = new Image(); i.onload = function () { var c = fit(i, i.naturalWidth, i.naturalHeight); URL.revokeObjectURL(u); ok([c]); }; i.onerror = function () { URL.revokeObjectURL(u); no(new Error('image')); }; i.src = u; });
  }
  /* evens out shadows, paper colour and foil: dark letters on white, whatever the card looked like */
  function flatten(c) {
    var w = c.width, h = c.height, x = c.getContext('2d'), im = x.getImageData(0, 0, w, h), p = im.data, n = w * h, g = new Float32Array(n), i, j;
    for (i = 0, j = 0; i < n; i++, j += 4) g[i] = .35 * p[j] + .5 * p[j + 1] + .15 * p[j + 2];
    // local paper brightness from a small, blurred copy
    var k = Math.max(8, Math.round(Math.max(w, h) / 90)), bw = Math.ceil(w / k), bh = Math.ceil(h / k), hi = new Float32Array(bw * bh), lo = new Float32Array(bw * bh), a, b, X, Y;
    for (b = 0; b < bh; b++) for (a = 0; a < bw; a++) { var v = []; for (Y = b * k; Y < Math.min(h, b * k + k); Y += 2) for (X = a * k; X < Math.min(w, a * k + k); X += 2) v.push(g[Y * w + X]); v.sort(function (q, r) { return q - r; }); hi[b * bw + a] = v[Math.floor(v.length * .85)] || 0; lo[b * bw + a] = v[Math.floor(v.length * .15)] || 0; }
    var all = Array.prototype.slice.call(g.filter ? g.filter(function (_, q) { return q % 97 === 0; }) : g).sort(function (q, r) { return q - r; }), dark = all[all.length >> 1] < 110;
    var ref = dark ? lo : hi, R = 3, sm = new Float32Array(bw * bh);
    for (b = 0; b < bh; b++) for (a = 0; a < bw; a++) { var arr = []; for (Y = Math.max(0, b - R); Y <= Math.min(bh - 1, b + R); Y++) for (X = Math.max(0, a - R); X <= Math.min(bw - 1, a + R); X++) arr.push(ref[Y * bw + X]); arr.sort(function (q, r) { return q - r; }); sm[b * bw + a] = arr[Math.floor(arr.length * (dark ? .4 : .6))]; }
    var out = canvas(w, h), ox = out.getContext('2d'), od = ox.createImageData(w, h), q = od.data;
    for (Y = 0, i = 0; Y < h; Y++) { var fy = Math.min(bh - 1, Math.max(0, Y / k - .5)), y0 = Math.floor(fy), y1 = Math.min(bh - 1, y0 + 1), ty = fy - y0; for (X = 0; X < w; X++, i++) { var fx = Math.min(bw - 1, Math.max(0, X / k - .5)), x0 = Math.floor(fx), x1 = Math.min(bw - 1, x0 + 1), tx = fx - x0, r = (sm[y0 * bw + x0] * (1 - tx) + sm[y0 * bw + x1] * tx) * (1 - ty) + (sm[y1 * bw + x0] * (1 - tx) + sm[y1 * bw + x1] * tx) * ty; var z = dark ? 1 - (g[i] - r) / Math.max(40, 235 - r) : g[i] / Math.max(30, r); z = Math.min(1, Math.max(0, (z - .25) / .68)); q[i * 4] = q[i * 4 + 1] = q[i * 4 + 2] = z * 255; q[i * 4 + 3] = 255; } }
    ox.putImageData(od, 0, 0); return out;
  }
  function linesOf(data, off) {
    var out = [];
    (data.blocks || []).forEach(function (b) { (b.paragraphs || []).forEach(function (p) { (p.lines || []).forEach(function (l) {
      var ws = (l.words || []).filter(function (w) { return w.confidence > 25 || /\d/.test(w.text) || /^[lIOoSs]{1,2}(?:st|nd|rd|th)$/.test(w.text); }); if (!ws.length) return;
      var hs = ws.filter(function (w) { return /[A-Za-z0-9\u0D00-\u0D7F]{2}/.test(w.text); }).map(function (w) { return w.bbox.y1 - w.bbox.y0; }).sort(function (a, b) { return a - b; });
      out.push({ t: ws.map(function (w) { return w.text; }).join(' '), h: hs.length ? hs[hs.length >> 1] : l.bbox.y1 - l.bbox.y0, c: ws.reduce(function (n, w) { return n + w.confidence; }, 0) / ws.length, y: l.bbox.y0 + (off || 0), b: l.bbox });
    }); }); });
    return out.sort(function (a, b) { return a.y - b.y; });
  }
  /* large decorative lines (usually the names) read better one at a time, at normal text size;
     also re-reads a date line that lost its day, and looks into gaps where a line was missed */
  var MONTHS = new RegExp('\\b' + MON + '\\b|' + MMON, 'i');
  // the same words read twice, give or take a letter
  function like(a, b) { a = clean(a).replace(/\s/g, ''); b = clean(b).replace(/\s/g, ''); if (Math.abs(a.length - b.length) > 3) return false; var n = 0; for (var i = 0; i < Math.min(a.length, b.length); i++) if (a[i] === b[i] || a[i] === b[i + 1] || a[i + 1] === b[i]) n++; return n >= Math.min(a.length, b.length) * .65; }
  function sound(t, today) { t = clean(t); var d = dates(t, today), wd = weekday(t); return d.length > 0 && (wd < 0 || dayOf(d[0].v) === wd); }
  function again(w, c, ls) {
    var hs = ls.filter(function (l) { return l.t.length > 8; }).map(function (l) { return l.h; }).sort(function (a, b) { return a - b; }), med = hs.length ? hs[hs.length >> 1] : 0;
    if (!med || ls.length < 3) return Promise.resolve(ls);
    var today = new Date(), job = [];
    ls.filter(function (l) { return l.h > med * 1.3 && l.b.x1 - l.b.x0 > med * 2 && l.c < 92; }).sort(function (a, b) { return b.h - a.h; }).slice(0, 4).forEach(function (l) { job.push([l, 52], [l, 34]); });
    ls.filter(function (l) { return MONTHS.test(l.t) && l.h < med * 1.6 && !sound(l.t, today); }).slice(0, 3).forEach(function (l) { job.push([l, 44, 1], [l, 30, 1], [l, 64, 1]); });
    var L = Math.min.apply(null, ls.map(function (l) { return l.b.x0; })), Rr = Math.max.apply(null, ls.map(function (l) { return l.b.x1; })), gaps = [];
    for (var i = 1; i < ls.length; i++) { var a = ls[i - 1].b.y1, b = ls[i].b.y0; if (b - a > med * 2.3 && b - a < med * 9 && i < 12) gaps.push({ t: '', h: Math.min((b - a) * .5, med * 3.2), c: 0, y: a + 1, b: { x0: L, x1: Rr, y0: a, y1: b }, gap: 1 }); }
    gaps.sort(function (a, b) { return (b.b.y1 - b.b.y0) - (a.b.y1 - a.b.y0); }).slice(0, 3).forEach(function (l) { ls.push(l); job.push([l, 48], [l, 32]); });
    if (!job.length) return Promise.resolve(ls);
    var q = w.setParameters({ tessedit_pageseg_mode: '7' });
    job.forEach(function (J) {
      q = q.then(function () {
        var l = J[0], H = J[1]; if (J[2] ? sound(l.t, today) : l.c >= 90) return;
        var p = l.gap ? 0 : l.h * .28, X = Math.max(0, l.b.x0 - p * 2), Y = Math.max(0, l.b.y0 - p), W = Math.min(c.width - X, l.b.x1 - l.b.x0 + p * 4), Hh = Math.min(c.height - Y, l.b.y1 - l.b.y0 + p * 2), s = H / l.h, t = canvas(W * s + 40, Hh * s + 40), x = t.getContext('2d');
        x.fillStyle = '#fff'; x.fillRect(0, 0, t.width, t.height); x.imageSmoothingQuality = 'high'; x.drawImage(c, X, Y, W, Hh, 20, 20, W * s, Hh * s);
        return w.recognize(t, {}, { text: true, blocks: true }).then(function (r) {
          var n = linesOf(r.data).sort(function (a, b) { return b.c - a.c; })[0]; if (!n) return;
          if (J[2]) { if (!sound(l.t, today) && sound(n.t, today)) l.t = n.t; return; }
          if (n.c > l.c + 2 && (!l.gap || (n.c > 62 && n.t.replace(/[^A-Za-z\u0D00-\u0D7F]/g, '').length > 2 && !ls.some(function (o) { return o !== l && o.t && like(o.t, n.t); })))) { l.t = n.t; l.c = n.c; if (l.gap) l.h = Math.max(med * .8, n.h / s); }
        });
      });
    });
    return q.then(function () { return w.setParameters({ tessedit_pageseg_mode: '3' }); }).then(function () { return ls.filter(function (l) { return l.t; }).sort(function (a, b) { return a.y - b.y; }); });
  }
  function pass(lang, pages) {
    return worker(lang).then(function (w) {
      var ls = [], q = Promise.resolve(), off = 0;
      pages.forEach(function (c) { q = q.then(function () { return w.recognize(c, { rotateAuto: true }, { text: true, blocks: true }); }).then(function (r) { return again(w, c, linesOf(r.data)); }).then(function (l) { l.forEach(function (z) { z.y += off; ls.push(z); }); off += c.height; }); });
      return q.then(function () { return { d: parse(ls), good: ls.reduce(function (n, l) { return n + (l.c > 70 ? l.t.length : 0); }, 0), lines: ls }; });
    });
  }
  function read(file) {
    return open(file).then(function (pages) { return pages.map(flatten); }).then(function (pages) {
      return both(pages).then(function (r) {
        if (score(r.d) >= 4 || r.good > 120 || pages.length > 1) return r;
        // hardly anything readable: the photo may be lying on its side
        return both([turn(pages[0], 1)]).then(function (a) { return score(a.d) >= 4 ? a : both([turn(pages[0], -1)]).then(function (b) { return [r, a, b].sort(function (x, y) { return score(y.d) - score(x.d); })[0]; }); });
      });
    }).then(function (r) { root.CardReader.last = r; return score(r.d) >= 2 ? { ok: true, data: r.d } : { ok: false }; });
  }
  function turn(c, dir) { var t = canvas(c.height, c.width), x = t.getContext('2d'); x.translate(t.width / 2, t.height / 2); x.rotate(dir * Math.PI / 2); x.drawImage(c, -c.width / 2, -c.height / 2); return t; }
  function both(pages) {
      return pass('eng', pages).then(function (en) {
        var d = en.d;
        if (d.p1 && d.p2 && d.events.length && d.events[0].date) return en;
        // not a plain English card: read it again with Malayalam as well
        return pass('mal+eng', pages).then(function (ml) {
          var letters = ml.lines.reduce(function (n, l) { return n + (l.c > 60 ? (l.t.match(/[\u0D00-\u0D7F]/g) || []).length : 0); }, 0);
          if (letters < 20 && score(d) > 0) return en;     // there is no Malayalam on it
          return score(ml.d) > score(d) || (score(ml.d) === score(d) && ml.good > en.good) ? ml : en; }, function () { return en; });
      });
  }
  root.CardReader = { read: read, parse: parse, warm: function () { worker('eng').catch(function () {}); } };
})(typeof window !== 'undefined' ? window : globalThis);
