/* "Upload your wedding card": reads a photo or PDF of a printed invitation on the visitor's own phone
   (Tesseract OCR, files in assets/ocr) and returns the details in the shape the Create form uses.
   Nothing is uploaded. parse() is plain text work and is also used by the tests. */
(function (root) {
  'use strict';
  var EN_M = { jan: 1, feb: 2, mar: 3, apr: 4, may: 5, jun: 6, jul: 7, aug: 8, sep: 9, oct: 10, nov: 11, dec: 12 };
  var ML_M = [['ജനുവരി', 1], ['ഫെബ്രുവരി', 2], ['ഫിബ്രുവരി', 2], ['മാർച്ച്', 3], ['ഏപ്രിൽ', 4], ['മെയ്', 5], ['മേയ്', 5], ['ജൂൺ', 6], ['ജൂലൈ', 7], ['ജൂലായ്', 7], ['ആഗസ്റ്റ്', 8], ['ആഗസ്ത്', 8], ['ഓഗസ്റ്റ്', 8], ['ഓഗസ്ത്', 8], ['സെപ്റ്റംബർ', 9], ['സെപ്തംബർ', 9], ['ഒക്ടോബർ', 10], ['ഒക്‌ടോബർ', 10], ['നവംബർ', 11], ['ഡിസംബർ', 12],
    ['ஜனவரி', 1], ['பிப்ரவரி', 2], ['பெப்ரவரி', 2], ['மார்ச்', 3], ['ஏப்ரல்', 4], ['மே', 5], ['ஜூன்', 6], ['ஜூலை', 7], ['ஆகஸ்ட்', 8], ['ஆகஸ்டு', 8], ['செப்டம்பர்', 9], ['அக்டோபர்', 10], ['நவம்பர்', 11], ['டிசம்பர்', 12],
    ['जनवरी', 1], ['जानेवारी', 1], ['फरवरी', 2], ['फ\u093Cरवरी', 2], ['फेब्रुवारी', 2], ['मार्च', 3], ['अप्रैल', 4], ['एप्रिल', 4], ['मई', 5], ['मे', 5], ['जून', 6], ['जुलाई', 7], ['जुलै', 7], ['अगस्त', 8], ['ऑगस्ट', 8], ['सितंबर', 9], ['सितम्बर', 9], ['सप्टेंबर', 9], ['अक्टूबर', 10], ['अक्तूबर', 10], ['ऑक्टोबर', 10], ['नवंबर', 11], ['नवम्बर', 11], ['नोव्हेंबर', 11], ['दिसंबर', 12], ['दिसम्बर', 12], ['डिसेंबर', 12],
    ['జనవరి', 1], ['ఫిబ్రవరి', 2], ['మార్చి', 3], ['మార్చ్', 3], ['ఏప్రిల్', 4], ['మే', 5], ['జూన్', 6], ['జూలై', 7], ['జులై', 7], ['ఆగస్టు', 8], ['ఆగస్ట్', 8], ['సెప్టెంబర్', 9], ['సెప్టెంబరు', 9], ['అక్టోబర్', 10], ['అక్టోబరు', 10], ['నవంబర్', 11], ['నవంబరు', 11], ['డిసెంబర్', 12], ['డిసెంబరు', 12],
    ['ಜನವರಿ', 1], ['ಫೆಬ್ರವರಿ', 2], ['ಫೆಬ್ರುವರಿ', 2], ['ಮಾರ್ಚ್', 3], ['ಏಪ್ರಿಲ್', 4], ['ಮೇ', 5], ['ಜೂನ್', 6], ['ಜುಲೈ', 7], ['ಜೂಲೈ', 7], ['ಆಗಸ್ಟ್', 8], ['ಸೆಪ್ಟೆಂಬರ್', 9], ['ಅಕ್ಟೋಬರ್', 10], ['ನವೆಂಬರ್', 11], ['ನವಂಬರ್', 11], ['ಡಿಸೆಂಬರ್', 12]];
  var MON = '(jan(?:uary)?|feb(?:ruary|uary)?|mar(?:ch)?|apr(?:il)?|may|june?|july?|aug(?:ust)?|sept?(?:ember)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?)';
  var MMON = '(' + ML_M.map(function (m) { return m[0]; }).join('|') + ')(?![\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF])';
  var EV = [
    ['Reception', { ml: 'റിസപ്ഷൻ', ta: 'வரவேற்பு', hi: 'स्वागत समारोह', te: 'రిసెప్షన్', kn: 'ಆರತಕ್ಷತೆ' }, /reception|റിസപ്ഷൻ|റിസപ്ഷ|വിവാഹ\s*സൽക്കാര|സൽക്കാര|വിരുന്ന|வரவேற்பு|ரிசப்ஷன்|रिसे?प्शन|स्वागत\s*समारोह|आशीर्वाद\s*समारोह|प्रीति\s*-?भोज|(?:వివాహ\s*)?విందు|రిసెప్షన్|వలీమా|ಆರತಕ್ಷತೆ|ರಿಸೆಪ್ಷನ್|ವಲೀಮಾ/gi],
    ['Engagement', { ml: 'വിവാഹനിശ്ചയം', ta: 'நிச்சயதார்த்தம்', hi: 'सगाई', te: 'నిశ్చితార్థం', kn: 'ನಿಶ್ಚಿತಾರ್ಥ' }, /engagement|ring\s+ceremony|വിവാഹ\s*നിശ്ചയ|നിശ്ചയം|നിശ്ചയ|நிச்சய(?:தார்த்த|ம்)|सगाई|मंगनी|साखरपुडा|वाङ्निश्चय|నిశ్చితార్థ|నిశ్చయ|ನಿಶ್ಚಿತಾರ್ಥ|ನಿಶ್ಚಯ/gi],
    ['Betrothal', { ml: 'മനസ്സമ്മതം', ta: 'நிச்சயதார்த்தம்', hi: 'सगाई', te: 'నిశ్చితార్థం', kn: 'ನಿಶ್ಚಿತಾರ್ಥ' }, /betrothal|മനസ്സ?മ്മത|മനഃസമ്മത/gi],
    ['Haldi', { ml: 'ഹൽദി', ta: 'ஹல்தி', hi: 'हल्दी', te: 'హల్దీ', kn: 'ಹಳದಿ' }, /haldi|ഹൽദി|ஹல்தி|நலங்கு|हल्दी|हळद|హల్దీ|హల్ది|పసుపు|ಹಳದಿ|ಹಲ್ದಿ|ಅರಿಶಿ[ನಣ]/gi],
    ['Mehendi', { ml: 'മെഹന്ദി', ta: 'மெஹந்தி', hi: 'मेहंदी', te: 'మెహందీ', kn: 'ಮೆಹಂದಿ' }, /meh[ea]?ndi|മെഹ[ന്]*ദി|മൈലാഞ്ചി|மெ[ஹக]ந்தி|மருதாணி|मे[हं]+दी|मेहँदी|मेंहदी|మెహె?ందీ?ి?|గోరింటాకు|ಮೆಹೆ?ಂದಿ/gi],
    ['Sangeet', { ml: 'സംഗീത്', ta: 'சங்கீத்', hi: 'संगीत', te: 'సంగీత్', kn: 'ಸಂಗೀತ್' }, /sangeet|സംഗീത്|சங்கீத்|संगीत|సంగీత్|ಸಂಗೀತ್/gi],
    ['Nikah', { ml: 'നിക്കാഹ്', ta: 'நிக்காஹ்', hi: 'निकाह', te: 'నిఖా', kn: 'ನಿಕಾಹ್' }, /nik+a+h|നിക്കാഹ|நிக்காஹ்?|निकाह|నిఖా|నికాహ్?|ನಿಖಾ|ನಿಕಾಹ್?/gi],
    ['Holy Matrimony', { ml: 'വിവാഹ കൂദാശ', ta: 'திருமணம்', hi: 'विवाह', te: 'వివాహం', kn: 'ವಿವಾಹ' }, /(?:holy\s+)?matrimony|holy\s+mass|വിവാഹ\s*കൂദാശ|വിവാഹകൂദാശ/gi],
    ['Wedding', { ml: 'വിവാഹം', ta: 'திருமணம்', hi: 'विवाह', te: 'వివాహం', kn: 'ವಿವಾಹ' }, /wedding|marriage|muh[uo]*rth?[ha]*m|വിവാഹ|കല്യാണ|മുഹൂർത്ത|താലികെട്ട|திருமண|விவாக|முகூர்த்த|மாங்கல்ய|विवाह|शादी|पाणिग्रहण|लग्न|फेरे|వివాహ|క[ళల]్యాణ(?!్)|పెళ్[లళ]ి|ముహూర్త|పరిణయ|ವಿವಾಹ|ಮದುವೆ|ಕಲ್ಯಾಣ(?!್)|ಮುಹೂರ್ತ|ಪರಿಣಯ|ಮಾಂಗಲ್ಯ/gi]
  ];
  var VEN = /\b(auditorium|convention|church|cathedral|basilica|chapel|temple|ks?hethram|kshetram|masjid|mosque|juma|hall|resorts?|hotel|palace|mahal|mandap(?:am)?|mantapam|banquet|lawns?|gardens?|pavilion|residency|ballroom|gurudwara|club|cent(?:re|er)|ashram|beach|farm|regency|grand hyatt|marriott|le meridien|taj)\b|ഓഡിറ്റോറിയ|ആഡിറ്റോറിയ|കൺവെൻഷൻ|കൺവൻഷൻ|ഹാൾ|ഹാളി|പള്ളി|ദേവാലയ|ദൈവാലയ|ക്ഷേത്ര|മണ്ഡപ|മസ്ജിദ്|റിസോർട്ട|ഹോട്ടൽ|പാലസ്|സെന്റർ|സെന്ററി|மண்டப|மஹால்|மகால்|மஹாலி|ஹால்|ஹாலி|அரங்க|கோயில|கோவில|ஆலய|பள்ளிவாசல்|மஸ்ஜித்|ஹோட்டல|ரிசார்ட்|பேலஸ்|கன்வென்ஷன்|சென்டர்|भवन|पैलेस|महल|होटल|होटेल|रिसॉ?र्ट|लॉन|गार्डन|बैंक्वेट|वाटिका|हॉल|मंदिर|मन्दिर|गुरुद्वारा|मस्जिद|चर्च|गिरजाघर|धर्मशाला|फार्म|सभागार|सभागृह|कार्यालय|मंडप|मण्डप|क्लब|कन्वेंशन|सेंटर|మండప|మంటప|ఫంక్షన్|హాల్|హోటల్|దేవస్థాన|దేవాలయ|ఆలయ|మందిర|మసీదు|చర్చి|చర్చ్|గార్డెన్|ప్యాలెస్|కన్వెన్షన్|రిసార్ట్|భవన|సెంటర్|ಮಂಟಪ|ಹಾಲ್|ಹೋಟೆಲ್|ದೇವಸ್ಥಾನ|ದೇವಾಲಯ|ಮಂದಿರ|ಮಸೀದಿ|ಚರ್ಚ್|ಗಾರ್ಡನ್|ಪ್ಯಾಲ[ೇೆ]ಸ್|ಅರಮನೆ|ಕನ್ವೆನ್ಷನ್|ರೆಸಾರ್ಟ್|ರಿಸಾರ್ಟ್|ಭವನ|ಸಭಾಂಗಣ|ಛತ್ರ|ಸೆಂಟರ್/i;
  var FAM = /\b(s\s*\/\s*o|d\s*\/\s*o|(?:grand)?(?:son|daughter)\s+of|only\s+(?:son|daughter)|(?:elder|younger|eldest|youngest|second)\s+(?:son|daughter)\s+of|[sd]\s*[\/\\|]\s*[o0])(?![a-z])|മകൻ|മകൾ|പുത്രൻ|പുത്രി|மகன்|மகள்|புதல்வ[னி]|குமாரன்|குமாரத்தி|पुत्र|बेटे|बेटी|चिरंजीव\s+पुत्र|కుమారుడు|కుమారుని|కుమార్తె|పుత్రుడు|పుత్రిక|ಮಗ(?![\u0C80-\u0CFF])|ಮಗಳು|ಪುತ್ರ/i;
  var STOP = /\b(together|families|family|blessings?|almighty|god|grace|invitation|invites?|invited|cordially|request|pleasure|honou?r|company|presence|solemni[sz]e\w*|occasion|auspicious|wedding|marriage|nikk?ah|reception|engagement|betrothal|matrimony|haldi|mehn?endi|sangeet|ceremony|celebrat\w*|weds?|with|and|of|to|the|at|on|for|join|us|our|your|you|their|mr|mrs|rsvp|contact|compliments|best|save|date|time|venue|sunday|monday|tuesday|wednesday|thursday|friday|saturday|am|pm|son|daughter|name|love|beginning|happy|heart|hearts|two|as|we|in|is|be|by|from|road|near|followed|lunch|dinner|bismillah\w*|sri|shri|ganesh\w*|namah\w*|photo|muh[uo]*rth?[ha]*m)\b|കുടുംബ|അനുഗ്രഹ|ക്ഷണി|ആശീർവാദ|വിവാഹ|വിശ്വാസ|സാന്നിധ്യ|സ്നേഹ|പ്രിയ|ബഹുമാന|എന്നിവ|നിങ്ങ|ഞങ്ങ|വധു|വരൻ|റിസപ്ഷ|നിക്കാഹ|മകൻ|മകൾ|ദൈവ|ഞായർ|തിങ്കൾ|ചൊവ്വ|ബുധൻ|വ്യാഴ|വെള്ളി|ശനി|മണി|രാവിലെ|വൈക|സഹിത|സാദര|ഹൃദയ|നിശ്ചയ|സ്വാഗത|സകുടുംബ|മംഗള|ശുഭ|திருமண|அழைப்பித|அருளால|ஆசியுட|குடும்ப|அனைவரு|வருக|வரவேற்|அன்புட|அழைக்|இறைவ|முகூர்த்|நிச்சய|மகன்|மகள்|கிழமை|மணிக்|எங்கள்|தங்கள்|நிகழ்ச்|விழா|தொடர்பு|திருமதி|திரு\.|நல்வரவு|உறவின|விவாக|विवाह|परिवार|आमंत्र|निमंत्र|सादर|सप्रेम|शुभ(?:\s|$)|गणेशाय|नमः|कृपा\s*से|आशीर्वाद|आशीष|पुत्र|पौत्र|बजे|वार(?:\s|,|$)|हमारे|हमारी|आपका|आपकी|आप\s|दर्शनाभि|स्वागत|समारोह|समस्त|दिनांक|स्थान|समय|संपर्क|सम्पर्क|अवसर|श्रीमती|मांगलिक|कार्यक्रम|पधार|उपस्थित|వివాహ|క[ళల]్యాణ(?!్)|ఆహ్వాన|శుభమస్తు|శుభలేఖ|శ్రీరస్తు|కుటుంబ|ఆశీస్సు|గంటల|వారం|కుమారుడు|కుమార్తె|తేదీ|వేదిక|నిశ్చి|రిసెప్ష|విందు|శ్రీమతి|పత్రిక|మహోత్సవ|(?:^|\s)(?:మా|మీ)\s|ವಿವಾಹ|ಮದುವೆ|ಆಮಂತ್ರಣ|ಆಹ್ವಾನ|ಶುಭ\s|ಕುಟುಂಬ|ಆಶೀರ್ವಾದ|ಗಂಟೆ|ವಾರ(?:\s|,|$)|ಮಗಳು|ಪುತ್ರ|ದಿನಾಂಕ|ಸ್ಥಳ|ನಿಶ್ಚಿ|ಆರತಕ್ಷತೆ|ಶ್ರೀಮತಿ|ನಮ್ಮ|ತಮ್ಮ|ಗಣೇಶಾಯ|ಪತ್ರಿಕೆ|ಆಗಮನ|ಮುಹೂರ್ತ/i;
  var JOIN = /^\s*(?:&|and|weds?|with|\+|♥|❤|8|§|©|&amp;|ഉം|യും|உடன்|மற்றும்|வெட்ஸ்|और|एवं|एवम्|संग|तथा|के\s+साथ|మరియు|తో|వెడ్స్|ಮತ್ತು|ಜೊತೆ|ಜತೆ|ಹಾಗೂ|ವೆಡ್ಸ್|2)\s*$/i;

  // the scripts read besides English: site language code, reader file, letters
  var NAT = [{ k: 'ml', f: 'mal', u: /[\u0D00-\u0D7F]/g }, { k: 'ta', f: 'tam', u: /[\u0B80-\u0BFF]/g }, { k: 'hi', f: 'hin', u: /[\u0900-\u097F]/g }, { k: 'te', f: 'tel', u: /[\u0C00-\u0C7F]/g }, { k: 'kn', f: 'kan', u: /[\u0C80-\u0CFF]/g }];
  var isMl = function (s) { return /[\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]/.test(s); };
  function clean(s) {
    s = String(s || '').normalize('NFC').replace(/[\u200B\u2060\uFEFF]/g, '');
    // older Malayalam spelling of the final letters (base + virama + joiner) to the single letters
    [['ന', 'ൻ'], ['ര', 'ർ'], ['ല', 'ൽ'], ['ള', 'ൾ'], ['ണ', 'ൺ']].forEach(function (p) { s = s.replace(new RegExp(p[0] + '\u0D4D\u200D', 'g'), p[1]); });
    s = s.replace(/ൻറെ/g, 'ന്റെ').replace(/ൻറ/g, 'ന്റ').replace(/[\u200C\u200D]/g, '');
    // the round "am" sign and a zero look the same
    s = s.replace(/([\u0C05-\u0C56])\u0C66/g, '$1\u0C02').replace(/([\u0C85-\u0CD6])\u0CE6/g, '$1\u0C82').replace(/[\u0C66-\u0C6F\u0CE6-\u0CEF]/g, function (c) { return (c.charCodeAt(0) & 15) - 6; });
    s = s.replace(/[०-९]/g, function (c) { return c.charCodeAt(0) - 0x966; }).replace(/[\u0964\u0965]/g, ' ');
    s = s.replace(/(^|\s)(?:II\s*)?(?:35|3%)\s+(?=श्री)/, '$1').replace(/नम[:ः]+:?(?:\s*II)?/, 'नमः');
    s = s.replace(/(^|[\s(])[35Ss$]\s*\/\s*[\u0BE6\u0D66oO0](?=\s*[A-Za-z\u0900-\u097F\u0B80-\u0BE5\u0C00-\u0C65\u0C80-\u0CE5\u0D00-\u0D65&])/g, '$1S/o').replace(/(^|[\s(])[07OD]\s*\/\s*[\u0BE6\u0D66oO0](?=\s*[A-Za-z\u0900-\u097F\u0B80-\u0BE5\u0C00-\u0C65\u0C80-\u0CE5\u0D00-\u0D65&])/g, '$1D/o');
    s = s.replace(/^((?:[SD]\/o\s+)?)3\s+(?=[\u0C05-\u0C39])(?!గం)/, function (m, x) { return new RegExp('^' + MMON).test(s.slice(m.length)) || weekday(s) >= 0 ? m : x + 'శ్రీ '; });
    // letters this reader often mixes up
    s = s.replace(/निंका/g, 'निका').replace(/मस्जिं?ंद/g, 'मस्जिद').replace(/(^|\s)N(?=[:.]\d\d)/g, '$111').replace(/ഫാൾ/g, 'ഹാൾ').replace(/\bTA\)/g, 'TAJ').replace(/\b([0-3])[oO](?=th\b)/g, '$10').replace(/\b[lI](?=\d(?:st|nd|rd|th)\b)/g, '1').replace(/ഹാശ(?![\u0D3E-\u0D4D])/g, 'ഹാൾ').replace(/കൃല്ല/g, 'കൃഷ്ണ').replace(/(^|\s)ട(?=\s*മണി|\s?[.:]\s?\d{2})/g, '$15').replace(/\b(\d{1,2})[oO](?=\s*(?:am|pm)\b)/gi, '$10');
    s = s.replace(/¢\s*&|&\s*¢|\b8&/g, '&').replace(/[‘’`´]/g, "'").replace(/[“”]/g, '"').replace(/[—–]/g, '-').replace(/[|¦\[\]{}<>~_=*•°^]+/g, ' ');
    s = s.replace(/\s+/g, ' ').trim();
    return s.replace(/^[^A-Za-z0-9\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F(&+♥❤]+/, '').replace(/[^A-Za-z0-9\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F).&+♥❤]+$/, '').trim();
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
    add(new RegExp('(20\\d{2})\\s*-?\\s*' + MMON + '(?:\\s*(?:മാസം|மாதம்|माह))?[-,.\\s]*(\\d{1,2})(?![\\d\\u0D3E-\\u0D4D])', 'g'), function (m) { return iso(+m[1], mm(m[2]), +m[3], today); });
    add(new RegExp('(\\d{1,2})\\s*(?:-?(?:ാം|ஆம்|ம்)(?:\\s*தேதி)?)?\\s*' + MMON + '[-,.\\s]*(20\\d{2})?', 'g'), function (m) { return iso(y(m[3]), mm(m[2]), +m[1], today); });
    add(new RegExp(MMON + '(?:\\s*(?:മാസം|மாதம்|माह))?[-,.\\s]*(\\d{1,2})(?![\\d:])(?!\\.\\d)(?:\\s*-?ാ?ം?\\s*(?:തീയതി|തിയ്യതി|തിയതി)?)?[-,.\\s]*(20\\d{2})?', 'g'), function (m) { return iso(y(m[3]), mm(m[1]), +m[2], today); });
    // keep the longest reading when two overlap
    out.sort(function (p, q) { return (q.b - q.a) - (p.b - p.a); });
    var keep = []; out.forEach(function (o) { if (!keep.some(function (k) { return o.a < k.b && k.a < o.b; })) keep.push(o); });
    return keep.sort(function (p, q) { return p.a - q.a; });
  }
  function times(s) {
    var out = [], m, re, h24 = function (h, mi, ap) { h = +h; mi = +(mi || 0); if (h > 23 || mi > 59) return ''; if (ap === 'p' && h < 12) h += 12; if (ap === 'a' && h === 12) h = 0; if (h === 1 || h === 2) return ''; return pad(h) + ':' + pad(mi); };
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
var DP = '(രാവിലെ|പകൽ|പുലർച്ചെ|ഉച്ച\\S*|വൈകിട്ട്?|വൈകീട്ട്?|വൈകുന്നേരം|സന്ധ്യ\\S*|രാത്രി|அதிகாலை|காலை|முற்பகல்|நண்பகல்|பிற்பகல்|பகல்|மதியம்|மாலை|இரவு|प्रातः?(?:काल)?|सुबह|दोपहर|अपराह्न|शाम|सायं(?:काल)?|सांय|संध्या|रात्रि|रात|తెల్లవారుజామున|ఉదయం|పగలు|మధ్యాహ్నం|సాయంత్రం|రాత్రి|ಮುಂಜಾನೆ|ಬೆಳಿಗ್ಗೆ|ಬೆಳಗ್ಗೆ|ಮಧ್ಯಾಹ್ನ|ಸಂಜೆ|ಸಾಯಂಕಾಲ|ರಾತ್ರಿ)', NUM = '(\\d{1,2}?)(?:\\s?[.:]?\\s?([0-5]\\d))?(?!\\d)';
    re = new RegExp(DP + '\\s*(?:को|சுமார்|:)?\\s*' + NUM + '(?:\\s*(?:மணி|बजे|മണി|గంటల|ಗಂಟೆ)?\\s*(?:முதல்|से|నుండి|నుంచి|ಯಿಂದ|ರಿಂದ|-)\\s*(?:' + DP + '\\s*)?\\d{1,2}(?:\\s?[.:]\\s?\\d{2})?)?', 'g');
    while ((m = re.exec(s))) { var am = /രാവിലെ|പുലർ|அதிகாலை|காலை|முற்பகல்|प्रात|सुबह|తెల్లవారు|ఉదయం|ಮುಂಜಾನೆ|ಬೆಳಿ?ಗ್ಗೆ/.test(m[1]) || (/പകൽ|ഉച്ച|பகல்|மதிய|दोपहर|పగలు|మధ్యాహ్న|ಮಧ್ಯಾಹ್ನ/.test(m[1]) && !/பிற்/.test(m[1]) && +m[2] >= 9 && +m[2] < 12) || (/രാത്രി|இரவு|रात|రాత్రి|ರಾತ್ರಿ/.test(m[1]) && +m[2] === 12); put(m.index, m.index + m[0].length, h24(m[2], m[3], am ? 'a' : 'p')); }
    re = new RegExp(NUM + '\\s*(?:மணி|बजे|గంటల|గం\\.|ಗಂಟೆ)', 'g');
    while ((m = re.exec(s))) put(m.index, m.index + m[0].length, h24(m[1], m[2], +m[1] >= 7 && +m[1] < 12 ? 'a' : 'p'));
    re = /(?:\bat|\btime\s*:?|@)\s*(\d{1,2})\s?[.:]\s?(\d{2})(?!\d)/gi;
    while ((m = re.exec(s))) put(m.index, m.index + m[0].length, h24(m[1], m[2], +m[1] >= 7 && +m[1] < 12 ? 'a' : 'p'));
    return out;
  }
  /* the weekday printed with a date tells when a digit was misread */
  var DAYS = [/\bsun(?:day)?\b|ഞായ|ஞாயிற|रविवार|इतवार|ఆదివార|ಭಾನುವಾರ|ರವಿವಾರ|ಆದಿವಾರ/i, /\bmon(?:day)?\b|തിങ്ക|திங்க[ளட]|सोमवार|సోమవార|ಸೋಮವಾರ/i, /\btue(?:s(?:day)?)?\b|ചൊവ്|செவ்வா|मंगलवार|మంగళవార|ಮಂಗಳವಾರ/i, /\bwed(?:nesday)?\b|ബുധ|புதன்|बुधवार|బుధవార|ಬುಧವಾರ/i, /\bthu(?:rs(?:day)?)?\b|വ്യാഴ|வியாழ|गुरु?वार|बृहस्पति|గురువార|ಗುರುವಾರ/i, /\bfri(?:day)?\b|വെള്ളി|வெள்ளி|शुक्रवार|శుక్రవార|ಶುಕ್ರವಾರ/i, /\bsat(?:urday)?\b|ശനി|சனி|शनिवार|శనివార|ಶನಿವಾರ/i];
  function weekday(s) { var f = -1; for (var i = 0; i < 7; i++) if (DAYS[i].test(s)) { if (f >= 0) return -1; f = i; } return f; }
  function dayOf(v) { var a = v.split('-'); return new Date(+a[0], a[1] - 1, +a[2]).getDay(); }
  /* a month name with one wrong letter ("तवंबर" for "नवंबर") */
  function near(a, b) {
    if (Math.abs(a.length - b.length) > 1) return false;
    var i = 0, j = a.length, k = b.length; while (i < j && i < k && a[i] === b[i]) i++; while (j > i && k > i && a[j - 1] === b[k - 1]) { j--; k--; }
    return j - i <= 1 && k - i <= 1;
  }
  function months(t) {
    if (!isMl(t) || !/20\d{2}/.test(t) || new RegExp(MMON).test(t)) return t;
    return t.split(' ').map(function (w) { var x = w.replace(/[,.]$/, ''); if (x.length < 4 || !isMl(x)) return w; var hit = ML_M.filter(function (m) { return m[0].length > 3 && near(m[0], x); }); return hit.length && hit.every(function (h) { return h[1] === hit[0][1]; }) ? hit[0][0] : w; }).join(' ');
  }
  function title(s) { return s === s.toUpperCase() && /[A-Z]{3}/.test(s) ? s.toLowerCase().replace(/(^|[\s.'-])([a-z])/g, function (m, a, b) { return a + b.toUpperCase(); }) : s; }
  /* a couple's name as printed, or '' when it does not look like a name (blank is quicker to fill than a wrong one is to fix) */
  function asName(s, conf) {
    s = clean(s).replace(/(^|\s)\S?[()]\S?(?=\s|$)/g, ' ').replace(/\(.*?\)?$/, '').replace(/\b(?:mr|mrs|ms|miss|dr|er|adv|chi|sow|selvan|selvi)\b\.?\s*/gi, '').replace(/^(?:ചി|സൗ|ഡോ|(?:திரு\S*ச்)?செல்வன்?|(?:திரு\S*ச்)?செல்வி|சௌ|சி|டாக்டர்|चि|सौ|डॉ|आयु|कु|कुमारी|चिरंजीवी?|आयुष्मान|आयुष्मती|सौभाग्यवती|सौभाग्यकांक्षिणी|सौ\.?\s?कां|చి\.?\s?ల\.?\s?సౌ|చి|సౌ|కుమారి|ಚಿ\.?\s?(?:ಕುಂ\.?\s?)?ಸೌ|ಚಿ|ಸೌ|ಕು)(?:\s*[.:]\s*|\s+)/, '').replace(/[^A-Za-z\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F.' -]/g, ' ').replace(/\s+/g, ' ').replace(/^[.' -]+|[' -]+$/g, '').trim();
    if (s.length < 2 || s.length > 40 || (conf !== undefined && conf < 68)) return '';
    if (isMl(s)) return /[A-Za-z]/.test(s) || s.replace(/[^\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]/g, '').length < 2 || /^[\u0D3E-\u0D4D\u0BBE-\u0BCD\u0C00-\u0C04\u0C3E-\u0C56\u0C80-\u0C83\u0CBC\u0CBE-\u0CD6\u0900-\u0903\u093A-\u094F]/.test(s) ? '' : s;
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
    lines = lines.map(function (l) { return { t: months(clean(l.t)), h: l.h || 0, c: l.c === undefined ? 90 : l.c, no: l.no }; }).filter(function (l) { return /[A-Za-z0-9&\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]/.test(l.t); });
    var d = { p1: '', p2: '', p1_family: '', p2_family: '', about_p1: '', about_p2: '', intro: '', line: '', closing: '', contact_name: '', contact_phone: '', lang: 'en', events: [] };
    var all = '', at = [];
    lines.forEach(function (l) { at.push(all.length); all += l.t + '\n'; });
    var lineOf = function (i) { var n = 0; while (n + 1 < at.length && at[n + 1] <= i) n++; return n; };
    var en = (all.match(/[A-Za-z]/g) || []).length, ml = 0, nk = 'ml';
    NAT.forEach(function (x) { var n = (all.match(x.u) || []).length; if (n > ml) { ml = n; nk = x.k; } });
    d.lang = ml > 40 && en > 60 ? (nk === 'ml' ? 'both' : 'both-' + nk) : (ml > en ? nk : 'en');

    // ---- couple
    var hs = lines.filter(function (l) { return l.t.length > 8; }).map(function (l) { return l.h; }).sort(function (a, b) { return a - b; }), med = hs.length ? hs[hs.length >> 1] : 0;
    var used = {}, fam = lines.map(function (l) { return FAM.test(l.t); });
    var dt = dates(all, today).filter(function (x) { var l = lines[lineOf(x.a)]; return /20\d{2}/.test(all.slice(x.a, x.b)) || !(l.h > med * 2 && l.c < 80); }), blank = all.split('');
    dt = dt.filter(function (x) {
      if (lines[lineOf(x.a)].no) return false;
      var k = lineOf(x.a), wd = weekday(lines[k].t);
      [k - 1, k + 1].forEach(function (n) { if (wd < 0 && lines[n] && !dates(lines[n].t, today).length && lines[n].t.length < 26) wd = weekday(lines[n].t); });
      if (wd < 0 || dayOf(x.v) === wd) return true;
      if (!/20\d{2}/.test(all.slice(x.a, x.b))) for (var n = 1; n < 3; n++) { var a = x.v.split('-'), v = iso(+a[0] + n, +a[1], +a[2], today); if (v && dayOf(v) === wd) { x.v = v; return true; } }
      return false;
    });
    dt.forEach(function (x) { for (var i = x.a; i < x.b; i++) if (blank[i] !== '\n') blank[i] = ' '; });
    var tm = times(blank.join('')), busy = {};
    dt.concat(tm).forEach(function (x) { for (var i = lineOf(x.a); i <= lineOf(Math.max(x.a, x.b - 1)); i++) busy[i] = 1; });
    var free = function (i) { var l = lines[i]; return l && !used[i] && !busy[i] && !fam[i] && !STOP.test(l.t.replace(/\b(and|with|weds?)\b/gi, '')) && !VEN.test(l.t) && !/\d{4}/.test(l.t) && l.t.length < 60; };
    var split = function (s) { var m = s.split(/\s*(?:&|\+|♥|❤|\bweds?\b|\band\b|\bwith\b|\s(?:और|एवं|एवम्|संग|மற்றும்|வெட்ஸ்|మరియు|వెడ్స్|ಮತ್ತು|ಹಾಗೂ|ವೆಡ್ಸ್)\s)\s*/i); return m.length === 2 && m[0].trim().length > 1 && m[1].trim().length > 1 ? m : null; };
    var got = [], pi = [-1, -1], i, m;
    // both names on one line, larger than the rest
    for (i = 0; i < lines.length && !got.length; i++) if (free(i) && lines[i].h >= med * 1.25 && (m = split(lines[i].t))) { got = [asName(m[0], lines[i].c), asName(m[1], lines[i].c)]; pi = [i, i]; used[i] = 1; }
    if (!got.length) {
      // the two largest lines, best when a small "&" or "weds" sits between them
      var big = []; for (i = 0; i < lines.length; i++) if (free(i) && (lines[i].c > 40 || !isMl(lines[i].t)) && !JOIN.test(lines[i].t) && lines[i].t.replace(/[^A-Za-z\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]/g, '').length > 1 && lines[i].h >= med * 1.22) big.push(i);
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
      if (/\b(?:their|our|my)\s+(?:\w+\s+)?(?:son|daughter)\b|ഞങ്ങളുടെ|எங்கள்|எங்களது|हमारे|हमारी|(?:^|\s)మా\s|ನಮ್ಮ/i.test(lines[i].t)) continue;
      var t = lines[i].t.replace(/^\(|\)$/g, ''), e = i;
      // "... அவர்களின்" / "மகன்": the parents are on the line above
      if (isMl(t) && t.length < 12 && i > 0 && isMl(lines[i - 1].t) && !used[i - 1] && !busy[i - 1] && !fam[i - 1] && lines[i - 1].t.length > 12) { t = lines[i - 1].t.replace(/^\(/, '') + ' ' + t; used[i - 1] = 1; }
      else if (isMl(t) && lines[i + 1] && isMl(lines[i + 1].t) && !busy[i + 1] && !fam[i + 1] && !used[i + 1] && !VEN.test(lines[i + 1].t) && (t.length < 10 || /(?:एवं|और|மற்றும்|&)$/.test(t)) && /श्री|திரு|శ్రీ|ಶ್ರೀ|&/.test(lines[i + 1].t)) { t += ' ' + lines[i + 1].t.replace(/\)$/, ''); used[++e] = 1; }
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
    var tok = dt.concat(tm), ek = [], lost = new RegExp('\\b' + MON + '\\b|' + MMON, 'i');
    lines.forEach(function (l, k) { var end = at[k] + l.t.length, m = l.t.match(/(?:^|\D)20[2-4]\d(?!\d)/) || (weekday(l.t) >= 0 && l.t.match(lost)); if (m && l.t.length < 90 && !dt.some(function (x) { return x.a < end && x.b > at[k]; })) tok.push({ k: 'D', a: at[k] + m.index, b: at[k] + m.index + m[0].length, v: '' }); });
    EV.forEach(function (x) { x[2].lastIndex = 0; var q; while ((q = x[2].exec(all))) { var a = q.index, b = a + q[0].length; if (!ek.some(function (o) { return a < o.b + 2 && o.a < b + 2; }) && !/^\s*(?:invitation|website|day|bells|card|hall|மண்டப|மஹால்|மகால்|மஹாலி|ஹால்|அழைப்பித|स्थल|निमंत्र|आमंत्र|हॉल|भवन|मंडप|मण्डप|वाटिका|लॉन|गार्डन|के\s+उपलक्ष|మండప|మంటప|మందిర|ఫంక్షన్|హాల్|ఆహ్వాన|వేదిక|పత్రిక|భవన|ಮಂಟಪ|ಮಂದಿರ|ಹಾಲ್|ಆಮಂತ್ರಣ|ಆಹ್ವಾನ|ಪತ್ರಿಕೆ|ಸ್ಥಳ|ಭವನ)/i.test(all.slice(b, b + 14))) ek.push({ k: 'E', a: a, b: b, v: x[0], ml: x[1] }); } });
    tok = tok.concat(ek);
    var ln = blank.join('').split('\n');
    tm.forEach(function (x) { var k = lineOf(x.a), o = x.a - at[k]; ln[k] = ln[k].slice(0, o) + new Array(Math.min(x.b, at[k] + ln[k].length) - x.a + 1).join(' ') + ln[k].slice(x.b - at[k]); });
    lines.forEach(function (l, k) {
      if (used[k] || fam[k] || !VEN.test(ln[k]) || /https?:|www\.|\.com/i.test(ln[k])) return;
      var s = ln[k].replace(/^.*?\b(?:venue|place)\b\s*[:.-]?\s*/i, '').replace(/^.*?(?:സ്ഥലം|വേദി|இடம்|स्थान|स्थल|వేదిక|స్థలం|ಸ್ಥಳ)\s*[:.-]\s*/, ''), kw = s.search(VEN);
      if (kw < 0) return;
      var cut = s.slice(0, kw).match(/^.*(?:\bat\b|\bin\b|@|:|ന്\s|മുതൽ\s)\s*/i); if (cut) { s = s.slice(cut[0].length); }
      ek.forEach(function (x) { if (lineOf(x.a) === k) { var w = all.slice(x.a, x.b); if (s.indexOf(w) === 0) s = s.slice(w.length); } });
      s = s.replace(/^\s*(?:the\s+)?(?:sunday|monday|tuesday|wednesday|thursday|friday|saturday)\b/i, '').replace(/^\s*(?:(?:from|onwards?|at|on|മുതൽ|മണിക്ക്|മണി|ന്|மணிக்குள்|மணிக்கு|மணி|முதல்|அளவில்|बजे|से|को|గంటలకు|గంటల|నుండి|ಗಂಟೆಗೆ|ಗಂಟೆ|ಯಿಂದ)\s+)+/i, '').replace(/\s*(?:വെച്ച്|വച്ച്|வைத்து|நடைபெற).*$/, '').replace(/மண்டபத்தில்/, 'மண்டபம்').replace(/(ஹால|கோவில|கோயில|ஹோட்டல)ில்/, '$1்').replace(/அரங்கத்தில்/, 'அரங்கம்').replace(/\s+(?:में|पर)$/, '').replace(/(మండపం|హాల్|ఆలయం|దేవస్థానం|హోటల్|గార్డెన్స్?|ప్యాలెస్)\s?లో$/, '$1').replace(/(ಮಂಟಪ|ದೇವಸ್ಥಾನ|ದೇವಾಲಯ|ಭವನ|ಸಭಾಂಗಣ|ಮಂದಿರ)ದಲ್ಲಿ$/, '$1').replace(/್ನಲ್ಲಿ$/, '್').replace(/\s+/g, ' ');
      s = clean(s).replace(/\.$/, '');
      if (s.split(' ')[0].search(VEN) === 0 && s.split(/[ ,]/).length < 3 && k > 0 && !busy[k - 1] && !fam[k - 1] && !used[k - 1] && !STOP.test(lines[k - 1].t)) s = lines[k - 1].t + ' ' + s;
      if (s.length < 5) return;
      var parts = s.split(/\s*,\s*/), n = 0; while (n < parts.length - 1 && !VEN.test(parts[n])) n++;
      var v = parts.slice(0, n + 1).join(', '), ad = parts.slice(n + 1).join(', '), q = k + 1;
      if (q < lines.length && !busy[q] && !fam[q] && !used[q] && !VEN.test(lines[q].t) && !EV.some(function (x) { return lines[q].t.search(x[2]) >= 0; }) && !STOP.test(lines[q].t.replace(/\b(road|near|the|at|of)\b/gi, '')) && !JOIN.test(lines[q].t) && !/\d{6,}/.test(lines[q].t.replace(/\b\d{3}\s?\d{3}\b/, '')) && !/\b\d{5}\b|(?:मो|फोन|செல்|ph|mob)\s*[.:]/i.test(lines[q].t) && lines[q].t.length < 70 && lines[q].t.length > 2 && lines[q].c > (isMl(lines[q].t) ? 65 : 45)) ad = (ad ? ad + ', ' : '') + lines[q].t;
      tok.push({ k: 'V', a: at[k] + Math.max(0, lines[k].t.search(VEN)), b: at[k] + lines[k].t.length, v: v.slice(0, 80), ad: ad.replace(/\s*(?:വെച്ച്|വച്ച്)\.?$/, '').replace(/\s+(?:में|पर)(?:\s.*)?$/, '').replace(/\s+(?:வைத்து|நடைபெற).*$/, '').slice(0, 160) });
    });
    tok.sort(function (a, b) { return a.a - b.a; });
    var evs = [], cur = null, has = function (e) { return e && (e.date || e.lost || e.time || e.venue); };
    var neu = function (name, m) { cur = { name: name || '', ml: m || '', date: '', time: '', venue: '', address: '' }; evs.push(cur); };
    tok.forEach(function (x, n) {
      var nx = tok[n + 1];
      if (x.k === 'E') { if (!cur || ((cur.date || cur.lost) && !cur.name && nx && nx.k === 'D' && (lineOf(nx.a) > lineOf(x.a) || nx.v !== cur.date)) || (cur.date && cur.venue && !cur.name && !/^(Wedding|Nikah|Holy Matrimony)$/.test(x.v) && x.a === at[lineOf(x.a)]) || (has(cur) && cur.name && cur.name !== x.v)) neu(x.v, x.ml); else if (has(cur) && cur.name === x.v) { if (cur.date && cur.venue) neu(x.v, x.ml); } else { cur.name = has(cur) && cur.name ? cur.name : x.v; cur.ml = cur.name === x.v ? x.ml : cur.ml; } }
      else if (x.k === 'D') { if (!cur || ((cur.date || cur.lost) && cur.date !== x.v)) neu(); cur.date = x.v; cur.lost = !x.v; }
      else if (x.k === 'T') { if (!cur) neu(); if (!cur.time) cur.time = x.v; else if (cur.venue && !evs.some(function (e) { return e.time === x.v; })) { var dd = cur.date; neu(); cur.date = dd; cur.time = x.v; } }
      else { if (!cur) neu(); if (!cur.venue) { cur.venue = x.v; cur.address = x.ad; } }
    });
    evs = evs.filter(function (e) { return has(e) && (e.date || e.time || e.venue || e.name); });
    var first = '';
    evs.forEach(function (e) { if (e.date) first = first || e.date; });
    var out = [], seen = {}, prev = '';
    evs.forEach(function (e, n) {
      if (!e.date && !e.lost) e.date = prev || first; prev = e.date;
      if (!e.name && /masjid|mosque|juma|മസ്ജിദ്|ജുമാ|மஸ்ஜித்|பள்ளிவாசல்|मस्जिद|మసీదు|ಮಸೀದಿ/i.test(e.venue) && !evs.some(function (o) { return o.name === 'Nikah'; })) { e.name = 'Nikah'; e.ml = { ml: 'നിക്കാഹ്', ta: 'நிக்காஹ்', hi: 'निकाह', te: 'నిఖా', kn: 'ನಿಕಾಹ್' }; }
      if (!e.name) { e.name = evs.some(function (o) { return /^(Wedding|Nikah|Holy Matrimony)$/.test(o.name); }) ? 'Function' : 'Wedding'; e.ml = e.name === 'Wedding' ? { ml: 'വിവാഹം', ta: 'திருமணம்', hi: 'विवाह', te: 'వివాహం', kn: 'ವಿವಾಹ' } : { ml: 'ചടങ്ങ്', ta: 'நிகழ்ச்சி', hi: 'कार्यक्रम', te: 'వేడుక', kn: 'ಕಾರ್ಯಕ್ರಮ' }; }
      var key = e.name + e.date, o = seen[key];
      if (o) { ['time', 'venue', 'address'].forEach(function (k) { if (!o[k]) o[k] = e[k]; }); return; }
      seen[key] = e; out.push(e);
    });
    d.events = out.slice(0, 6).map(function (e) { return { name: (e.ml && e.ml[d.lang]) || e.name, date: e.date, time: e.time, venue: title(e.venue), address: title(e.address), map: '' }; });

    // ---- small lines
    for (i = 0; i < lines.length; i++) {
      var s = lines[i].t;
      if (!d.intro && (pi[0] < 0 || i < pi[0]) && i < 8 && lines[i].c > 65 && s.length < 80 && !busy[i] && /blessing|together with (?:their|our)|grace of|in the name of|അനുഗ്രഹ|ആശീർവാദ|കുടുംബാംഗ|ദൈവനാമ|அருளால|ஆசியுட|கிருபைய|गणेशाय|परिवार\s+सहित|कृपा\s+से|ఆశీస్సు|శ్రీరస్తు|ಆಶೀರ್ವಾದ|ಗಣೇಶಾಯ/i.test(s)) d.intro = s.replace(/[.,]$/, '');
      if (!d.line && lines[i].c > 65 && !/\b(?:their|our)\s+(?:\w+\s+)?(?:son|daughter)/i.test(s + ' ' + ((lines[i + 1] || {}).t || '')) && /\b(?:request|cordially|solicit)\b.*|pleasure of|honou?r of|ക്ഷണിക്കുന്നു|ക്ഷണിച്ചു|அழைக்கிற|வருகை\s*தந்து|आमंत्रित|ఆహ్వానిస్తు|ಆಹ್ವಾನಿಸು/i.test(s) && !/^(?:के|की|का)\s/.test(s) && s.length > 16 && !busy[i]) {
        var nx = lines[i + 1]; d.line = (/(?:of|the|your|at|to|and)$/i.test(s) && nx && !busy[i + 1] ? s + ' ' + nx.t : s).slice(0, 100);
      }
      if (!d.contact_phone && (m = s.match(/(?:\+?91[\s-]?)?([6-9]\d{4}[\s-]?\d{5}|[6-9]\d{2}[\s-]?\d{3}[\s-]?\d{4})(?!\d)/))) {
        d.contact_phone = m[1].replace(/\D/g, '');
        var nm = asName(s.slice(0, m.index).replace(/r\.?\s?s\.?\s?v\.?\s?p\.?|contact|ph(?:one)?|mob(?:ile)?|call|ഫോൺ|மொபைல்|செல்|தொடர்புக்கு|संपर्क|सम्पर्क|मोबाइल|मो\.|ఫోన్|సెల్|ಮೊಬೈಲ್|ಫೋನ್/gi, ' ').replace(/[:.,-]+/g, ' '));
        d.contact_name = nm;
      }
    }
    return d;
  }
  var score = function (d) { return (d.p1 ? 2 : 0) + (d.p2 ? 2 : 0) + (d.p1_family ? 1 : 0) + (d.p2_family ? 1 : 0) + d.events.reduce(function (n, e) { return n + (e.date ? 2 : 0) + (e.time ? 1 : 0) + (e.venue ? 1 : 0); }, 0); };

  if (typeof module !== 'undefined' && module.exports) { module.exports = { parse: parse, score: score, clean: clean, asName: asName }; return; }

  // ================= in the browser =================
  var BASE = root.CARD_OCR_BASE || '/assets/ocr/', libs = {}, workers = {};
  var tell = null, lo = 0, hi = 0, doing = '', NAMES = { mal: 'Malayalam', tam: 'Tamil', hin: 'Hindi', tel: 'Telugu', kan: 'Kannada' };
  /* what is happening right now, for the bar on the page: how far (0 to 1) and in words */
  function say(at, words) { if (tell) try { tell(at, words); } catch (e) {} }
  function part(f, words) { say(lo + (hi - lo) * f, words); }
  function heard(m) {
    if (m.status === 'recognizing text') { if (doing === 'read') part(m.progress * .6); }
    else if (/^loading language/.test(m.status)) { if (doing === 'get') say(.06 + .24 * m.progress); else if (doing === 'find') part(.1 + .7 * m.progress); }
  }
  function script(src) { return libs[src] || (libs[src] = new Promise(function (ok, no) { var s = document.createElement('script'); s.src = src; s.onload = ok; s.onerror = function () { delete libs[src]; no(new Error('load ' + src)); }; document.head.appendChild(s); })); }
  function worker(lang) {
    return workers[lang] || (workers[lang] = script(BASE + 'tesseract.min.js').then(function () {
      return root.Tesseract.createWorker(lang.split('+'), 1, { workerPath: BASE + 'worker.min.js', corePath: BASE.replace(/\/$/, ''), langPath: BASE + 'lang', workerBlobURL: false, logger: heard });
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
  /* numbers are read best by the English pass: put its digits over the same spot in a Malayalam, Tamil or Hindi line */
  function wordsOf(data) { var o = []; (data.blocks || []).forEach(function (b) { b.paragraphs.forEach(function (p) { p.lines.forEach(function (l) { l.words.forEach(function (w) { o.push(w); }); }); }); }); return o; }
  function numbers(ws, en) {
    var taken = [], out = ws.filter(function (w) {
      var t = w.text, deva = /[०-९\u0C67-\u0C6F\u0CE7-\u0CEF]/.test(t) && !/[0-9]/.test(t), letters = t.replace(/[०-९\u0C66-\u0C6F\u0CE6-\u0CEF\u0964\u0965\u0D3E-\u0D4D\u0BBE-\u0BCD\u0C00-\u0C04\u0C3E-\u0C56\u0C80-\u0C83\u0CBC\u0CBE-\u0CD6\u093A-\u094F\u0900-\u0903\u200C\u200D]/g, '').match(/[A-Za-z\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]/);
      if (deva || letters && !(/^[A-Za-z]{1,2}$/.test(t) && w.confidence < 60)) return true;
      var b = w.bbox, hit = en.filter(function (e) { var c = e.bbox, x = Math.min(b.x1, c.x1) - Math.max(b.x0, c.x0), y = Math.min(b.y1, c.y1) - Math.max(b.y0, c.y0); return x > Math.min(b.x1 - b.x0, c.x1 - c.x0) * .6 && y > Math.min(b.y1 - b.y0, c.y1 - c.y0) * .5; })[0];
      if (!hit) return true;
      if (taken.indexOf(hit) >= 0) return false;
      taken.push(hit); w.text = hit.text; w.confidence = Math.max(w.confidence, hit.confidence); return true;
    });
    // a number the other reader did not see at all
    if (out.length) {
      var y0 = Math.min.apply(null, out.map(function (w) { return w.bbox.y0; })), y1 = Math.max.apply(null, out.map(function (w) { return w.bbox.y1; }));
      en.forEach(function (e) {
        var c = e.bbox, m = (c.y0 + c.y1) / 2; if (y1 - y0 > (c.y1 - c.y0) * 3 || taken.indexOf(e) >= 0 || e.confidence < 75 || m < y0 || m > y1) return;
        if (out.some(function (w) { return Math.min(w.bbox.x1, c.x1) - Math.max(w.bbox.x0, c.x0) > (c.x1 - c.x0) * .3; })) return;
        var i = 0; while (i < out.length && out[i].bbox.x0 < c.x0) i++;
        out.splice(i, 0, { text: e.text, confidence: e.confidence, bbox: c });
      });
    }
    return out;
  }
  function linesOf(data, off, en) {
    var out = [];
    (data.blocks || []).forEach(function (b) { (b.paragraphs || []).forEach(function (p) { (p.lines || []).forEach(function (l) {
      var ws = (en ? numbers(l.words || [], en) : l.words || []).filter(function (w) { return w.confidence > 25 || /\d/.test(w.text) || /^[lIOoSs]{1,2}(?:st|nd|rd|th)$/.test(w.text); }); if (!ws.length) return;
      var hs = ws.filter(function (w) { return /[A-Za-z0-9\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]{2}/.test(w.text); }).map(function (w) { return w.bbox.y1 - w.bbox.y0; }).sort(function (a, b) { return a - b; });
      out.push({ t: ws.map(function (w) { return w.text; }).join(' '), h: hs.length ? hs[hs.length >> 1] : l.bbox.y1 - l.bbox.y0, c: ws.reduce(function (n, w) { return n + w.confidence; }, 0) / ws.length, y: l.bbox.y0 + (off || 0), b: l.bbox });
    }); }); });
    return out.sort(function (a, b) { return a.y - b.y; });
  }
  /* large decorative lines (usually the names) read better one at a time, at normal text size;
     also re-reads a date line that lost its day, and looks into gaps where a line was missed */
  var MONTHS = new RegExp('\\b' + MON + '\\b|' + MMON, 'i');
  // the same words read twice, give or take a letter
  function like(a, b) { a = clean(a).replace(/\s/g, ''); b = clean(b).replace(/\s/g, ''); if (Math.abs(a.length - b.length) > 3) return false; var n = 0; for (var i = 0; i < Math.min(a.length, b.length); i++) if (a[i] === b[i] || a[i] === b[i + 1] || a[i + 1] === b[i]) n++; return n >= Math.min(a.length, b.length) * .65; }
  function sound(t, today) { t = months(clean(t)); var d = dates(t, today), wd = weekday(t); return d.length > 0 && (wd < 0 || dayOf(d[0].v) === wd); }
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
    doing = 'look'; part(.62, 'Taking a closer look at the names…');
    var q = w.setParameters({ tessedit_pageseg_mode: '7' });
    job.forEach(function (J) {
      q = q.then(function () {
        var l = J[0], H = J[1]; if (J[2] ? sound(l.t, today) : l.c >= 90) return;
        var p = l.gap ? 0 : l.h * .28, X = Math.max(0, l.b.x0 - p * 2), Y = Math.max(0, l.b.y0 - p), W = Math.min(c.width - X, l.b.x1 - l.b.x0 + p * 4), Hh = Math.min(c.height - Y, l.b.y1 - l.b.y0 + p * 2), s = H / l.h, t = canvas(W * s + 40, Hh * s + 40), x = t.getContext('2d');
        x.fillStyle = '#fff'; x.fillRect(0, 0, t.width, t.height); x.imageSmoothingQuality = 'high'; x.drawImage(c, X, Y, W, Hh, 20, 20, W * s, Hh * s);
        return w.recognize(t, {}, { text: true, blocks: true }).then(function (r) {
          var n = linesOf(r.data).sort(function (a, b) { return b.c - a.c; })[0]; if (!n) return;
          if (J[2]) { if (!sound(l.t, today) && sound(n.t, today) && n.t.length > l.t.length * .85) l.t = n.t; return; }
          if (n.c > l.c + 2 && (!l.gap || (n.c > 62 && n.t.replace(/[^A-Za-z\u0900-\u097F\u0B80-\u0BFF\u0C00-\u0CFF\u0D00-\u0D7F]/g, '').length > 2 && !ls.some(function (o) { return o !== l && o.t && like(o.t, n.t); })))) { l.t = n.t; l.c = n.c; if (l.gap) l.h = Math.max(med * .8, n.h / s); }
        });
      });
    });
    return q.then(function () { return w.setParameters({ tessedit_pageseg_mode: '3' }); }).then(function () { return ls.filter(function (l) { return l.t; }).sort(function (a, b) { return a.y - b.y; }); });
  }
  function pass(lang, pages, eng) {
    var own = NAMES[lang.slice(0, 3)]; lo = own ? .74 : .3; hi = own ? .97 : .5; doing = own ? '' : 'get';
    if (!own) say(.06, 'Getting ready to read your card…');
    return worker(lang).then(function (w) {
      doing = 'read'; part(0, own ? 'Reading the ' + own + ' words…' : 'Reading the words on your card…');
      var ls = [], q = Promise.resolve(), off = 0, words = [];
      pages.forEach(function (c, n) { q = q.then(function () { return w.recognize(c, { rotateAuto: true }, { text: true, blocks: true }); }).then(function (r) { words.push(wordsOf(r.data).filter(function (x) { return x.confidence > 55 && /^[("']?\d[\d.:,\/-]*[)"']?$/.test(x.text); })); return again(w, c, linesOf(r.data, 0, eng && eng[n])); }).then(function (l) { return check(c, l); }).then(function (l) { l.forEach(function (z) { z.y += off; ls.push(z); }); off += c.height; }); });
      return q.then(function () { return { d: parse(ls), good: ls.reduce(function (n, l) { return n + (l.c > 70 ? l.t.length : 0); }, 0), lines: ls, words: words }; });
    });
  }
  /* every date is read a second time, on its own, by the English number reader. If the two do not agree the date is left out */
  function nums(t) { return clean(t).replace(/(^|\s)[Il|](?=[\s,.]|$)/g, '$11').match(/\d+/g) || []; }
  function check(c, ls) {
    var today = new Date(), todo = ls.filter(function (l) {
      if (!l.b || !/\d/.test(l.t) || /[०-९\u0C67-\u0C6F\u0CE7-\u0CEF]/.test(l.t)) return false;
      var t = months(clean(l.t)); if (!dates(t, today).length && !/20[2-4]\d/.test(t)) return false;
      return !(weekday(t) >= 0 && sound(t, today));
    }).slice(0, 8);
    if (!todo.length) return Promise.resolve(ls);
    doing = 'check'; part(.8, 'Checking your dates…');
    return worker('eng').then(function (w) {
      var q = w.setParameters({ tessedit_pageseg_mode: '7' });
      todo.forEach(function (l) {
        var got = []; [38, 54, 30].forEach(function (H, n) {
          q = q.then(function () {
            if (n === 2 && (got[0] === got[1] || got.indexOf(nums(l.t).join()) >= 0)) return;
            var h = Math.min(l.h, l.b.y1 - l.b.y0), p = h * .3, X = Math.max(0, l.b.x0 - h), Y = Math.max(0, l.b.y0 - p), W = Math.min(c.width - X, l.b.x1 - X + h), Hh = Math.min(c.height - Y, l.b.y1 - Y + p), s = H / h, t = canvas(W * s + 40, Hh * s + 40), x = t.getContext('2d');
            x.fillStyle = '#fff'; x.fillRect(0, 0, t.width, t.height); x.imageSmoothingQuality = 'high'; x.drawImage(c, X, Y, W, Hh, 20, 20, W * s, Hh * s);
            return w.recognize(t, {}, { text: true }).then(function (r) { got.push(nums(r.data.text).join()); });
          });
        });
        q = q.then(function () {
          var mine = nums(l.t).join(), T = months(clean(l.t)), votes = got.filter(function (g) { return g === mine; }).length;
          l.v = [mine].concat(got);
          var D = dates(T, today)[0], wd = weekday(T), seq = function (a) { return got.filter(function (g) { return a.some(function (z) { return (',' + g + ',').indexOf(',' + z + ',') >= 0; }); }).length; };
          if (D && (wd < 0 || dayOf(D.v) === wd)) {
            var y = D.v.slice(0, 4), dd = D.v.slice(8), solid = dd + D.v.slice(5, 7) + y;
            if (votes || got.filter(function (g) { var a = g.split(','); return a.indexOf(dd) >= 0 || a.indexOf(String(+dd)) >= 0; }).length > 1 || seq([+dd + ',' + y, dd + ',' + y, y + ',' + +dd, y + ',' + dd]) || (mine.replace(/,/g, '').indexOf(solid) >= 0 && got.some(function (g) { return g.replace(/,/g, '').indexOf(solid) >= 0; }))) return;   // both agree
          }
          if (wd >= 0) {
            // the printed weekday picks the one day that two of the new readings contain
            var opt = {}, mon = D ? D.v.slice(0, 8) : '', M = T.match(new RegExp(MMON)) || T.match(new RegExp('\\b' + MON + '\\b', 'i')), Y = (T.match(/20[2-4]\d/) || [])[0];
            if (M && Y) mon = dates('1 ' + M[0] + ' ' + Y, today)[0].v.slice(0, 8);
            got.forEach(function (g) {
              var a = g.split(','), seen = {};
              a.forEach(function (n, i) { var v = M && mon && +n > 0 && +n < 32 && n.length < 3 ? iso(+mon.slice(0, 4), +mon.slice(5, 7), +n, today) : (!M && /^20\d\d$/.test(a[i + 2] || '') ? iso(+a[i + 2], +a[i + 1], +n, today) : ''); if (v && dayOf(v) === wd) seen[v] = 1; });
              Object.keys(seen).forEach(function (v) { opt[v] = (opt[v] || 0) + 1; });
            });
            var best = Object.keys(opt).filter(function (v) { return opt[v] > 1; });
            if (best.length === 1 && Object.keys(opt).length === 1) { l.t = clean(l.t).replace(D ? T.slice(D.a, D.b) : M ? new RegExp('(?:\\d{1,2}\\S*\\s+)?' + M[0] + '(?:[-,.\\s]*\\d{1,2}(?!\\d)\\S*)?') : /\d{1,2}\s?[.\/-]\s?\d{1,2}\s?[.\/-]/, ' '); l.t = l.t.replace(/20[2-4]\d/, ' '); l.t = best[0].split('-').reverse().join('.') + ' ' + l.t; return; }
          }
          var most = got.filter(function (g, i) { return g && got.indexOf(g) !== i; })[0];      // two of the new readings agree with each other
          if (most) {
            var a = most.split(','), k = 0, raw = clean(l.t);
            if (a.length === (raw.match(/\d+/g) || []).length) { var u = raw.replace(/\d+/g, function () { return a[k++]; }); if (sound(months(u), today)) { l.t = u; return; } }
          }
          l.no = 1;
        });
      });
      return q.then(function () { return w.setParameters({ tessedit_pageseg_mode: '3' }); }).then(function () { return ls; });
    });
  }
  /* which script is it? a strip of the lines English could not read goes to each reader; only the right one is sure of its letters */
  function strip(page, ls) {
    var pick = (ls || []).filter(function (l) { var w = l.b.x1 - l.b.x0, h = l.b.y1 - l.b.y0; return l.c < 80 && h > 14 && h < 130 && w > h * 3 && w < page.width * .97; }).sort(function (a, b) { return (b.b.x1 - b.b.x0) / b.h - (a.b.x1 - a.b.x0) / a.h; }).slice(0, 4), hang = 0;
    if (pick.length < 2) return { c: page, s: .65, hang: 0 };
    var H = 0, W = 0; pick.forEach(function (l) { W = Math.max(W, l.b.x1 - l.b.x0 + 40); H += l.b.y1 - l.b.y0 + 44; });
    var t = canvas(W, H), x = t.getContext('2d'), y = 0; x.fillStyle = '#fff'; x.fillRect(0, 0, t.width, t.height);
    pick.forEach(function (l) {
      var w = l.b.x1 - l.b.x0 + 24, h = l.b.y1 - l.b.y0 + 16; x.drawImage(page, l.b.x0 - 12, l.b.y0 - 8, w, h, 8, y + 14, w, h);
      // Hindi letters hang from a line drawn along the top of each word
      var p = x.getImageData(8, y + 14, Math.round(w), Math.round(h)), long = 0;
      for (var Y = 0; Y < p.height; Y++) { var run = 0; for (var X = 0; X < p.width; X++) { if (p.data[(Y * p.width + X) * 4] < 140) { if (++run > long) long = run; } else run = 0; } }
      if (long > h * 1.1 && long < w * .8) hang++;
      y += h + 28;
    });
    return { c: t, s: 1, hang: hang / pick.length };
  }
  /* the look of one line of text: which way the strokes run, in small squares, one row per stretch of the line */
  function strokes(src, b) {
    var h = b.y1 - b.y0, w = b.x1 - b.x0, W = Math.min(960, Math.round(w * 40 / h)), out = [];
    if (h < 8 || W < 80) return out;
    var t = canvas(W, 40), x = t.getContext('2d', { willReadFrequently: true }); x.imageSmoothingQuality = 'high'; x.fillStyle = '#fff'; x.fillRect(0, 0, W, 40); x.drawImage(src, b.x0, b.y0, w, h, 0, 0, W, 40);
    var p = x.getImageData(0, 0, W, 40).data, g = new Float32Array(W * 40), i, X, Y;
    for (i = 0; i < g.length; i++) g[i] = p[i * 4] * .3 + p[i * 4 + 1] * .59 + p[i * 4 + 2] * .11;
    for (var at = 0; at + 80 <= W; at += 40) {
      var f = new Float32Array(400), sum = 0;
      for (Y = 1; Y < 39; Y++) for (X = Math.max(1, at); X < Math.min(W - 1, at + 80); X++) {
        i = Y * W + X; var dx = g[i + 1] - g[i - 1], dy = g[i + W] - g[i - W], m = Math.sqrt(dx * dx + dy * dy); if (m < 24) continue;
        var a = (Math.atan2(dy, dx) / Math.PI + 1) * 8 % 8, k = Math.floor(a), r = a - k, c = ((Y >> 3) * 10 + ((X - at) >> 3)) * 8;
        f[c + k] += m * (1 - r); f[c + (k + 1) % 8] += m * r; sum += m;
      }
      if (sum < 25000) continue;                                 // hardly any ink here
      for (i = 0, sum = 0; i < 400; i++) { f[i] = Math.sqrt(f[i]); sum += f[i] * f[i]; }
      sum = 20 / Math.sqrt(sum); for (i = 0; i < 400; i++) f[i] *= sum;
      out.push(f);
    }
    return out;
  }
  /* a small table learnt from many fonts says which script the strokes look like, so only that one is downloaded */
  var SHAPE = null, KEYS = ['ml', 'ta', 'hi', 'te', 'kn', 'en'];
  function shapes() {
    var un = function (q) { var t = atob(q[1]), o = new Float32Array(t.length); for (var i = 0; i < t.length; i++) o[i] = (t.charCodeAt(i) << 24 >> 24) * q[0]; return o; };
    return SHAPE || (SHAPE = fetch(BASE + 'scripts-1.json').then(function (r) { if (!r.ok) throw new Error('shapes'); return r.json(); }).then(function (m) { m.a = un(m.a); m.c = un(m.c); return m; }).catch(function () { SHAPE = null; return null; }));
  }
  function look(page, ls) {
    return shapes().then(function (m) {
      var pick = (ls || []).filter(function (l) { var w = l.b.x1 - l.b.x0, h = l.b.y1 - l.b.y0; return l.c < 85 && h > 14 && h < 150 && w > h * 2 && w < page.width * .97; }).sort(function (a, b) { return (b.b.x1 - b.b.x0) / b.h - (a.b.x1 - a.b.x0) / a.h; }).slice(0, 10);
      if (!m) return null;
      if (!pick.length) return (ls || []).length > 5 ? 'en' : null;      // English could read all of it
      var all6 = 0, sum = { ml: 0, ta: 0, hi: 0, te: 0, kn: 0 }, n = 0;
      pick.forEach(function (l) {
        strokes(page, l.b).forEach(function (f) {
          var h = [], z = [], i, j, v, top = -1e9, all = 0;
          for (j = 0; j < m.h; j++) { v = m.b[j]; for (i = 0; i < 400; i++) v += f[i] * m.a[i * m.h + j]; h.push(v > 0 ? v : 0); }
          for (j = 0; j < 6; j++) { v = m.d[j]; for (i = 0; i < m.h; i++) v += h[i] * m.c[i * 6 + j]; z.push(v); if (v > top) top = v; }
          z = z.map(function (v) { v = Math.exp(v - top); all += v; return v; }).map(function (v) { return v / all; });
          all6++; var own = 1 - z[5]; n += own; for (j = 0; j < 5; j++) sum[KEYS[j]] += z[j];
        });
      });
      if (all6 > 5 && n < all6 * .15) return 'en';
      if (n < 2) return null;
      for (var k in sum) sum[k] /= n;
      return sum;
    }).catch(function () { return null; });
  }
  function script_(page, hint, ls) {
    lo = .5; hi = .74; doing = 'find'; part(0, 'Finding the language of your card…');
    return look(page, ls).then(function (like) { return like === 'en' ? null : script2(page, hint, ls, like); });
  }
  function script2(page, hint, ls, looks) {
    var order = NAT.slice(), first = function (k) { order.sort(function (a, b) { return (b.k === k) - (a.k === k); }); }, st = strip(page, ls);
    var nav = (root.navigator && navigator.languages || []).map(function (l) { return l.slice(0, 2); });
    ['kn', 'te', 'hi', 'ta', 'ml'].forEach(function (k) { if (nav.indexOf(k) >= 0) first(k); });
    if (hint) first(hint);
    if (st.hang >= .5) first('hi');
    if (looks) order.sort(function (a, b) { return looks[b.k] - looks[a.k]; });
    if (looks && looks[order[0].k] > .5) order = order.filter(function (l, i) { return i < 2 || looks[l.k] > .12; });
    root.CardReader.found = (root.CardReader.found || []).concat(Math.round(st.hang * 100), st.s, looks ? order.map(function (l) { return l.k + Math.round(looks[l.k] * 100); }).join(' ') : 'none');
    var t = canvas(st.c.width * st.s, st.c.height * st.s), x = t.getContext('2d'); x.imageSmoothingQuality = 'high'; x.drawImage(st.c, 0, 0, t.width, t.height);
    var tried = [];
    return order.reduce(function (q, l) {
      return q.then(function (got) {
        if (got) return got;
        part(.1, looks && looks[l.k] > .5 ? 'It looks like a ' + NAMES[l.f] + ' card. Getting the ' + NAMES[l.f] + ' letters…' : 'Finding the language of your card…');
        return worker(l.f + '+eng').then(function (w) { return w.recognize(t, { rotateAuto: true }, { text: true, blocks: true }); }).then(function (r) {
          var sure = 0, seen = 0; wordsOf(r.data).forEach(function (w) { var n = (w.text.match(l.u) || []).length; seen += n; if (w.confidence > 75) sure += n; });
          root.CardReader.found.push(l.k, sure, seen);
          if (sure >= 10 && sure > seen * (l.k === 'te' || l.k === 'kn' ? .62 : .45)) return l;      // Telugu and Kannada look alike
          tried.push([sure, l]);
          var k = l.f + '+eng', old = workers[k]; delete workers[k]; if (old) old.then(function (w) { w.terminate(); }).catch(function () {});   // give the memory back
          return null;
        }, function () { return null; });
      });
    }, Promise.resolve(null)).then(function (got) {
      if (got) return got;
      tried.sort(function (a, b) { return b[0] - a[0]; });      // a hard font: take the one that is clearly ahead
      return tried.length && tried[0][0] >= 10 && tried[0][0] > 4 * (tried[1] ? tried[1][0] : 0) ? tried[0][1] : null;
    });
  }
  function read(file, hint, onStep) {
    tell = onStep || null; say(.03, 'Opening your card…'); shapes();
    return open(file).then(function (pages) { return pages.map(flatten); }).then(function (pages) {
      return both(pages, hint).then(function (r) {
        if (score(r.d) >= 4 || pages.length > 1 || r.good > 40) return r;
        // hardly anything readable: the photo may be lying on its side
        say(.5, 'Your photo may be sideways. Turning it around…');
        return both([turn(pages[0], 1)], hint).then(function (a) { return score(a.d) >= 4 ? a : both([turn(pages[0], -1)], hint).then(function (b) { return [r, a, b].sort(function (x, y) { return score(y.d) - score(x.d); })[0]; }); });
      });
    })
    .then(function (r) { root.CardReader.last = r; tell = null; return score(r.d) >= 2 ? { ok: true, data: r.d } : { ok: false }; });
  }
  function turn(c, dir) { var t = canvas(c.height, c.width), x = t.getContext('2d'); x.translate(t.width / 2, t.height / 2); x.rotate(dir * Math.PI / 2); x.drawImage(c, -c.width / 2, -c.height / 2); return t; }
  function both(pages, hint) {
      return pass('eng', pages).then(function (en) {
        var d = en.d;
        var hs = en.lines.filter(function (l) { return l.t.length > 8; }).map(function (l) { return l.h; }).sort(function (a, b) { return a - b; }), med = hs[hs.length >> 1] || 30;
        var odd = en.lines.filter(function (l) { return l.c < 72 && l.h < med * 1.6 && l.h > med * .5 && l.t.length > 3 && !/20\d\d/.test(l.t); }).length;
        if (odd < 2 && d.events.length && d.events.some(function (e) { return e.date && e.venue; })) return en;
        // not a plain English card: find the other script on it and read it again with that as well
        return script_(pages[0], hint, en.lines).then(function (l) {
          if (!l) return en;
          return pass(l.f + '+eng', pages, en.words).then(function (nat) { return score(nat.d) > score(d) || (score(nat.d) === score(d) && nat.good > en.good) ? nat : en; });
        }).catch(function () { return en; });
      });
  }
  root.CardReader = { read: read, parse: parse, warm: function () { worker('eng').catch(function () {}); shapes(); } };
})(typeof window !== 'undefined' ? window : globalThis);
