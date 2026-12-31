/* TheWedLink invite renderer. One renderer powers the live invite, the owner preview,
   the live editor preview and the landing-page demo. */
(function (w, doc) {
  'use strict';

  var FONTS = {
    terra: 'family=DM+Serif+Display:ital@0;1&family=Jost:wght@400;500',
    olive: 'family=Forum&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    indigo: 'family=Marcellus&family=Jost:wght@400;500',
    classic: 'family=Playfair+Display:ital,wght@0,400;0,500;1,400&family=Lora:ital,wght@0,400;0,500;1,400',
    blush: 'family=Corinthia:wght@400;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    lavender: 'family=Great+Vibes&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    mehndi: 'family=Rozha+One&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    mughal: 'family=Cinzel:wght@500;600&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Pinyon+Script',
    bloom: 'family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500',
    lumiere: 'family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500',
    journal: 'family=Allura&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500',
    vogue: 'family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,500;1,6..96,400&family=Jost:wght@300;400;500',
    sage: 'family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Italianno&family=Jost:wght@300;400;500',
    seal: 'family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400',
    ink: 'family=Mrs+Saint+Delafield&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Cormorant+SC:wght@400;500',
    kayal: 'family=Parisienne&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500',
    memoir: 'family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@300;400;500',
    kolam: 'family=Cinzel:wght@400;500&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500',
    kumkum: 'family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500',
    satin: 'family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500',
    rosewood: 'family=Pinyon+Script&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500',
    toile: 'family=Parisienne&family=Jost:wght@300;400;500&family=Cormorant+Garamond:ital,wght@0,500;1,500',
    champagne: 'family=Bodoni+Moda:ital,wght@0,400;0,500;1,400;1,500&family=Jost:wght@300;400;500',
    kasavu: 'family=Great+Vibes&family=Marcellus',
    noor: 'family=Cormorant+Upright:wght@500;600&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Amiri:wght@400;700',
    chapel: 'family=Allura&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    sindoor: 'family=Rozha+One&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    kesar: 'family=Yeseva+One&family=Mukta:wght@400;500;600&family=Noto+Serif+Gurmukhi:wght@600',
    gopuram: 'family=Cinzel+Decorative:wght@400;700&family=Marcellus',
    velvet: 'family=Limelight&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    qamar: 'family=Italianno&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Amiri:wght@400;700',
    grace: 'family=Alex+Brush&family=EB+Garamond:ital,wght@0,400;0,500;1,400',
    marigold: 'family=Yatra+One&family=Mukta:wght@400;500;600',
    nilavu: 'family=Pinyon+Script&family=Cinzel:wght@400;600&family=EB+Garamond:ital,wght@0,400;0,500;1,400',
    mullappoo: 'family=Italiana&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500',
    thamara: 'family=Parisienne&family=Lora:ital,wght@0,400;0,500;1,400',
    mayil: 'family=Rouge+Script&family=EB+Garamond:ital,wght@0,400;0,500;1,400',
    jaipur: 'family=Gloock&family=Lora:ital,wght@0,400;0,500;1,400',
    gulmohar: 'family=Tangerine:wght@700&family=Lora:ital,wght@0,400;0,500;1,400',
    reel: 'family=Bodoni+Moda:ital,wght@0,400;0,500;1,400&family=Jost:wght@300;400;500',
    mono: 'family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500&family=Manrope:wght@300;400;500;600'
  };
  // Opening lines that suit each design when the couple leaves them empty.
  var DEFAULTS = {
    noor: { intro: 'بِسْمِ ٱللَّٰهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ', line: 'request the honour of your presence at their Nikah' },
    qamar: { intro: 'بِسْمِ ٱللَّٰهِ ٱلرَّحْمَٰنِ ٱلرَّحِيمِ', line: 'invite you to celebrate their Nikah' },
    chapel: { intro: 'With joy and the blessings of God', line: 'invite you to celebrate their Holy Matrimony' },
    grace: { intro: 'By the grace of God, two become one', line: 'invite you to witness their Holy Matrimony' },
    kesar: { intro: 'With the blessings of Waheguru', line: 'request your presence at their Anand Karaj' },
    gopuram: { intro: '|| Shree Ganeshaya Namah ||', line: 'invite you to grace their auspicious wedding' },
    sindoor: { intro: '|| Shubh Vivah ||', line: 'invite you to celebrate their wedding' },
    jaipur: { intro: '|| Shubh Vivah ||', line: 'request the pleasure of your company at their wedding' },
    mono: { intro: 'Save the date', line: 'are getting married' },
    reel: { intro: 'A love story', line: 'invite you to the premiere of forever' }
  };
  // Indian scripts: Google serves these with unicode-range, so they only download when the text uses them.
  var SCRIPT_FONTS = 'family=Noto+Serif+Malayalam:wght@400;600&family=Noto+Serif+Devanagari:wght@400;600&family=Noto+Serif+Kannada:wght@400;600&family=Noto+Serif+Tamil:wght@400;600&family=Noto+Serif+Telugu:wght@400;600&family=Noto+Serif+Gurmukhi:wght@400;600&family=Amiri:wght@400;700';

  var LIMITS = {
    free: { events: 1, photos: 1, rsvp: false, music: false, gifts: false, video: false, badge: true },
    standard: { events: 3, photos: 5, rsvp: false, music: false, gifts: false, video: false, badge: true },
    premium: { events: 6, photos: 15, rsvp: true, music: true, gifts: true, video: true, badge: false }
  };
  // turn a pasted YouTube, Vimeo or Google Drive link into its player address
  function videoEmbed(url) {
    url = String(url || '').trim(); var m;
    // YouTube and Vimeo play by themselves (muted, as phones require) and loop; Google Drive shows its play button
    if ((m = /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/.exec(url)))
      return 'https://www.youtube-nocookie.com/embed/' + m[1] + '?autoplay=1&mute=1&loop=1&playlist=' + m[1] + '&rel=0&modestbranding=1&playsinline=1&controls=1';
    if ((m = /vimeo\.com\/(?:video\/)?(\d+)/.exec(url))) return 'https://player.vimeo.com/video/' + m[1] + '?autoplay=1&muted=1&loop=1&playsinline=1';
    if ((m = /drive\.google\.com\/(?:file\/d\/|open\?id=)([\w-]{20,})/.exec(url))) return 'https://drive.google.com/file/d/' + m[1] + '/preview';
    return '';
  }
  // the couple's film playing silently behind the names, in place of the cover photo
  function filmCover(url, title, poster) {
    return '<div class="wl-slides wl-film">' + (poster ? '<img class="on" src="' + esc(poster) + '" alt="">' : '') + '<iframe data-src="' + esc(url.replace('controls=1', 'controls=0')) + '" title="' + esc(title) + ' film" tabindex="-1" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>';
  }
  var VIDEO_TITLE = { prewedding: 'Our pre-wedding film', wishes: 'Wishes from our families', story: 'Our story' };

  /* ---------- language: English, Malayalam, or both ---------- */
  var LANG = 'en';
  var ML = {
    'Celebrations': 'ചടങ്ങുകൾ', 'The celebration': 'ചടങ്ങ്', 'Schedule of events': 'ചടങ്ങുകൾ', 'Location': 'വേദി', 'More venues': 'മറ്റു വേദികൾ', 'Also at': 'മറ്റൊരു വേദി',
    'Directions': 'വഴി കാണുക', 'Add to calendar': 'കലണ്ടറിൽ ചേർക്കുക', 'Open in Maps': 'മാപ്പിൽ തുറക്കുക',
    'Will you join us?': 'നിങ്ങൾ വരുമോ?', 'Confirm your attendance': 'വരവ് അറിയിക്കുക', 'Kindly let us know if you can join us': 'വരുമോ എന്ന് ദയവായി അറിയിക്കുക',
    'Your name': 'നിങ്ങളുടെ പേര്', 'Phone (optional)': 'ഫോൺ (നിർബന്ധമില്ല)', 'Attending': 'വരുന്നുണ്ടോ?', 'Yes, with joy': 'തീർച്ചയായും വരും', "Sorry, can't make it": 'ക്ഷമിക്കണം, വരാൻ കഴിയില്ല',
    'Number of guests': 'എത്ര പേർ വരും', 'A note for the couple (optional)': 'ദമ്പതികൾക്ക് ഒരു സന്ദേശം (നിർബന്ധമില്ല)', 'Send RSVP': 'മറുപടി അയയ്ക്കുക',
    'Which celebrations will you join?': 'ഏതൊക്കെ ചടങ്ങുകൾക്ക് വരും?',
    'Our story': 'ഞങ്ങളുടെ കഥ', 'The couple': 'വധൂവരന്മാർ', 'Good to know': 'അറിയേണ്ട കാര്യങ്ങൾ', 'Where we say yes': 'ഞങ്ങൾ ഒന്നാകുന്നിടം', 'Dress code': 'വസ്ത്രധാരണം', 'Our moments': 'ഞങ്ങളുടെ നിമിഷങ്ങൾ', 'Gift list': 'സമ്മാനപ്പട്ടിക',
    'Days': 'ദിവസം', 'Hours': 'മണിക്കൂർ', 'Minutes': 'മിനിറ്റ്', 'Seconds': 'സെക്കൻഡ്', 'Share this invitation': 'ഈ ക്ഷണം പങ്കിടുക',
    'Us': 'ഞങ്ങൾ', 'Story': 'കഥ', 'Events': 'ചടങ്ങുകൾ', 'Photos': 'ചിത്രങ്ങൾ', 'Film': 'വീഡിയോ', 'Gifts': 'സമ്മാനങ്ങൾ', 'RSVP': 'RSVP',
    'Wedding Day': 'വിവാഹ ദിനം', 'Scroll down': 'താഴേക്ക്', 'warmly invite you': 'നിങ്ങളെ സ്നേഹപൂർവ്വം ക്ഷണിക്കുന്നു', 'The celebration begins in': 'ആഘോഷത്തിന് ഇനി',
    'Tap the seal': 'മുദ്രയിൽ തൊടുക', 'Tap the seal to open': 'തുറക്കാൻ മുദ്രയിൽ തൊടുക', 'The wedding of': 'വിവാഹ ക്ഷണം', 'Introducing': 'പരിചയപ്പെടുത്തുന്നു',
    'are getting married': 'വിവാഹിതരാകുന്നു', 'Scratch to reveal the date': 'തീയതി കാണാൻ ഉരയ്ക്കൂ', 'Our forever begins': 'ഞങ്ങളുടെ പുതിയ ജീവിതം', 'together': 'ഒന്നിച്ച്',
    'Together with their families': 'കുടുംബാംഗങ്ങളോടൊപ്പം', 'invite you to celebrate their wedding': 'അവരുടെ വിവാഹത്തിലേക്ക് നിങ്ങളെ ക്ഷണിക്കുന്നു',
    'Your presence is the blessing we look forward to.': 'നിങ്ങളുടെ സാന്നിധ്യമാണ് ഞങ്ങൾക്കുള്ള അനുഗ്രഹം.'
  };
  var ML_DAYS = ['ഞായർ', 'തിങ്കൾ', 'ചൊവ്വ', 'ബുധൻ', 'വ്യാഴം', 'വെള്ളി', 'ശനി'];
  var ML_MONTHS = ['ജനുവരി', 'ഫെബ്രുവരി', 'മാർച്ച്', 'ഏപ്രിൽ', 'മേയ്', 'ജൂൺ', 'ജൂലൈ', 'ഓഗസ്റ്റ്', 'സെപ്റ്റംബർ', 'ഒക്ടോബർ', 'നവംബർ', 'ഡിസംബർ'];
  // Tamil, Telugu, Hindi and Kannada: the same words as Malayalam above (Dec 2026, native check pending)
  var LD = {"ta": {"t": {"Celebrations": "விழாக்கள்", "The celebration": "விழா", "Schedule of events": "நிகழ்ச்சி நிரல்", "Location": "இடம்", "More venues": "மற்ற இடங்கள்", "Also at": "மேலும்", "Directions": "வழி காட்டு", "Add to calendar": "காலெண்டரில் சேர்", "Open in Maps": "வரைபடத்தில் திற", "Will you join us?": "நீங்கள் வருவீர்களா?", "Confirm your attendance": "வருகையை உறுதிசெய்யுங்கள்", "Kindly let us know if you can join us": "நீங்கள் வர இயலுமா என்று தயவுசெய்து தெரிவியுங்கள்", "Your name": "உங்கள் பெயர்", "Phone (optional)": "தொலைபேசி (விருப்பம்)", "Attending": "வருகிறீர்களா?", "Yes, with joy": "ஆம், மகிழ்ச்சியுடன்", "Sorry, can't make it": "மன்னிக்கவும், வர இயலாது", "Number of guests": "விருந்தினர் எண்ணிக்கை", "A note for the couple (optional)": "மணமக்களுக்கு ஒரு வாழ்த்து (விருப்பம்)", "Send RSVP": "பதில் அனுப்பு", "Which celebrations will you join?": "எந்த விழாக்களுக்கு வருவீர்கள்?", "Our story": "எங்கள் கதை", "The couple": "மணமக்கள்", "Good to know": "தெரிந்துகொள்ள வேண்டியவை", "Where we say yes": "நாங்கள் இணையும் இடம்", "Dress code": "உடை விதிமுறை", "Our moments": "எங்கள் தருணங்கள்", "Gift list": "பரிசுப் பட்டியல்", "Days": "நாட்கள்", "Hours": "மணி", "Minutes": "நிமிடம்", "Seconds": "விநாடி", "Share this invitation": "இந்த அழைப்பைப் பகிருங்கள்", "Us": "நாங்கள்", "Story": "கதை", "Events": "விழாக்கள்", "Photos": "படங்கள்", "Film": "காணொளி", "Gifts": "பரிசுகள்", "RSVP": "RSVP", "Wedding Day": "திருமண நாள்", "Scroll down": "கீழே", "warmly invite you": "உங்களை அன்புடன் அழைக்கிறோம்", "The celebration begins in": "விழா தொடங்க இன்னும்", "Tap the seal": "முத்திரையைத் தொடுங்கள்", "Tap the seal to open": "திறக்க முத்திரையைத் தொடுங்கள்", "The wedding of": "திருமண அழைப்பு", "Introducing": "அறிமுகம்", "are getting married": "திருமணம் செய்துகொள்கிறார்கள்", "Scratch to reveal the date": "தேதியைக் காண சுரண்டவும்", "Our forever begins": "எங்கள் புதிய வாழ்க்கை தொடங்குகிறது", "together": "ஒன்றாக", "Together with their families": "குடும்பத்தினருடன் இணைந்து", "invite you to celebrate their wedding": "தங்கள் திருமணத்திற்கு உங்களை அன்புடன் அழைக்கிறார்கள்", "Your presence is the blessing we look forward to.": "உங்கள் வருகையே எங்களுக்கு ஆசீர்வாதம்."}, "d": ["ஞாயிறு", "திங்கள்", "செவ்வாய்", "புதன்", "வியாழன்", "வெள்ளி", "சனி"], "m": ["ஜனவரி", "பிப்ரவரி", "மார்ச்", "ஏப்ரல்", "மே", "ஜூன்", "ஜூலை", "ஆகஸ்ட்", "செப்டம்பர்", "அக்டோபர்", "நவம்பர்", "டிசம்பர்"], "thx": "நன்றி, {n}. உங்கள் பதில் {a} & {b} அவர்களைச் சென்றடைந்தது."}, "te": {"t": {"Celebrations": "వేడుకలు", "The celebration": "వేడుక", "Schedule of events": "కార్యక్రమాల వివరాలు", "Location": "వేదిక", "More venues": "ఇతర వేదికలు", "Also at": "అలాగే", "Directions": "దారి చూపు", "Add to calendar": "క్యాలెండర్‌లో చేర్చండి", "Open in Maps": "మ్యాప్‌లో తెరవండి", "Will you join us?": "మీరు వస్తారా?", "Confirm your attendance": "మీ రాకను తెలియజేయండి", "Kindly let us know if you can join us": "మీరు రాగలరో దయచేసి తెలియజేయండి", "Your name": "మీ పేరు", "Phone (optional)": "ఫోన్ (ఐచ్ఛికం)", "Attending": "వస్తున్నారా?", "Yes, with joy": "అవును, సంతోషంగా", "Sorry, can't make it": "క్షమించండి, రాలేను", "Number of guests": "అతిథుల సంఖ్య", "A note for the couple (optional)": "వధూవరులకు ఒక సందేశం (ఐచ్ఛికం)", "Send RSVP": "జవాబు పంపండి", "Which celebrations will you join?": "ఏ వేడుకలకు వస్తారు?", "Our story": "మా కథ", "The couple": "వధూవరులు", "Good to know": "తెలుసుకోవలసినవి", "Where we say yes": "మేము ఒక్కటయ్యే చోటు", "Dress code": "దుస్తుల నియమం", "Our moments": "మా క్షణాలు", "Gift list": "కానుకల జాబితా", "Days": "రోజులు", "Hours": "గంటలు", "Minutes": "నిమిషాలు", "Seconds": "సెకన్లు", "Share this invitation": "ఈ ఆహ్వానాన్ని పంచుకోండి", "Us": "మేము", "Story": "కథ", "Events": "వేడుకలు", "Photos": "ఫోటోలు", "Film": "వీడియో", "Gifts": "కానుకలు", "RSVP": "RSVP", "Wedding Day": "పెళ్లి రోజు", "Scroll down": "కిందకు", "warmly invite you": "మిమ్మల్ని సాదరంగా ఆహ్వానిస్తున్నాము", "The celebration begins in": "వేడుక ప్రారంభానికి ఇంకా", "Tap the seal": "ముద్రను తాకండి", "Tap the seal to open": "తెరవడానికి ముద్రను తాకండి", "The wedding of": "వివాహ ఆహ్వానం", "Introducing": "పరిచయం", "are getting married": "వివాహం చేసుకుంటున్నారు", "Scratch to reveal the date": "తేదీ చూడటానికి గీకండి", "Our forever begins": "మా కొత్త జీవితం మొదలవుతోంది", "together": "కలిసి", "Together with their families": "కుటుంబ సభ్యులతో కలిసి", "invite you to celebrate their wedding": "తమ వివాహానికి మిమ్మల్ని సాదరంగా ఆహ్వానిస్తున్నారు", "Your presence is the blessing we look forward to.": "మీ రాకే మాకు ఆశీర్వాదం."}, "d": ["ఆదివారం", "సోమవారం", "మంగళవారం", "బుధవారం", "గురువారం", "శుక్రవారం", "శనివారం"], "m": ["జనవరి", "ఫిబ్రవరి", "మార్చి", "ఏప్రిల్", "మే", "జూన్", "జూలై", "ఆగస్టు", "సెప్టెంబర్", "అక్టోబర్", "నవంబర్", "డిసెంబర్"], "thx": "ధన్యవాదాలు, {n}. మీ జవాబు {a} & {b} గారికి చేరింది."}, "hi": {"t": {"Celebrations": "समारोह", "The celebration": "समारोह", "Schedule of events": "कार्यक्रम", "Location": "स्थान", "More venues": "अन्य स्थान", "Also at": "साथ ही", "Directions": "रास्ता देखें", "Add to calendar": "कैलेंडर में जोड़ें", "Open in Maps": "मैप में खोलें", "Will you join us?": "क्या आप आएँगे?", "Confirm your attendance": "अपनी उपस्थिति बताएँ", "Kindly let us know if you can join us": "कृपया बताएँ कि क्या आप आ सकेंगे", "Your name": "आपका नाम", "Phone (optional)": "फ़ोन (वैकल्पिक)", "Attending": "क्या आप आ रहे हैं?", "Yes, with joy": "हाँ, ख़ुशी से", "Sorry, can't make it": "क्षमा करें, नहीं आ पाएँगे", "Number of guests": "मेहमानों की संख्या", "A note for the couple (optional)": "वर-वधू के लिए संदेश (वैकल्पिक)", "Send RSVP": "जवाब भेजें", "Which celebrations will you join?": "आप किन समारोहों में आएँगे?", "Our story": "हमारी कहानी", "The couple": "वर-वधू", "Good to know": "ज़रूरी जानकारी", "Where we say yes": "जहाँ हम एक होंगे", "Dress code": "ड्रेस कोड", "Our moments": "हमारे पल", "Gift list": "उपहार सूची", "Days": "दिन", "Hours": "घंटे", "Minutes": "मिनट", "Seconds": "सेकंड", "Share this invitation": "यह निमंत्रण साझा करें", "Us": "हम", "Story": "कहानी", "Events": "समारोह", "Photos": "तस्वीरें", "Film": "वीडियो", "Gifts": "उपहार", "RSVP": "RSVP", "Wedding Day": "शुभ विवाह", "Scroll down": "नीचे", "warmly invite you": "आपको सादर आमंत्रित करते हैं", "The celebration begins in": "समारोह शुरू होने में", "Tap the seal": "मुहर को छुएँ", "Tap the seal to open": "खोलने के लिए मुहर को छुएँ", "The wedding of": "शुभ विवाह", "Introducing": "परिचय", "are getting married": "विवाह बंधन में बंधने जा रहे हैं", "Scratch to reveal the date": "तारीख़ देखने के लिए खुरचें", "Our forever begins": "हमारा नया सफ़र शुरू होता है", "together": "साथ", "Together with their families": "अपने परिवारों के साथ", "invite you to celebrate their wedding": "अपने विवाह समारोह में आपको सादर आमंत्रित करते हैं", "Your presence is the blessing we look forward to.": "आपकी उपस्थिति ही हमारा आशीर्वाद है।"}, "d": ["रविवार", "सोमवार", "मंगलवार", "बुधवार", "गुरुवार", "शुक्रवार", "शनिवार"], "m": ["जनवरी", "फ़रवरी", "मार्च", "अप्रैल", "मई", "जून", "जुलाई", "अगस्त", "सितंबर", "अक्टूबर", "नवंबर", "दिसंबर"], "thx": "धन्यवाद, {n}। आपका जवाब {a} और {b} तक पहुँच गया है।"}, "kn": {"t": {"Celebrations": "ಸಮಾರಂಭಗಳು", "The celebration": "ಸಮಾರಂಭ", "Schedule of events": "ಕಾರ್ಯಕ್ರಮಗಳ ವಿವರ", "Location": "ಸ್ಥಳ", "More venues": "ಇತರ ಸ್ಥಳಗಳು", "Also at": "ಹಾಗೆಯೇ", "Directions": "ದಾರಿ ನೋಡಿ", "Add to calendar": "ಕ್ಯಾಲೆಂಡರ್‌ಗೆ ಸೇರಿಸಿ", "Open in Maps": "ನಕ್ಷೆಯಲ್ಲಿ ತೆರೆಯಿರಿ", "Will you join us?": "ನೀವು ಬರುತ್ತೀರಾ?", "Confirm your attendance": "ನಿಮ್ಮ ಆಗಮನವನ್ನು ತಿಳಿಸಿ", "Kindly let us know if you can join us": "ನೀವು ಬರಲು ಸಾಧ್ಯವೇ ಎಂದು ದಯವಿಟ್ಟು ತಿಳಿಸಿ", "Your name": "ನಿಮ್ಮ ಹೆಸರು", "Phone (optional)": "ಫೋನ್ (ಐಚ್ಛಿಕ)", "Attending": "ಬರುತ್ತಿದ್ದೀರಾ?", "Yes, with joy": "ಹೌದು, ಸಂತೋಷದಿಂದ", "Sorry, can't make it": "ಕ್ಷಮಿಸಿ, ಬರಲಾಗುವುದಿಲ್ಲ", "Number of guests": "ಅತಿಥಿಗಳ ಸಂಖ್ಯೆ", "A note for the couple (optional)": "ವಧೂವರರಿಗೆ ಒಂದು ಸಂದೇಶ (ಐಚ್ಛಿಕ)", "Send RSVP": "ಉತ್ತರ ಕಳುಹಿಸಿ", "Which celebrations will you join?": "ಯಾವ ಸಮಾರಂಭಗಳಿಗೆ ಬರುತ್ತೀರಿ?", "Our story": "ನಮ್ಮ ಕಥೆ", "The couple": "ವಧೂವರರು", "Good to know": "ತಿಳಿಯಬೇಕಾದ ವಿಷಯಗಳು", "Where we say yes": "ನಾವು ಒಂದಾಗುವ ಸ್ಥಳ", "Dress code": "ಉಡುಗೆ ನಿಯಮ", "Our moments": "ನಮ್ಮ ಕ್ಷಣಗಳು", "Gift list": "ಉಡುಗೊರೆ ಪಟ್ಟಿ", "Days": "ದಿನಗಳು", "Hours": "ಗಂಟೆಗಳು", "Minutes": "ನಿಮಿಷಗಳು", "Seconds": "ಸೆಕೆಂಡುಗಳು", "Share this invitation": "ಈ ಆಮಂತ್ರಣವನ್ನು ಹಂಚಿಕೊಳ್ಳಿ", "Us": "ನಾವು", "Story": "ಕಥೆ", "Events": "ಸಮಾರಂಭಗಳು", "Photos": "ಫೋಟೋಗಳು", "Film": "ವಿಡಿಯೋ", "Gifts": "ಉಡುಗೊರೆಗಳು", "RSVP": "RSVP", "Wedding Day": "ಮದುವೆಯ ದಿನ", "Scroll down": "ಕೆಳಗೆ", "warmly invite you": "ನಿಮ್ಮನ್ನು ಆದರದಿಂದ ಆಹ್ವಾನಿಸುತ್ತೇವೆ", "The celebration begins in": "ಸಮಾರಂಭ ಆರಂಭಕ್ಕೆ ಇನ್ನು", "Tap the seal": "ಮುದ್ರೆಯನ್ನು ಮುಟ್ಟಿ", "Tap the seal to open": "ತೆರೆಯಲು ಮುದ್ರೆಯನ್ನು ಮುಟ್ಟಿ", "The wedding of": "ವಿವಾಹ ಆಮಂತ್ರಣ", "Introducing": "ಪರಿಚಯ", "are getting married": "ವಿವಾಹವಾಗುತ್ತಿದ್ದಾರೆ", "Scratch to reveal the date": "ದಿನಾಂಕ ನೋಡಲು ಕೆರೆಯಿರಿ", "Our forever begins": "ನಮ್ಮ ಹೊಸ ಜೀವನ ಆರಂಭವಾಗುತ್ತಿದೆ", "together": "ಜೊತೆಯಾಗಿ", "Together with their families": "ಕುಟುಂಬದವರೊಂದಿಗೆ", "invite you to celebrate their wedding": "ತಮ್ಮ ವಿವಾಹಕ್ಕೆ ನಿಮ್ಮನ್ನು ಆದರದಿಂದ ಆಹ್ವಾನಿಸುತ್ತಾರೆ", "Your presence is the blessing we look forward to.": "ನಿಮ್ಮ ಆಗಮನವೇ ನಮಗೆ ಆಶೀರ್ವಾದ."}, "d": ["ಭಾನುವಾರ", "ಸೋಮವಾರ", "ಮಂಗಳವಾರ", "ಬುಧವಾರ", "ಗುರುವಾರ", "ಶುಕ್ರವಾರ", "ಶನಿವಾರ"], "m": ["ಜನವರಿ", "ಫೆಬ್ರವರಿ", "ಮಾರ್ಚ್", "ಏಪ್ರಿಲ್", "ಮೇ", "ಜೂನ್", "ಜುಲೈ", "ಆಗಸ್ಟ್", "ಸೆಪ್ಟೆಂಬರ್", "ಅಕ್ಟೋಬರ್", "ನವೆಂಬರ್", "ಡಿಸೆಂಬರ್"], "thx": "ಧನ್ಯವಾದಗಳು, {n}. ನಿಮ್ಮ ಉತ್ತರ {a} ಮತ್ತು {b} ಅವರಿಗೆ ತಲುಪಿದೆ."}};
  var ML_ML = ML, ML_ML_DAYS = ML_DAYS, ML_ML_MONTHS = ML_MONTHS, L2 = 'ml';
  var L2_FONT = { ml: 'Noto+Serif+Malayalam', ta: 'Noto+Serif+Tamil', te: 'Noto+Serif+Telugu', hi: 'Noto+Serif+Devanagari', kn: 'Noto+Serif+Kannada' };
  // the stored value: en, ml, both (English + Malayalam), ta / te / hi / kn (that language), both-ta / both-te / ... (English + it)
  function setLang(raw) {
    var m = /^(?:(both)-)?(ta|te|hi|kn|ml)$/.exec(raw || ''), lang = 'en', code = 'ml';
    if (raw === 'ml' || raw === 'both') lang = raw;
    else if (m) { lang = m[1] ? 'both' : 'ml'; code = m[2]; }
    L2 = code;
    if (code === 'ml') { ML = ML_ML; ML_DAYS = ML_ML_DAYS; ML_MONTHS = ML_ML_MONTHS; }
    else { ML = LD[code].t; ML_DAYS = LD[code].d; ML_MONTHS = LD[code].m; }
    LANG = lang;
    return lang;
  }
  // headings: Malayalam alone, or English with Malayalam beneath
  function TH(en) { var m = ML[en]; if (LANG === 'ml' && m) return m; if (LANG === 'both' && m && m !== en) return en + '<span class="wl-ml">' + m + '</span>'; return en; }
  // buttons and short words: one language (Malayalam only when chosen alone)
  function TB(en) { return LANG === 'ml' && ML[en] ? ML[en] : en; }
  // form labels: both languages side by side when chosen
  function TL(en) { var m = ML[en]; if (LANG === 'ml' && m) return m; if (LANG === 'both' && m && m !== en) return en + ' · ' + m; return en; }
  var DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

  function loadFont(q) {
    var id = 'wlf-' + q.replace(/[^a-z]/gi, '').slice(0, 40);
    if (doc.getElementById(id)) return;
    var l = doc.createElement('link');
    l.id = id; l.rel = 'stylesheet';
    l.href = 'https://fonts.googleapis.com/css2?' + q + '&display=swap';
    doc.head.appendChild(l);
  }

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function nl2br(s) { return esc(s).replace(/\n/g, '<br>'); }

  function parts(dateStr) {
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(dateStr || '');
    if (!m) return null;
    var d = new Date(Date.UTC(+m[1], +m[2] - 1, +m[3]));
    return { y: +m[1], mo: +m[2] - 1, d: +m[3], wd: d.getUTCDay() };
  }
  function longDate(s) { var p = parts(s); if (!p) return ''; return LANG === 'ml' ? p.d + ' ' + ML_MONTHS[p.mo] + ' ' + p.y + ', ' + ML_DAYS[p.wd] : DAYS[p.wd] + ', ' + p.d + ' ' + MONTHS[p.mo] + ' ' + p.y; }
  function time12(t) {
    var m = /^(\d{1,2}):(\d{2})/.exec(t || '');
    if (!m) return '';
    var h = +m[1], ap = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return h + ':' + m[2] + ' ' + ap;
  }
  function startOf(ev) {
    if (!parts(ev.date)) return null;
    var t = /^\d{1,2}:\d{2}$/.test(ev.time || '') ? ev.time : '09:00';
    if (t.length === 4) t = '0' + t;
    return new Date(ev.date + 'T' + t + ':00+05:30');
  }
  function utcStamp(d) { return d.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, ''); }
  function calLink(ev, title) {
    var s = startOf(ev); if (!s) return '#';
    var e = new Date(s.getTime() + 3 * 3600 * 1000);
    var loc = [ev.venue, ev.address].filter(Boolean).join(', ');
    return 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' + encodeURIComponent((ev.name || 'Wedding') + ': ' + title) +
      '&dates=' + utcStamp(s) + '/' + utcStamp(e) + '&location=' + encodeURIComponent(loc) +
      '&details=' + encodeURIComponent('Invitation: ' + location.href);
  }
  function mapLink(ev) {
    if (ev.map && /^https?:\/\//i.test(ev.map)) return ev.map;
    var q = [ev.venue, ev.address].filter(Boolean).join(', ');
    return q ? 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(q) : '';
  }
  function initial(n) { var s = String(n || '').trim(); return s ? Array.from(s)[0].toUpperCase() : ''; }

  function rng(seed) { // mulberry32
    return function () {
      seed |= 0; seed = seed + 0x6D2B79F5 | 0;
      var t = Math.imul(seed ^ seed >>> 15, 1 | seed);
      t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
      return ((t ^ t >>> 14) >>> 0) / 4294967296;
    };
  }
  function f1(n) { return Math.round(n * 10) / 10; }

  /* ---------------- ornaments ---------------- */

  function mandala(c) {
    var s = '', rings = [[16, 8, 22, 9], [42, 12, 30, 11], [76, 16, 34, 11], [114, 24, 30, 8], [148, 32, 26, 6]];
    rings.forEach(function (r) {
      for (var i = 0; i < r[1]; i++) {
        s += '<path transform="rotate(' + f1(i * 360 / r[1]) + ')" d="M0,' + (-r[0]) + ' Q' + r[3] + ',' + (-(r[0] + r[2] / 2)) + ' 0,' + (-(r[0] + r[2])) + ' Q' + (-r[3]) + ',' + (-(r[0] + r[2] / 2)) + ' 0,' + (-r[0]) + 'Z"/>';
      }
      s += '<circle r="' + r[0] + '"/>';
    });
    var dots = '';
    for (var i = 0; i < 56; i++) {
      var a = i * Math.PI * 2 / 56;
      dots += '<circle cx="' + f1(184 * Math.cos(a)) + '" cy="' + f1(184 * Math.sin(a)) + '" r="2.4"/>';
    }
    return '<svg class="wl-mandala" viewBox="-200 -200 400 400" aria-hidden="true"><g fill="none" stroke="' + c + '" stroke-width="1.1">' + s +
      '<circle r="176"/><circle r="192"/></g><g fill="' + c + '">' + dots + '</g></svg>';
  }

  function marigoldFlower(x, y, r, a, b) {
    var s = '<g transform="translate(' + f1(x) + ',' + f1(y) + ')"><circle r="' + f1(r) + '" fill="' + a + '"/>';
    for (var i = 0; i < 10; i++) {
      var t = i * Math.PI / 5;
      s += '<circle cx="' + f1(Math.cos(t) * r * 0.78) + '" cy="' + f1(Math.sin(t) * r * 0.78) + '" r="' + f1(r * 0.36) + '" fill="' + a + '"/>';
    }
    return s + '<circle r="' + f1(r * 0.66) + '" fill="' + b + '"/><circle r="' + f1(r * 0.3) + '" fill="' + a + '" opacity=".9"/></g>';
  }
  function mangoLeaf(x, y, rot, len) {
    return '<g transform="translate(' + f1(x) + ',' + f1(y) + ') rotate(' + f1(rot) + ')"><path d="M0,0 C' + f1(len * .2) + ',' + f1(len * .25) + ' ' + f1(len * .22) + ',' + f1(len * .7) + ' 0,' + len +
      ' C' + f1(-len * .22) + ',' + f1(len * .7) + ' ' + f1(-len * .2) + ',' + f1(len * .25) + ' 0,0Z" fill="#2F7D3A"/><path d="M0,2 L0,' + (len - 3) + '" stroke="#9BC48A" stroke-width=".8"/></g>';
  }
  function toran() {
    var W = 400, s = '', R = rng(7), i, x;
    s += '<path d="M0,5 L400,5" stroke="#8A5A1F" stroke-width="2"/>';
    for (x = 6; x < W; x += 15) s += mangoLeaf(x, 5, (R() - .5) * 14, 26 + R() * 8);
    var swags = 4, sw = W / swags;
    for (i = 0; i < swags; i++) {
      var x0 = i * sw, x1 = x0 + sw, xm = (x0 + x1) / 2, sag = 50;
      for (var k = 0; k <= 11; k++) {
        var t = k / 11, mt = 1 - t;
        var px = mt * mt * x0 + 2 * mt * t * xm + t * t * x1;
        var py = mt * mt * 30 + 2 * mt * t * (30 + sag * 2) + t * t * 30;
        s += marigoldFlower(px, py, 8.4, k % 2 ? '#F7B500' : '#F07B0A', k % 2 ? '#FFD84D' : '#FFA531');
      }
    }
    for (i = 0; i <= swags; i++) {
      x = i * sw; if (x === 0) x = 8; if (x === W) x = W - 8;
      for (var j = 0; j < 6; j++) s += marigoldFlower(x, 34 + j * 13, 7, j % 2 ? '#F07B0A' : '#F7B500', j % 2 ? '#FFA531' : '#FFD84D');
      s += mangoLeaf(x, 108, 0, 18);
    }
    return '<svg class="wl-toran" viewBox="0 0 400 136" preserveAspectRatio="xMidYMin meet" aria-hidden="true">' + s + '</svg>';
  }

  function jasmine(len, seed, flip) {
    var R = rng(seed), s = '', path = 'M20,0', y;
    for (y = 0; y <= len; y += 8) path += ' L' + f1(20 + Math.sin(y / 38) * 5) + ',' + y;
    s += '<path d="' + path + '" fill="none" stroke="#6E9C78" stroke-width="1"/>';
    for (y = 10; y <= len; y += 12) {
      var cx = 20 + Math.sin(y / 38) * 5, rot = R() * 72;
      if (R() < .2) {
        s += '<ellipse cx="' + f1(cx + (R() < .5 ? -5 : 5)) + '" cy="' + y + '" rx="2.2" ry="4.6" fill="#FFFFFF" stroke="#CFE0D3" stroke-width=".8" transform="rotate(' + f1((R() - .5) * 60) + ' ' + f1(cx) + ' ' + y + ')"/>';
        continue;
      }
      s += '<g transform="translate(' + f1(cx) + ',' + y + ') rotate(' + f1(rot) + ')">';
      for (var p = 0; p < 5; p++) s += '<ellipse cx="0" cy="-5.2" rx="3.6" ry="5.8" fill="#FFFFFF" stroke="#C6D9CB" stroke-width=".8" transform="rotate(' + (p * 72) + ')"/>';
      s += '<circle r="2" fill="#E2C95E"/></g>';
      if (R() < .35) s += '<path d="M' + f1(cx) + ',' + y + ' q' + (R() < .5 ? -9 : 9) + ',4 ' + (R() < .5 ? -12 : 12) + ',12" fill="none" stroke="#7FAF88" stroke-width="2.2" stroke-linecap="round"/>';
    }
    return '<svg class="wl-jasmine' + (flip ? ' r' : ' l') + '" viewBox="0 0 40 ' + (len + 8) + '" aria-hidden="true">' + s + '</svg>';
  }

  function lotus(cls) {
    function petal(rot, len, wd, fill) {
      return '<path transform="rotate(' + rot + ')" d="M0,0 C' + wd + ',' + f1(-len * .3) + ' ' + f1(wd * .6) + ',' + f1(-len * .86) + ' 0,' + (-len) +
        ' C' + f1(-wd * .6) + ',' + f1(-len * .86) + ' ' + (-wd) + ',' + f1(-len * .3) + ' 0,0Z" fill="' + fill + '"/>';
    }
    var s = '<defs><linearGradient id="wlLg" x1="0" y1="1" x2="0" y2="0"><stop offset="0" stop-color="#F3B3C1"/><stop offset="1" stop-color="#FDE8EC"/></linearGradient></defs>';
    s += '<g stroke="#B5546B" stroke-width="1.2" transform="translate(0,-6)">';
    [[-74, 52, 18], [74, 52, 18], [-50, 70, 20], [50, 70, 20], [-24, 86, 21], [24, 86, 21], [0, 96, 22]].forEach(function (p) { s += petal(p[0], p[1], p[2], 'url(#wlLg)'); });
    s += '</g><path d="M-112,0 Q-56,-10 0,0 T112,0" fill="none" stroke="#B5546B" stroke-width="1.2"/><path d="M-84,9 Q-42,1 0,9 T84,9" fill="none" stroke="#D88A9C" stroke-width="1"/>';
    return '<svg class="' + (cls || 'wl-lotus') + '" viewBox="-120 -110 240 124" aria-hidden="true">' + s + '</svg>';
  }

  function night(seed) {
    var R = rng(seed), s = '';
    for (var i = 0; i < 70; i++) {
      s += '<circle class="' + (i % 5 === 0 ? 'tw' : '') + '" style="animation-delay:' + f1(R() * 4) + 's" cx="' + f1(R() * 400) + '" cy="' + f1(R() * 640) + '" r="' + f1(.5 + R() * 1.3) + '"/>';
    }
    return '<svg class="wl-stars" viewBox="0 0 400 640" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g fill="#F6E7B8">' + s + '</g></svg>';
  }
  function diyas() {
    function diya(x, drop) {
      return '<g transform="translate(' + x + ',0)"><path d="M0,0 L0,' + drop + '" stroke="#C9A65A" stroke-width=".8"/>' +
        '<g transform="translate(0,' + drop + ')"><path d="M-12,2 L-8,2 L-6,-2 L6,-2 L8,2 L12,2 Q8,8 0,9 Q-8,8 -12,2Z" fill="#C98B2C"/>' +
        '<path d="M-14,2 Q0,12 14,2" fill="none" stroke="#E8C77A" stroke-width="1"/>' +
        '<circle cy="-8" r="9" fill="url(#wlGlow)"/><path d="M0,-15 C3,-10 3,-6 0,-3 C-3,-6 -3,-10 0,-15Z" fill="#FFD36B"/></g></g>';
    }
    return '<svg class="wl-diyas" viewBox="0 0 400 130" preserveAspectRatio="xMidYMin meet" aria-hidden="true"><defs><radialGradient id="wlGlow"><stop offset="0" stop-color="#FFE7A3" stop-opacity=".9"/><stop offset="1" stop-color="#FFB547" stop-opacity="0"/></radialGradient></defs>' +
      diya(48, 64) + diya(120, 100) + diya(280, 100) + diya(352, 64) + '</svg>';
  }
  function moon() {
    return '<svg class="wl-moon" viewBox="0 0 60 60" aria-hidden="true"><path d="M38,4 A27,27 0 1,0 56,40 A22,22 0 1,1 38,4Z" fill="#F6E7B8"/></svg>';
  }
  function lamp() {
    var flames = '';
    [18, 29, 40, 51, 62].forEach(function (x, i) {
      var y = i === 2 ? 34 : 38;
      flames += '<circle cx="' + x + '" cy="' + (y - 4) + '" r="6" fill="url(#wlLampGlow)"/><path d="M' + x + ',' + (y - 11) + ' C' + (x + 3) + ',' + (y - 6) + ' ' + (x + 3) + ',' + (y - 2) + ' ' + x + ',' + y + ' C' + (x - 3) + ',' + (y - 2) + ' ' + (x - 3) + ',' + (y - 6) + ' ' + x + ',' + (y - 11) + 'Z" fill="#F9B233"/>';
    });
    return '<svg class="wl-lamp" viewBox="0 0 80 150" aria-hidden="true"><defs><linearGradient id="wlBrass" x1="0" x2="1"><stop offset="0" stop-color="#9C7A22"/><stop offset=".5" stop-color="#E9C766"/><stop offset="1" stop-color="#9C7A22"/></linearGradient><radialGradient id="wlLampGlow"><stop offset="0" stop-color="#FFE6A0" stop-opacity=".95"/><stop offset="1" stop-color="#FFC24D" stop-opacity="0"/></radialGradient></defs>' +
      flames +
      '<g fill="url(#wlBrass)"><path d="M10,40 Q40,56 70,40 L66,46 Q40,60 14,46Z"/><rect x="36" y="18" width="8" height="22" rx="2"/><path d="M34,18 Q40,6 46,18Z"/><circle cx="40" cy="7" r="3"/>' +
      '<rect x="37" y="54" width="6" height="58" rx="2"/><ellipse cx="40" cy="70" rx="7" ry="3"/><ellipse cx="40" cy="88" rx="8" ry="3.4"/><ellipse cx="40" cy="104" rx="9" ry="3.6"/>' +
      '<path d="M24,140 Q26,118 40,112 Q54,118 56,140Z"/><ellipse cx="40" cy="141" rx="24" ry="5"/></g></svg>';
  }
  function kasavuBand() {
    return '<svg class="wl-band" width="100%" height="26" aria-hidden="true"><defs><pattern id="wlKb" width="16" height="26" patternUnits="userSpaceOnUse">' +
      '<rect width="16" height="4" fill="url(#wlFoil)"/><rect y="6" width="16" height="1" fill="url(#wlFoil)"/><path d="M0,22 L8,10 L16,22Z" fill="url(#wlFoil)"/><circle cx="8" cy="17" r="1.6" fill="#FBF7EC"/><rect y="23" width="16" height="2" fill="url(#wlFoil)"/></pattern></defs>' +
      '<rect width="100%" height="26" fill="url(#wlKb)"/></svg>';
  }

  // the little ornament in the middle of each design's divider
  var MOTIF = {
    kolam: '<path d="M0,-7 C5,-7 7,-5 7,0 C7,5 5,7 0,7 C-5,7 -7,5 -7,0 C-7,-5 -5,-7 0,-7Z M0,-7 L7,0 L0,7 L-7,0Z" fill="none" stroke-width=".9"/><circle r="1.3"/>',
    blush: '<circle r="4"/><circle cx="-5" cy="2" r="2.6" opacity=".6"/><circle cx="5" cy="2" r="2.6" opacity=".6"/>',
    champagne: '<circle r="2.4"/><circle cx="-6" cy="-3" r="1.6"/><circle cx="6" cy="-4" r="1.2"/><circle cx="-2" cy="-7" r="1"/>',
    kasavu: '<path d="M0,-8 C3,-4 3,0 0,2 C-3,0 -3,-4 0,-8Z"/><rect x="-6" y="3" width="12" height="2" rx="1"/>',
    noor: '<path d="M0,-8 L2.3,-2.3 L8,0 L2.3,2.3 L0,8 L-2.3,2.3 L-8,0 L-2.3,-2.3Z"/><path d="M-5.7,-5.7 L0,-3 L5.7,-5.7 L3,0 L5.7,5.7 L0,3 L-5.7,5.7 L-3,0Z" opacity=".55"/>',
    sindoor: '<circle r="3"/><g opacity=".7"><ellipse rx="2" ry="5" cy="-7"/><ellipse rx="2" ry="5" cy="7"/><ellipse rx="5" ry="2" cx="-7"/><ellipse rx="5" ry="2" cx="7"/></g>',
    kesar: '<path d="M0,-7 L7,0 L0,7 L-7,0Z"/><path d="M0,-3 L3,0 L0,3 L-3,0Z" fill="#fff"/>',
    grace: '<path d="M-1,6 C-8,2 -9,-4 -3,-7 C-4,-2 -2,2 -1,6Z"/><path d="M1,6 C8,2 9,-4 3,-7 C4,-2 2,2 1,6Z"/>',
    marigold: '<circle r="5"/><circle r="7.5" fill="none" stroke-width="2" stroke-dasharray="2 1.6"/>',
    nilavu: '<path d="M2,-7 A7,7 0 1,0 7,3 A5.5,5.5 0 1,1 2,-7Z"/>',
    mullappoo: '<g><ellipse rx="1.9" ry="4.6" cy="-4.4"/><ellipse rx="1.9" ry="4.6" cy="-4.4" transform="rotate(72)"/><ellipse rx="1.9" ry="4.6" cy="-4.4" transform="rotate(144)"/><ellipse rx="1.9" ry="4.6" cy="-4.4" transform="rotate(216)"/><ellipse rx="1.9" ry="4.6" cy="-4.4" transform="rotate(288)"/></g>',
    thamara: '<path d="M0,-8 C3,-4 3,2 0,5 C-3,2 -3,-4 0,-8Z"/><path d="M0,5 C-4,4 -8,0 -8,-4 C-4,-3 -2,0 0,5Z M0,5 C4,4 8,0 8,-4 C4,-3 2,0 0,5Z" opacity=".7"/>',
    lavender: '<path d="M0,8 V-8" stroke-width="1.2"/><ellipse cx="-2" cy="-5" rx="1.6" ry="2.4"/><ellipse cx="2" cy="-2" rx="1.6" ry="2.4"/><ellipse cx="-2" cy="1" rx="1.6" ry="2.4"/>',
    mehndi: '<path d="M2,7 C-6,7 -7,-3 -1,-6 C4,-8 7,-3 4,0 C2,2 -2,0 0,-2 C1,3 6,3 2,7Z"/>',
    gulmohar: '<g><ellipse rx="2.4" ry="4.4" cy="-4.4"/><ellipse rx="2.4" ry="4.4" cy="-4.4" transform="rotate(72)"/><ellipse rx="2.4" ry="4.4" cy="-4.4" transform="rotate(144)"/><ellipse rx="2.4" ry="4.4" cy="-4.4" transform="rotate(216)"/><ellipse rx="2.4" ry="4.4" cy="-4.4" transform="rotate(288)" fill="#F2C14E"/></g>',
    bloom: '<circle r="4.5"/><circle r="2.5" fill="#fff" opacity=".5"/><path d="M-5,4 C-9,6 -10,2 -8,1Z M5,4 C9,6 10,2 8,1Z" opacity=".6"/>',
    mughal: '<path d="M-6,6 V-1 C-6,-5 -2,-6 0,-9 C2,-6 6,-5 6,-1 V6Z"/>',
    lumiere: '<circle r="2.6"/><g stroke-width="1.2"><path d="M0,-8 V-5 M0,5 V8 M-8,0 H-5 M5,0 H8 M-5.6,-5.6 L-3.6,-3.6 M3.6,3.6 L5.6,5.6 M-5.6,5.6 L-3.6,3.6 M3.6,-3.6 L5.6,-5.6"/></g>',
    journal: '<path d="M0,6 C-9,0 -6,-8 0,-3.5 C6,-8 9,0 0,6Z" fill="none" stroke-width="1.4"/>',
    vogue: '<rect x="-9" y="-1.5" width="18" height="3"/>',
    sage: '<path d="M-8,4 C-2,2 2,-2 8,-4" fill="none" stroke-width="1.1"/><ellipse cx="-3" cy="0" rx="3" ry="1.4" transform="rotate(-50 -3 0)"/><ellipse cx="3" cy="-3" rx="3" ry="1.4" transform="rotate(40 3 -3)"/>',
    kayal: '<path d="M0,6 C-9,0 -6,-8 0,-3.5 C6,-8 9,0 0,6Z"/>',
    satin: '<circle r="4"/><circle r="1.6" fill="#fff" opacity=".6"/>',
    kumkum: '<path d="M0,6 C-5,1 -5,-4 0,-8 C5,-4 5,1 0,6Z"/>',
    rosewood: '<circle r="6.5"/><path d="M-3,0 A3,3 0 1 1 3,0 A3,3 0 1 1 -3,0" fill="none" stroke="#F3D9B0" stroke-width=".9"/>',
    seal: '<circle r="6.5"/><circle r="4.2" fill="none" stroke="#fff" stroke-width=".8" opacity=".6"/>',
    ink: '<path d="M0,6 C-9,0 -6,-8 0,-3.5 C6,-8 9,0 0,6Z"/>',
    toile: '<path d="M0,0 C-6,-6 -9,-1 -8,2 C-6,4 -3,2 0,0Z M0,0 C6,-6 9,-1 8,2 C6,4 3,2 0,0Z M0,0 L-3,7 M0,0 L3,7" stroke-width="1.1"/>',
    velvet: '<path d="M0,6 L-8,-4 A10,10 0 0 1 8,-4Z"/><path d="M0,6 L-4,-6 M0,6 L0,-7 M0,6 L4,-6" stroke="#fff" stroke-width=".6" opacity=".5"/>',
    gopuram: '<path d="M-5,4 C-5,-3 -3,-6 0,-6 C3,-6 5,-3 5,4 L7,6 H-7Z"/><circle cy="7.5" r="1.6"/>',
    mayil: '<ellipse rx="5" ry="7"/><ellipse rx="3" ry="4.6" fill="#0F9AA0"/><ellipse rx="1.5" ry="2.4" fill="#173E8C"/>',
    qamar: '<rect x="-3.5" y="-5" width="7" height="9" rx="2"/><path d="M0,-5 V-9 M-4.5,-5 H4.5 M-3,4 L0,8 L3,4" stroke-width="1"/>',
    chapel: '<rect x="-1.2" y="-8" width="2.4" height="16"/><rect x="-5" y="-4" width="10" height="2.4"/>',
    jaipur: '<path d="M-6,7 V-1 C-6,-4 -4,-5 -3,-6 C-1,-6 0,-8 0,-9 C0,-8 1,-6 3,-6 C4,-5 6,-4 6,-1 V7Z" fill="none" stroke-width="1.3"/>',
    mono: '<circle r="2.2"/>',
    reel: '<rect x="-7" y="-5" width="14" height="10" rx="1.5" fill="none" stroke-width="1.2"/><path d="M-2,-2.6 L3,0 L-2,2.6Z"/>'
  };
  function divider(theme) {
    var c = theme === 'kolam' ? '#B8862F' : theme === 'memoir' ? '#B08A5A' : theme === 'reel' ? '#D9B76A' : theme === 'mono' ? '#1A1A1A' : theme === 'marigold' ? '#E0700A' : theme === 'mullappoo' ? '#5D8B69' : theme === 'thamara' ? '#B5546B' : theme === 'classic' ? '#2B2B2B' : theme === 'terra' ? '#B5583A' : theme === 'olive' ? '#6B7A45' : theme === 'indigo' ? '#2E3F8F' : theme === 'blush' ? '#C27A86' : theme === 'lavender' ? '#8C78B4' : theme === 'mehndi' ? '#C9A24A' : theme === 'bloom' ? '#C27A86' : theme === 'sage' ? '#6B7A55' : theme === 'seal' ? '#A88A5E' : theme === 'rosewood' ? '#7A1F2E' : theme === 'kayal' ? '#2F5D9A' : theme === 'satin' ? '#B07A82' : theme === 'kumkum' ? '#B8913F' : theme === 'ink' ? '#5A2E2A' : theme === 'toile' ? '#2F4A7A' : foil(theme);
    return '<svg class="wl-div" viewBox="0 0 200 20" aria-hidden="true"><rect x="10" y="9.5" width="72" height="1" fill="' + c + '"/><rect x="118" y="9.5" width="72" height="1" fill="' + c + '"/>' +
      '<g fill="' + c + '" stroke="' + c + '" stroke-width="0" transform="translate(100,10)">' + (MOTIF[theme] ? '<g stroke-linecap="round">' + MOTIF[theme] + '</g><circle cx="-14" r="1.4"/><circle cx="14" r="1.4"/>' : '<path d="M0,-8 L4,0 L0,8 L-4,0Z"/><circle cx="-11" r="2"/><circle cx="11" r="2"/><circle cx="-18" r="1.2"/><circle cx="18" r="1.2"/>') + '</g></svg>';
  }

  /* ---------- foil + new ornaments ---------- */
  var DEFS = '<svg class="wl-defs" width="0" height="0" aria-hidden="true" focusable="false"><defs>' +
    '<linearGradient id="wlFoil" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#9A7425"/><stop offset=".28" stop-color="#F4DE95"/><stop offset=".5" stop-color="#B8902F"/><stop offset=".74" stop-color="#FFF0C2"/><stop offset="1" stop-color="#A07A22"/></linearGradient>' +
    '<linearGradient id="wlFoilD" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6E5212"/><stop offset=".3" stop-color="#C9A44A"/><stop offset=".52" stop-color="#84651A"/><stop offset=".76" stop-color="#DDBB66"/><stop offset="1" stop-color="#6E5212"/></linearGradient>' +
    '<linearGradient id="wlSilver" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#5F7184"/><stop offset=".3" stop-color="#C9D3DD"/><stop offset=".55" stop-color="#7C8C9C"/><stop offset=".78" stop-color="#E6ECF1"/><stop offset="1" stop-color="#5F7184"/></linearGradient>' +
    '<radialGradient id="wlBokeh"><stop offset="0" stop-color="#FFF3CF" stop-opacity=".95"/><stop offset=".6" stop-color="#E9C978" stop-opacity=".55"/><stop offset="1" stop-color="#C9A24A" stop-opacity="0"/></radialGradient>' +
    '<radialGradient id="wlLampIn"><stop offset="0" stop-color="#FFF4C4"/><stop offset=".7" stop-color="#FFC75A"/><stop offset="1" stop-color="#E08A1E"/></radialGradient>' +
    '</defs></svg>';

  var LIGHT = { terra: 1, olive: 1, indigo: 1, mono: 1, lavender: 1, mughal: 1, bloom: 1, lumiere: 1, journal: 1, vogue: 1, sage: 1, seal: 1, rosewood: 1, kayal: 1, satin: 1, kumkum: 1, kolam: 1, memoir: 1, ink: 1, toile: 1, classic: 1, blush: 1, kasavu: 1, champagne: 1, chapel: 1, jaipur: 1, gulmohar: 1, grace: 1, mullappoo: 1, thamara: 1, marigold: 1 };
  function foil(theme) { return theme === 'grace' ? 'url(#wlSilver)' : (LIGHT[theme] ? 'url(#wlFoilD)' : 'url(#wlFoil)'); }

  function bokeh(seed, n, w, h) {
    var R = rng(seed), s = '';
    for (var i = 0; i < n; i++) {
      var r = 2 + R() * (i % 6 === 0 ? 16 : 6);
      s += '<circle cx="' + f1(R() * w) + '" cy="' + f1(R() * h) + '" r="' + f1(r) + '" fill="url(#wlBokeh)" opacity="' + f1(.35 + R() * .6) + '"/>';
    }
    return '<svg class="wl-bokeh" viewBox="0 0 ' + w + ' ' + h + '" preserveAspectRatio="xMidYMid slice" aria-hidden="true">' + s + '</svg>';
  }
  function cornerFrame(fill) {
    var c = '<path d="M0,26 L0,0 L26,0" fill="none" stroke="' + fill + '" stroke-width="1.6"/><path d="M8,30 L8,8 L30,8" fill="none" stroke="' + fill + '" stroke-width=".8"/><rect x="-3" y="-3" width="6" height="6" transform="rotate(45)" fill="' + fill + '"/>';
    return '<div class="wl-frame"><svg class="tl" viewBox="-4 -4 40 40">' + c + '</svg><svg class="tr" viewBox="-4 -4 40 40">' + c + '</svg><svg class="bl" viewBox="-4 -4 40 40">' + c + '</svg><svg class="br" viewBox="-4 -4 40 40">' + c + '</svg></div>';
  }
  function star8(cx, cy, r, extra) {
    var a = '', b = '';
    for (var i = 0; i < 4; i++) {
      var t = i * Math.PI / 2, u = t + Math.PI / 4;
      a += (i ? 'L' : 'M') + f1(cx + r * Math.cos(t)) + ',' + f1(cy + r * Math.sin(t));
      b += (i ? 'L' : 'M') + f1(cx + r * Math.cos(u)) + ',' + f1(cy + r * Math.sin(u));
    }
    return '<path d="' + a + 'Z' + b + 'Z" ' + (extra || '') + '/>';
  }
  function starBand(fill) {
    var s = '';
    for (var x = 12; x < 400; x += 24) s += star8(x, 12, 9, '');
    return '<svg class="wl-band" viewBox="0 0 400 24" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g fill="none" stroke="' + fill + '" stroke-width="1">' + s + '</g><rect y="0" width="400" height=".8" fill="' + fill + '"/><rect y="23.2" width="400" height=".8" fill="' + fill + '"/></svg>';
  }
  function mihrab(fill) {
    var arch = function (o) { return 'M' + (20 + o) + ',600 L' + (20 + o) + ',200 C' + (20 + o) + ',' + (120 + o) + ' ' + (110 + o * .5) + ',' + (78 + o) + ' 180,' + (26 + o * 1.4) + ' C' + (250 - o * .5) + ',' + (78 + o) + ' ' + (340 - o) + ',' + (120 + o) + ' ' + (340 - o) + ',200 L' + (340 - o) + ',600'; };
    return '<svg class="wl-mihrab" viewBox="0 0 360 600" preserveAspectRatio="xMidYMin meet" aria-hidden="true"><g fill="none" stroke="' + fill + '"><path d="' + arch(0) + '" stroke-width="1.6"/><path d="' + arch(9) + '" stroke-width=".8"/></g>' +
      '<g fill="' + fill + '" transform="translate(180,0)"><path d="M-6,4 A12,12 0 1,0 6,22 A9.5,9.5 0 1,1 -6,4Z"/>' + star8(7, 10, 3.6, '') + '</g></svg>';
  }
  function lantern(x, drop, sc) {
    return '<g transform="translate(' + x + ',0)"><rect x="-.4" width=".8" height="' + drop + '" fill="#C9A65A"/><g transform="translate(0,' + drop + ') scale(' + sc + ')">' +
      '<circle cx="0" cy="2" r="2.4" fill="none" stroke="url(#wlFoil)" stroke-width="1.2"/><path d="M-7,10 Q0,0 7,10Z" fill="url(#wlFoil)"/>' +
      '<path d="M-9,11 L9,11 L12,24 L9,40 L-9,40 L-12,24Z" fill="url(#wlFoil)"/>' +
      '<path d="M-5.5,14 L5.5,14 L7.5,24 L5.5,36 L-5.5,36 L-7.5,24Z" fill="url(#wlLampIn)"/><path d="M0,14 L0,36 M-7.5,24 L7.5,24" stroke="#B8902F" stroke-width=".8"/>' +
      '<path d="M-9,40 L9,40 L0,52Z" fill="url(#wlFoil)"/><circle cy="54" r="1.8" fill="url(#wlFoil)"/>' +
      '<circle cy="25" r="22" fill="url(#wlBokeh)" opacity=".5"/></g></g>';
  }
  function lanterns() {
    return '<svg class="wl-lanterns" viewBox="0 0 400 190" preserveAspectRatio="xMidYMin meet" aria-hidden="true">' +
      lantern(46, 40, 1) + lantern(108, 92, .8) + lantern(292, 92, .8) + lantern(354, 40, 1) + '</svg>';
  }
  function crossWindow() {
    var arch = 'M-62,110 L-62,-10 Q-62,-80 0,-118 Q62,-80 62,-10 L62,110Z';
    var panes = '<defs><linearGradient id="wlGlass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3B5BA9"/><stop offset=".35" stop-color="#8A4FA3"/><stop offset=".6" stop-color="#C9506E"/><stop offset="1" stop-color="#E7A93C"/></linearGradient><clipPath id="wlArchClip"><path d="' + arch + '"/></clipPath></defs>';
    var rays = '';
    for (var i = 0; i < 24; i++) { var a = i * 15; rays += '<rect x="-.5" y="-210" width="1" height="150" transform="rotate(' + a + ')" fill="#E9CF7A" opacity=".35"/>'; }
    return '<svg class="wl-window" viewBox="-140 -190 280 320" aria-hidden="true">' + panes + '<g opacity=".7">' + rays + '</g>' +
      '<path d="' + arch + '" fill="url(#wlGlass)" opacity=".38"/>' +
      '<g clip-path="url(#wlArchClip)" fill="url(#wlFoilD)"><rect x="-21.5" y="-130" width="1.6" height="250"/><rect x="20" y="-130" width="1.6" height="250"/><rect x="-70" y="30" width="140" height="1.6"/><rect x="-70" y="70" width="140" height="1.6"/></g>' +
      '<circle cy="-62" r="20" fill="none" stroke="url(#wlFoilD)" stroke-width="1.6"/>' +
      '<path d="' + arch + '" fill="none" stroke="url(#wlFoilD)" stroke-width="3"/><path d="M-70,118 L-70,-12 Q-70,-88 0,-128 Q70,-88 70,-12 L70,118" fill="none" stroke="url(#wlFoilD)" stroke-width="1"/>' +
      '<g fill="url(#wlFoil)"><rect x="-5" y="-30" width="10" height="92" rx="1.5"/><rect x="-26" y="-12" width="52" height="10" rx="1.5"/></g></svg>';
  }
  function wreath() {
    function branch(flip) {
      var s = '', pts = [];
      for (var i = 0; i <= 12; i++) {
        var t = (i / 12) * 2.5 + .35, r = 78;
        pts.push([f1(Math.cos(Math.PI / 2 + t * (flip ? -1 : 1)) * r), f1(Math.sin(Math.PI / 2 + t * (flip ? -1 : 1)) * r)]);
      }
      s += '<path d="M' + pts.map(function (p) { return p.join(','); }).join(' L') + '" fill="none" stroke="url(#wlSilver)" stroke-width="1.6"/>';
      pts.forEach(function (p, i) {
        if (i === 0) return;
        var ang = Math.atan2(p[1], p[0]) * 180 / Math.PI;
        s += '<ellipse cx="' + p[0] + '" cy="' + p[1] + '" rx="9" ry="3.6" transform="rotate(' + f1(ang + (flip ? -55 : 55)) + ' ' + p[0] + ' ' + p[1] + ') translate(8,0)" fill="url(#wlSilver)"/>';
        s += '<ellipse cx="' + p[0] + '" cy="' + p[1] + '" rx="8" ry="3.2" transform="rotate(' + f1(ang + (flip ? 55 : -55) + 180) + ' ' + p[0] + ' ' + p[1] + ') translate(8,0)" fill="url(#wlSilver)" opacity=".85"/>';
      });
      return s;
    }
    return '<svg class="wl-wreath" viewBox="-100 -100 200 200" aria-hidden="true">' + branch(false) + branch(true) +
      '<g fill="none" stroke-width="3.2"><circle cx="-10" cy="0" r="17" stroke="url(#wlFoilD)"/><circle cx="10" cy="0" r="17" stroke="url(#wlSilver)"/></g></svg>';
  }
  function phulkari(seed) {
    var s = '', cols = ['#F4A21C', '#E0457B', '#F7D27A', '#F07A1F'];
    for (var x = 0; x < 420; x += 20) {
      var c = cols[(x / 20) % 4];
      s += '<rect x="' + (x - 7) + '" y="5" width="14" height="14" transform="rotate(45 ' + x + ' 12)" fill="' + c + '"/>' +
        '<rect x="' + (x - 3) + '" y="9" width="6" height="6" transform="rotate(45 ' + x + ' 12)" fill="#1E3A8A"/>' +
        '<rect x="' + (x + 7) + '" y="10.5" width="3" height="3" transform="rotate(45 ' + (x + 10) + ' 12)" fill="#F7D27A"/>';
    }
    return '<svg class="wl-band" viewBox="0 0 400 24" preserveAspectRatio="xMidYMid slice" aria-hidden="true">' + s + '</svg>';
  }
  function onkar() {
    return '<div class="wl-onkar" aria-hidden="true"><svg viewBox="-50 -50 100 100"><circle r="46" fill="none" stroke="url(#wlFoil)" stroke-width="1.5"/><circle r="40" fill="none" stroke="url(#wlFoil)" stroke-width=".7"/></svg><span>ੴ</span></div>';
  }
  function gopuramSvg() {
    var F = 'url(#wlFoil)', s = '', w = 156, y = 214, tiers = 6;
    // plinth and steps
    s += '<rect x="-96" y="' + y + '" width="192" height="6" rx="1" fill="' + F + '"/><rect x="-88" y="' + (y - 7) + '" width="176" height="7" fill="' + F + '" opacity=".9"/>';
    y -= 7;
    for (var i = 0; i < tiers; i++) {
      var tw = w - i * 19, th = 27 - i * 2.4, top = y - th, nx;
      // tier body, slightly tapered
      s += '<path d="M' + f1(-tw / 2) + ',' + f1(y) + ' L' + f1(-tw / 2 + 6) + ',' + f1(top) + ' L' + f1(tw / 2 - 6) + ',' + f1(top) + ' L' + f1(tw / 2) + ',' + f1(y) + 'Z" fill="' + F + '" opacity="' + f1(.82 + i * .03) + '"/>';
      // eave with upturned ends
      s += '<path d="M' + f1(-tw / 2 - 7) + ',' + f1(y - 1) + ' q3,-5 8,-5 L' + f1(tw / 2 - 1) + ',' + f1(y - 6) + ' q5,0 8,5 Z" fill="' + F + '"/>';
      // arched niches with a tiny lamp dot
      var n = Math.max(2, 6 - i), gap = (tw - 22) / n, nh = th * .56;
      for (var q = 0; q < n; q++) {
        nx = -tw / 2 + 11 + gap * q + gap / 2;
        if (i === 0 && Math.abs(nx) < 14) continue;
        s += '<path d="M' + f1(nx - 4) + ',' + f1(y - 8) + ' v' + f1(-nh + 6) + ' a4,4 0 0 1 8,0 v' + f1(nh - 6) + 'Z" fill="#4A0C18" opacity=".6"/>';
      }
      y = top;
    }
    // doorway in the lowest tier
    s += '<path d="M-13,207 V186 a13,13 0 0 1 26,0 V207Z" fill="#3A0812"/><path d="M-13,207 V186 a13,13 0 0 1 26,0 V207" fill="none" stroke="#F4DE95" stroke-width="1.2"/>';
    // barrel roof with horn ends and a row of kalasams
    s += '<path d="M-34,' + f1(y) + ' q-8,-2 -10,-12 q8,4 12,-2 Q-20,' + f1(y - 24) + ' 0,' + f1(y - 24) + ' Q20,' + f1(y - 24) + ' 32,' + f1(y - 14) + ' q4,6 12,2 q-2,10 -10,12Z" fill="' + F + '"/>';
    [-20, -10, 0, 10, 20].forEach(function (x) {
      var ky = y - 23 + Math.abs(x) * .12;
      s += '<circle cx="' + x + '" cy="' + f1(ky - 4) + '" r="2.6" fill="' + F + '"/><path d="M' + x + ',' + f1(ky - 7) + ' v-7" stroke="#F4DE95" stroke-width="1.1"/><circle cx="' + x + '" cy="' + f1(ky - 15) + '" r="1.1" fill="#F4DE95"/>';
    });
    y -= 24;
    return '<svg class="wl-gopuram" viewBox="-100 ' + f1(y - 18) + ' 200 ' + f1(240 - y) + '" aria-hidden="true">' + s + '</svg>';
  }
  function kolam(fill) {
    var s = '';
    for (var x = 6; x < 400; x += 12) s += '<circle cx="' + x + '" cy="6" r="1.6"/>';
    for (var x2 = 0; x2 < 400; x2 += 24) s += '<path d="M' + x2 + ',6 Q' + (x2 + 6) + ',-2 ' + (x2 + 12) + ',6 Q' + (x2 + 18) + ',14 ' + (x2 + 24) + ',6" fill="none" stroke="' + fill + '" stroke-width=".9"/>';
    return '<svg class="wl-kolam" viewBox="0 -2 400 16" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g fill="' + fill + '">' + s + '</g></svg>';
  }
  function deco() {
    var s = '';
    for (var i = 0; i <= 18; i++) { var a = -90 + i * 10; s += '<rect x="-.5" y="-150" width="1" height="118" transform="rotate(' + a + ')" fill="url(#wlFoil)" opacity="' + (i % 2 ? .55 : 1) + '"/>'; }
    [32, 44, 150, 158].forEach(function (r, i) { s += '<path d="M' + (-r) + ',0 A' + r + ',' + r + ' 0 0 1 ' + r + ',0" fill="none" stroke="url(#wlFoil)" stroke-width="' + (i % 2 ? .8 : 1.6) + '"/>'; });
    s += '<path d="M-26,0 A26,26 0 0 1 26,0Z" fill="url(#wlFoil)"/>';
    return '<svg class="wl-deco" viewBox="-170 -170 340 172" aria-hidden="true">' + s + '<rect x="-170" y="0" width="340" height="1.6" fill="url(#wlFoil)"/></svg>';
  }
  function feather(len, rot, x, y) {
    var s = '<g transform="translate(' + x + ',' + y + ') rotate(' + rot + ')">';
    s += '<rect x="-.6" y="' + (-len) + '" width="1.2" height="' + len + '" fill="#C9A24A"/>';
    for (var i = 8; i < len - 18; i += 3.2) {
      var w = Math.min(18, 4 + (i / len) * 22);
      s += '<path d="M0,' + f1(-i) + ' q' + f1(-w * .6) + ',' + f1(-w * .4) + ' ' + f1(-w) + ',' + f1(-w * .9) + ' M0,' + f1(-i) + ' q' + f1(w * .6) + ',' + f1(-w * .4) + ' ' + f1(w) + ',' + f1(-w * .9) + '" stroke="' + (i % 2 ? '#2E9E7A' : '#5DB37E') + '" stroke-width=".7" fill="none" opacity=".75"/>';
    }
    var ey = -len + 12;
    s += '<ellipse cy="' + ey + '" rx="13" ry="16" fill="#7FB04A"/><ellipse cy="' + (ey + 1) + '" rx="10.5" ry="13" fill="url(#wlFoil)"/>' +
      '<ellipse cy="' + (ey + 2) + '" rx="8" ry="10" fill="#0F9AA0"/><ellipse cy="' + (ey + 3) + '" rx="5" ry="6.4" fill="#173E8C"/><ellipse cx="-1.4" cy="' + (ey + 1) + '" rx="1.2" ry="1.8" fill="#9FE3E8" opacity=".8"/>';
    return s + '</g>';
  }
  function peacock() {
    var s = '';
    [[-50, 118], [-25, 132], [0, 140], [25, 132], [50, 118]].forEach(function (f) { s += feather(f[1], f[0], 0, 150); });
    return '<svg class="wl-peacock" viewBox="-120 0 240 160" aria-hidden="true">' + s + '</svg>';
  }
  function jharokha() {
    function arch(cx, sc) {
      var p = 'M-40,70 L-40,0 A10,10 0 0 1 -30,-12 A12,12 0 0 1 -14,-26 A14,14 0 0 1 14,-26 A12,12 0 0 1 30,-12 A10,10 0 0 1 40,0 L40,70Z';
      return '<g transform="translate(' + cx + ',90) scale(' + sc + ')">' +
        '<path d="M-48,-40 Q0,-82 48,-40Z" fill="#FFF6EE" stroke="url(#wlFoilD)" stroke-width="1.2"/><rect x="-1" y="-96" width="2" height="16" fill="url(#wlFoilD)"/><circle cy="-98" r="3" fill="url(#wlFoilD)"/>' +
        '<rect x="-54" y="-42" width="108" height="6" fill="url(#wlFoilD)"/>' +
        '<rect x="-50" y="-36" width="100" height="112" fill="#FBEDE6" stroke="url(#wlFoilD)" stroke-width="1"/>' +
        '<path d="' + p + '" fill="#F6D2C6" stroke="url(#wlFoilD)" stroke-width="1.4"/>' +
        '<path d="' + p + '" transform="scale(.8) translate(0,8)" fill="none" stroke="url(#wlFoilD)" stroke-width=".8"/></g>';
    }
    return '<svg class="wl-jharokha" viewBox="0 0 400 190" preserveAspectRatio="xMidYMin meet" aria-hidden="true">' + arch(70, .72) + arch(330, .72) + arch(200, 1) + '</svg>';
  }
  function gulmoharBranch(seed, flip) {
    var R = rng(seed), s = '';
    s += '<path d="M0,0 C60,30 110,40 170,90 C200,115 230,120 260,128" fill="none" stroke="#5B3A22" stroke-width="4" stroke-linecap="round"/>' +
      '<path d="M90,42 C110,70 116,96 112,130 M170,90 C176,60 196,40 224,30" fill="none" stroke="#5B3A22" stroke-width="2.4" stroke-linecap="round"/>';
    function fern(x, y, a, l) {
      var t = '<g transform="translate(' + x + ',' + y + ') rotate(' + a + ')"><rect width="' + l + '" height=".9" fill="#4E7D3A"/>';
      for (var i = 4; i < l; i += 4) t += '<ellipse cx="' + i + '" cy="-2.6" rx="1.3" ry="2.6" fill="#5E9446"/><ellipse cx="' + i + '" cy="2.6" rx="1.3" ry="2.6" fill="#5E9446"/>';
      return t + '</g>';
    }
    function flower(x, y, r, rot) {
      var t = '<g transform="translate(' + f1(x) + ',' + f1(y) + ') rotate(' + f1(rot) + ')">';
      for (var p = 0; p < 5; p++) t += '<ellipse cx="0" cy="' + f1(-r) + '" rx="' + f1(r * .62) + '" ry="' + f1(r * .9) + '" transform="rotate(' + (p * 72) + ')" fill="' + (p === 0 ? '#F6E7D3' : (p % 2 ? '#E2401C' : '#EF5A24')) + '"/>';
      if (true) t += '<ellipse cx="0" cy="' + f1(-r) + '" rx="' + f1(r * .3) + '" ry="' + f1(r * .5) + '" fill="#E2401C" opacity=".55"/>';
      return t + '<circle r="' + f1(r * .3) + '" fill="#B0270E"/></g>';
    }
    [[40, 22, 20, 36], [120, 58, -30, 40], [200, 108, 10, 34], [150, 70, 60, 30], [230, 30, -10, 30]].forEach(function (f) { s += fern(f[0], f[1], f[2], f[3]); });
    [[96, 52], [130, 74], [176, 94], [112, 118], [222, 34], [200, 46], [250, 126], [70, 30], [160, 84]].forEach(function (p) {
      s += flower(p[0] + (R() - .5) * 6, p[1] + (R() - .5) * 6, 7 + R() * 3, R() * 72);
    });
    return '<svg class="wl-gulmohar' + (flip ? ' r' : '') + '" viewBox="-6 -6 280 150" aria-hidden="true">' + s + '</svg>';
  }

  function rose(x, y, r, petal, edge) {
    // a simple open rose seen from above: five outer petals, a cupped centre
    var o = '<g transform="translate(' + x + ' ' + y + ')">';
    for (var i = 0; i < 5; i++) {
      var a = i * 72;
      o += '<ellipse cx="0" cy="' + f1(-r * .55) + '" rx="' + f1(r * .5) + '" ry="' + f1(r * .55) + '" transform="rotate(' + a + ')" fill="' + petal + '" stroke="' + edge + '" stroke-width=".8"/>';
    }
    o += '<circle r="' + f1(r * .42) + '" fill="' + petal + '" stroke="' + edge + '" stroke-width=".8"/>';
    o += '<path d="M' + f1(-r * .22) + ',0 A' + f1(r * .22) + ',' + f1(r * .22) + ' 0 1 1 ' + f1(r * .12) + ',' + f1(r * .18) + '" fill="none" stroke="' + edge + '" stroke-width=".9"/>';
    return o + '</g>';
  }
  function leaf(x, y, rot, len, fill, edge) {
    return '<path d="M0,0 C' + f1(len * .3) + ',' + f1(-len * .28) + ' ' + f1(len * .7) + ',' + f1(-len * .28) + ' ' + len + ',0 C' + f1(len * .7) + ',' + f1(len * .28) + ' ' + f1(len * .3) + ',' + f1(len * .28) + ' 0,0Z" transform="translate(' + x + ' ' + y + ') rotate(' + rot + ')" fill="' + fill + '" stroke="' + edge + '" stroke-width=".7"/>';
  }
  function roseLine() {
    return '<svg class="wl-rose" viewBox="0 0 220 90" aria-hidden="true"><path d="M20,70 C70,62 150,62 200,70" fill="none" stroke="#C27A86" stroke-width="1.2" stroke-linecap="round"/>' +
      leaf(84, 62, -160, 30, '#EBC3C9', '#C27A86') + leaf(136, 62, -20, 30, '#EBC3C9', '#C27A86') +
      rose(110, 50, 20, '#F7D7DC', '#C27A86') + rose(74, 60, 9, '#FBE6E9', '#D59AA4') + rose(146, 60, 9, '#FBE6E9', '#D59AA4') + '</svg>';
  }

  /* ---------- premium art: sage, seal, ink, toile ---------- */
  var TIMELINE = { sage: 1, ink: 1, toile: 1, journal: 1, rosewood: 1 };
  var PHOTO_LED = { memoir: 1, lumiere: 1, journal: 1, vogue: 1, bloom: 1 };
  // Each design opens differently: the shape of the cover photo and how the names sit with it
  var COVER = { terra: 'arch', noor: 'arch', qamar: 'arch', mughal: 'arch', jaipur: 'arch', chapel: 'arch',
    olive: 'circle', kasavu: 'circle', mullappoo: 'circle', thamara: 'circle', nilavu: 'circle', gopuram: 'circle',
    reel: 'full', velvet: 'full', sindoor: 'full', kesar: 'full', marigold: 'full', mehndi: 'full', mono: 'full',
    seal: 'polaroid', ink: 'polaroid', sage: 'polaroid', rosewood: 'arch',
    grace: 'split', toile: 'split', mayil: 'split', gulmohar: 'split' };
  // ...and lists the celebrations in its own way
  var EVSTYLE = { reel: 'ticket', champagne: 'ticket', velvet: 'ticket', mono: 'ticket', vogue: 'ticket', lumiere: 'ticket', gulmohar: 'ticket', grace: 'ticket', lavender: 'ticket',
    sindoor: 'band', kesar: 'band', marigold: 'band', mehndi: 'band', gopuram: 'band', jaipur: 'band', mayil: 'band', noor: 'band', qamar: 'band' };
  // Premium designs get an animated header: photos fading in, plus moving decor
  var ANIM = { bloom: 'petals', lumiere: 'bokeh', journal: 'confetti', vogue: 'flash', mughal: 'stars', sage: 'leaves', seal: 'blossom', ink: 'hearts',
    toile: 'butterflies', velvet: 'dust', gopuram: 'marigolds', mayil: 'feathers', qamar: 'lanterns', chapel: 'light', jaipur: 'kites', mono: 'grain',
    champagne: 'bubbles', nilavu: 'fireflies',
    kasavu: 'dust', noor: 'stars', sindoor: 'petals', kesar: 'sparkle', grace: 'light', marigold: 'marigolds', mullappoo: 'blossom', thamara: 'petals',
    lavender: 'petals', mehndi: 'leaves', gulmohar: 'petals', reel: 'dust', rosewood: 'petals', kayal: 'blossom', satin: 'petals', kumkum: 'petals', kolam: 'dust', memoir: 'petals' };
  function particles(kind) {
    if (!kind) return '';
    var r = rng(kind.length * 97), o = '<div class="wl-fx wl-fx-' + kind + '" aria-hidden="true">';
    var n = { bubbles: 12, fireflies: 14, grain: 30, flash: 10, stars: 26, light: 22, confetti: 30, dust: 34 }[kind] || 22;
    for (var i = 0; i < n; i++) {
      o += '<i style="left:' + f1(r() * 100) + '%;--y:' + f1(r() * 100) + '%;animation-delay:' + f1(-r() * 14) + 's;animation-duration:' + f1(9 + r() * 9) + 's;--s:' + f1(.55 + r() * .9) + ';--x:' + f1(-40 + r() * 80) + 'px;--h:' + Math.floor(r() * 360) + '"></i>';
    }
    return o + '</div>';
  }
  function slides(imgs, alt) {
    return '<div class="wl-slides">' + imgs.map(function (src, i) {
      return '<img' + (i ? '' : ' class="on"') + ' src="' + esc(src) + '" alt="' + (i ? '' : esc(alt)) + '"' + (i ? ' loading="lazy"' : '') + '>';
    }).join('') + '</div>';
  }
  var CALENDAR = { ink: 1, toile: 1, seal: 1, rosewood: 1 };
  // how sections arrive as guests scroll, by family of design
  var REVEAL = { journal: 'ink', ink: 'ink', toile: 'ink', sage: 'ink', seal: 'ink', lavender: 'ink', olive: 'ink',
    champagne: 'sweep', velvet: 'sweep', mono: 'sweep', lumiere: 'sweep', vogue: 'sweep', reel: 'sweep', indigo: 'sweep', classic: 'sweep',
    kasavu: 'bloom', sindoor: 'bloom', noor: 'bloom', gopuram: 'bloom', mughal: 'bloom', jaipur: 'bloom', kesar: 'bloom', marigold: 'bloom', nilavu: 'bloom',
    mayil: 'bloom', qamar: 'bloom', chapel: 'bloom', mehndi: 'bloom', mullappoo: 'bloom', thamara: 'bloom', grace: 'bloom', gulmohar: 'bloom', rosewood: 'bloom', kayal: 'ink', satin: 'bloom', kumkum: 'bloom', kolam: 'bloom', bloom: 'bloom', blush: 'bloom', terra: 'bloom' };
  function sprig(cls) {
    var leaves = '';
    [[30, 120, -40], [52, 98, 30], [70, 80, -35], [92, 62, 28], [110, 46, -30], [130, 32, 25], [150, 20, -20]].forEach(function (l) {
      leaves += '<ellipse cx="' + l[0] + '" cy="' + l[1] + '" rx="13" ry="5" transform="rotate(' + l[2] + ' ' + l[0] + ' ' + l[1] + ')"/>';
    });
    return '<svg class="' + cls + '" viewBox="0 0 180 150" aria-hidden="true"><path d="M8,145 C50,110 110,50 172,8" fill="none" stroke="#7D8B66" stroke-width="1.4"/>' +
      '<g fill="#A7B293" fill-opacity=".75" stroke="#7D8B66" stroke-width=".7">' + leaves + '</g></svg>';
  }
  function terraArch(cls) {
    return '<svg class="' + cls + '" viewBox="0 0 200 260" aria-hidden="true"><path d="M24,258 V104 A76,76 0 0 1 176,104 V258" fill="none" stroke="#B5583A" stroke-width="1.6"/><path d="M38,258 V108 A62,62 0 0 1 162,108 V258" fill="none" stroke="#B5583A" stroke-width=".7" opacity=".6"/><circle cx="100" cy="14" r="3" fill="#B5583A"/></svg>';
  }
  function indigoStar(cls) {
    return '<svg class="' + cls + '" viewBox="0 0 120 40" aria-hidden="true"><g fill="#2E3F8F"><path d="M60,4 L64,16 L76,20 L64,24 L60,36 L56,24 L44,20 L56,16Z"/><circle cx="30" cy="20" r="2"/><circle cx="90" cy="20" r="2"/><rect x="2" y="19.5" width="20" height="1"/><rect x="98" y="19.5" width="20" height="1"/></g></svg>';
  }
  function washes() { return '<div class="wl-wash a"></div><div class="wl-wash b"></div><div class="wl-wash c"></div>'; }
  function heartLine() {
    return '<svg class="wl-heartline" viewBox="0 0 400 40" aria-hidden="true"><path d="M0,26 C60,26 120,34 170,24 C186,21 192,8 200,14 C206,8 214,10 212,18 C210,26 200,30 200,30 C200,30 188,24 188,17 C188,11 196,9 200,14 M212,22 C260,34 330,20 400,24" fill="none" stroke="#5A2E2A" stroke-width="1.3" stroke-linecap="round"/></svg>';
  }
  function gazebo() {
    var s = '<svg class="wl-gazebo" viewBox="0 0 220 180" aria-hidden="true"><g fill="none" stroke="#2F4A7A" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">';
    s += '<path d="M110,8 L110,22"/><circle cx="110" cy="6" r="3"/><path d="M110,22 C80,40 50,52 30,62 L190,62 C170,52 140,40 110,22Z"/>';
    s += '<path d="M30,62 C40,70 50,70 58,62 C66,70 78,70 86,62 C94,70 104,70 110,62 C116,70 126,70 134,62 C142,70 154,70 162,62 C170,70 182,70 190,62"/>';
    [40, 75, 110, 145, 180].forEach(function (x) { s += '<path d="M' + x + ',66 L' + x + ',150"/>'; });
    s += '<path d="M40,112 L180,112 M40,118 L180,118"/>';
    for (var x = 47; x < 180; x += 7) s += '<path d="M' + x + ',118 L' + x + ',150"/>';
    s += '<path d="M20,150 L200,150 L206,160 L14,160Z M10,170 L210,170"/>';
    s += '<path d="M14,160 C4,140 10,120 22,118 C18,130 24,142 30,150 M206,160 C216,140 210,120 198,118 C202,130 196,142 190,150" stroke-width="1"/>';
    s += '<g stroke-width=".9"><circle cx="12" cy="128" r="5"/><circle cx="20" cy="138" r="4"/><circle cx="208" cy="128" r="5"/><circle cx="200" cy="138" r="4"/></g>';
    return s + '</g></svg>';
  }
  function toileFlorals(cls) {
    var s = '<svg class="' + cls + '" viewBox="0 0 160 160" aria-hidden="true"><g fill="none" stroke="#2F4A7A" stroke-width="1.1" stroke-linecap="round">';
    s += '<path d="M4,156 C30,120 50,100 90,80 C110,70 130,50 150,20"/><path d="M60,104 C50,90 54,76 68,74 C70,88 66,98 60,104Z M98,76 C96,60 106,52 118,54 C114,66 106,74 98,76Z M126,46 C132,34 144,32 150,36 C142,44 134,46 126,46Z"/>';
    s += '<circle cx="40" cy="128" r="10"/><path d="M40,118 C46,122 48,130 40,138 C32,130 34,122 40,118 M30,128 L50,128"/>';
    s += '<circle cx="90" cy="82" r="6"/><circle cx="140" cy="30" r="5"/><path d="M20,140 C14,134 16,126 24,126 M58,110 C62,118 70,118 74,112"/>';
    return s + '</g></svg>';
  }
  /* ---------- Rosewood: a velvet envelope, a wax seal, golden light ---------- */
  // a bunch of deep red roses with leaves, for the corners of the page
  function rwCluster(cls) {
    return '<svg class="' + cls + '" viewBox="0 0 200 170" aria-hidden="true">' +
      leaf(70, 40, 20, 60, '#5E6B48', '#3F4A2E') + leaf(40, 92, 70, 52, '#6B7852', '#3F4A2E') + leaf(118, 30, -10, 54, '#7A8760', '#3F4A2E') + leaf(30, 30, 40, 44, '#56643F', '#3F4A2E') +
      leaf(96, 104, 55, 40, '#6B7852', '#3F4A2E') +
      rose(46, 50, 34, '#8E2436', '#5A0F1E') + rose(98, 66, 24, '#B23A4E', '#6E1626') + rose(24, 104, 20, '#D9A3A8', '#A0596A') +
      rose(132, 42, 15, '#E8C4C2', '#B07A84') + rose(70, 112, 13, '#8E2436', '#5A0F1E') +
      '<g fill="#F1DCC8" stroke="#C9A27A" stroke-width=".5"><circle cx="150" cy="70" r="3"/><circle cx="160" cy="84" r="2.2"/><circle cx="118" cy="104" r="2.6"/><circle cx="140" cy="22" r="2"/></g></svg>';
  }
  function rwArch() {
    return '<svg class="wl-rw-arch" viewBox="0 0 300 420" preserveAspectRatio="none" aria-hidden="true"><path d="M18,418 V150 A132,132 0 0 1 282,150 V418" fill="none" stroke="#B08A4E" stroke-width="1.4"/>' +
      '<path d="M30,418 V154 A120,120 0 0 1 270,154 V418" fill="none" stroke="#B08A4E" stroke-width=".6" opacity=".7"/></svg>';
  }
  // embossed roses all over the envelope, pressed into the leather: lit from the top left
  function rwRoseField(seed, gold) {
    var r = rng(seed), o = '', pts = [];
    for (var y = 40; y < 820; y += 105) for (var x = (y / 105 | 0) % 2 ? 80 : 0; x < 420; x += 150) pts.push([x + (r() - .5) * 50, y + (r() - .5) * 40, 26 + r() * 20]);
    pts.forEach(function (p, i) {
      var st = gold ? '#F2C77A' : '#000', fl = 'none';
      o += leaf(p[0] - 6, p[1] + 10, 110 + i * 37, p[2] * 1.7, fl, st) + leaf(p[0] + 6, p[1] - 6, -40 + i * 41, p[2] * 1.5, fl, st) + leaf(p[0] + 10, p[1] + 12, 30 + i * 53, p[2] * 1.2, fl, st) + rose(p[0], p[1], p[2], fl, st);
    });
    return o;
  }
  function rwEmboss(cls, gold) {
    if (gold) return '<svg class="' + cls + '" viewBox="0 0 400 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><g stroke-width="1.6">' + rwRoseField(41, true) + '</g></svg>';
    return '<svg class="' + cls + '" viewBox="0 0 400 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><defs><filter id="rwEmbF" x="-5%" y="-5%" width="110%" height="110%">' +
      '<feGaussianBlur in="SourceAlpha" stdDeviation="1.3" result="b"/>' +
      '<feSpecularLighting in="b" surfaceScale="4" specularConstant=".9" specularExponent="16" lighting-color="#D9A28C" result="sp"><feDistantLight azimuth="225" elevation="38"/></feSpecularLighting>' +
      '<feComposite in="sp" in2="SourceAlpha" operator="in" result="hi"/>' +
      '<feOffset in="SourceAlpha" dx="1.6" dy="2" result="off"/><feGaussianBlur in="off" stdDeviation="1.4" result="offb"/>' +
      '<feComposite in="offb" in2="SourceAlpha" operator="out" result="sh"/><feFlood flood-color="#000" flood-opacity=".55"/><feComposite in2="sh" operator="in" result="shc"/>' +
      '<feMerge><feMergeNode in="shc"/><feMergeNode in="hi"/></feMerge></filter></defs>' +
      '<g filter="url(#rwEmbF)" opacity=".9"><g stroke-width="3">' + rwRoseField(41, false) + '</g></g></svg>';
  }
  function rwSealSvg(v) {
    // a wax seal with a soft wavy rim, the couple's initials pressed into it
    var d = '', n = 22;
    for (var i = 0; i <= n; i++) { var a = i / n * Math.PI * 2, rr = 48 + (i % 2 ? 2.6 : -1.4) + Math.sin(i * 1.7) * 1.2; d += (i ? 'L' : 'M') + f1(50 + Math.cos(a) * rr) + ',' + f1(50 + Math.sin(a) * rr); }
    return '<svg viewBox="0 0 100 100" aria-hidden="true"><defs><radialGradient id="rwWax" cx=".36" cy=".3" r=".8"><stop offset="0" stop-color="#FCEFE3"/><stop offset=".45" stop-color="#EBCDB6"/><stop offset=".85" stop-color="#C99B82"/><stop offset="1" stop-color="#A9785F"/></radialGradient></defs>' +
      '<path d="' + d + 'Z" fill="url(#rwWax)"/><circle cx="50" cy="50" r="33" fill="none" stroke="#B88A70" stroke-width="2.2" opacity=".55"/><circle cx="50" cy="50" r="30.5" fill="none" stroke="#FFF6EC" stroke-width="1" opacity=".7"/>' +
      '<text x="50" y="60" text-anchor="middle" font-family="Pinyon Script, cursive" font-size="31" fill="#7A4430" stroke="#5A2E1E" stroke-width=".35">' + esc(initial(v.p1)) + '<tspan font-size="15">&amp;</tspan>' + esc(initial(v.p2)) + '</text></svg>';
  }
  function rwCover(v, first) {
    return '<div class="wl-cover wl-rw" role="dialog" aria-label="Invitation" data-act="1700" data-out="1200">' +
      '<div class="wl-rw-env"><div class="wl-rw-tex"></div>' +
        '<div class="wl-rw-lining"></div><div class="wl-rw-slit"></div>' +
        '<svg class="wl-rw-lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M0,100 L50,51 L100,100" fill="none" stroke="rgba(214,170,110,.5)" stroke-width="1.4" vector-effect="non-scaling-stroke"/></svg>' +
        '<div class="wl-rw-goldtex"></div><div class="wl-rw-glow"></div><div class="wl-rw-rays"></div>' +
        '<div class="wl-rw-flap"><div class="wl-rw-flap-f"><div class="wl-rw-tex"></div>' +
          '<svg class="wl-rw-lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L50,100 L100,0" fill="none" stroke="rgba(226,184,120,.8)" stroke-width="2.4" vector-effect="non-scaling-stroke"/></svg></div><div class="wl-rw-flap-b"></div></div>' +
      '</div>' +
      '<p class="wl-rw-k">' + TB('The wedding of') + '</p><p class="wl-rw-n">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p>' +
      '<button type="button" class="wl-open wl-rw-seal" aria-label="Break the seal and open the invitation">' + rwSealSvg(v) + '</button>' +
      '<p class="wl-rw-tap">' + (first && first.date ? esc(longDate(first.date)) + '<br>' : '') + '<b>' + TB('Tap the seal to open') + '</b></p></div>';
  }
  // gold leaves drifting down the whole page
  function rwLeaves() {
    var r = rng(5), o = '<div class="rw-leaves" aria-hidden="true">';
    for (var i = 0; i < 9; i++) o += '<i style="left:' + f1(r() * 96) + '%;animation-delay:' + f1(-r() * 20) + 's;animation-duration:' + f1(16 + r() * 12) + 's;--s:' + f1(.6 + r() * .7) + ';--x:' + f1(-50 + r() * 100) + 'px"><svg viewBox="0 0 20 30"><path d="M10,1 C17,8 18,20 10,29 C2,20 3,8 10,1Z" fill="url(#rwLeafG)"/><path d="M10,3 V27" stroke="#A07A30" stroke-width=".6"/></svg></i>';
    return o + '<svg width="0" height="0" style="position:absolute"><defs><linearGradient id="rwLeafG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#F6DFA0"/><stop offset=".5" stop-color="#D4AA52"/><stop offset="1" stop-color="#A27A2E"/></linearGradient></defs></svg></div>';
  }

  function sealDecor() {
    var s = '<svg class="wl-blooms" viewBox="0 0 400 140" aria-hidden="true">';
    [[0, 1], [400, -1]].forEach(function (side) {
      var X = function (x) { return side[0] + side[1] * x; };
      s += leaf(X(70), 30, side[1] > 0 ? 10 : 170, 34, '#E4D8C2', '#C8B08A') + leaf(X(40), 74, side[1] > 0 ? 60 : 120, 30, '#E4D8C2', '#C8B08A');
      s += rose(X(34), 34, 26, '#F4ECDD', '#C8B08A') + rose(X(78), 58, 16, '#FBF6EC', '#D5C09C') + rose(X(14), 86, 13, '#EFE3CF', '#C8B08A');
      for (var i = 0; i < 12; i++) s += '<circle cx="' + X(96 + (i * 17) % 50) + '" cy="' + (8 + (i * 29) % 70) + '" r="2.2" fill="#EDE2CF" stroke="#D5C09C" stroke-width=".5"/>';
    });
    return s + '</svg>';
  }
  function evIcon(name) {
    var n = (name || '').toLowerCase(), d;
    if (/recep|party|cocktail|sangeet|jaago|dance/.test(n)) d = '<path d="M8,4 L16,4 L14,12 C13,14 11,14 10,12Z M12,13 L12,19 M9,19 L15,19"/>';
    else if (/dinner|lunch|walima|feast|food|sadya/.test(n)) d = '<path d="M7,4 L7,20 M5,4 L5,9 C5,11 9,11 9,9 L9,4 M16,4 C14,6 14,10 16,12 L16,20"/>';
    else if (/mehendi|haldi|engage|roka|betrothal|bridal/.test(n)) d = '<path d="M12,20 C6,16 4,11 7,8 C9,6 11,7 12,9 C13,7 15,6 17,8 C20,11 18,16 12,20Z"/>';
    else d = '<circle cx="10" cy="14" r="5"/><circle cx="15" cy="12" r="5"/><path d="M10,6 L12,3 L14,6"/>';
    return '<span class="wl-ev-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">' + d + '</g></svg></span>';
  }
  function calendarHtml(v) {
    var own = CALENDAR[v.theme];
    if ((!own && v.plan !== 'premium') || !v.main || !v.main.date) return '';
    var p = parts(v.main.date); if (!p) return '';
    var first = new Date(p.y, p.mo, 1).getDay(), days = new Date(p.y, p.mo + 1, 0).getDate();
    var lead = (first + 6) % 7, cells = '';
    ['Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su'].forEach(function (d) { cells += '<span class="wl-cal-h">' + d + '</span>'; });
    for (var i = 0; i < lead; i++) cells += '<span></span>';
    for (var dd = 1; dd <= days; dd++) cells += '<span' + (dd === p.d ? ' class="on"' : '') + '>' + dd + '</span>';
    return '<section class="wl-sec wl-cal' + (own ? '' : ' wl-cal-card') + '" data-sec="calendar">' + (own ? '' : '<p class="wl-kick">Save the date</p>') + '<h2>' + MONTHS[p.mo] + ' ' + p.y + '</h2><div class="wl-cal-g">' + cells + '</div></section>';
  }

  function lilacSpray(cls) {
    var r = rng(cls.length * 13), s = '<svg class="' + cls + '" viewBox="0 0 140 200" aria-hidden="true"><path d="M20,195 C40,140 60,90 110,20" fill="none" stroke="#8FA383" stroke-width="1.4"/>';
    for (var i = 0; i < 26; i++) { var t = i / 26, x = 20 + t * 90 + (r() - .5) * 26, y = 195 - t * 175 + (r() - .5) * 18;
      s += '<circle cx="' + f1(x) + '" cy="' + f1(y) + '" r="' + f1(4 + r() * 5) + '" fill="' + ['#C9B6E4', '#B39DDB', '#DCCFF0', '#A68CCF'][i % 4] + '" opacity=".85"/>'; }
    [[46, 150, -40], [70, 110, 30], [96, 60, -35]].forEach(function (l) { s += '<ellipse cx="' + l[0] + '" cy="' + l[1] + '" rx="14" ry="5" transform="rotate(' + l[2] + ' ' + l[0] + ' ' + l[1] + ')" fill="#A9BC9A"/>'; });
    return s + '</svg>';
  }
  function paisleyBand(cls) {
    var s = '<svg class="' + cls + '" viewBox="0 0 400 60" aria-hidden="true"><g fill="none" stroke="#C9A24A" stroke-width="1.2">';
    for (var x = 20; x < 400; x += 60) {
      s += '<path d="M' + x + ',44 C' + (x - 14) + ',30 ' + (x - 6) + ',10 ' + (x + 12) + ',12 C' + (x + 26) + ',14 ' + (x + 26) + ',32 ' + (x + 12) + ',36 C' + (x + 4) + ',38 ' + (x + 2) + ',30 ' + (x + 9) + ',27"/>';
      s += '<circle cx="' + (x + 30) + '" cy="30" r="2.2" fill="#C9A24A"/><path d="M' + (x + 30) + ',20 l0,-6 M' + (x + 30) + ',40 l0,6"/>';
    }
    return s + '<path d="M0,54 L400,54 M0,58 L400,58" stroke-width=".7"/></g></svg>';
  }

  function heroDecor(theme) {
    switch (theme) {
      case 'lavender': return lilacSpray('wl-lil l') + lilacSpray('wl-lil r');
      case 'mehndi': return paisleyBand('wl-pai t') + paisleyBand('wl-pai b');
      case 'mughal': return '<div class="wl-hd-top">' + starBand('url(#wlFoilD)') + '</div>' + mihrab('url(#wlFoilD)') + '<svg class="wl-mg-dome" viewBox="0 0 120 70" aria-hidden="true"><path d="M10,70 C10,40 35,18 60,6 C85,18 110,40 110,70" fill="none" stroke="url(#wlFoilD)" stroke-width="1.6"/><path d="M60,6 L60,-2 M56,1 L64,1" stroke="url(#wlFoilD)" stroke-width="1.4"/><circle cx="60" cy="-4" r="2.5" fill="url(#wlFoilD)"/></svg>';
      case 'sage': return washes() + sprig('wl-sprig l') + sprig('wl-sprig r');
      case 'seal': return sealDecor() + '<div class="wl-frame wl-frame-2"></div>';
      case 'rosewood': return rwArch() + rwCluster('wl-rwc l') + rwCluster('wl-rwc r');
      case 'ink': return '';
      case 'toile': return gazebo() + toileFlorals('wl-tf l') + toileFlorals('wl-tf r');
      case 'classic': return '<div class="wl-frame wl-frame-2"></div>';
      case 'terra': return terraArch('wl-terra-arch');
      case 'olive': return sprig('wl-ol-sprig l') + sprig('wl-ol-sprig r');
      case 'indigo': return '<div class="wl-frame wl-frame-2"></div>' + indigoStar('wl-in-star');
      case 'blush': return roseLine();
      case 'kasavu': return '<div class="wl-hd-top">' + kasavuBand() + '</div>' + lamp();
      case 'sindoor': return mandala('url(#wlFoil)');
      case 'marigold': return toran();
      case 'nilavu': return night(11) + moon() + diyas();
      case 'mullappoo': return jasmine(380, 3, false) + jasmine(300, 9, true);
      case 'thamara': return lotus('wl-lotus wl-lotus-top');
      case 'champagne': return bokeh(5, 34, 400, 700) + cornerFrame('url(#wlFoilD)');
      case 'noor': return '<div class="wl-hd-top">' + starBand('url(#wlFoil)') + '</div>' + mihrab('url(#wlFoil)');
      case 'qamar': return night(23) + lanterns() + '<svg class="wl-moon wl-moon-q" viewBox="0 0 60 60" aria-hidden="true"><path d="M38,4 A27,27 0 1,0 56,40 A22,22 0 1,1 38,4Z" fill="url(#wlFoil)"/></svg>';
      case 'chapel': return crossWindow();
      case 'grace': return wreath();
      case 'kesar': return '<div class="wl-hd-top">' + phulkari(1) + '</div>' + onkar() + '<div class="wl-hd-bot">' + phulkari(2) + '</div>';
      case 'gopuram': return gopuramSvg() + '<div class="wl-hd-bot">' + kolam('url(#wlFoil)') + '</div>';
      case 'velvet': return deco() + cornerFrame('url(#wlFoil)');
      case 'mayil': return peacock() + bokeh(9, 16, 400, 700);
      case 'jaipur': return jharokha();
      case 'gulmohar': return gulmoharBranch(4, false) + gulmoharBranch(8, true);
      case 'mono': return '<div class="wl-mono-rules" aria-hidden="true"><i></i><i></i></div><p class="wl-mono-tag" aria-hidden="true"><span>The wedding edit</span><span>N\u00BA 01</span></p><span class="wl-mono-crop a" aria-hidden="true"></span><span class="wl-mono-crop b" aria-hidden="true"></span>';
      case 'reel': return '<div class="wl-reel-strip t" aria-hidden="true"></div><div class="wl-reel-strip b" aria-hidden="true"></div><span class="wl-reel-glow" aria-hidden="true"></span>';
    }
    return '';
  }

  /* ---------- every design opens in its own way ---------- */
  // kind, the line above the names, the button
  var OPENER = {
    classic: ['card', 'Wedding invitation', 'Open invitation'],
    terra: ['drop', 'You are invited', 'Open invitation'],
    olive: ['mist', 'Together with our families', 'Open invitation'],
    indigo: ['book', 'Save the date', 'Open invitation'],
    blush: ['rise', 'With love', 'Open invitation'],
    champagne: ['fizz', 'Raise a glass with us', 'Open invitation'],
    kasavu: ['lamp', 'Tap to light the lamp', 'Light the lamp'],
    noor: ['mihrab', 'You are invited to our Nikah', 'Open the doors'],
    sindoor: ['mandala', '|| Shubh Vivah ||', 'Begin'],
    kesar: ['phulkari', 'With the blessings of Waheguru', 'Enter'],
    grace: ['wreath', 'Two become one', 'Open'],
    marigold: ['toran', 'Let the celebrations begin', "Let's celebrate"],
    nilavu: ['diyas', 'Tap to light the diyas', 'Light the diyas'],
    mullappoo: ['jasmine', 'Part the jasmine', 'Step inside'],
    thamara: ['lotus', 'As the lotus blooms', 'Bloom'],
    lavender: ['breeze', 'Carried on a summer breeze', 'Open'],
    mehndi: ['henna', 'Painted with love', 'Open'],
    gulmohar: ['branch', 'Under the gulmohar', 'Open'],
    bloom: ['arch', 'Step through the flowers', 'Step in'],
    mughal: ['gate', 'Welcome to the palace', 'Enter the palace'],
    lumiere: ['projector', 'Now showing', 'Play'],
    journal: ['album', 'Our little album', 'Open the album'],
    vogue: ['magazine', 'The wedding issue', 'Read the issue'],
    sage: ['watercolour', 'Painted in olive and sage', 'Open'],
    seal: ['envelope'],
    rosewood: ['wax'],
    kayal: ['heart'],
    satin: ['drapes'],
    kumkum: ['wax'],
    kolam: ['doors'],
    memoir: ['bloom'],
    ink: ['letter', 'A letter for you', 'Unfold the letter'],
    toile: ['sketch', 'Drawn by hand, for you', 'Open'],
    velvet: ['curtain', 'Tonight, a love story', 'Raise the curtain'],
    gopuram: ['bell', 'Tap to ring the temple bell', 'Ring the bell'],
    mayil: ['feathers', 'In the peacock garden', 'Open'],
    qamar: ['lanterns', 'Under the crescent moon', 'Release the lanterns'],
    chapel: ['window', 'With the blessings of God', 'Enter'],
    jaipur: ['jharokha', 'Padharo mhare des', 'Open the windows'],
    mono: ['shutter', 'Save the date', 'Take a look'],
    reel: ['tv', 'Now playing', 'Play our film']
  };
  // how long the first moment plays (lighting the lamp, the countdown...) before the cover opens, in ms
  var ACT_MS = { tv: 600, lamp: 1300, diyas: 1700, projector: 2700, bell: 1300, shutter: 700, scratch: 500, lotus: 900, toran: 300, mandala: 200 };
  // how long the opening itself takes before the cover is removed
  var OPEN_MS = { gate: 2000, curtain: 2000, album: 1900, magazine: 1700, jharokha: 2000, mihrab: 1800, letter: 1700, lanterns: 2000, window: 1900 };

  function openerArt(kind, v) {
    switch (kind) {
      case 'lamp': return lamp();
      case 'mandala': return mandala('url(#wlFoil)');
      case 'phulkari': return '';
      case 'wreath': return wreath();
      case 'toran': return toran();
      case 'diyas': return moon() + diyas();
      case 'lotus': return lotus('wl-lotus');
      case 'breeze': return lilacSpray('wl-lil');
      case 'henna': return paisleyBand('wl-pai');
      case 'branch': return gulmoharBranch(4, false);
      case 'arch': return '<svg class="wl-op-archsvg" viewBox="0 0 200 260" aria-hidden="true"><path d="M20,258 V100 A80,80 0 0 1 180,100 V258" fill="none" stroke="url(#wlFoilD)" stroke-width="2"/><path d="M34,258 V104 A66,66 0 0 1 166,104 V258" fill="none" stroke="url(#wlFoilD)" stroke-width=".8"/></svg>' + roseLine();
      case 'gate': return mihrab('url(#wlFoilD)');
      case 'sketch': return gazebo();
      case 'curtain': return deco();
      case 'bell': return gopuramSvg() + '<svg class="wl-bell" viewBox="0 0 60 80" aria-hidden="true"><path d="M30,4 v8" stroke="url(#wlFoil)" stroke-width="3"/><path d="M12,58 C12,30 18,14 30,14 C42,14 48,30 48,58 L54,64 H6Z" fill="url(#wlFoil)"/><circle cx="30" cy="70" r="6" fill="url(#wlFoil)"/></svg>';
      case 'feathers': var f = ''; for (var i = 0; i < 7; i++) f += '<i style="--a:' + (i - 3) * 16 + 'deg">' + peacock() + '</i>'; return '<div class="wl-op-fan">' + f + '</div>';
      case 'lanterns': return lanterns() + '<svg class="wl-moon wl-moon-q" viewBox="0 0 60 60" aria-hidden="true"><path d="M38,4 A27,27 0 1,0 56,40 A22,22 0 1,1 38,4Z" fill="url(#wlFoil)"/></svg>';
      case 'window': return crossWindow();
      case 'jharokha': return '';
      case 'projector': return '<div class="wl-op-reel" aria-hidden="true"><span>3</span><span>2</span><span>1</span><i></i></div>';
      case 'magazine': return '<p class="wl-op-mast">The Wedding</p>';
      case 'album': return '<span class="wl-op-tape" aria-hidden="true"></span>';
      case 'shutter': return '';
      case 'watercolour': return washes();
      case 'mihrab': return '<div class="wl-hd-top">' + starBand('url(#wlFoil)') + '</div>';
      case 'jasmine': return '';
      case 'rise': return roseLine();
      case 'drop': return terraArch('wl-op-terra');
      case 'mist': return sprig('wl-op-sprig');
      case 'book': return indigoStar('wl-op-star');
      case 'tv': return '<span class="wl-op-play" aria-hidden="true"></span>';
      case 'fizz': return bokeh(5, 18, 400, 700);
    }
    return '';
  }
  // the parts that move out of the way when the invitation opens
  function openerLayers(kind) {
    var l = '';
    if (/^(card|mihrab|gate|jharokha|bell|jasmine|phulkari)$/.test(kind)) {
      var inner = kind === 'jasmine' ? jasmine(900, 3, false) + jasmine(860, 9, true) + jasmine(920, 5, false) : '';
      l = '<div class="wl-door l">' + inner + '</div><div class="wl-door r">' + inner + '</div>';
      if (kind === 'phulkari') l += '<div class="wl-op-band t">' + phulkari(1) + '</div><div class="wl-op-band b">' + phulkari(2) + '</div>';
    }
    else if (kind === 'curtain') l = '<div class="wl-curt l"></div><div class="wl-curt r"></div><div class="wl-curt-top"></div>';
    else if (kind === 'letter') l = '<div class="wl-fold t"></div><div class="wl-fold b"></div>';
    else if (kind === 'magazine') l = '<div class="wl-strip s1"></div><div class="wl-strip s2"></div><div class="wl-strip s3"></div>';
    else if (kind === 'shutter') { for (var i = 0; i < 6; i++) l += '<i class="wl-blade" style="--r:' + i * 60 + 'deg"></i>'; l += '<b class="wl-flash"></b>'; }
    else l = '<div class="wl-op-bg"></div>';
    return l;
  }
  // a laurel crest around the initials on the opening screen: two branches, a small crown of dots, the date along the bottom
  function crest(first) {
    var c = 130, r = 112, leaves = '', i, a, x, y, side, p = first && first.date ? parts(first.date) : null;
    for (side = -1; side <= 1; side += 2) {
      leaves += '<path class="wl-crest-stem" d="M' + f1(c + r * Math.cos(Math.PI / 180 * (90 - side * 38))) + ',' + f1(c + r * Math.sin(Math.PI / 180 * (90 - side * 38))) + ' A' + r + ',' + r + ' 0 0,' + (side < 0 ? 1 : 0) + ' ' + f1(c + r * Math.cos(Math.PI / 180 * (270 + side * 26))) + ',' + f1(c + r * Math.sin(Math.PI / 180 * (270 + side * 26))) + '"/>';
      for (i = 0; i < 11; i++) {
        a = 90 - side * (42 + i * 11); x = c + r * Math.cos(a * Math.PI / 180); y = c + r * Math.sin(a * Math.PI / 180);
        var t = side < 0 ? a + 180 : a, sz = 1 - i * .035;
        leaves += '<g transform="translate(' + f1(x) + ',' + f1(y) + ') rotate(' + f1(t) + ') scale(' + f1(sz) + ')" style="--i:' + i + '">' +
          '<path class="wl-crest-leaf" d="M0,0 C4,-5 4,-13 0,-18 C-4,-13 -4,-5 0,0Z" transform="rotate(' + (side * 38) + ')"/>' +
          '<path class="wl-crest-leaf" d="M0,0 C4,-5 4,-13 0,-18 C-4,-13 -4,-5 0,0Z" transform="rotate(' + (side * -38) + ') translate(0,-2)"/></g>';
      }
    }
    var top = '<circle class="wl-crest-dot" cx="' + c + '" cy="' + (c - r - 2) + '" r="3.2"/><circle class="wl-crest-dot" cx="' + (c - 11) + '" cy="' + (c - r + 1) + '" r="1.8"/><circle class="wl-crest-dot" cx="' + (c + 11) + '" cy="' + (c - r + 1) + '" r="1.8"/>';
    var date = p ? '<path id="wlCrestArc" d="M' + f1(c - r + 8) + ',' + c + ' A' + (r - 8) + ',' + (r - 8) + ' 0 0,0 ' + f1(c + r - 8) + ',' + c + '" fill="none" stroke="none"/>' +
      '<text class="wl-crest-date" text-anchor="middle"><textPath href="#wlCrestArc" startOffset="50%">' + ('0' + p.d).slice(-2) + ' \u00B7 ' + ('0' + (p.mo + 1)).slice(-2) + ' \u00B7 ' + p.y + '</textPath></text>' : '';
    return '<svg class="wl-crest" viewBox="0 0 260 260" aria-hidden="true">' + leaves + top + date + '</svg>';
  }
  function opener(v, title, first) {
    if (v.theme === 'seal' || v.theme === 'rosewood' || v.theme === 'kayal' || v.theme === 'satin' || v.theme === 'kumkum' || v.theme === 'kolam' || v.theme === 'memoir') return '';
    var o = OPENER[v.theme] || OPENER.classic, kind = o[0];
    var date = first && first.date ? '<p class="wl-cover-d">' + esc(longDate(first.date)) + '</p>' : '';
    var mono = '<div class="wl-mono wl-crested">' + crest(first) + '<span>' + esc(initial(v.p1)) + '</span><i>&amp;</i><span>' + esc(initial(v.p2)) + '</span></div>';
    if (kind === 'scratch') date = '<div class="wl-scratch"><p class="wl-cover-d">' + (first && first.date ? esc(longDate(first.date)) : 'Save the date') + '</p><canvas aria-hidden="true"></canvas></div>';
    return '<div class="wl-cover wl-op wl-op-' + kind + '" role="dialog" aria-label="Invitation" data-act="' + (ACT_MS[kind] || 0) + '" data-out="' + (OPEN_MS[kind] || 1400) + '">' + openerLayers(kind) +
      '<div class="wl-cover-in"><div class="wl-op-art">' + openerArt(kind, v) + '</div>' +
      '<p class="wl-cover-k">' + esc(o[1]) + '</p>' + mono + '<p class="wl-cover-n">' + esc(title) + '</p>' + date +
      '<button type="button" class="wl-open">' + esc(o[2]) + '</button></div></div>';
  }
  // champagne: scratch the gold foil off the date
  function scratchCard(cover, done) {
    var c = cover.querySelector('.wl-scratch canvas'); if (!c) return;
    var box = c.parentNode, r = box.getBoundingClientRect(), dpr = w.devicePixelRatio || 1;
    c.width = r.width * dpr; c.height = r.height * dpr;
    var x = c.getContext('2d'); x.scale(dpr, dpr);
    var g = x.createLinearGradient(0, 0, r.width, r.height);
    g.addColorStop(0, '#B8902F'); g.addColorStop(.3, '#FFF0C2'); g.addColorStop(.5, '#D9B35A'); g.addColorStop(.75, '#FBE7A8'); g.addColorStop(1, '#A07A22');
    x.fillStyle = g; x.fillRect(0, 0, r.width, r.height);
    x.fillStyle = 'rgba(110,80,20,.55)'; x.font = '600 12px sans-serif'; x.textAlign = 'center'; x.fillText('SCRATCH HERE', r.width / 2, r.height / 2 + 4);
    x.globalCompositeOperation = 'destination-out';
    var down = false, n = 0;
    function at(e) { var b = c.getBoundingClientRect(), p = e.touches ? e.touches[0] : e; return [p.clientX - b.left, p.clientY - b.top]; }
    function rub(e) {
      if (!down) return; e.preventDefault();
      var p = at(e); x.beginPath(); x.arc(p[0], p[1], 18, 0, 7); x.fill();
      if (++n % 8) return;
      var d = x.getImageData(0, 0, c.width, c.height).data, clear = 0;
      for (var i = 3; i < d.length; i += 64) if (!d[i]) clear++;
      if (clear / (d.length / 64) > .45) { c.style.transition = 'opacity .5s'; c.style.opacity = 0; done(); }
    }
    c.addEventListener('pointerdown', function (e) { down = true; rub(e); });
    c.addEventListener('pointermove', rub);
    w.addEventListener('pointerup', function () { down = false; });
    c.addEventListener('touchmove', function (e) { down = true; rub(e); }, { passive: false });
  }

  /* ---------------- render ---------------- */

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

  function normalize(d) {
    d = d || {};
    var plan = LIMITS[d.plan] ? d.plan : 'premium';
    var lim = LIMITS[plan];
    if (d.no_rsvp) lim = Object.assign({}, lim, { rsvp: false });
    var theme = FONTS[d.theme] ? d.theme : 'champagne';
    var lang = setLang(d.lang);
    var evs = (d.events || []).filter(function (e) { return e && (e.date || e.name || e.venue); });
    evs = evs.slice(0, lim.events).sort(function (a, b) { return ((a.date || '9') + (a.time || '')).localeCompare((b.date || '9') + (b.time || '')); });
    var dated = evs.filter(function (e) { return e.date; });
    return {
      theme: theme, plan: plan, lim: lim, bg: d.bg || (w.WL_BG && w.WL_BG[theme]) || '',
      p1: (d.p1 || '').trim() || 'Arjun', p2: (d.p2 || '').trim() || 'Meera',
      p1f: (d.p1_family || '').trim(), p2f: (d.p2_family || '').trim(),
      lang: lang, l2: L2,
      intro: (d.intro || '').trim() || (lang === 'ml' ? ML['Together with their families'] : (DEFAULTS[theme] || {}).intro || 'Together with their families'),
      line: (d.line || '').trim() || (lang === 'ml' ? ML['invite you to celebrate their wedding'] : (DEFAULTS[theme] || {}).line || 'invite you to celebrate their wedding'),
      message: (d.message || '').trim(),
      aboutP1: (d.about_p1 || '').trim(), aboutP2: (d.about_p2 || '').trim(), story: (d.story || '').trim(), notes: (d.notes || '').trim(),
      dress: (d.dress || '').trim(), dressColors: dressColors(d.dress_colors),
      closing: (d.closing || '').trim() || (lang === 'ml' ? ML['Your presence is the blessing we look forward to.'] : 'Your presence is the blessing we look forward to.'),
      events: evs,
      main: dated[Math.max(0, weddingIndex(dated))],
      photos: (d.photos || []).slice(0, lim.photos),
      venueArt: d.venue_art || '',
      music: lim.music ? (d.music || '') : '',
      contactName: (d.contact_name || '').trim(), contactPhone: (d.contact_phone || '').replace(/[^\d+]/g, ''),
      video: lim.video ? videoEmbed(d.video) : '', videoKind: d.video_kind || 'prewedding',
      gifts: lim.gifts ? (d.gifts || []).filter(function (g) { return g && (g.name || '').trim(); }) : [],
      giftsTaken: d.gifts_taken || [], giftNote: (d.gift_note || '').trim(),
      slug: d.slug || '', makeYours: !!d.makeYours, brandBig: !!d.brandBig, brand: d.brand || 'TheWedLink', domain: d.domain || w.WL_DOMAIN || 'thewedlink.in'
    };
  }

  // the couple's venue, painted in watercolour from a photo they upload (free on every plan)
  function venueArtHtml(v) {
    if (!v.venueArt) return '';
    var ev = v.main || v.events[0] || {};
    return '<section class="wl-sec wl-vart" data-sec="venue"><figure class="wl-va"><div class="wl-va-paper"><img class="wl-va-img" src="' + esc(v.venueArt) + '" alt="' + esc(ev.venue ? 'Painting of ' + ev.venue : 'Painting of the venue') + '" decoding="async"></div>' +
      '<figcaption><span class="wl-va-k">' + TH('Where we say yes') + '</span>' + (ev.venue ? '<b>' + esc(ev.venue) + '</b>' : '') + (ev.date ? '<span class="wl-va-d">' + esc(longDate(ev.date)) + '</span>' : '') + '</figcaption></figure></section>';
  }

  function eventsHtml(v, title) {
    if (!v.events.length) return '';
    var cards = v.events.map(function (ev) {
      var map = mapLink(ev);
      var st = EVSTYLE[v.theme], dp = ev.date ? parts(ev.date) : null;
      return '<article class="wl-ev">' + (st && dp ? '<div class="wl-ev-stub" aria-hidden="true"><span>' + DAYS[dp.wd].slice(0, 3) + '</span><b>' + dp.d + '</b><span>' + MONTHS[dp.mo].slice(0, 3) + '</span></div><div class="wl-ev-main">' : '') + evIcon(ev.name) + (TIMELINE[v.theme] && ev.time ? '<p class="wl-ev-t">' + esc(time12(ev.time)) + '</p>' : '') +
        '<h3>' + esc(ev.name || 'Wedding') + '</h3>' +
        (ev.date ? '<p class="wl-ev-when">' + esc(longDate(ev.date)) + (ev.time && !TIMELINE[v.theme] ? '<br>' + esc(time12(ev.time)) : '') + '</p>' : '') +
        (ev.venue ? '<p class="wl-ev-venue">' + esc(ev.venue) + '</p>' : '') +
        (ev.address ? '<p class="wl-ev-addr">' + nl2br(ev.address) + '</p>' : '') +
        '<div class="wl-ev-acts">' + (map ? '<a class="wl-btn" href="' + esc(map) + '" target="_blank" rel="noopener">' + TB('Directions') + '</a>' : '') +
        (ev.date ? '<a class="wl-btn ghost" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div>' +
        (st && dp ? '</div>' : '') + '</article>';
    }).join('');
    return '<section class="wl-sec wl-events' + (TIMELINE[v.theme] ? ' wl-tl' : EVSTYLE[v.theme] ? ' wl-ev-' + EVSTYLE[v.theme] : '') + '" data-sec="events"><h2>' + TH(v.events.length > 1 ? 'Celebrations' : 'The celebration') + '</h2>' + divider(v.theme) + cards + '</section>';
  }

  function rsvpHtml(v, mode) {
    if (!v.lim.rsvp || v.family) return '';
    var opts = '';
    for (var i = 1; i <= 10; i++) opts += '<option>' + i + '</option>';
    var multi = v.events.length > 1;
    var who = multi
      ? '<fieldset class="wl-fns"><legend>' + TL('Which celebrations will you join?') + '</legend>' +
        v.events.map(function (ev) { return '<label class="wl-chk"><input type="checkbox" name="fn" value="' + esc(ev.name || 'Wedding') + '" checked><span>' + esc(ev.name || 'Wedding') + (ev.date ? '<small>' + esc(longDate(ev.date)) + '</small>' : '') + '</span></label>'; }).join('') +
        '<label class="wl-chk wl-chk-no"><input type="checkbox" name="none" value="1"><span>' + TL("Sorry, can't make it") + '</span></label></fieldset>'
      : '<fieldset><legend>' + TL('Attending') + '</legend><label class="wl-radio"><input type="radio" name="attending" value="1" checked> ' + TL('Yes, with joy') + '</label>' +
        '<label class="wl-radio"><input type="radio" name="attending" value="0"> ' + TL("Sorry, can't make it") + '</label></fieldset>';
    return '<section class="wl-sec wl-rsvp" data-sec="rsvp"><h2 class="wl-rsvp-h">' + TH('Will you join us?') + '</h2>' + divider(v.theme) +
      '<form class="wl-form" novalidate>' +
      '<label>' + TL('Your name') + '<input name="name" required maxlength="80" autocomplete="name"></label>' +
      '<label>' + TL('Phone (optional)') + '<input name="phone" inputmode="tel" maxlength="15" autocomplete="tel"></label>' + who +
      '<label class="wl-guests">' + TL('Number of guests') + '<select name="guests">' + opts + '</select></label>' +
      '<label>' + TL('A note for the couple (optional)') + '<textarea name="message" rows="3" maxlength="400"></textarea></label>' +
      '<button class="wl-btn solid" type="submit">' + TB('Send RSVP') + '</button><p class="wl-form-msg" role="status"></p></form></section>';
  }

  // Free plan: an elegant 'Crafted by' seal that is part of the design
  function craftedMark(v, where) {
    var href = '/?ref=' + encodeURIComponent(v.slug || 'crafted') + '&amp;utm_source=invite&amp;utm_campaign=crafted';
    if (where === 'end') return sigCard(v.brand, href, v.theme);
    var rings = '<svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="12" cy="16" r="8.5" fill="none" stroke="currentColor" stroke-width="2.4"/><circle cx="20" cy="16" r="8.5" fill="none" stroke="currentColor" stroke-width="2.4" opacity=".6"/></svg>';
    return '<a class="wl-crafted wl-crafted-' + where + '" href="' + href + '" target="_blank" rel="noopener">' +
      '<span class="wl-crafted-seal">' + rings + '</span>' +
      '<span class="wl-crafted-t"><small>Crafted by</small><b>' + esc(v.brand) + '</b><em>' + esc(v.domain) + '</em></span></a>';
  }
  // a small floating seal on free and trial invites: rings in a gold ring, opens to the name for a moment, then rests as a seal
  function sealMark(v) {
    var href = '/?ref=' + encodeURIComponent(v.slug || 'seal') + '&amp;utm_source=invite&amp;utm_campaign=seal';
    return '<a class="wl-seal" href="' + href + '" target="_blank" rel="noopener" aria-label="Crafted by ' + esc(v.brand) + ', make your own invitation">' +
      '<span class="wl-seal-o"><svg viewBox="0 0 32 32" aria-hidden="true"><circle cx="12.5" cy="16" r="7.5"/><circle cx="19.5" cy="16" r="7.5"/></svg></span>' +
      '<span class="wl-seal-t"><small>Crafted by</small><b>' + esc(v.brand) + '</b></span><span class="wl-seal-a" aria-hidden="true">&rsaquo;</span></a>';
  }
  // the signature at the end of free and trial invites: three little invitations fan out, the rings draw, the name catches the light
  function sigCard(brand, href, theme) {
    var pick = ['kayal', 'mayil', 'rosewood', 'kasavu', 'satin'].filter(function (t) { return t !== theme; }).slice(0, 3);
    return '<a class="wl-sig" href="' + href + '" target="_blank" rel="noopener">' +
      '<span class="wl-sig-fan" aria-hidden="true">' + pick.map(function (t) { return '<i><img src="/assets/img/designs/' + t + '.jpg" alt="" loading="lazy"></i>'; }).join('') + '</span>' +
      '<svg class="wl-sig-rings" viewBox="0 0 64 32" aria-hidden="true"><circle cx="25" cy="16" r="11"/><circle cx="39" cy="16" r="11"/></svg>' +
      '<small>Crafted by</small><b>' + esc(brand) + '</b>' +
      '<span class="wl-sig-cta">Design your own invitation <span aria-hidden="true">&rarr;</span></span></a>';
  }
  w.WL_SIG = sigCard;

  function giftsHtml(v) {
    if (!v.gifts.length) return '';
    var taken = {};
    v.giftsTaken.forEach(function (id) { taken[id] = 1; });
    var left = v.gifts.filter(function (g) { return !taken[g.id]; }).length;
    var items = v.gifts.map(function (g) {
      var isTaken = !!taken[g.id];
      return '<li class="wl-gift' + (isTaken ? ' taken' : '') + '" data-gift="' + esc(g.id) + '">' +
        '<div class="wl-gift-t"><b>' + esc(g.name) + '</b>' + (g.note ? '<span>' + esc(g.note) + '</span>' : '') +
        (g.link && !isTaken ? '<a href="' + esc(g.link) + '" target="_blank" rel="noopener nofollow">See an example</a>' : '') + '</div>' +
        (isTaken ? '<em class="wl-gift-tag">Reserved</em>' : '<button type="button" class="wl-btn ghost wl-gift-pick">I\'ll gift this</button>') + '</li>';
    }).join('');
    return '<section class="wl-sec wl-gifts" data-sec="gifts"><h2>' + TH('Gift list') + '</h2>' + divider(v.theme) +
      '<p class="wl-gift-note">' + esc(v.giftNote || 'Your blessings are the best gift. If you would like to give something, here are a few things we would love. Pick one so nobody brings the same gift.') + '</p>' +
      '<p class="wl-gift-left">' + (left ? left + ' of ' + v.gifts.length + ' gifts still available' : 'Every gift has been picked. Thank you!') + '</p>' +
      '<ul class="wl-gift-list">' + items + '</ul>' +
      '<form class="wl-form wl-gift-form" hidden novalidate><p class="wl-gift-chosen"></p>' +
      '<label>Your name<input name="name" required maxlength="80" autocomplete="name"></label>' +
      '<label>Phone (optional)<input name="phone" inputmode="tel" maxlength="15" autocomplete="tel"></label>' +
      '<label>A note for the couple (optional)<textarea name="message" rows="2" maxlength="300"></textarea></label>' +
      '<button class="wl-btn solid" type="submit">Reserve this gift</button><button class="wl-btn ghost wl-gift-cancel" type="button">Choose another</button>' +
      '<p class="wl-form-msg" role="status"></p></form></section>';
  }


  /* ---------- Kayal: the backwaters in watercolour ---------- */
  var KY = '/assets/img/ky/';
  function kyImg(name, cls, lazy) { return '<img class="' + cls + '" src="' + KY + name + '.webp?v=1" alt="" aria-hidden="true"' + (lazy ? ' loading="lazy"' : '') + ' decoding="async">'; }
  function kyWreath(v) {
    // a thin laurel ring with the initials, like a printed monogram
    var leaves = '';
    for (var i = 0; i < 9; i++) {
      var a = 200 + i * 15, rad = a * Math.PI / 180, x = 50 + Math.cos(rad) * 40, y = 50 + Math.sin(rad) * 40;
      leaves += '<ellipse cx="' + f1(x) + '" cy="' + f1(y) + '" rx="5" ry="2" transform="rotate(' + (a + 60) + ' ' + f1(x) + ' ' + f1(y) + ')"/>';
      var a2 = 340 - i * 15, rad2 = a2 * Math.PI / 180, x2 = 50 + Math.cos(rad2) * 40, y2 = 50 + Math.sin(rad2) * 40;
      leaves += '<ellipse cx="' + f1(x2) + '" cy="' + f1(y2) + '" rx="5" ry="2" transform="rotate(' + (a2 - 60) + ' ' + f1(x2) + ' ' + f1(y2) + ')"/>';
    }
    return '<span class="ky-wreath" aria-hidden="true"><svg viewBox="0 0 100 100"><g fill="none" stroke="#8FA37A" stroke-width=".9">' + leaves + '</g><path d="M50,22 V78" stroke="#B8913F" stroke-width=".6"/></svg>' +
      '<b>' + esc(initial(v.p1)) + '</b><b>' + esc(initial(v.p2)) + '</b></span>';
  }
  // Kasavu: the lamp opening. A dark room, a brass nilavilakku; the wicks catch one by one, warm light fills the room,
  // the kasavu drapes part and the invitation appears. Painted art lives in /assets/img/kv/ (room, lamp, drape, garland).
  var KV_READY = true; // the painted art is in place (room, lamp, drape, garland)
  function kvOn() { return KV_READY || /[?&]lamp=new\b/.test(w.location.search); }
  function kvImg(n, cls) { return '<img class="' + cls + '" src="/assets/img/kv/' + n + '.webp?v=1" alt="" aria-hidden="true" decoding="async">'; }
  function kvCover(v, first) {
    var r = rng(11), dust = '', flames = '', i;
    // wick positions on the lamp's top dish, as % of the lamp box (tuned to the painted lamp)
    var WICKS = [[14.4, 22.4], [35.8, 21.8], [50, 23.2], [64.2, 21.8], [85.6, 22.2]];
    for (i = 0; i < WICKS.length; i++) flames += '<i class="kv-f" style="--x:' + WICKS[i][0] + ';--y:' + WICKS[i][1] + ';--d:' + [2, 1, 0, 1, 2][i] + '"></i>';
    for (i = 0; i < 16; i++) dust += '<i style="left:' + f1(8 + r() * 84) + '%;--t:' + f1(r() * 1.6) + 's;--u:' + f1(2.6 + r() * 2.4) + 's;--s:' + f1(.5 + r()) + '"></i>';
    return '<div class="wl-cover kv" role="dialog" aria-label="Invitation" data-act="1900" data-out="1700">' +
      kvImg('room', 'kv-room') + '<div class="kv-shade"></div><div class="kv-bloom"></div>' +
      '<div class="kv-text"><p class="kv-k">' + TB('The wedding of') + '</p><p class="kv-n">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p>' +
        (first && first.date ? '<p class="kv-d">' + esc(longDate(first.date)) + '</p>' : '') + '<span class="kv-rule" aria-hidden="true"></span></div>' +
      '<div class="kv-lamp"><b class="kv-halo"></b>' + kvImg('lamp', 'kv-lamp-img') + flames + '</div>' +
      '<button type="button" class="wl-open kv-btn">Light the lamp</button></div>';
  }
  function kyCover(v, first) {
    return '<div class="wl-cover ky" role="dialog" aria-label="Invitation" data-act="1500" data-out="1100">' +
      '<div class="ky-env">' +
        '<div class="ky-card">' + kyImg('hero', 'ky-card-art', false) + '</div>' +
        '<div class="ky-pocket"></div>' +
        '<div class="ky-flap"><div class="ky-flap-f">' + kyImg('liner', 'ky-liner', false) + '<svg class="ky-edge" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L50,100 L100,0" fill="none" stroke="#C9A75C" stroke-width="3" vector-effect="non-scaling-stroke"/></svg></div><div class="ky-flap-b"></div></div>' +
      '</div>' + kyWreath(v) +
      '<button type="button" class="wl-open ky-seal" aria-label="Open the invitation">' + kyImg('seal', 'ky-seal-img', false) + '<span>' + esc(initial(v.p1)) + '<i>&amp;</i>' + esc(initial(v.p2)) + '</span></button>' +
      '<div class="ky-cover-txt"><p class="ky-k">' + TB('Our forever begins') + '</p><p class="ky-script">' + TB('together') + '</p>' + (first && first.date ? '<p class="ky-d">' + esc(longDate(first.date)) + '</p>' : '') + '<p class="ky-tap">' + TB('Tap the seal') + '</p></div></div>';
  }
  function kyHead(title, sub) { return '<h2>' + TH(title) + '</h2>' + (sub ? '<p class="ky-sub">' + TB(sub) + '</p>' : '') + '<span class="ky-rule" aria-hidden="true"><i></i></span>'; }
  function kyVignette(name) {
    var n = (name || '').toLowerCase();
    if (/church|matrimony|betroth|minnu|manasammatham|nuptial|chapel|basilica|forane|engage/.test(n)) return 'church';
    if (/temple|muhurt|thali|kshet|guruvayur|kalyanam|vivah|nikah|masjid|anand/.test(n)) return 'temple';
    return 'glasses';
  }
  function kyPage(v, mode, photos, first, title) {
    var h = '', dp = first && first.date ? parts(first.date) : null;
    // 1. the painted arch: names, then scratch the blue to reveal the date
    h += '<header class="wl-hero ky-hero" data-sec="hero">' + kyImg('hero', 'ky-hero-art', false) + particles(ANIM[v.theme]) +
      '<div class="ky-hero-in">' + kyWreath(v) +
      '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
      '<p class="ky-k">' + TB('are getting married') + '</p>' +
      (dp ? '<div class="ky-scr' + (mode === 'editor' ? ' done' : '') + '"><p class="ky-scr-date">' + esc(longDate(first.date)) + (first.time ? '<span>' + esc(time12(first.time)) + '</span>' : '') + '</p>' +
        (mode === 'editor' ? '' : '<canvas aria-hidden="true"></canvas><button type="button" class="ky-scr-tap">' + TB('Scratch to reveal the date') + '</button>') + '</div>' : '') +
      (first && startOf(first) ? '<div class="wl-cd ky-cd">' + ['Days', 'Hours', 'Minutes', 'Seconds'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') + '</div><p class="wl-cd-done" hidden>Just married. Thank you for your blessings.</p>' : '') +
      '</div></header>';
    // 2. introducing: the terrace over the backwaters
    h += '<section class="wl-sec ky-intro" data-sec="couple"><div class="ky-intro-in"><p class="ky-k">' + TB('Introducing') + '</p>' + kyWreath(v) +
      '<div class="ky-pair"><div><h3>' + esc(v.p1) + '</h3>' + (v.p1f ? '<p>' + nl2br(v.p1f) + '</p>' : '') + (v.aboutP1 ? '<p class="ky-about">' + nl2br(v.aboutP1) + '</p>' : '') + '</div>' +
      '<span class="ky-amp" aria-hidden="true">&amp;</span><div><h3>' + esc(v.p2) + '</h3>' + (v.p2f ? '<p>' + nl2br(v.p2f) + '</p>' : '') + (v.aboutP2 ? '<p class="ky-about">' + nl2br(v.aboutP2) + '</p>' : '') + '</div></div>' +
      (v.message ? '<p class="ky-msg">' + nl2br(v.message) + '</p>' : '') + '</div>' + kyImg('terrace', 'ky-intro-art', true) + '</section>';
    // 3. our story: polaroids to swipe through
    if (photos.length || v.story) {
      h += '<section class="wl-sec ky-story" data-sec="story">' + kyImg('corner', 'ky-corner l', true) + kyImg('corner', 'ky-corner r', true) + kyHead('Our story');
      if (photos.length) h += '<div class="ky-pol-wrap"><button type="button" class="ky-pol-b p" aria-label="Previous photo">&#8249;</button><div class="ky-pols" data-sec="photos">' +
        photos.map(function (src, i) { return '<figure class="ky-pol" style="--r:' + [-2.5, 2, -1.2, 2.8, -2][i % 5] + 'deg"><img src="' + esc(src) + '" alt="Photo ' + (i + 1) + '" loading="lazy"><figcaption>' + ['The beginning', 'Our little moments', 'Always you', 'Forever starts here', 'Us'][i % 5] + '</figcaption></figure>'; }).join('') +
        '</div><button type="button" class="ky-pol-b n" aria-label="Next photo">&#8250;</button></div>';
      if (v.story) h += '<p class="ky-story-t">' + nl2br(v.story) + '</p>';
      h += '</section>';
    }
    // 4. schedule: each celebration on its own torn paper, with its own painting
    if (v.events.length) {
      h += venueArtHtml(v);
      h += '<section class="wl-sec ky-sched" data-sec="events"><div class="ky-band">' + kyImg('torn1', 'ky-band-bg', true) + '<h2>Schedule of events</h2><p class="ky-sub">' + (v.events.length > 1 ? v.events.length + ' celebrations' : 'The celebration') + '</p></div>';
      v.events.forEach(function (ev, i) {
        var m = mapLink(ev), blue = i % 2 === 1;
        h += '<article class="ky-ev' + (blue ? ' blue' : '') + '">' + (blue ? kyImg('torn2', 'ky-ev-bg', true) : kyImg(kyVignette((ev.name || '') + ' ' + (ev.venue || '')), 'ky-ev-art', true)) +
          '<div class="ky-ev-in">' + (ev.date ? '<p class="ky-k">' + esc(longDate(ev.date)) + '</p>' : '') + '<h3>' + esc(ev.name || 'Wedding') + '</h3>' +
          (ev.time ? '<p class="ky-ev-t">' + esc(time12(ev.time)) + '</p>' : '') + (ev.venue ? '<p class="ky-ev-v">' + esc(ev.venue) + '</p>' : '') + (ev.address ? '<p class="ky-ev-a">' + nl2br(ev.address) + '</p>' : '') +
          '<div class="wl-ev-acts">' + (m ? '<a class="wl-btn" href="' + esc(m) + '" target="_blank" rel="noopener">' + TB('Directions') + '</a>' : '') + (ev.date ? '<a class="wl-btn ghost" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div></div></article>';
      });
      if (v.main && v.main.venue && mode !== 'editor') h += '<div class="ky-map"><iframe loading="lazy" title="Map of ' + esc(v.main.venue) + '" src="https://maps.google.com/maps?q=' + encodeURIComponent([v.main.venue, v.main.address].filter(Boolean).join(', ')) + '&z=15&output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>';
      h += '</section>';
    }
    if (v.dress || v.dressColors.length) h += '<section class="wl-sec wl-dress ky-plain" data-sec="dress">' + kyHead('Dress code') + (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') + swatches(v.dressColors) + '</section>';
    if (v.notes) h += '<section class="wl-sec ky-plain" data-sec="notes">' + kyHead('Good to know') + '<p>' + nl2br(v.notes) + '</p></section>';
    h += videoHtml(v);
    // 5. RSVP inside an arch
    var rs = rsvpHtml(v, mode);
    if (rs) h += rs.replace(/<h2 class="wl-rsvp-h">[\s\S]*?<\/h2>/, '<div class="ky-arch">' + kyImg('corner', 'ky-corner l', true) + kyImg('church', 'ky-arch-art', true) + kyWreath(v) + '<h2>RSVP</h2><p class="ky-sub">' + TB('Kindly let us know if you can join us') + '</p>')
      .replace(/<\/form><\/section>$/, '</form></div></section>');
    h += giftsHtml(v);
    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      h += '<section class="wl-sec wl-contact ky-plain" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    h += '<div class="ky-foot" aria-hidden="true">' + kyImg('liner', 'ky-foot-art', true) + '</div>';
    return h;
  }
  // the blue watercolour strip guests scratch to see the date; confetti when it is gone
  function kyScratch(root) {
    var box = root.querySelector('.ky-scr'); if (!box || box.classList.contains('done')) return;
    var c = box.querySelector('canvas'), tap = box.querySelector('.ky-scr-tap'), finished = false;
    function finish() {
      if (finished) return; finished = true; box.classList.add('done'); kyConfetti(box);
      var cd = root.querySelector('.ky-cd'); if (cd) cd.classList.add('on');
    }
    tap.addEventListener('click', finish);
    function paint() {
      var r = box.getBoundingClientRect(); if (!r.width) return setTimeout(paint, 300);
      var dpr = w.devicePixelRatio || 1; c.width = r.width * dpr; c.height = r.height * dpr;
      var x = c.getContext('2d'); x.scale(dpr, dpr);
      var g = x.createLinearGradient(0, 0, r.width, r.height); g.addColorStop(0, '#2F5D9A'); g.addColorStop(.45, '#4F7FBF'); g.addColorStop(1, '#2A4F86');
      x.fillStyle = g; x.fillRect(0, 0, r.width, r.height);
      for (var i = 0; i < 40; i++) { x.fillStyle = 'rgba(255,255,255,' + (Math.random() * .08) + ')'; x.beginPath(); x.arc(Math.random() * r.width, Math.random() * r.height, 6 + Math.random() * 26, 0, 7); x.fill(); }
      x.globalCompositeOperation = 'destination-out';
      var down = false, n = 0, started = false;
      function at(e) { var b = c.getBoundingClientRect(), p = e.touches ? e.touches[0] : e; return [p.clientX - b.left, p.clientY - b.top]; }
      function rub(e) {
        if (!down || finished) return; e.preventDefault(); tap.style.opacity = 0;
        if (!started) { started = true; setTimeout(finish, 2600); }
        var p = at(e); x.beginPath(); x.arc(p[0], p[1], 20, 0, 7); x.fill();
        if (++n % 6) return;
        var d = x.getImageData(0, 0, c.width, c.height).data, clear = 0;
        for (var i = 3; i < d.length; i += 64) if (!d[i]) clear++;
        if (clear / (d.length / 64) > .3) finish();
      }
      c.addEventListener('pointerdown', function (e) { down = true; rub(e); });
      c.addEventListener('pointermove', rub);
      w.addEventListener('pointerup', function () { down = false; });
      c.addEventListener('touchmove', function (e) { down = true; rub(e); }, { passive: false });
    }
    paint();
  }
  function kyConfetti(box) {
    var r = rng(11), o = '';
    for (var i = 0; i < 46; i++) o += '<i style="--x:' + f1(-170 + r() * 340) + 'px;--y:' + f1(-200 - r() * 160) + 'px;--r:' + Math.floor(r() * 720 - 360) + 'deg;animation-delay:' + f1(r() * .15) + 's;background:' + ['#2F5D9A', '#9CC3E6', '#FFFFFF', '#C9D8EA', '#B8913F'][i % 5] + '"></i>';
    var el = doc.createElement('div'); el.className = 'ky-conf'; el.setAttribute('aria-hidden', 'true'); el.innerHTML = o; box.appendChild(el);
    setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 3200);
  }
  function kyPolaroids(root) {
    var s = root.querySelector('.ky-pols'); if (!s) return;
    root.querySelectorAll('.ky-pol-b').forEach(function (b) { b.addEventListener('click', function () { s.scrollBy({ left: (b.classList.contains('n') ? 1 : -1) * s.clientWidth * .8, behavior: 'smooth' }); }); });
  }

  /* ---------- Satin: blush silk drapes part on an embroidered stage ---------- */
  var ST = '/assets/img/st/';
  function stImg(name, cls, lazy) { return '<img class="' + cls + '" src="' + ST + name + '.webp?v=1" alt="" aria-hidden="true"' + (lazy ? ' loading="lazy"' : '') + ' decoding="async">'; }
  var ROMAN = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
  function stCover(v, first) {
    return '<div class="wl-cover st" role="dialog" aria-label="Invitation" data-act="450" data-out="2700">' +
      stImg('paper', 'st-c-paper', false) + '<span class="st-c-glow" aria-hidden="true"></span>' +
      '<div class="st-drape l">' + stImg('panel', '', false) + '<span class="st-sheen"></span></div>' +
      '<div class="st-drape r">' + stImg('panel-r', '', false) + '<span class="st-sheen"></span></div>' +
      stImg('cascade', 'st-c-cascade', false) + stImg('corner', 'st-c-corner l', false) + stImg('corner', 'st-c-corner r', false) +
      '<button type="button" class="wl-open st-plaque" aria-label="Open the invitation">' + stImg('plaque', 'st-plaque-img', false) +
        '<span class="st-plaque-t"><small>' + TB('The wedding of') + '</small>' + ((v.p1 + v.p2).length > 15 ? '<b class="two"><span>' + esc(v.p1) + '</span><i>&amp;</i><span>' + esc(v.p2) + '</span></b>' : '<b>' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</b>') + (first && first.date ? '<em>' + esc(longDate(first.date)) + '</em>' : '') + '</span></button>' +
      '<p class="st-tap">' + TB('Tap to open') + '</p></div>';
  }
  function stHead(title, kick) {
    return (kick ? '<p class="st-k">' + TB(kick) + '</p>' : '') + '<h2>' + TH(title) + '</h2><span class="st-rule" aria-hidden="true"><i></i></span>';
  }
  function stActs(story) {
    var s = String(story || '').trim(); if (!s) return [];
    var paras = s.split(/\n\s*\n/).map(function (x) { return x.trim(); }).filter(Boolean);
    if (paras.length > 1) return [paras.slice(0, Math.ceil(paras.length / 2)).join('\n\n'), paras.slice(Math.ceil(paras.length / 2)).join('\n\n')];
    var sent = s.match(/[^.!?]+[.!?]+["'”’]?\s*|[^.!?]+$/g) || [s];
    if (sent.length < 2) return [s];
    var half = Math.ceil(sent.length / 2);
    return [sent.slice(0, half).join('').trim(), sent.slice(half).join('').trim()];
  }
  function stScene(name) {
    var n = (name || '').toLowerCase();
    return /church|matrimony|betroth|minnu|manasammatham|nuptial|chapel|basilica|forane|cathedral|engage|mass|blessing/.test(n) ? 'church' : 'reception';
  }
  function stPage(v, mode, photos, first, title) {
    var h = '', dp = first && first.date ? parts(first.date) : null;
    // 1. the stage once the drapes have parted: names under the embroidered garland
    h += '<header class="wl-hero st-hero" data-sec="hero">' + stImg('paper', 'st-hero-bg', false) + stImg('cascade', 'st-hero-cascade', false) + particles(ANIM[v.theme]) +
      '<div class="st-hero-in"><span class="st-mono" aria-hidden="true">' + esc(initial(v.p1)) + '<i>&amp;</i>' + esc(initial(v.p2)) + '</span>' +
      '<p class="st-k">' + esc(v.intro) + '</p>' +
      '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
      '<p class="st-line">' + esc(v.line) + '</p>' +
      (dp ? '<div class="st-date"><span>' + esc(DAYS[dp.wd]) + '</span><b>' + dp.d + '</b><span>' + esc(MONTHS[dp.mo] + ' ' + dp.y) + '</span></div>' : '') +
      (first && first.venue ? '<p class="st-venue">' + esc(first.venue) + (first.time ? ' · ' + esc(time12(first.time)) : '') + '</p>' : '') +
      '</div>' + stImg('corner', 'st-hero-corner l', false) + stImg('corner', 'st-hero-corner r', false) + '</header>';
    // 2. countdown on a theatre ticket: admit two
    if (first && startOf(first)) h += '<section class="wl-sec st-tix" data-sec="count" aria-label="Countdown"><div class="st-ticket"><div class="st-t-main">' +
      '<p class="st-k">' + TB('Admit one · with love') + '</p><p class="st-t-n">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p>' +
      '<div class="wl-cd st-cd">' + ['Days', 'Hours', 'Mins', 'Secs'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') + '</div>' +
      '<p class="wl-cd-done" hidden>Just married. Thank you for your blessings.</p></div>' +
      '<div class="st-t-stub">' + (dp ? '<span>' + esc(MONTHS[dp.mo].slice(0, 3)) + '</span><b>' + dp.d + '</b><span>' + dp.y + '</span>' : '<b>&#10084;</b>') + '</div></div></section>';
    // 3. the couple in little stage frames
    if (v.aboutP1 || v.aboutP2 || v.p1f || v.p2f) {
      var cp = function (name, fam, about, ph) {
        return '<article class="st-cp"><div class="st-frame"><div class="st-frame-ph">' + (ph ? '<img src="' + esc(ph) + '" alt="' + esc(name) + '" loading="lazy">' : '<span>' + esc(initial(name)) + '</span>') + '</div>' +
          stImg('frame', 'st-frame-art', true) + '</div><h3>' + esc(name) + '</h3>' + (fam ? '<p class="st-fam">' + nl2br(fam) + '</p>' : '') + (about ? '<p>' + nl2br(about) + '</p>' : '') + '</article>';
      };
      h += '<section class="wl-sec st-couple" data-sec="couple">' + stHead('The couple', 'Starring') + '<div class="st-cp-grid">' + cp(v.p1, v.p1f, v.aboutP1, photos[1]) + cp(v.p2, v.p2f, v.aboutP2, photos[2]) + '</div>' +
        (v.message ? '<p class="st-msg">' + nl2br(v.message) + '</p>' : '') + '</section>';
    } else if (v.message) h += '<section class="wl-sec st-plain" data-sec="couple"><p class="st-msg">' + nl2br(v.message) + '</p></section>';
    // 4. our story as a theatre programme, in acts; the last act is the wedding itself
    var acts = stActs(v.story);
    if (acts.length) {
      var names = acts.length > 1 ? ['How it began', 'The question'] : ['Our story'];
      h += '<section class="wl-sec st-story" data-sec="story"><div class="st-prog">' + stImg('corner', 'st-prog-c l', true) + stImg('corner', 'st-prog-c r', true) +
        '<p class="st-k">' + TB('Tonight’s programme') + '</p><h2>' + TH('Our story') + '</h2><span class="st-rule" aria-hidden="true"><i></i></span><ol class="st-acts">' +
        acts.map(function (a, i) { return '<li><p class="st-act">' + TB('Act ' + ROMAN[i]) + ' · <em>' + esc(names[i]) + '</em></p><p>' + nl2br(a) + '</p></li>'; }).join('') +
        (first ? '<li class="st-finale"><p class="st-act">' + TB('Act ' + ROMAN[acts.length]) + ' · <em>' + TB('Happily ever after') + '</em></p><p>' + esc(v.p1) + ' &amp; ' + esc(v.p2) + ' say “I do”' +
          (first.date ? ', ' + esc(longDate(first.date)) : '') + (first.venue ? ', at ' + esc(first.venue) : '') + '. ' + TB('You are part of this scene.') + '</p></li>' : '') +
        '</ol></div></section>';
    }
    // 5. each celebration is a scene, with its own painting
    if (v.events.length) {
      h += venueArtHtml(v);
      h += '<section class="wl-sec st-events" data-sec="events">' + stHead('The celebrations', v.events.length > 1 ? v.events.length + ' scenes' : 'The scene');
      v.events.forEach(function (ev, i) {
        var m = mapLink(ev);
        h += '<article class="st-scene"><figure class="st-scene-art">' + stImg(stScene((ev.name || '') + ' ' + (ev.venue || '')), '', true) + '</figure>' +
          '<p class="st-k">' + TB('Scene ' + ROMAN[i % 10]) + '</p><h3>' + esc(ev.name || 'Wedding') + '</h3>' +
          (ev.date ? '<p class="st-when">' + esc(longDate(ev.date)) + (ev.time ? ' · ' + esc(time12(ev.time)) : '') + '</p>' : '') +
          (ev.venue ? '<p class="st-where">' + esc(ev.venue) + '</p>' : '') + (ev.address ? '<p class="st-addr">' + nl2br(ev.address) + '</p>' : '') +
          '<div class="wl-ev-acts">' + (m ? '<a class="wl-btn" href="' + esc(m) + '" target="_blank" rel="noopener">' + TB('Directions') + '</a>' : '') + (ev.date ? '<a class="wl-btn ghost" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div></article>';
      });
      if (v.main && v.main.venue && mode !== 'editor') h += '<div class="st-map"><iframe loading="lazy" title="Map of ' + esc(v.main.venue) + '" src="https://maps.google.com/maps?q=' + encodeURIComponent([v.main.venue, v.main.address].filter(Boolean).join(', ')) + '&z=15&output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>';
      h += '</section>';
    }
    // 6. dress code as satin swatches
    if (v.dress || v.dressColors.length) h += '<section class="wl-sec wl-dress st-dress" data-sec="dress">' + stHead('Dress code', 'Wardrobe') + (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') +
      (v.dressColors.length ? '<ul class="st-sw">' + v.dressColors.map(function (c) { return '<li><i style="--c:' + (c.hex || '#EAD8CF') + '"></i>' + esc(c.name) + '</li>'; }).join('') + '</ul>' : '') + '</section>';
    if (v.notes) h += '<section class="wl-sec st-plain" data-sec="notes">' + stHead('Good to know') + '<p>' + nl2br(v.notes) + '</p></section>';
    h += videoHtml(v);
    // 7. photos hung from a silk ribbon with little gold pegs
    if (photos.length > 1) {
      h += '<section class="wl-sec st-gal" data-sec="gallery">' + stHead('Our moments', 'Backstage') + '<p class="st-sub">' + photos.length + ' photos · tap one to view and save</p>' +
        '<div class="st-line"><span class="st-cord" aria-hidden="true"></span><div class="st-hang">' +
        photos.map(function (src, i) { return '<button type="button" class="wl-ph st-ph" data-i="' + i + '" style="--sw:' + ([1.6, -1.4, 1.1, -1.8, 1.3][i % 5]) + 'deg;--d:' + (i % 4) * .4 + 's" aria-label="Open photo ' + (i + 1) + '"><span class="st-peg" aria-hidden="true"></span><img src="' + esc(src) + '" alt="Photo ' + (i + 1) + '" loading="lazy"></button>'; }).join('') +
        '</div></div><p class="st-swipe" aria-hidden="true">' + TB('Swipe') + ' &rarr;</p></section>';
    }
    // 8. RSVP: take your seat
    var rs = rsvpHtml(v, mode);
    if (rs) h += rs.replace(/<h2 class="wl-rsvp-h">[\s\S]*?<form class="wl-form"/, stImg('ribbon', 'st-rsvp-rib', true) + stHead('Take your seat', 'RSVP') +
      '<p class="st-sub">' + TB('A seat is saved for you. Tap it to reply.') + '</p><div class="st-seats" role="group" aria-label="Choose your seat">' +
      [0, 1, 2, 3, 4].map(function (i) { return '<button type="button" class="st-seat' + (i === 2 ? ' you' : '') + '" aria-label="Take this seat">' + stImg('seat', '', true) + (i === 2 ? '<span>' + TB('Yours') + '</span>' : '') + '</button>'; }).join('') +
      '</div><form class="wl-form' + (mode === 'editor' ? '' : ' st-closed') + '"');
    h += giftsHtml(v);
    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      h += '<section class="wl-sec wl-contact st-plain" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    // 9. curtain call: the drapes close again on a thank you
    h += '<div class="st-call" aria-hidden="true">' + stImg('paper', 'st-call-bg', true) + '<div class="st-call-in"><p class="st-k">' + TB('With love') + '</p><p class="st-call-n">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p></div>' +
      '<div class="st-drape l">' + stImg('panel', '', true) + '</div><div class="st-drape r">' + stImg('panel-r', '', true) + '</div>' + stImg('cascade', 'st-call-cascade', true) +
      '<div class="st-call-plaque">' + stImg('plaque', '', true) + '<span>' + TB('Thank you') + '</span></div></div>';
    return h;
  }
  function stWire(root, mode) {
    var seats = root.querySelectorAll('.st-seat');
    seats.forEach(function (s) {
      s.addEventListener('click', function () {
        seats.forEach(function (o) { o.classList.remove('taken'); });
        s.classList.add('taken'); root.querySelector('.st-seats').classList.add('chosen');
        var f = root.querySelector('.wl-rsvp .wl-form');
        if (f && f.classList.contains('st-closed')) { f.classList.remove('st-closed'); setTimeout(function () { var i = f.querySelector('input'); if (i) i.focus({ preventScroll: true }); }, 500); }
      });
    });
    var call = root.querySelector('.st-call'); if (!call) return;
    if (mode === 'editor' || !('IntersectionObserver' in w)) { call.classList.add('on'); return; }
    var io = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { call.classList.add('on'); io.disconnect(); } }, { threshold: .55 });
    io.observe(call);
  }

  /* ---------- Kumkum: maroon silk, a sealed envelope, old gold paper ---------- */
  function kkImg(src, cls, lazy) { return '<img class="' + cls + '" src="/assets/img/' + src + '.webp?v=1" alt="" aria-hidden="true"' + (lazy ? ' loading="lazy"' : '') + ' decoding="async">'; }
  // a small gold ornament for the top of the card: a lotus on a flourish, used by every faith's card
  function kkEmblem(cls) {
    return '<svg class="' + (cls || 'kk-emb') + '" viewBox="0 0 120 60" aria-hidden="true"><g fill="none" stroke="url(#wlFoilD)" stroke-width="1.3" stroke-linecap="round">' +
      '<path d="M60,40 C52,32 52,20 60,10 C68,20 68,32 60,40Z"/><path d="M60,40 C50,38 42,30 41,19 C51,22 57,30 60,40Z"/><path d="M60,40 C70,38 78,30 79,19 C69,22 63,30 60,40Z"/>' +
      '<path d="M60,40 C46,44 34,40 27,31 M60,40 C74,44 86,40 93,31"/><path d="M8,46 C26,46 40,52 60,46 C80,52 94,46 112,46"/><path d="M22,52 C38,50 48,56 60,52 C72,56 82,50 98,52" stroke-width=".8"/></g>' +
      '<circle cx="60" cy="46" r="2.2" fill="url(#wlFoilD)"/><circle cx="8" cy="46" r="1.6" fill="url(#wlFoilD)"/><circle cx="112" cy="46" r="1.6" fill="url(#wlFoilD)"/></svg>';
  }
  function kkSeal(v) {
    var d = '', n = 24;
    for (var i = 0; i <= n; i++) { var a = i / n * Math.PI * 2, rr = 47 + (i % 2 ? 2.4 : -1.6) + Math.sin(i * 2.3) * 1.3; d += (i ? 'L' : 'M') + f1(50 + Math.cos(a) * rr) + ',' + f1(50 + Math.sin(a) * rr); }
    return '<svg viewBox="0 0 100 100" aria-hidden="true"><defs><radialGradient id="kkWax" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#C2404F"/><stop offset=".45" stop-color="#8E1A2B"/><stop offset=".85" stop-color="#5E0C19"/><stop offset="1" stop-color="#480812"/></radialGradient></defs>' +
      '<path d="' + d + 'Z" fill="url(#kkWax)"/><circle cx="50" cy="50" r="32" fill="none" stroke="#3E0710" stroke-width="2.4" opacity=".6"/><circle cx="50" cy="50" r="29.5" fill="none" stroke="url(#wlFoil)" stroke-width="1.4"/>' +
      '<text x="50" y="60" text-anchor="middle" font-family="Pinyon Script, cursive" font-size="29" fill="url(#wlFoil)">' + esc(initial(v.p1)) + '<tspan font-size="14">&amp;</tspan>' + esc(initial(v.p2)) + '</text></svg>';
  }
  function kkTassel() {
    return '<svg class="kk-tassel" viewBox="0 0 40 120" aria-hidden="true"><path d="M20,0 C14,14 26,24 20,40" fill="none" stroke="url(#wlFoil)" stroke-width="2"/><ellipse cx="20" cy="44" rx="6" ry="5" fill="url(#wlFoil)"/>' +
      '<path d="M14,48 H26 L28,54 H12Z" fill="url(#wlFoilD)"/><g stroke="url(#wlFoil)" stroke-width="1.3">' +
      [12, 14.5, 17, 19.5, 22, 24.5, 27].map(function (x, i) { return '<path d="M' + (x + .5) + ',54 L' + f1(x - 2 + i * .7) + ',' + (108 + (i % 3) * 4) + '"/>'; }).join('') + '</g></svg>';
  }
  function kkCover(v, first) {
    var dp = first && first.date ? parts(first.date) : null;
    return '<div class="wl-cover kk" role="dialog" aria-label="Invitation" data-act="1350" data-out="1000">' +
      '<div class="kk-silk"></div>' + kkImg('rw/corner', 'kk-c-rose l', false) + kkImg('rw/corner', 'kk-c-rose r', false) +
      '<div class="kk-env"><div class="kk-env-back"></div>' +
        '<div class="kk-card">' + kkEmblem() + '<p class="kk-card-n"><span>' + esc(v.p1) + '</span><i>&amp;</i><span>' + esc(v.p2) + '</span></p>' +
          (dp ? '<p class="kk-card-d">' + ('0' + dp.d).slice(-2) + ' · ' + ('0' + (dp.mo + 1)).slice(-2) + ' · ' + dp.y + '</p>' : '') +
          (first && first.venue ? '<p class="kk-card-v">' + esc(first.venue) + '</p>' : '') + '</div>' +
        '<div class="kk-pocket"><svg class="kk-pocket-line" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path d="M0,30 L50,62 L100,30" fill="none" stroke="#B8913F" stroke-width="1.6" vector-effect="non-scaling-stroke"/><path d="M4,36 L50,66 L96,36" fill="none" stroke="#B8913F" stroke-width=".7" opacity=".6" vector-effect="non-scaling-stroke"/></svg></div>' +
        '<button type="button" class="wl-open kk-seal" aria-label="Break the seal and open the invitation">' + kkSeal(v) + '</button>' + kkTassel() +
      '</div>' +
      '<div class="kk-c-txt"><p class="kk-tap">' + TB('Tap the seal to open') + '</p><p class="kk-c-line">' + TB('A celebration of love,') + '<br>' + TB('and everyone we love.') + '</p></div></div>';
  }
  function kkHead(title, kick, cls) { return (kick ? '<p class="kk-k">' + TB(kick) + '</p>' : '') + '<h2' + (cls ? ' class="' + cls + '"' : '') + '>' + TH(title) + '</h2><span class="kk-rule" aria-hidden="true"><i></i></span>'; }
  var KK_CAPS = [['The beginning', 'Some stories simply find you.'], ['Through your eyes', 'You, as I see you.'], ['Here, always', 'Today, and every day after.'], ['Little moments', 'Together, naturally.'], ['Closer', 'Right here, with you.'], ['The road ahead', 'Every adventure, together.']];
  function kkPage(v, mode, photos, first, title) {
    var h = '', dp = first && first.date ? parts(first.date) : null;
    // 1. on the maroon silk: the blessing, the names and the couple in a torn-paper frame
    h += '<header class="wl-hero kk-hero" data-sec="hero"><div class="kk-silk"></div>' + kkImg('rw/garland', 'kk-garland', false) + particles(ANIM[v.theme]) +
      '<div class="kk-hero-in">' + kkEmblem() + (v.intro ? '<p class="kk-intro">' + esc(v.intro) + '</p>' : '') +
      '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
      (v.line ? '<p class="kk-line">' + esc(v.line) + '</p>' : '') + '</div>' +
      (photos[0] ? '<figure class="kk-photo" data-sec="photos"><img src="' + esc(photos[0]) + '" alt="' + esc(title) + '">' + kkImg('rw/corner', 'kk-photo-rose', false) + '</figure>'
        : mode === 'editor' ? '<figure class="kk-photo kk-photo-empty" data-sec="photos"><span>Add your photo in the Photos step</span></figure>' : '') +
      '<span class="kk-scroll" aria-hidden="true">' + TB('Scroll') + '<i></i></span></header>';
    // 2. a date to remember: guests scratch the gold to see it
    if (dp) {
      h += '<section class="wl-sec kk-paper kk-date" data-sec="date">' + kkHead('A date to remember', 'Save the date') +
        '<div class="kk-scr' + (mode === 'editor' ? ' done' : '') + '"><div class="kk-scr-in"><span class="kk-scr-wd">' + DAYS[dp.wd] + '</span><b>' + dp.d + '</b><span class="kk-scr-my">' + MONTHS[dp.mo] + ' ' + dp.y + '</span>' +
          '<span class="kk-scr-ev">' + esc(first.name || 'Wedding') + (first.time ? ' · ' + esc(time12(first.time)) : '') + '</span></div>' +
          (mode === 'editor' ? '' : '<canvas aria-hidden="true"></canvas><button type="button" class="kk-scr-tap">' + TB('Scratch to reveal the date') + '</button>') + '</div>' +
        (startOf(first) ? '<div class="wl-cd kk-cd">' + ['Days', 'Hours', 'Minutes', 'Seconds'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') + '</div><p class="wl-cd-done" hidden>Just married. Thank you for your blessings.</p>' : '') +
        '</section>';
    }
    // 3. the invitation itself, on a torn sheet of old paper
    h += '<section class="wl-sec kk-inv" data-sec="couple"><div class="kk-sheet kk-paper">' + kkImg('rw/corner', 'kk-sheet-rose', true) +
      '<p class="kk-k">' + TB('Together with their families') + '</p>' + kkEmblem('kk-emb sm') +
      '<p class="kk-msg">' + (v.message ? nl2br(v.message) : TB('With hearts full of love, we invite you to celebrate the wedding of')) + '</p>' +
      '<div class="kk-pp"><h3>' + esc(v.p1) + '</h3>' + (v.p1f ? '<p>' + nl2br(v.p1f) + '</p>' : '') + (v.aboutP1 ? '<p class="kk-about">' + nl2br(v.aboutP1) + '</p>' : '') + '</div>' +
      '<p class="kk-amp" aria-hidden="true">&amp;</p>' +
      '<div class="kk-pp"><h3>' + esc(v.p2) + '</h3>' + (v.p2f ? '<p>' + nl2br(v.p2f) + '</p>' : '') + (v.aboutP2 ? '<p class="kk-about">' + nl2br(v.aboutP2) + '</p>' : '') + '</div>' +
      '<p class="kk-tag">' + TB('Two hearts. Two families.') + '<br>' + TB('A lifetime still to come.') + '</p></div></section>';
    // 4. the celebrations: one card each, gold on maroon and ink on paper by turns
    if (v.events.length) {
      h += venueArtHtml(v);
      h += '<section class="wl-sec kk-evs" data-sec="events">' + kkHead(v.events.length > 1 ? 'The celebrations' : 'The celebration', 'Let the celebrations begin');
      v.events.forEach(function (ev, i) {
        var m = mapLink(ev), p = ev.date ? parts(ev.date) : null;
        h += '<article class="kk-ev' + (i % 2 ? ' paper kk-paper' : '') + '">' +
          '<div class="kk-ev-top">' + evIcon(ev.name) + '<h3>' + esc(ev.name || 'Wedding') + '</h3></div>' +
          (p ? '<div class="kk-ev-date"><span>' + DAYS[p.wd] + '</span><b>' + p.d + '</b><span>' + MONTHS[p.mo] + '<br>' + p.y + '</span></div>' : '') +
          (ev.time ? '<p class="kk-ev-t">' + esc(time12(ev.time)) + '</p>' : '') +
          (ev.venue ? '<p class="kk-k">' + TB('Join us at') + '</p><p class="kk-ev-v">' + esc(ev.venue) + '</p>' : '') + (ev.address ? '<p class="kk-ev-a">' + nl2br(ev.address) + '</p>' : '') +
          '<div class="wl-ev-acts">' + (m ? '<a class="wl-btn" href="' + esc(m) + '" target="_blank" rel="noopener">' + TB('Directions') + ' ↗</a>' : '') + (ev.date ? '<a class="wl-btn ghost" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div></article>';
      });
      h += '</section>';
    }
    // 5. our story: the photos as framed prints to swipe through
    var story = photos.length > 2 ? photos.slice(1, -1) : photos.length === 2 ? photos.slice(1) : [];
    if (story.length || v.story) {
      h += '<section class="wl-sec kk-paper kk-story" data-sec="story">' + kkHead('Our story', story.length > 1 ? story.length + ' frames, one forever' : 'How it began');
      if (story.length) {
        h += '<div class="kk-sl"><div class="kk-slides" data-sec="gallery">' + story.map(function (src, i) {
          var c = KK_CAPS[i % KK_CAPS.length];
          return '<figure class="kk-slide"><div class="kk-print" style="--r:' + [-2, 1.6, -1.2, 2.2, -1.6, 1.2][i % 6] + 'deg"><img src="' + esc(src) + '" alt="Photo ' + (i + 1) + '" loading="lazy"><span class="kk-no">' + ('0' + (i + 1)).slice(-2) + '</span></div>' +
            '<figcaption><small>' + TB(c[0]) + '</small>' + TB(c[1]) + '</figcaption></figure>';
        }).join('') + '</div>' +
        (story.length > 1 ? '<div class="kk-sl-nav"><button type="button" class="kk-sl-b p" aria-label="Previous photo">&#8249;</button><span class="kk-dots">' + story.map(function (_, i) { return '<i' + (i ? '' : ' class="on"') + '></i>'; }).join('') + '</span><button type="button" class="kk-sl-b n" aria-label="Next photo">&#8250;</button></div>' : '') + '</div>';
      }
      if (v.story) h += '<p class="kk-story-t">' + nl2br(v.story) + '</p>';
      h += '</section>';
    }
    if (v.dress || v.dressColors.length) h += '<section class="wl-sec wl-dress kk-plain" data-sec="dress">' + kkHead('Dress code') + (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') + swatches(v.dressColors) + '</section>';
    if (v.notes) h += '<section class="wl-sec kk-plain" data-sec="notes">' + kkHead('Good to know') + '<p>' + nl2br(v.notes) + '</p></section>';
    h += videoHtml(v);
    // 6. RSVP, with a note of wishes for the couple
    var rs = rsvpHtml(v, mode);
    if (rs) h += rs.replace(/<h2 class="wl-rsvp-h">[\s\S]*?<\/h2>/, '<div class="kk-wish">' + '<p class="kk-k">' + TB('A little note from you') + '</p><h2 class="wl-rsvp-h">' + TH('Will you join us?') + '</h2><p class="kk-sub">' + TB('Send us your reply, and your wishes and blessings') + '</p><span class="kk-rule" aria-hidden="true"><i></i></span>')
      .replace(/<\/form><\/section>$/, '</form></div></section>');
    h += giftsHtml(v);
    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      h += '<section class="wl-sec wl-contact kk-plain" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    // 7. a last photo on the silk before the sign-off
    var last = photos.length > 2 ? photos[photos.length - 1] : '';
    h += '<section class="wl-sec kk-close" data-sec="closing"><div class="kk-silk"></div><h2>' + TB('We look forward to') + '<br><em>' + TB('celebrating with you') + '</em></h2>' +
      '<p class="kk-close-t">' + TB('Your presence and blessings will make our celebration complete.') + '</p>' +
      (last ? '<figure class="kk-photo kk-photo-end"><img src="' + esc(last) + '" alt="" loading="lazy"></figure>' : '') + '</section>';
    return h;
  }
  // the gold foil guests scratch to see the date; gold and red confetti when it is gone
  function kkScratch(root) {
    var box = root.querySelector('.kk-scr'); if (!box || box.classList.contains('done')) return;
    var c = box.querySelector('canvas'), tap = box.querySelector('.kk-scr-tap'), finished = false;
    function finish() {
      if (finished) return; finished = true; box.classList.add('done');
      var r = rng(7), o = '';
      for (var i = 0; i < 46; i++) o += '<i style="--x:' + f1(-170 + r() * 340) + 'px;--y:' + f1(-200 - r() * 160) + 'px;--r:' + Math.floor(r() * 720 - 360) + 'deg;animation-delay:' + f1(r() * .15) + 's;background:' + ['#C9A24A', '#F4DE95', '#8E1A2B', '#FFF6E0', '#B8913F'][i % 5] + '"></i>';
      var el = doc.createElement('div'); el.className = 'ky-conf kk-conf'; el.setAttribute('aria-hidden', 'true'); el.innerHTML = o; box.appendChild(el);
      setTimeout(function () { if (el.parentNode) el.parentNode.removeChild(el); }, 3200);
    }
    tap.addEventListener('click', finish);
    function paint() {
      var r = box.getBoundingClientRect(); if (!r.width) return setTimeout(paint, 300);
      var dpr = w.devicePixelRatio || 1; c.width = r.width * dpr; c.height = r.height * dpr;
      var x = c.getContext('2d'); x.scale(dpr, dpr);
      var g = x.createLinearGradient(0, 0, r.width, r.height);
      g.addColorStop(0, '#9A7425'); g.addColorStop(.3, '#F1D98C'); g.addColorStop(.5, '#B8902F'); g.addColorStop(.72, '#FBEBB8'); g.addColorStop(1, '#8C6A1E');
      x.fillStyle = g; x.fillRect(0, 0, r.width, r.height);
      for (var i = 0; i < 260; i++) { x.fillStyle = 'rgba(' + (Math.random() < .5 ? '255,250,225,' : '90,60,10,') + (Math.random() * .18) + ')'; x.fillRect(Math.random() * r.width, Math.random() * r.height, 1.5, 1.5); }
      x.strokeStyle = 'rgba(90,60,10,.35)'; x.lineWidth = 1; x.strokeRect(8, 8, r.width - 16, r.height - 16);
      x.globalCompositeOperation = 'destination-out';
      var down = false, n = 0, started = false;
      function at(e) { var b = c.getBoundingClientRect(), p = e.touches ? e.touches[0] : e; return [p.clientX - b.left, p.clientY - b.top]; }
      function rub(e) {
        if (!down || finished) return; e.preventDefault(); tap.style.opacity = 0;
        if (!started) { started = true; setTimeout(finish, 2600); }
        var p = at(e); x.beginPath(); x.arc(p[0], p[1], 22, 0, 7); x.fill();
        if (++n % 6) return;
        var d = x.getImageData(0, 0, c.width, c.height).data, clear = 0;
        for (var i = 3; i < d.length; i += 64) if (!d[i]) clear++;
        if (clear / (d.length / 64) > .3) finish();
      }
      c.addEventListener('pointerdown', function (e) { down = true; rub(e); });
      c.addEventListener('pointermove', rub);
      w.addEventListener('pointerup', function () { down = false; });
      c.addEventListener('touchmove', function (e) { down = true; rub(e); }, { passive: false });
    }
    paint();
  }
  function kkSlider(root) {
    var s = root.querySelector('.kk-slides'); if (!s) return;
    var dots = root.querySelectorAll('.kk-dots i');
    root.querySelectorAll('.kk-sl-b').forEach(function (b) { b.addEventListener('click', function () { s.scrollBy({ left: (b.classList.contains('n') ? 1 : -1) * s.clientWidth, behavior: 'smooth' }); }); });
    s.addEventListener('scroll', function () { var k = Math.round(s.scrollLeft / Math.max(1, s.clientWidth)); dots.forEach(function (d, i) { d.classList.toggle('on', i === k); }); }, { passive: true });
  }

  /* ---------- Kolam: carved temple doors open onto a gopuram at dawn ---------- */
  var KL = '/assets/img/kl/';
  function klImg(name, cls, lazy) { return '<img class="' + cls + '" src="' + KL + name + '.webp?v=1" alt="" aria-hidden="true"' + (lazy ? ' loading="lazy"' : '') + ' decoding="async">'; }
  function klDots() {
    // a small kolam: dots joined by one looping line, drawn as it comes into view
    return '<svg class="kl-dots" viewBox="0 0 120 24" aria-hidden="true"><path d="M4,12 H40 M80,12 H116" stroke="currentColor" stroke-width=".8"/>' +
      '<path d="M60,2 C70,2 70,12 60,12 C50,12 50,22 60,22 C70,22 70,12 60,12 C50,12 50,2 60,2Z M48,12 C48,6 54,2 60,2 M72,12 C72,18 66,22 60,22" fill="none" stroke="currentColor" stroke-width="1"/>' +
      '<g fill="currentColor"><circle cx="60" cy="7" r="1.2"/><circle cx="60" cy="17" r="1.2"/><circle cx="52" cy="12" r="1.2"/><circle cx="68" cy="12" r="1.2"/><circle cx="44" cy="12" r="1"/><circle cx="76" cy="12" r="1"/></g></svg>';
  }
  function klHead(title, kick) { return (kick ? '<p class="kl-k">' + esc(kick) + '</p>' : '') + '<h2>' + TH(title) + '</h2>' + klDots(); }
  function klCover(v, first) {
    var dp = first && first.date ? parts(first.date) : null;
    return '<div class="wl-cover kl" role="dialog" aria-label="Invitation" data-act="2100" data-out="900"><div class="kl-stage">' +
      '<div class="kl-in">' + klImg('gopuram', 'kl-gop', false) + '</div>' +
      '<div class="kl-door l">' + klImg('door-l', '', false) + '</div><div class="kl-door r">' + klImg('door-r', '', false) + '</div>' +
      klImg('frame', 'kl-frame', false) + '</div>' +
      '<div class="kl-c-txt"><p class="kl-c-k">' + TB('The wedding of') + '</p><p class="kl-c-n">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p>' +
      (dp ? '<p class="kl-c-d">' + ('0' + dp.d).slice(-2) + ' · ' + ('0' + (dp.mo + 1)).slice(-2) + ' · ' + dp.y + '</p>' : '') +
      '<button type="button" class="wl-open kl-c-btn">' + TB('Open the doors') + '</button></div></div>';
  }
  function klEvImg(ev) {
    var n = ((ev.name || '') + ' ' + (ev.venue || '')).toLowerCase();
    if (/church|basilica|cathedral|forane|chapel|nuptial|matrimony|\bst\.? /.test(n)) return 'church';
    if (/reception|sangeet|cocktail|party|dinner|night|banquet|hotel|resort|convention|ballroom|lawn/.test(n)) return 'reception';
    return 'mandapam';
  }
  function klPage(v, mode, photos, first, title) {
    var h = '', dp = first && first.date ? parts(first.date) : null, pad = function (n) { return ('0' + n).slice(-2); };
    // 1. the gopuram at dawn, names in the sky, a thoranam across the top
    h += '<header class="wl-hero kl-hero" data-sec="hero">' + klImg('gopuram', 'kl-hero-img', false) + klImg('thoranam', 'kl-thor', false) + particles(ANIM[v.theme]) +
      '<div class="kl-hero-in"><p class="kl-k">' + TB('The wedding of') + '</p>' +
      '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' + klDots() +
      (dp ? '<p class="kl-num">' + pad(dp.d) + ' · ' + pad(dp.mo + 1) + ' · ' + dp.y + '</p>' : '') + '</div></header>';
    // 2. the invitation, on cream paper with gold corners
    h += '<section class="wl-sec kl-inv" data-sec="card">' + klImg('corner', 'kl-corner tl', true) + klImg('corner', 'kl-corner br', true) +
      '<p class="kl-intro">' + esc(v.intro) + '</p>' +
      (photos[0] ? '<figure class="kl-photo" data-sec="photos"><img src="' + esc(photos[0]) + '" alt="' + esc(title) + '"></figure>' : '') +
      '<p class="kl-inv-n">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p>' + klDots() +
      '<p class="kl-inv-line">' + esc(v.line) + '</p>' +
      (v.p1f || v.p2f ? '<div class="kl-fam"><p>' + nl2br(v.p1f || '') + '</p><span aria-hidden="true">&amp;</span><p>' + nl2br(v.p2f || '') + '</p></div>' : '') +
      (v.message ? '<p class="kl-msg">' + nl2br(v.message) + '</p>' : '') + '</section>';
    // 3. countdown on Kanjivaram silk
    if (first && startOf(first)) h += '<section class="wl-sec wl-count kl-count" data-sec="count" aria-label="Countdown"><div class="kl-count-in"><p class="kl-k">' + TB('The celebration begins in') + '</p><div class="wl-cd kl-cd">' +
      ['Days', 'Hours', 'Minutes', 'Seconds'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') +
      '</div><p class="wl-cd-done" hidden>Just married. Thank you for the blessings.</p>' + (dp ? '<p class="kl-cd-date">' + esc(longDate(first.date)) + '</p>' : '') + '</div></section>';
    // 4. the couple and their story
    if (v.aboutP1 || v.aboutP2) {
      var cp = function (name, about, ph) {
        return '<article class="kl-cp"><div class="kl-cp-ph">' + (ph ? '<img src="' + esc(ph) + '" alt="' + esc(name) + '" loading="lazy">' : '<span>' + esc(initial(name)) + '</span>') + '</div><h3>' + esc(name) + '</h3>' + (about ? '<p>' + nl2br(about) + '</p>' : '') + '</article>';
      };
      h += '<section class="wl-sec kl-couple" data-sec="couple">' + klHead('The couple') + '<div class="kl-cp-grid">' + cp(v.p1, v.aboutP1, photos[1]) + cp(v.p2, v.aboutP2, photos[2]) + '</div></section>';
    }
    if (v.story) h += '<section class="wl-sec kl-story" data-sec="story">' + klHead('Our story') + '<p>' + nl2br(v.story) + '</p></section>';
    // 5. each celebration with a painting of where it happens
    if (v.events.length) {
      h += venueArtHtml(v);
      var lastDay = null;
      h += '<section class="wl-sec kl-sched" data-sec="events">' + klHead('The celebrations') + '<div class="kl-evs">';
      v.events.forEach(function (ev) {
        if (ev.date && ev.date !== lastDay && v.events.length > 1) { lastDay = ev.date; h += '<p class="kl-day"><span>' + esc(longDate(ev.date)) + '</span></p>'; }
        var m = mapLink(ev);
        h += '<article class="kl-ev">' + klImg(klEvImg(ev), 'kl-ev-img', true) + '<div class="kl-ev-in"><h3>' + esc(ev.name || 'Wedding') + '</h3>' +
          (ev.date || ev.time ? '<p class="kl-when">' + (ev.date ? esc(longDate(ev.date)) : '') + (ev.date && ev.time ? ' · ' : '') + (ev.time ? esc(time12(ev.time)) : '') + '</p>' : '') +
          (ev.venue ? '<p class="kl-ev-v">' + esc(ev.venue) + '</p>' : '') + (ev.address ? '<p class="kl-addr">' + nl2br(ev.address) + '</p>' : '') +
          '<div class="wl-ev-acts">' + (m ? '<a class="wl-btn" href="' + esc(m) + '" target="_blank" rel="noopener">' + TB('Directions') + '</a>' : '') +
          (ev.date ? '<a class="wl-btn ghost" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div></div></article>';
      });
      h += '</div></section>';
      var mv = v.main && v.main.venue ? v.main : v.events.filter(function (e) { return e.venue; })[0];
      if (mv && mv.venue) {
        var q = [mv.venue, mv.address].filter(Boolean).join(', ');
        h += '<section class="wl-sec kl-loc" data-sec="venue">' + klHead('Location', mv.name || '') + '<h3>' + esc(mv.venue) + '</h3>' + (mv.address ? '<p class="kl-addr">' + nl2br(mv.address) + '</p>' : '') +
          (mode === 'editor' ? '<div class="kl-map kl-map-ph">Map of ' + esc(mv.venue) + '</div>' : '<div class="kl-map"><iframe loading="lazy" title="Map of ' + esc(mv.venue) + '" src="https://maps.google.com/maps?q=' + encodeURIComponent(q) + '&z=15&output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>') + '</section>';
      }
    }
    // 6. dress code, notes, film, photos
    if (v.dress || v.dressColors.length) h += '<section class="wl-sec wl-dress kl-dress" data-sec="dress">' + klHead('Dress code') + (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') + swatches(v.dressColors) + '</section>';
    if (v.notes) h += '<section class="wl-sec kl-notes" data-sec="notes">' + klHead('Good to know') + '<p>' + nl2br(v.notes) + '</p></section>';
    h += videoHtml(v) + galleryHtml(v, photos);
    // 7. RSVP under the nadaswaram and thavil
    var rs = rsvpHtml(v, mode);
    if (rs) h += rs.replace(/<h2 class="wl-rsvp-h">[\s\S]*?<form class="wl-form"/, klImg('music', 'kl-music', true) + klHead('Will you join us?') +
      '<p class="kl-rsvp-sub">' + TB('Kindly let us know you are coming.') + '</p><form class="wl-form"');
    h += giftsHtml(v);
    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      h += '<section class="wl-sec wl-contact" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    return h;
  }

  /* ---------- Memoir: a black-and-white photograph blooms into colour, then the page reads like a keepsake ---------- */
  function mmVine() {
    // a slim branch with leaves on both sides and a small heart in the middle, drawn as it comes into view
    var lv = '', xs = [18, 34, 50, 66, 82, 138, 154, 170, 186, 202];
    xs.forEach(function (x, i) { var up = i % 2 ? -1 : 1, r = up * (x < 110 ? -28 : 28); lv += '<path d="M' + x + ',12 c3,' + (-7 * up) + ' 9,' + (-8 * up) + ' 12,' + (-6 * up) + ' c-2,' + (4 * up) + ' -7,' + (7 * up) + ' -12,' + (6 * up) + 'Z" transform="rotate(' + r + ' ' + x + ' 12)"/>'; });
    return '<svg class="mm-vine" viewBox="0 0 220 24" aria-hidden="true"><path class="mm-vine-s" d="M4,13 C40,9 70,15 98,12 M122,12 C150,15 180,9 216,13" fill="none" stroke="currentColor" stroke-width=".9"/>' +
      '<g class="mm-vine-l" fill="currentColor" opacity=".55">' + lv + '</g><path class="mm-vine-h" d="M110,17 C104,12 102,9 105,7 C107,5.6 109.2,6.6 110,8.4 C110.8,6.6 113,5.6 115,7 C118,9 116,12 110,17Z" fill="none" stroke="currentColor" stroke-width="1"/></svg>';
  }
  function mmLetters(name, start) {
    // Latin names arrive one letter at a time; other scripts keep their letters joined and arrive as a word
    if (!/^[\u0000-\u024F\s.'-]+$/.test(name)) return '<span class="mm-nm mm-a" style="--d:' + start.toFixed(2) + 's">' + esc(name) + '</span>';
    return '<span class="mm-nm" aria-label="' + esc(name) + '">' + name.split('').map(function (c, i) { return '<b class="mm-l" aria-hidden="true" style="--d:' + (start + i * .07).toFixed(2) + 's">' + (c === ' ' ? '&nbsp;' : esc(c)) + '</b>'; }).join('') + '</span>';
  }
  function mmWire(root) {
    var hd = root.querySelector('.mm-hero'), col = hd && hd.querySelector('.mm-col');
    if (root._mmScroll) { w.removeEventListener('scroll', root._mmScroll); document.removeEventListener('scroll', root._mmScroll, true); root._mmScroll = null; }
    if (col) {
      var busy = false, upd = function () { busy = false; var r = hd.getBoundingClientRect(); col.style.opacity = Math.min(1, Math.max(0, -r.top / (r.height * .38))).toFixed(3); };
      root._mmScroll = function () { if (!busy) { busy = true; (w.requestAnimationFrame || setTimeout)(upd); } };
      w.addEventListener('scroll', root._mmScroll, { passive: true }); document.addEventListener('scroll', root._mmScroll, { passive: true, capture: true }); upd();
    }
    // a QR code under each venue, for a guest showing the invite to the driver or opening it on a laptop
    var qs = root.querySelectorAll('.mm-qr[data-q]'); if (!qs.length) return;
    var draw = function () { Array.prototype.forEach.call(qs, function (el) { try { var q = w.qrcode(0, 'M'); q.addData(el.getAttribute('data-q')); q.make(); el.innerHTML = q.createSvgTag({ cellSize: 4, margin: 0, scalable: true }); el.removeAttribute('data-q'); } catch (e) { el.parentNode.removeChild(el); } }); };
    if (w.qrcode) return draw();
    var sc = document.createElement('script'); sc.src = '/assets/vendor/qrcode.min.js?v=1'; sc.onload = draw; sc.onerror = function () { Array.prototype.forEach.call(qs, function (el) { var f = el.closest('.mm-qrw'); if (f) f.parentNode.removeChild(f); }); };
    document.head.appendChild(sc);
  }
  function mmHead(title, kick, sub) { return (kick ? '<p class="mm-k">' + TB(kick) + '</p>' : '') + '<h2>' + TH(title) + '</h2>' + (sub ? '<p class="mm-sub">' + TB(sub) + '</p>' : '') + mmVine(); }
  function mmPage(v, mode, photos, first, title) {
    var h = '', hero = photos[0] || v.bg || '', dp = first && first.date ? parts(first.date) : null;
    // 1. the photograph in black and white; colour comes in as guests scroll. Names arrive letter by letter. Petals fall over the whole page.
    h += '<div class="mm-petals" aria-hidden="true">' + particles('petals') + '</div>';
    h += '<header class="wl-hero mm-hero' + (hero ? '' : ' none') + '" data-sec="hero">' +
      (hero ? '<div class="mm-hero-ph" data-sec="photos"><img class="mm-bw" src="' + esc(hero) + '" alt="' + esc(title) + '"><img class="mm-col" src="' + esc(hero) + '" alt="" aria-hidden="true"></div>' : '') +
      '<div class="mm-hero-in"><p class="mm-k mm-a" style="--d:.1s">' + esc(v.intro) + '</p><h1 class="wl-names">' + mmLetters(v.p1, .35) + '<span class="wl-amp mm-a" style="--d:' + (.35 + v.p1.length * .07 + .1).toFixed(2) + 's">&amp;</span>' +
      mmLetters(v.p2, .55 + v.p1.length * .07) + '</h1>' +
      '<p class="mm-line mm-a" style="--d:' + (.8 + (v.p1.length + v.p2.length) * .07).toFixed(2) + 's">' + esc(v.line) + '</p>' +
      (dp ? '<p class="mm-date mm-a" style="--d:' + (1 + (v.p1.length + v.p2.length) * .07).toFixed(2) + 's"><i></i>' + esc(longDate(first.date)) + '<i></i></p>' : '') +
      (mode === 'editor' && !photos.length ? '<span class="wl-pl-add">' + (hero ? 'Sample photo. Add yours in the Photos step' : 'Add your photo in the Photos step') + '</span>' : '') +
      '</div><span class="mm-scroll" aria-hidden="true">' + TB('Scroll gently') + '<i></i></span></header>';
    // 2. the invitation and every celebration, each on its own card
    if (v.events.length) {
      h += '<section class="wl-sec mm-evs" data-sec="events">' + mmHead('Join us as we celebrate', 'You are invited', v.message ? '' : 'Your presence would make our day complete. Here is where and when we hope to see you.') +
        (v.message ? '<p class="mm-sub">' + nl2br(v.message) + '</p>' : '');
      v.events.forEach(function (ev) {
        var m = mapLink(ev), p = ev.date ? parts(ev.date) : null;
        h += '<article class="mm-ev"><span class="mm-pin" aria-hidden="true">&#9825;</span><p class="mm-k">' + esc(ev.name || 'Wedding') + '</p>' +
          (p ? '<p class="mm-wd">' + DAYS[p.wd] + '</p><p class="mm-dm">' + p.d + ' ' + MONTHS[p.mo] + '</p><p class="mm-y">' + p.y + '</p>' : '') +
          (ev.time ? '<p class="mm-t">' + esc(time12(ev.time)) + '</p>' : '') + '<span class="mm-rule" aria-hidden="true"></span>' +
          (ev.venue ? '<p class="mm-v">' + esc(ev.venue) + '</p>' : '') + (ev.address ? '<p class="mm-addr">' + nl2br(ev.address) + '</p>' : '') +
          '<div class="mm-acts">' + (m ? '<a class="wl-btn mm-pill" href="' + esc(m) + '" target="_blank" rel="noopener">' + TB('Open in Google Maps') + '</a>' : '') +
          (ev.date ? '<a class="wl-btn ghost mm-cal" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div>' +
          (m ? '<div class="mm-qrw"><div class="mm-qr" data-q="' + esc(m) + '"></div><p class="mm-qr-t">' + TB('Scan for directions') + '</p></div>' : '') + '</article>';
      });
      h += '</section>';
    }
    // 3. the two families
    if (v.p1f || v.p2f) h += '<section class="wl-sec mm-fam" data-sec="card">' + mmHead('Two families, one celebration', 'With the blessings of our families') +
      '<p class="mm-fam-p"><b>' + esc(v.p1) + '</b>' + (v.p1f ? '<span>' + nl2br(v.p1f) + '</span>' : '') + '</p><p class="mm-amp" aria-hidden="true">&amp;</p>' +
      '<p class="mm-fam-p"><b>' + esc(v.p2) + '</b>' + (v.p2f ? '<span>' + nl2br(v.p2f) + '</span>' : '') + '</p></section>';
    // 4. the couple and their story
    if (v.aboutP1 || v.aboutP2) {
      var cp = function (name, about, ph) { return '<article class="mm-cp"><div class="mm-cp-ph">' + (ph ? '<img src="' + esc(ph) + '" alt="' + esc(name) + '" loading="lazy">' : '<span>' + esc(initial(name)) + '</span>') + '</div><h3>' + esc(name) + '</h3>' + (about ? '<p>' + nl2br(about) + '</p>' : '') + '</article>'; };
      h += '<section class="wl-sec mm-couple" data-sec="couple">' + mmHead('The two of us') + '<div class="mm-cp-grid">' + cp(v.p1, v.aboutP1, photos[1]) + cp(v.p2, v.aboutP2, photos[2]) + '</div></section>';
    }
    if (v.story) h += '<section class="wl-sec mm-story" data-sec="story">' + mmHead('Our story') + '<p>' + nl2br(v.story) + '</p></section>';
    // 5. the countdown
    if (first && startOf(first)) h += '<section class="wl-sec wl-count mm-count" data-sec="count" aria-label="Countdown"><p class="mm-k">' + TB('Every moment brings us closer') + '</p><h2>' + TH('Until we say I do') + '</h2><div class="wl-cd mm-cd">' +
      ['Days', 'Hours', 'Minutes', 'Seconds'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') +
      '</div><p class="wl-cd-done" hidden>Just married. Thank you for the blessings.</p></section>';
    // 6. venue painting, dress code, notes, film
    h += venueArtHtml(v);
    if (v.dress || v.dressColors.length) h += '<section class="wl-sec wl-dress mm-dress" data-sec="dress">' + mmHead('Dress code') + (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') + swatches(v.dressColors) + '</section>';
    if (v.notes) h += '<section class="wl-sec mm-notes" data-sec="notes">' + mmHead('Good to know') + '<p>' + nl2br(v.notes) + '</p></section>';
    h += videoHtml(v);
    // 7. replies and wishes on a quiet card
    var rs = rsvpHtml(v, mode);
    if (rs) h += rs.replace(/<h2 class="wl-rsvp-h">[\s\S]*?<form class="wl-form"/, mmHead('Will you join us?', 'Send us your wishes', 'Let us know you are coming, and leave a little note of love for our new beginning.') + '<form class="wl-form"');
    h += giftsHtml(v);
    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      h += '<section class="wl-sec wl-contact" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    // 8. the album
    var gal = galleryHtml(v, photos);
    if (gal) h += gal.replace(/<h2>[\s\S]*?<p class="wl-gal-sub">/, mmHead('Our little moments') + '<p class="wl-gal-sub">');
    // 9. a closing portrait that fades into the evening; the dark footer below carries the closing words
    var close = photos.length > 1 ? photos[photos.length > 5 ? 5 : photos.length - 1] : hero;
    if (close) h += '<section class="wl-sec mm-close" data-sec="closing"><img class="mm-close-img" src="' + esc(close) + '" alt="" loading="lazy"><p class="mm-k">' + TB('With love') + '</p></section>';
    return h;
  }

  /* ---------- dress code (every design; Rosewood draws it in its own way) ---------- */
  var COLOR_NAMES = { wine: '#6E1626', burgundy: '#6E1626', maroon: '#6E1626', blush: '#E8C4C2', gold: '#C9A24A', golden: '#C9A24A', ivory: '#F4EADB', cream: '#F1E6D0',
    'rose gold': '#D9A08B', rosegold: '#D9A08B', brown: '#7A5540', beige: '#D8C3A5', red: '#B3202A', green: '#2F6B4F', emerald: '#1F6B4F', sage: '#9CAF88', olive: '#6B7A45',
    navy: '#1F2F5C', blue: '#3B6AA8', 'sky blue': '#9CC3E6', white: '#FFFFFF', black: '#1A1A1A', pink: '#E79AA8', peach: '#F4B998', mint: '#BFE3CF', lavender: '#B9A6D9',
    lilac: '#C8B4E0', purple: '#6B3F8F', yellow: '#E8C547', mustard: '#C99A2E', orange: '#E07A2E', silver: '#C0C0C8', grey: '#9A9A9A', gray: '#9A9A9A', teal: '#1F7A7A',
    champagne: '#EAD8B8', kasavu: '#EBD9A6', off: '#F6F0E2', 'off white': '#F6F0E2', magenta: '#B0306A', coral: '#E9806E', mauve: '#B48A9A', copper: '#B87333', rust: '#A9512B' };
  function dressColors(str) {
    return String(str || '').split(/[,\/]| and /).map(function (x) { return x.trim(); }).filter(Boolean).slice(0, 6).map(function (n) {
      var hex = /^#[0-9a-f]{3,6}$/i.test(n) ? n : COLOR_NAMES[n.toLowerCase()] || '';
      return { name: n.charAt(0).toUpperCase() + n.slice(1), hex: hex };
    });
  }
  function swatches(cols) {
    return cols.length ? '<ul class="wl-sw">' + cols.map(function (c) { return '<li><i style="background:' + (c.hex || 'transparent') + '"></i>' + esc(c.name) + '</li>'; }).join('') + '</ul>' : '';
  }
  function dressHtml(v, own) {
    if (!v.dress && !v.dressColors.length) return '';
    return '<section class="wl-sec wl-dress" data-sec="dress"><h2>' + TH('Dress code') + '</h2>' + (own ? '' : divider(v.theme)) + (own || '') +
      (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') + swatches(v.dressColors) + '</section>';
  }

  /* ---------- Rosewood: its own page, section by section ---------- */
  var RW = '/assets/img/rw/';
  function rwImg(name, cls, lazy) { return '<img class="' + cls + '" src="' + RW + name + '.webp?v=1" alt="" aria-hidden="true"' + (lazy ? ' loading="lazy"' : '') + ' decoding="async">'; }
  function rwScene() {
    // the hero painting: an ivory arch over a still lake, two swans, roses climbing the pillars
    var r = '<svg class="rw-scene" viewBox="0 0 400 720" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><defs>' +
      '<linearGradient id="rwSky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F6E7DF"/><stop offset=".55" stop-color="#F9EFE8"/><stop offset="1" stop-color="#EFDCD3"/></linearGradient>' +
      '<linearGradient id="rwLake" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#E6D6D2"/><stop offset="1" stop-color="#D3BFC0"/></linearGradient>' +
      '<linearGradient id="rwStone" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#E9DCCB"/><stop offset=".5" stop-color="#FBF5EC"/><stop offset="1" stop-color="#E2D2BE"/></linearGradient>' +
      '<filter id="rwSoft"><feGaussianBlur stdDeviation="6"/></filter></defs>' +
      '<rect width="400" height="720" fill="url(#rwSky)"/>' +
      '<g filter="url(#rwSoft)" opacity=".55"><ellipse cx="90" cy="470" rx="120" ry="60" fill="#B9B7A2"/><ellipse cx="320" cy="460" rx="130" ry="70" fill="#AFAF98"/><ellipse cx="200" cy="485" rx="90" ry="40" fill="#C8C4B0"/></g>' +
      '<rect y="500" width="400" height="220" fill="url(#rwLake)"/>' +
      '<g stroke="#FFFFFF" stroke-width="1.2" opacity=".55" stroke-linecap="round"><path d="M60,540 h40 M150,560 h60 M260,548 h50 M110,600 h70 M240,610 h60 M40,650 h50 M300,660 h60"/></g>' +
      // swans: two necks bending towards each other make a heart
      '<g transform="translate(200 586)"><path d="M-6,0 C-10,-28 -40,-40 -36,-16 C-34,-6 -24,-8 -24,-14" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"/>' +
      '<path d="M6,0 C10,-28 40,-40 36,-16 C34,-6 24,-8 24,-14" fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round"/>' +
      '<path d="M-6,0 C-30,2 -62,6 -66,16 C-40,24 -14,20 -6,10Z" fill="#FFFFFF"/><path d="M6,0 C30,2 62,6 66,16 C40,24 14,20 6,10Z" fill="#FFFFFF"/>' +
      '<path d="M-24,-14 l-6,3 M24,-14 l6,3" stroke="#C9783A" stroke-width="2.4" stroke-linecap="round"/>' +
      '<g opacity=".35"><path d="M-66,24 C-40,34 -14,30 -6,22 M66,24 C40,34 14,30 6,22" stroke="#B9A4A6" stroke-width="3" fill="none"/></g></g>' +
      // arch
      '<path d="M0,0 H400 V720 H0Z M58,720 V250 A142,142 0 0 1 342,250 V720Z" fill="url(#rwStone)" fill-rule="evenodd"/>' +
      '<path d="M58,720 V250 A142,142 0 0 1 342,250 V720" fill="none" stroke="#C9AE86" stroke-width="2"/>' +
      '<path d="M44,720 V250 A156,156 0 0 1 356,250 V720" fill="none" stroke="#D8C2A0" stroke-width="1"/>' +
      '<g fill="#E3D3BE"><rect x="40" y="690" width="36" height="30"/><rect x="324" y="690" width="36" height="30"/></g>';
    // climbing roses on both pillars and a heap at the base
    var rr = rng(23);
    [[50, 1], [350, -1]].forEach(function (side) {
      for (var y = 280; y < 720; y += 46) {
        var x = side[0] + (rr() - .5) * 26, big = y > 600;
        r += leaf(x, y, side[1] > 0 ? -30 + rr() * 60 : 150 + rr() * 60, 22 + rr() * 10, '#6B7852', '#4A5636') +
          rose(x + (rr() - .5) * 12, y + 10, (big ? 18 : 10) + rr() * 8, rr() > .55 ? '#8E2436' : rr() > .5 ? '#B23A4E' : '#E3B7BA', rr() > .5 ? '#5A0F1E' : '#9B5363');
      }
    });
    return r + '</svg>';
  }
  function rwVenue(name) {
    var n = (name || '').toLowerCase();
    if (/masjid|mosque|juma|jama/.test(n)) return rwVenueArt(name);
    return rwImg(/church|basilica|cathedral|forane|chapel|st\.|st |palli|matrimony|nuptial/.test(n) ? 'church' : 'hall', 'rw-venue-img', true);
  }
  function rwVenueArt(name) {
    var n = (name || '').toLowerCase(), g = '<g fill="none" stroke="#8A6455" stroke-width="1.3" stroke-linejoin="round" stroke-linecap="round">';
    if (/church|basilica|cathedral|forane|chapel|st\.|st |palli/.test(n))
      g += '<path d="M60,150 V70 L100,36 L140,70 V150Z M100,36 V10 M92,18 H108 M84,150 V110 A16,16 0 0 1 116,110 V150 M74,82 h10 v16 h-10z M116,82 h10 v16 h-10z"/><circle cx="100" cy="64" r="9"/><path d="M20,150 V96 L40,80 L60,96 M140,96 L160,80 L180,96 V150 M10,150 H190"/>';
    else if (/temple|kshetram|kshethram|devaswom|amma|bhagavathi|sree|sri |guruvayur|mandir/.test(n))
      g += '<path d="M24,150 V96 H176 V150 M14,96 L100,52 L186,96 M40,90 L100,62 L160,90 M70,150 V112 H130 V150 M100,52 V36 M94,40 h12 M10,150 H190"/><path d="M46,118 v24 M154,118 v24 M40,142 h12 M148,142 h12"/><circle cx="46" cy="114" r="3"/><circle cx="154" cy="114" r="3"/>';
    else if (/masjid|mosque|juma|jama/.test(n))
      g += '<path d="M50,150 V92 H150 V150 M58,92 C58,58 100,48 100,30 C100,48 142,58 142,92 M88,150 V118 A12,12 0 0 1 112,118 V150 M24,150 V70 M176,150 V70 M18,70 h12 M170,70 h12 M24,70 l6,-14 l6,14 M176,70 l-6,-14 l-6,14 M10,150 H190"/>';
    else
      g += '<path d="M20,150 V78 H180 V150 M12,78 L100,40 L188,78 M36,150 V100 A12,12 0 0 1 60,100 V150 M76,150 V100 A12,12 0 0 1 100,100 V150 M100,150 V100 A12,12 0 0 1 124,100 V150 M140,150 V100 A12,12 0 0 1 164,100 V150 M10,150 H190"/><path d="M30,60 C40,40 60,46 52,60 M170,60 C160,40 140,46 148,60" stroke="#6B7852"/>';
    return '<svg class="rw-venue-art" viewBox="0 0 200 160" aria-hidden="true">' + g + '</g></svg>';
  }
  function rwPeople(cols) {
    // guests drawn in the couple's colours: two in sarees, two in kurtas
    var c = cols.filter(function (x) { return x.hex; }).map(function (x) { return x.hex; });
    if (!c.length) c = ['#6E1626', '#E8C4C2', '#C9A24A', '#7A5540'];
    var pick = function (i) { return c[i % c.length]; }, s = '<svg class="rw-people" viewBox="0 0 320 180" aria-hidden="true">';
    [[50, 'f'], [120, 'm'], [200, 'f'], [270, 'm']].forEach(function (p, i) {
      var x = p[0], col = pick(i), skin = ['#C68B67', '#B07655', '#D49C78', '#9E6646'][i];
      s += '<circle cx="' + x + '" cy="30" r="11" fill="' + skin + '"/>';
      if (p[1] === 'f') s += '<path d="M' + (x - 6) + ',22 C' + (x - 14) + ',30 ' + (x - 12) + ',44 ' + (x - 6) + ',46" fill="#2B1A14"/><path d="M' + (x - 13) + ',48 Q' + x + ',40 ' + (x + 13) + ',48 L' + (x + 26) + ',172 H' + (x - 26) + 'Z" fill="' + col + '"/><path d="M' + (x + 13) + ',48 L' + (x - 20) + ',120" stroke="' + pick(i + 2) + '" stroke-width="7" opacity=".85"/>';
      else s += '<path d="M' + (x - 11) + ',24 Q' + x + ',14 ' + (x + 11) + ',24" fill="#2B1A14"/><path d="M' + (x - 15) + ',48 Q' + x + ',42 ' + (x + 15) + ',48 L' + (x + 17) + ',122 H' + (x - 17) + 'Z" fill="' + col + '"/><path d="M' + (x - 12) + ',122 L' + (x - 10) + ',172 M' + (x + 12) + ',122 L' + (x + 10) + ',172" stroke="' + (pick(i + 1) === col ? '#F4EADB' : '#F4EADB') + '" stroke-width="9" stroke-linecap="round"/><path d="M' + x + ',48 V120" stroke="' + pick(i + 2) + '" stroke-width="1.5" opacity=".7"/>';
    });
    return s + '<path d="M10,174 H310" stroke="#C9AE86" stroke-width="1"/></svg>';
  }
  function rwHead(title, kick) {
    return (kick ? '<p class="rw-kick">' + esc(kick) + '</p>' : '') + '<h2>' + TH(title) + '</h2><span class="rw-rule" aria-hidden="true"><i></i></span>';
  }
  function rwPage(v, mode, photos, first, title) {
    var h = '', dp = first && first.date ? parts(first.date) : null, pad = function (n) { return ('0' + n).slice(-2); };
    // 1. the painting
    if (mode !== 'editor') h += rwLeaves();
    h += '<header class="wl-hero rw-hero" data-sec="hero">' + rwImg('hero', 'rw-scene', false) + particles(ANIM[v.theme]) +
      '<div class="rw-hero-in"><p class="rw-wd">' + TB('Wedding Day') + '</p>' + (dp ? '<p class="rw-num">' + pad(dp.d) + '.' + pad(dp.mo + 1) + '.' + String(dp.y).slice(2) + '</p>' : '') +
      '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
      '</div><p class="rw-down">' + TB('Scroll down') + '<i aria-hidden="true"></i></p></header>';
    // 2. the invitation itself, on a torn sheet with roses
    h += '<section class="wl-sec rw-inv" data-sec="card"><span class="rw-tear" aria-hidden="true"></span>' + rwImg('corner', 'rw-inv-roses l', true) + rwImg('corner', 'rw-inv-roses r', true) +
      (photos[0] ? '<figure class="rw-photo" data-sec="photos"><img src="' + esc(photos[0]) + '" alt="' + esc(title) + '"></figure>' : '') +
      '<p class="rw-inv-names">' + esc(v.p1) + ' <i>&amp;</i> ' + esc(v.p2) + '</p><p class="rw-inv-sub">' + TB('warmly invite you') + '</p>' +
      '<p class="rw-inv-line">' + esc(v.intro) + ', ' + esc(v.line.replace(/^invite you to /i, 'to ')) + '</p>' +
      (v.p1f || v.p2f ? '<div class="rw-fam"><p>' + nl2br(v.p1f || '') + '</p><span aria-hidden="true">&amp;</span><p>' + nl2br(v.p2f || '') + '</p></div>' : '') +
      (v.message ? '<p class="rw-msg">' + nl2br(v.message) + '</p>' : '') + '</section>';
    // 3. countdown in script numerals
    if (first && startOf(first)) h += '<section class="wl-sec wl-count rw-count" data-sec="count" aria-label="Countdown"><p class="rw-cd-k">' + TB('The celebration begins in') + '</p><div class="wl-cd rw-cd">' +
      ['Days', 'Hours', 'Minutes', 'Seconds'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') +
      '</div><p class="wl-cd-done" hidden>Just married. Thank you for the blessings.</p>' + (dp ? '<p class="rw-cd-date">' + esc(longDate(first.date)) + '</p>' : '') + '</section>';
    // 4. the couple and their story
    if (v.aboutP1 || v.aboutP2) {
      var cp = function (name, about, ph) {
        return '<article class="rw-cp"><div class="rw-cp-ph">' + (ph ? '<img src="' + esc(ph) + '" alt="' + esc(name) + '" loading="lazy">' : '<span>' + esc(initial(name)) + '</span>') + '</div><h3>' + esc(name) + '</h3>' + (about ? '<p>' + nl2br(about) + '</p>' : '') + '</article>';
      };
      h += '<section class="wl-sec rw-couple" data-sec="couple">' + rwHead('The couple') + '<div class="rw-cp-grid">' + cp(v.p1, v.aboutP1, photos[1]) + cp(v.p2, v.aboutP2, photos[2]) + '</div></section>';
    }
    if (v.story) h += '<section class="wl-sec rw-story" data-sec="story">' + rwHead('Our story') + '<p>' + nl2br(v.story) + '</p></section>';
    // 5. schedule of events: a timeline down the middle, a rose travels along it as guests scroll
    if (v.events.length) {
      var days = {}, order = [];
      v.events.forEach(function (ev) { var k = ev.date || ''; if (!days[k]) { days[k] = []; order.push(k); } days[k].push(ev); });
      h += venueArtHtml(v);
      h += '<section class="wl-sec rw-sched" data-sec="events">' + rwImg('garland', 'rw-garland', true) + rwHead('Schedule of events') + '<div class="rw-tl"><span class="rw-tl-line" aria-hidden="true"></span><span class="rw-tl-rose" aria-hidden="true">' +
        '<svg viewBox="-20 -20 40 40">' + rose(0, 0, 13, '#8E2436', '#5A0F1E') + '</svg></span>';
      order.forEach(function (k) {
        if (k) h += '<p class="rw-tl-day"><span>' + esc(longDate(k)) + '</span></p>';
        days[k].forEach(function (ev) {
          h += '<div class="rw-tl-row"><p class="rw-tl-t">' + (ev.time ? esc(time12(ev.time)) : '&nbsp;') + '</p><i aria-hidden="true"></i><div class="rw-tl-e"><h3>' + esc(ev.name || 'Wedding') + '</h3>' +
            (ev.venue ? '<p class="rw-tl-v">' + esc(ev.venue) + '</p>' : '') + '</div></div>';
        });
      });
      h += '</div></section>';
      // 6. the main place: a painting, the map, directions. Other places sit together in one list
      var venues = [], seen = {};
      v.events.forEach(function (ev) {
        var key = (ev.venue || '').trim().toLowerCase(); if (!key) return;
        if (!seen[key]) { seen[key] = { ev: ev, names: [] }; venues.push(seen[key]); }
        seen[key].names.push(ev.name || 'Wedding');
      });
      var mainKey = v.main && (v.main.venue || '').trim().toLowerCase();
      venues.sort(function (x, y) { return (y.ev.venue || '').trim().toLowerCase() === mainKey ? 1 : (x.ev.venue || '').trim().toLowerCase() === mainKey ? -1 : 0; });
      if (venues.length) {
        var ev = venues[0].ev, q = [ev.venue, ev.address].filter(Boolean).join(', '), map = mapLink(ev);
        h += '<section class="wl-sec rw-venue" data-sec="venue">' + rwHead('Location', venues[0].names.join(' · ')) +
          '<h3>' + esc(ev.venue) + '</h3>' + (ev.date ? '<p class="rw-when">' + esc(longDate(ev.date)) + (ev.time ? ' · ' + esc(time12(ev.time)) : '') + '</p>' : '') +
          (ev.address ? '<p class="rw-addr">' + nl2br(ev.address) + '</p>' : '') + rwVenue(ev.venue + ' ' + venues[0].names.join(' ')) +
          (mode === 'editor' ? '<div class="rw-map rw-map-ph">Map of ' + esc(ev.venue) + '</div>' : '<div class="rw-map"><iframe loading="lazy" title="Map of ' + esc(ev.venue) + '" src="https://maps.google.com/maps?q=' + encodeURIComponent(q) + '&z=15&output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>') +
          '<div class="wl-ev-acts">' + (map ? '<a class="wl-btn" href="' + esc(map) + '" target="_blank" rel="noopener">' + TB('Open in Maps') + '</a>' : '') +
          (ev.date ? '<a class="wl-btn ghost" href="' + esc(calLink(ev, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div></section>';
      }
      if (venues.length > 1) {
        h += '<section class="wl-sec rw-more" data-sec="venues">' + rwHead(venues.length > 2 ? 'More venues' : 'Also at') + '<div class="rw-more-list">' +
          venues.slice(1).map(function (vn) {
            var e = vn.ev, m = mapLink(e);
            return '<article class="rw-more-i"><p class="rw-kick">' + esc(vn.names.join(' · ')) + '</p><h3>' + esc(e.venue) + '</h3>' +
              (e.date ? '<p class="rw-when">' + esc(longDate(e.date)) + (e.time ? ' · ' + esc(time12(e.time)) : '') + '</p>' : '') + (e.address ? '<p class="rw-addr">' + nl2br(e.address) + '</p>' : '') +
              '<div class="wl-ev-acts">' + (m ? '<a class="wl-btn" href="' + esc(m) + '" target="_blank" rel="noopener">' + TB('Directions') + '</a>' : '') +
              (e.date ? '<a class="wl-btn ghost" href="' + esc(calLink(e, title)) + '" target="_blank" rel="noopener">' + TB('Add to calendar') + '</a>' : '') + '</div></article>';
          }).join('<span class="rw-more-sep" aria-hidden="true"></span>') + '</div></section>';
      }
    }
    // 7. dress code, drawn in their colours
    if (v.dress || v.dressColors.length) h += '<section class="wl-sec wl-dress rw-dress" data-sec="dress">' + rwHead('Dress code') + rwImg('guests', 'rw-people', true) +
      (v.dress ? '<p>' + nl2br(v.dress) + '</p>' : '') + swatches(v.dressColors) + '</section>';
    if (v.notes) h += '<section class="wl-sec rw-notes" data-sec="notes">' + rwHead('Good to know') + '<p>' + nl2br(v.notes) + '</p></section>';
    h += videoHtml(v) + galleryHtml(v, photos);
    // 8. RSVP behind a wax seal
    var rs = rsvpHtml(v, mode);
    if (rs) h += rs.replace(/<h2 class="wl-rsvp-h">[\s\S]*?<form class="wl-form"/, rwImg('garland', 'rw-garland', true) + rwHead('Confirm your attendance') +
      '<p class="rw-rsvp-sub">To help us prepare for a joyful celebration, kindly confirm your attendance.</p>' +
      '<button type="button" class="rw-rsvp-seal" aria-expanded="false"><span>RSVP</span></button><p class="rw-rsvp-tap">' + TB('Tap the seal') + '</p><form class="wl-form rw-closed"');
    h += giftsHtml(v);
    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      h += '<section class="wl-sec wl-contact" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    return h;
  }

  function videoHtml(v) {
    var html = '';
    if (v.video) {
      html += '<section class="wl-sec wl-video" data-sec="video"><h2>' + esc(VIDEO_TITLE[v.videoKind] || VIDEO_TITLE.prewedding) + '</h2>' + divider(v.theme) +
        '<div class="wl-video-box"><iframe src="' + esc(v.video) + '" title="' + esc(VIDEO_TITLE[v.videoKind] || 'Video') + '" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div></section>';
    }
    return html;
  }
  // Gallery: every photo is shown whole, in its own shape. Wide photos get a full row, tall ones sit side by side
  // at the same height, and an odd tall one leads. Shapes are remembered, so the editor does not flicker.
  var SHAPE = {};
  /* a long name ("Ranjithnarayanan") shrinks until its longest word fits the line, so no letter is ever cut */
  function fitNames(root) {
    var win = root.ownerDocument.defaultView || w;
    function widest(el) {
      var words = el.textContent.trim().split(/\s+/), max = 0;
      var c = el.cloneNode(true); c.removeAttribute('id'); c.setAttribute('aria-hidden', 'true');
      c.style.cssText = 'position:absolute!important;visibility:hidden!important;display:inline-block!important;width:max-content!important;max-width:none!important;white-space:nowrap!important;animation:none!important;transition:none!important';
      el.parentNode.appendChild(c);
      if (words.length < 2) max = c.offsetWidth; else words.forEach(function (x) { c.textContent = x; max = Math.max(max, c.offsetWidth); });
      el.parentNode.removeChild(c);
      return max;
    }
    function fit(el, parts) {
      el.style.fontSize = '';
      var cs = win.getComputedStyle(el), size = parseFloat(cs.fontSize), room = Math.min(el.clientWidth - parseFloat(cs.paddingLeft) - parseFloat(cs.paddingRight), win.document.documentElement.clientWidth - 40);
      if (!(room > 40) || !size) return;
      var need = 0; parts.forEach(function (x) { need = Math.max(need, widest(x)); });
      need += size * .08; // slanted letters lean past their own box
      if (need > room) el.style.fontSize = Math.max(16, Math.floor(size * room / need * 10) / 10) + 'px';
    }
    // two names side by side (Kayal): both shrink together until the pair fits the line
    function fitPair(row) {
      var hs = row.querySelectorAll('h3'), mid = row.querySelector('.ky-amp'), ps = row.querySelectorAll('p');
      [].forEach.call(hs, function (h) { h.style.fontSize = ''; }); [].forEach.call(ps, function (p) { p.style.overflowWrap = ''; });
      if (hs.length < 2 || !row.clientWidth) return;
      var size = parseFloat(win.getComputedStyle(hs[0]).fontSize), gap = parseFloat(win.getComputedStyle(row).columnGap) || 0;
      var room = row.clientWidth - (mid ? mid.offsetWidth : 0) - 2 * gap, need = widest(hs[0]) + widest(hs[1]) + size * .16;
      if (need > room) [].forEach.call(hs, function (h) { h.style.fontSize = Math.max(13, Math.floor(size * room / need * 10) / 10) + 'px'; });
      if (row.scrollWidth > row.clientWidth) [].forEach.call(ps, function (p) { p.style.overflowWrap = 'anywhere'; });
    }
    function run() {
      if (!root.isConnected) { win.removeEventListener('resize', later); return; }
      root.querySelectorAll('.ky-pair').forEach(fitPair);
      root.querySelectorAll('.wl-names').forEach(function (h) { fit(h, [].filter.call(h.children, function (x) { return !x.classList.contains('wl-amp'); })); });
      root.querySelectorAll('.wl-sign').forEach(function (p) { fit(p, [p]); });
    }
    var t, wide = win.innerWidth;
    function later() { if (win.innerWidth === wide) return; wide = win.innerWidth; clearTimeout(t); t = setTimeout(run, 120); }
    run();
    var fonts = root.ownerDocument.fonts;
    if (fonts && fonts.ready) { fonts.ready.then(run); setTimeout(function () { fonts.ready.then(run); }, 1500); }
    if (fonts && fonts.addEventListener) { var again = function () { if (root.isConnected) run(); else fonts.removeEventListener('loadingdone', again); }; fonts.addEventListener('loadingdone', again); }
    if (root._wlFit) win.removeEventListener('resize', root._wlFit);
    root._wlFit = later; win.addEventListener('resize', later);
  }

  function fitGallery(root) {
    var win = root.ownerDocument.defaultView || w;
    var grids = [].slice.call(root.querySelectorAll('.wl-grid')), singles = [].slice.call(root.querySelectorAll('.st-ph img, .kk-print img, .ky-pol img'));
    function shape(img) { return SHAPE[img.src] || 0; }
    function when(img, done) {
      if (shape(img)) return done();
      function ok() { SHAPE[img.src] = img.naturalWidth && img.naturalHeight ? img.naturalWidth / img.naturalHeight : .8; done(); }
      if (img.complete && img.naturalWidth) return ok();
      img.addEventListener('load', ok, { once: true }); img.addEventListener('error', ok, { once: true });
    }
    function lay(grid) {
      var tiles = [].slice.call(grid.children).map(function (el) { return { el: el, r: shape(el.querySelector('img')) || .8 }; });
      var tall = tiles.filter(function (t) { return t.r <= 1.1; }), odd = tall.length % 2 === 1, order = 0, wait = null;
      function put(t, r, sum, n) {
        t.el.style.order = order++; t.el.style.setProperty('--ar', r.toFixed(4)); t.el.style.setProperty('--n', n);
        t.el.style.setProperty('--f', (n === 1 ? Math.min(1, r / .66) : r / sum).toFixed(5));
      }
      tiles.forEach(function (t) {
        if (t.r > 1.1) return put(t, t.r, t.r, 1);
        if (odd) { odd = false; return put(t, t.r, t.r, 1); }
        if (!wait) { wait = t; return; }
        put(wait, wait.r, wait.r + t.r, 2); put(t, t.r, wait.r + t.r, 2); wait = null;
      });
      grid.classList.add('wl-fit');
    }
    grids.forEach(function (grid) {
      var imgs = [].slice.call(grid.querySelectorAll('img')), left = imgs.length;
      imgs.forEach(function (img) { when(img, function () { if (--left === 0) lay(grid); }); });
    });
    singles.forEach(function (img) { when(img, function () { img.style.setProperty('--ar', shape(img).toFixed(4)); img.parentNode.classList.add('wl-fit'); }); });
    // fetch the photos a little before the guest gets there, so the layout is settled when it comes into view
    var all = root.querySelectorAll('.wl-grid img, .st-ph img, .kk-print img, .ky-pol img');
    if (all.length && 'IntersectionObserver' in win) {
      var near = new win.IntersectionObserver(function (es) {
        if (!es.some(function (e) { return e.isIntersecting; })) return;
        near.disconnect(); [].forEach.call(all, function (img) { img.loading = 'eager'; });
      }, { rootMargin: '1600px 0px' });
      root.querySelectorAll('.wl-grid, .st-hang, .kk-slides, .ky-pols').forEach(function (el) { near.observe(el); });
    }
  }
  function galleryHtml(v, photos) {
    var html = '';
    if (photos.length > 1) {
      // every photo the couple added, including the cover; guests can open and save them
      html += '<section class="wl-sec wl-gal" data-sec="gallery"><h2>' + TH('Our moments') + '</h2>' + divider(v.theme) +
        '<p class="wl-gal-sub">' + photos.length + ' photos · tap one to view and save</p><div class="wl-grid">' +
        photos.map(function (src, i) { return '<button type="button" class="wl-ph" data-i="' + i + '" aria-label="Open photo ' + (i + 1) + '"><img src="' + esc(src) + '" alt="Photo ' + (i + 1) + '" loading="lazy"></button>'; }).join('') +
        '</div></section>';
    }
    return html;
  }

  function render(root, data, opts) {
    opts = opts || {};
    var mode = opts.mode || 'live';
    var v = normalize(data);
    v.family = !!opts.family;
    loadFont(FONTS[v.theme]);
    loadFont(SCRIPT_FONTS);
    if (v.lang !== 'en') loadFont('family=' + (L2_FONT[v.l2] || L2_FONT.ml) + ':wght@400;600');
    if (root._wlTimer) { clearInterval(root._wlTimer); root._wlTimer = null; }

    var title = v.p1 + ' & ' + v.p2;
    var first = v.main;
    var photos = v.photos;
    var showCover = opts.cover && mode !== 'editor';
    // Reel always plays the couple's film behind the names; elsewhere only the home page demo does
    var film = (opts.filmCover || v.theme === 'reel') && /youtube|vimeo/.test(v.video) ? filmCover(v.video, title, photos[0] || v.bg) : '';
    // Reel with no film or photo yet: an empty cinema screen waiting for their film
    if (v.theme === 'reel' && !film && !photos[0]) film = '<div class="wl-slides wl-film wl-film-ph"><span class="wl-op-play" aria-hidden="true"></span><p>' + (mode === 'editor' ? 'Add a YouTube or Vimeo link in the Photos step and it plays here' : 'Your film plays here') + '</p></div>';

    // A photo-led design's sample couple photo is only for building and browsing designs;
    // a couple's own preview and live invite never show someone else's photo.
    var sampleOnly = PHOTO_LED[v.theme] && mode !== 'editor' && mode !== 'demo';
    if (sampleOnly) v.bg = '';
    var bgStyle = v.bg ? ' style="--bgimg:url(&quot;' + esc(v.bg).replace(/[()]/g, '') + '&quot;)"' : '';
    var html = '<div class="wl' + (v.bg ? ' has-bg' : '') + '" data-theme="' + v.theme + '"' + (v.lang === 'ml' ? ' data-script="' + v.l2 + '"' : '') + ' data-plan="' + v.plan + '" data-mode="' + mode + '" data-rv="' + (REVEAL[v.theme] || 'rise') + '"' + (ANIM[v.theme] ? ' data-anim="' + ANIM[v.theme] + '"' : '') + bgStyle + '>' + DEFS + (v.family ? '<div class="wl-fam-rib" role="note"><b>Preview</b><span>Not the final invitation</span></div>' : '');

    if (showCover) {
      if (v.theme === 'seal') html += '<div class="wl-cover wl-cover-env" role="dialog" aria-label="Invitation"><div class="wl-door l"></div><div class="wl-door r"></div>' +
        '<div class="wl-cover-in"><p class="wl-cover-k">You are invited</p><div class="wl-env"><div class="wl-env-back"></div><div class="wl-env-card"><span>' + esc(title) + '</span></div><div class="wl-env-front"></div><div class="wl-env-flap"></div>' +
        '<button type="button" class="wl-open wl-seal" aria-label="Open invitation"><span>' + esc(initial(v.p1)) + '<i>&amp;</i>' + esc(initial(v.p2)) + '</span></button></div>' +
        '<p class="wl-cover-d">' + (first && first.date ? esc(longDate(first.date)) : '') + '</p><p class="wl-env-tap">Tap the seal to open</p></div></div>';
      else if (v.theme === 'rosewood') html += rwCover(v, first);
      else if (v.theme === 'kayal') html += kyCover(v, first);
      else if (v.theme === 'satin') html += stCover(v, first);
      else if (v.theme === 'kumkum') html += kkCover(v, first);
      else if (v.theme === 'kolam') html += klCover(v, first);
      else if (v.theme === 'kasavu' && kvOn()) html += kvCover(v, first);
      else html += opener(v, title, first);
    }

    html += '<main class="wl-body">';
    // website-style header: monogram + links to the sections this invite has
    var links = [];
    if (v.aboutP1 || v.aboutP2) links.push(['couple', TB('Us')]);
    if (v.story) links.push(['story', TB('Story')]);
    links.push(['events', TB('Events')]);
    if (photos.length > 1) links.push(['gallery', TB('Photos')]);
    if (v.video) links.push(['video', TB('Film')]);
    if (v.lim.rsvp && !v.family) links.push(['rsvp', TB('RSVP')]);
    if (v.gifts.length) links.push(['gifts', TB('Gifts')]);
    html += '<nav class="wl-nav" aria-label="Invitation"><button type="button" class="wl-nav-mono" data-go="hero">' + esc(initial(v.p1)) + '<i>&amp;</i>' + esc(initial(v.p2)) + '</button><div class="wl-nav-l">' +
      links.map(function (l) { return '<button type="button" data-go="' + l[0] + '">' + l[1] + '</button>'; }).join('') + '</div></nav>';
    if (v.theme === 'rosewood') html += rwPage(v, mode, photos, first, title);
    else if (v.theme === 'kayal') html += kyPage(v, mode, photos, first, title);
    else if (v.theme === 'satin') html += stPage(v, mode, photos, first, title);
    else if (v.theme === 'kumkum') html += kkPage(v, mode, photos, first, title);
    else if (v.theme === 'kolam') html += klPage(v, mode, photos, first, title);
    else if (v.theme === 'memoir') html += mmPage(v, mode, photos, first, title);
    else {
    if (PHOTO_LED[v.theme]) {
      // photo-led designs: the couple's photo fills the first screen
      var heroImg = photos[0] || v.bg || '';
      var dp = first && first.date ? parts(first.date) : null;
      html += '<header class="wl-hero wl-pl" data-sec="hero">' +
        '<div class="wl-pl-img' + (heroImg ? '' : ' none') + '" data-sec="photos">' + (film || (heroImg ? slides(photos.length ? photos.slice(0, 5) : [heroImg], title) : '')) + particles(ANIM[v.theme]) +
          (mode === 'editor' && !photos.length ? '<span class="wl-pl-add">' + (heroImg ? 'Sample photo. Add yours in the Photos step' : 'Add your photo in the Photos step') + '</span>' : '') + '</div>' +
        '<div class="wl-pl-in">' +
          (v.theme === 'vogue' ? '<p class="wl-pl-kick">The wedding of</p>' : '<p class="wl-intro">' + esc(v.intro) + '</p>') +
          '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
          (v.theme === 'vogue' && dp ? '<p class="wl-pl-num">' + String(dp.d).padStart(2, '0') + '<i>·</i>' + String(dp.mo + 1).padStart(2, '0') + '<i>·</i>' + String(dp.y).slice(2) + '</p>' : '<p class="wl-line">' + esc(v.line) + '</p>') +
          (dp ? '<p class="wl-pl-date">' + esc(longDate(first.date)) + (first.venue ? ' · ' + esc(first.venue) : '') + '</p>' : '') +
        '</div></header>';
    } else {
    if (photos[0] || film) {
      var cp = first && first.date ? parts(first.date) : null;
      html += '<header class="wl-hero wl-cv wl-cv-' + (COVER[v.theme] || 'classic') + '" data-sec="hero"><span class="wl-cv-frame" aria-hidden="true"></span>' + (film || slides(ANIM[v.theme] ? photos.slice(0, 5) : [photos[0]], title)) + particles(ANIM[v.theme]) +
        '<div class="wl-cv-in"><p class="wl-intro">' + esc(v.intro) + '</p>' +
        '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
        divider(v.theme) +
        (cp ? '<p class="wl-pl-date">' + esc(longDate(first.date)) + (first.venue ? ' · ' + esc(first.venue) : '') + '</p>' : '') +
        '<span class="wl-cv-down" aria-hidden="true"></span></div></header>';
    }
    html += '<' + (photos[0] || film ? 'section' : 'header') + ' class="wl-hero' + (photos[0] || film ? ' wl-card-hero' : '') + '" data-sec="' + (photos[0] || film ? 'card' : 'hero') + '"><div class="wl-hd">' + heroDecor(v.theme) + (!photos[0] && !film ? particles(ANIM[v.theme]) : '') + '</div><div class="wl-hero-in">' +
      '<p class="wl-intro">' + esc(v.intro) + '</p>' +
      '<h1 class="wl-names"><span>' + esc(v.p1) + '</span><span class="wl-amp">&amp;</span><span>' + esc(v.p2) + '</span></h1>' +
      '<p class="wl-line">' + esc(v.line) + '</p>' + (v.theme === 'ink' ? heartLine() : '');
    if (!photos[0] && mode === 'editor') html += '<figure class="wl-hero-photo wl-ph-empty" data-sec="photos" aria-hidden="true"><svg viewBox="0 0 120 120"><circle cx="45" cy="44" r="15"/><circle cx="76" cy="40" r="14"/><path d="M18 108c2-26 13-40 27-40s25 14 27 40M50 108c2-28 12-42 26-42s25 14 27 42"/></svg><figcaption>Your photo here</figcaption></figure>';
    if (first && first.date) {
      var p = parts(first.date);
      html += '<div class="wl-date"><span class="wl-date-a">' + DAYS[p.wd] + '</span><span class="wl-date-d">' + p.d + '</span><span class="wl-date-a">' + MONTHS[p.mo] + ' ' + p.y + '</span></div>';
      if (first.time) html += '<p class="wl-time">' + esc(time12(first.time)) + '</p>';
      if (first.venue) html += '<p class="wl-venue">' + esc(first.venue) + '</p>';
    }
    html += '</div></' + (photos[0] || film ? 'section' : 'header') + '>';
    }

    if (first && startOf(first)) {
      html += '<section class="wl-sec wl-count" data-sec="count" aria-label="Countdown"><div class="wl-cd">' +
        ['Days', 'Hours', 'Minutes', 'Seconds'].map(function (l) { return '<div><b>0</b><span>' + l + '</span></div>'; }).join('') +
        '</div><p class="wl-cd-done" hidden>Just married. Thank you for the blessings.</p></section>';
    }

    html += calendarHtml(v);


    if (v.p1f || v.p2f) {
      html += '<section class="wl-sec wl-fam" data-sec="family"><div class="wl-fam-grid">' +
        '<div><h3>' + esc(v.p1) + '</h3>' + (v.p1f ? '<p>' + nl2br(v.p1f) + '</p>' : '') + '</div>' +
        '<div class="wl-fam-amp" aria-hidden="true">&amp;</div>' +
        '<div><h3>' + esc(v.p2) + '</h3>' + (v.p2f ? '<p>' + nl2br(v.p2f) + '</p>' : '') + '</div></div></section>';
    }

    if (v.aboutP1 || v.aboutP2) {
      var cp = function (name, about, ph) {
        return '<article class="wl-cp"><div class="wl-cp-ph">' + (ph ? '<img src="' + esc(ph) + '" alt="' + esc(name) + '" loading="lazy">' : '<span>' + esc(initial(name)) + '</span>') + '</div>' +
          '<h3>' + esc(name) + '</h3>' + (about ? '<p>' + nl2br(about) + '</p>' : '') + '</article>';
      };
      html += '<section class="wl-sec wl-couple" data-sec="couple"><h2>' + TH('The couple') + '</h2>' + divider(v.theme) + '<div class="wl-cp-grid">' +
        cp(v.p1, v.aboutP1, photos[1]) + cp(v.p2, v.aboutP2, photos[2]) + '</div></section>';
    }
    if (v.story) html += '<section class="wl-sec wl-story" data-sec="story"><h2>' + TH('Our story') + '</h2>' + divider(v.theme) + '<p>' + nl2br(v.story) + '</p></section>';

    if (v.message) html += '<section class="wl-sec wl-msg" data-sec="message"><span class="wl-quote" aria-hidden="true">\u201C</span><p>' + nl2br(v.message) + '</p>' + divider(v.theme) + '</section>';

    html += venueArtHtml(v) + eventsHtml(v, title);
    if (v.notes) html += '<section class="wl-sec wl-notes" data-sec="notes"><h2>' + TH('Good to know') + '</h2>' + divider(v.theme) + '<p>' + nl2br(v.notes) + '</p></section>';
    html += dressHtml(v, false);

    html += videoHtml(v) + galleryHtml(v, photos);

    html += rsvpHtml(v, mode);
    html += giftsHtml(v);

    if (v.contactName || v.contactPhone) {
      var tel = v.contactPhone.replace(/^\+?91/, '');
      html += '<section class="wl-sec wl-contact" data-sec="contact"><p>For directions or anything else, call ' + esc(v.contactName || 'us') + '</p>' +
        (tel ? '<div class="wl-ev-acts"><a class="wl-btn" href="tel:+91' + esc(tel) + '">Call</a><a class="wl-btn ghost" href="https://wa.me/91' + esc(tel) + '" target="_blank" rel="noopener">WhatsApp</a></div>' : '') + '</section>';
    }
    }

    var endDate = first && first.date ? parts(first.date) : null;
    var shareUrl = mode === 'live' ? 'https://wa.me/?text=' + encodeURIComponent(title + ' \u2014 our wedding invitation: ' + w.location.origin + w.location.pathname) : '';
    html += '<footer class="wl-end"><div class="wl-end-mono" aria-hidden="true"><span>' + esc(initial(v.p1)) + '</span><i>&amp;</i><span>' + esc(initial(v.p2)) + '</span></div>' +
      '<p class="wl-closing">' + esc(v.closing) + '</p><p class="wl-sign">' + esc(title) + '</p>' +
      (endDate ? '<p class="wl-end-date">' + ('0' + endDate.d).slice(-2) + ' \u00B7 ' + ('0' + (endDate.mo + 1)).slice(-2) + ' \u00B7 ' + endDate.y + '</p>' : '') + divider(v.theme) +
      (shareUrl ? '<p class="wl-share"><a class="wl-btn ghost" href="' + esc(shareUrl) + '" target="_blank" rel="noopener">' + TB('Share this invitation') + '</a></p>' : '') +
      (v.plan === 'free' || (v.brandBig && mode === 'live') ? craftedMark(v, 'end') : (v.lim.badge || (v.makeYours && mode === 'live')) ? '<p class="wl-made"><a class="wl-badge" href="/?ref=' + encodeURIComponent(v.slug || 'badge') + '&amp;utm_source=invite&amp;utm_campaign=make_yours" target="_blank" rel="noopener">Made with ' + esc(v.brand) + ' \u00B7 Make yours</a></p>' : '') + '</footer>';
    html += '</main>';

    if (v.music) html += '<button type="button" class="wl-music" aria-label="Play music" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 18V5l12-2v13" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="6" cy="18" r="3" fill="currentColor"/><circle cx="18" cy="16" r="3" fill="currentColor"/></svg></button><audio class="wl-audio" src="' + esc(v.music) + '" loop preload="none"></audio>';
    if (v.plan === 'free' || (v.brandBig && mode === 'live')) html += sealMark(v);
    if (mode === 'preview') html += '<div class="wl-wm" aria-hidden="true"></div>';
    html += '<div class="wl-lb" hidden role="dialog" aria-label="Photo"><img alt="">' +
      '<button type="button" class="wl-lb-b wl-lb-x" aria-label="Close">&times;</button>' +
      '<button type="button" class="wl-lb-b wl-lb-p" aria-label="Previous photo">&#8249;</button><button type="button" class="wl-lb-b wl-lb-n" aria-label="Next photo">&#8250;</button>' +
      '<div class="wl-lb-bar"><span class="wl-lb-c"></span><a class="wl-lb-d" download>Download photo</a></div></div>';
    html += '</div>';

    var keep = opts.keepScroll ? (root.ownerDocument.scrollingElement || doc.documentElement).scrollTop : 0;
    root.innerHTML = html;
    if (data && data.sample_photo) {
      var sp = root.querySelector('.mm-hero-ph, .wl-hero .wl-slides');
      if (sp) { var st = document.createElement('span'); st.className = 'wl-smp'; st.textContent = 'Sample photo, add yours'; sp.appendChild(st); }
    }
    if (opts.keepScroll) (root.ownerDocument.scrollingElement || doc.documentElement).scrollTop = keep;
    wire(root, v, mode, opts);
  }

  // script fonts can be much wider than the ring: shrink the initials until they sit inside it
  function fitMonos(root) {
    Array.prototype.forEach.call(root.querySelectorAll('.wl-mono, .wl-end-mono'), function (m) {
      m.style.fontSize = '';
      var kids = m.children; if (!kids.length) return;
      var a = kids[0].getBoundingClientRect(), b = kids[kids.length - 1].getBoundingClientRect(), box = m.getBoundingClientRect();
      var need = b.right - a.left, room = box.width * .7;
      if (need > room && need > 0) m.style.fontSize = (parseFloat(getComputedStyle(m).fontSize) * room / need).toFixed(1) + 'px';
    });
  }
  /* Living paintings: in painted designs the water ripples, light glints on it and mist drifts. A mask keeps
     everything except open water still (swans, boats, pillars, flowers). Drawn on a canvas over the painting
     (900px wide source) at about 30 frames a second, paused off screen or in a hidden tab, skipped for reduced motion. */
  var WATER = {
    rosewood: { img: '.rw-hero img.rw-scene', mask: '/assets/img/rw/water.webp?v=1', x: 100, y: 1120, w: 680, h: 375, mist: [1000, 150, '255,246,236', .30], glint: '255,250,235' },
    kayal: { img: '.ky-hero img.ky-hero-art', mask: '/assets/img/ky/water.webp?v=1', x: 0, y: 1385, w: 900, h: 214, mist: [1200, 180, '248,251,255', .38], glint: '255,255,250' }
  };
  function paintWater(root, theme) {
    var cfg = WATER[theme], img = cfg && root.querySelector(cfg.img), doc2 = root.ownerDocument, win2 = doc2.defaultView || w;
    if (!img || !win2.requestAnimationFrame || (win2.matchMedia && win2.matchMedia('(prefers-reduced-motion: reduce)').matches)) return;
    var mask = new Image(); mask.src = cfg.mask;
    var X0 = cfg.x, Y0 = cfg.y, WW = cfg.w, HH = cfg.h, MY = cfg.mist[0], MH = cfg.mist[1];
    function start() {
      if (!img.naturalWidth || !mask.naturalWidth || img.dataset.water) return;
      img.dataset.water = '1';
      var s = img.naturalWidth / 900;
      var cv = doc2.createElement('canvas'); cv.width = img.naturalWidth; cv.height = img.naturalHeight;
      cv.className = img.className + ' wl-water'; cv.setAttribute('aria-hidden', 'true');
      img.parentNode.insertBefore(cv, img.nextSibling);
      var c = cv.getContext('2d'), off = doc2.createElement('canvas'); off.width = WW; off.height = HH;
      var o = off.getContext('2d'), seen = true, raf = 0, last = 0, top = Math.min(MY, Y0);
      function frame(ts) {
        raf = 0; if (!seen || doc2.hidden) return;
        if (ts - last > 33) {
          last = ts; var t = ts / 1000;
          o.globalCompositeOperation = 'source-over'; o.clearRect(0, 0, WW, HH);
          for (var y = 0; y < HH; y++) {
            var k = y / HH, a = .5 + 2.4 * k;
            var dx = a * Math.sin(y * (.19 - k * .09) - t * 1.6) + a * .55 * Math.sin(y * .043 + t * .7);
            var sy = Y0 + y + Math.round(Math.sin(y * .33 - t * 2.1) * k * 1.2);
            o.drawImage(img, X0 * s, sy * s, WW * s, s, dx, y, WW, 1);
          }
          for (var g = 0; g < 7; g++) {
            var gx = WW * (.15 + ((g * .37) % .7)), gy = HH * (.2 + ((g * .29) % .6)), ga = Math.max(0, Math.sin(t * .9 + g * 1.7)) * .5;
            if (ga > .02) { var rg = o.createRadialGradient(gx, gy, 0, gx, gy, 9); rg.addColorStop(0, 'rgba(' + cfg.glint + ',' + ga + ')'); rg.addColorStop(1, 'rgba(' + cfg.glint + ',0)'); o.fillStyle = rg; o.fillRect(gx - 14, gy - 4, 28, 8); }
          }
          o.globalCompositeOperation = 'destination-in'; o.drawImage(mask, 0, 0);
          c.clearRect(X0 * s, top * s, WW * s, (Y0 + HH - top) * s);
          for (var m = 0; m < 3; m++) {
            var mx = (X0 + WW * (.18 + m * .32) + Math.sin(t * .12 + m * 2) * WW * .13) * s, my = (MY + MH * (.45 + m * .12)) * s, r = WW * .25 * s;
            var mg = c.createRadialGradient(mx, my, 0, mx, my, r); mg.addColorStop(0, 'rgba(' + cfg.mist[2] + ',' + cfg.mist[3] + ')'); mg.addColorStop(1, 'rgba(' + cfg.mist[2] + ',0)');
            c.save(); c.beginPath(); c.rect(X0 * s, MY * s, WW * s, MH * s); c.clip(); c.translate(mx, my); c.scale(1, .28); c.translate(-mx, -my); c.fillStyle = mg; c.fillRect(mx - r, my - r, 2 * r, 2 * r); c.restore();
          }
          c.drawImage(off, X0 * s, Y0 * s, WW * s, HH * s);
        }
        raf = win2.requestAnimationFrame(frame);
      }
      function kick() { if (!raf && seen && !doc2.hidden) raf = win2.requestAnimationFrame(frame); }
      if (win2.IntersectionObserver) new win2.IntersectionObserver(function (es) { seen = es[0].isIntersecting; kick(); }).observe(cv);
      doc2.addEventListener('visibilitychange', kick);
      kick();
    }
    if (img.complete) start(); else img.addEventListener('load', start);
    mask.onload = start;
  }

  function wire(root, v, mode, opts) {
    var el = root.querySelector('.wl');
    root.querySelectorAll('.wl-sig').forEach(function (g) {
      if (!w.IntersectionObserver) { g.classList.add('on'); return; }
      var o = new IntersectionObserver(function (es) { if (es[0].isIntersecting) { g.classList.add('on'); o.disconnect(); } }, { threshold: .35 });
      o.observe(g);
    });
    var seal = root.querySelector('.wl-seal');
    if (seal) {
      var opened = 0, tm = 0, sigOn = false;
      var peek = function () { seal.classList.add('open'); clearTimeout(tm); tm = setTimeout(function () { seal.classList.remove('open'); }, 4200); };
      var onScroll = function () {
        var y = w.scrollY || doc.documentElement.scrollTop, h = w.innerHeight, H = doc.documentElement.scrollHeight;
        var show = y > h * .6 && !sigOn && !doc.querySelector('.wl-cover:not([hidden])');
        seal.classList.toggle('in', show);
        if (show && opened === 0) { opened = 1; setTimeout(peek, 700); }
        if (show && opened === 1 && y > (H - h) * .5) { opened = 2; peek(); }
      };
      w.addEventListener('scroll', onScroll, { passive: true });
      var sg = root.querySelector('.wl-sig');
      if (sg && w.IntersectionObserver) new IntersectionObserver(function (es) { sigOn = es[0].isIntersecting; onScroll(); }).observe(sg);
      onScroll();
    }
    fitMonos(root);
    if (doc.fonts && doc.fonts.ready) doc.fonts.ready.then(function () { fitMonos(root); });
    setTimeout(function () { fitMonos(root); }, 1200);
    var audio = root.querySelector('.wl-audio');
    var mbtn = root.querySelector('.wl-music');
    function setPlaying(on) {
      if (!audio) return;
      if (on) { audio.play().then(function () { mbtn.classList.add('on'); mbtn.setAttribute('aria-pressed', 'true'); }).catch(function () {}); }
      else { audio.pause(); mbtn.classList.remove('on'); mbtn.setAttribute('aria-pressed', 'false'); }
    }
    if (mbtn) mbtn.addEventListener('click', function () { setPlaying(audio.paused); });

    var cover = root.querySelector('.wl-cover');
    if (!cover && mode !== 'editor') el.classList.add('revealed');
    if (cover) {
      el.classList.add('is-closed');
      var act = +cover.getAttribute('data-act') || 0, out = +cover.getAttribute('data-out') || 1400;
      var open = function () {
        if (cover.classList.contains('act')) return;
        cover.classList.add('act');
        if (mode === 'live') setPlaying(true);
        setTimeout(function () {
          cover.classList.add('open');
          el.classList.remove('is-closed');
          el.classList.add('revealed');
          setTimeout(function () { cover.remove(); }, out);
        }, act);
      };
      cover.querySelector('.wl-open').addEventListener('click', open);
      if (cover.classList.contains('wl-op-scratch')) requestAnimationFrame(function () { scratchCard(cover, open); });
      if (opts.autoOpen) setTimeout(open, opts.autoOpen);
    }

    // the header film starts once the page has settled, so the invitation itself shows first
    root.querySelectorAll('.wl-film iframe[data-src]').forEach(function (f) {
      // the video stays invisible (the photo shows) until it is really playing, so there is never a black box while it loads
      var yt = /youtube/.test(f.getAttribute('data-src'));
      var show = function () { f.classList.add('wl-on'); };
      if (yt) w.addEventListener('message', function (e) {
        if (e.source !== f.contentWindow) return;
        var m; try { m = typeof e.data === 'string' ? JSON.parse(e.data) : e.data; } catch (x) { return; }
        if (m && ((m.event === 'onStateChange' && m.info === 1) || (m.event === 'infoDelivery' && m.info && m.info.playerState === 1))) show();
      });
      f.addEventListener('load', function () {
        if (!f.src) return;
        if (yt) { try { f.contentWindow.postMessage(JSON.stringify({ event: 'listening', id: 1, channel: 'widget' }), '*'); } catch (x) {} }
        else setTimeout(show, 2500);
      });
      var go = function () { if (!f.src) { var u = f.getAttribute('data-src'); f.src = yt && !/enablejsapi/.test(u) ? u + (u.indexOf('?') < 0 ? '?' : '&') + 'enablejsapi=1' : u; } };
      if (doc.readyState === 'complete') setTimeout(go, 1200); else w.addEventListener('load', function () { setTimeout(go, 1200); });
    });

    // photos coming in: cross-fade through the hero photos
    root.querySelectorAll('.wl-slides').forEach(function (box) {
      var imgs = box.querySelectorAll('img'); if (imgs.length < 2) return;
      var k = 0;
      var t = setInterval(function () {
        if (!root.contains(box)) { clearInterval(t); return; }
        imgs[k].classList.remove('on'); k = (k + 1) % imgs.length; imgs[k].classList.add('on');
      }, 4200);
    });

    // sections rise into view as guests scroll (not in the editor, where it repaints often)
    if (mode !== 'editor' && 'IntersectionObserver' in w) {
      var targets = root.querySelectorAll('.wl-sec, .wl-card-hero .wl-hero-in, .wl-ev, .wl-gift, .wl-end, .wl-ph');
      var io = new IntersectionObserver(function (es) {
        // show it once seen, or if the guest has already scrolled past it (a jump via the header links)
        es.forEach(function (en) { if (en.isIntersecting || en.boundingClientRect.top < 0) { en.target.classList.add('wl-in'); io.unobserve(en.target); } });
      }, { threshold: 0, rootMargin: '0px 0px 18% 0px' });
      targets.forEach(function (t) { t.classList.add('wl-rv'); io.observe(t); });
      root.querySelectorAll('.wl-ph').forEach(function (ph, k) { ph.style.setProperty('--k', k % 6); });
      var endEl = root.querySelector('.wl-end');
      if (endEl && !(w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
        var eio = new IntersectionObserver(function (es) {
          if (!es[0].isIntersecting) return; eio.disconnect();
          var box = doc.createElement('div'); box.className = 'wl-shower'; box.setAttribute('aria-hidden', 'true');
          var r = rng(7), html2 = '';
          for (var q = 0; q < 34; q++) html2 += '<i style="left:' + f1(r() * 100) + '%;animation-delay:' + f1(r() * 1.6) + 's;animation-duration:' + f1(2.6 + r() * 2) + 's;--x:' + f1(-60 + r() * 120) + 'px;--r:' + Math.floor(r() * 720 - 360) + 'deg;--s:' + f1(.6 + r() * .8) + '"></i>';
          box.innerHTML = html2; endEl.appendChild(box);
          setTimeout(function () { if (box.parentNode) box.parentNode.removeChild(box); }, 6500);
        }, { threshold: .35 });
        eio.observe(endEl);
      }
      // safety net for big jumps and fast flicks: checked while the page is still moving, not after it stops
      var win = root.ownerDocument.defaultView || w, sweepT = 0, left = [].slice.call(targets);
      var sweep = function () {
        if (sweepT) return;
        sweepT = setTimeout(function () {
          sweepT = 0;
          var edge = win.innerHeight * 1.18;
          left = left.filter(function (t) { return !t.classList.contains('wl-in'); });
          left.filter(function (t) { return t.getBoundingClientRect().top < edge; }).forEach(function (t) { t.classList.add('wl-in'); });
          if (!left.length) win.removeEventListener('scroll', sweep);
        }, 60);
      };
      win.addEventListener('scroll', sweep, { passive: true });
    }

    // header links scroll to their section
    var nav = root.querySelector('.wl-nav');
    if (nav) nav.addEventListener('click', function (e) {
      var b = e.target.closest('[data-go]'); if (!b) return;
      var sec = root.querySelector('[data-sec="' + b.dataset.go + '"]') || (b.dataset.go === 'photos' && root.querySelector('[data-sec="gallery"]'));
      if (sec) { var y = sec.getBoundingClientRect().top + (root.ownerDocument.scrollingElement || doc.documentElement).scrollTop - 56; (root.ownerDocument.defaultView || w).scrollTo({ top: y, behavior: 'smooth' }); }
    });

    kyScratch(root); kyPolaroids(root); stWire(root, mode); kkScratch(root); kkSlider(root); mmWire(root);
    paintWater(root, v.theme);
    // Rosewood: the RSVP form sits behind a wax seal; a rose travels down the schedule
    var rseal = root.querySelector('.rw-rsvp-seal');
    if (rseal) rseal.addEventListener('click', function () {
      rseal.classList.add('broke'); rseal.setAttribute('aria-expanded', 'true');
      var f = root.querySelector('.wl-rsvp .wl-form'); if (f) { f.classList.remove('rw-closed'); setTimeout(function () { var i = f.querySelector('input'); if (i) i.focus({ preventScroll: true }); }, 600); }
    });
    var rtl = root.querySelector('.rw-tl'), rrose = root.querySelector('.rw-tl-rose');
    if (rtl && rrose) {
      var rwin = root.ownerDocument.defaultView || w;
      var rmove = function () { var b = rtl.getBoundingClientRect(), p = Math.max(0, Math.min(1, (rwin.innerHeight * .55 - b.top) / Math.max(1, b.height))); rrose.style.top = (p * 100) + '%'; rrose.style.transform = 'translate(-50%,-50%) rotate(' + (p * 300) + 'deg)'; };
      rwin.addEventListener('scroll', rmove, { passive: true }); rmove();
    }

    // countdown
    var cd = root.querySelector('.wl-cd');
    if (cd && v.main) {
      var target = startOf(v.main).getTime();
      var b = cd.querySelectorAll('b');
      var tick = function () {
        var diff = target - Date.now();
        if (diff <= 0) {
          cd.hidden = true; root.querySelector('.wl-cd-done').hidden = false;
          clearInterval(root._wlTimer); return;
        }
        var s = Math.floor(diff / 1000);
        var vals = [String(Math.floor(s / 86400)), String(Math.floor(s % 86400 / 3600)).padStart(2, '0'), String(Math.floor(s % 3600 / 60)).padStart(2, '0'), String(s % 60).padStart(2, '0')];
        vals.forEach(function (val, k) {
          if (b[k].textContent === val) return;
          var had = b[k].textContent !== '' && b[k].textContent !== '0' || k === 3;
          b[k].textContent = val;
          if (had) { var box = b[k].parentNode; box.classList.remove('wl-flip'); void box.offsetWidth; box.classList.add('wl-flip'); }
        });
      };
      tick();
      root._wlTimer = setInterval(tick, 1000);
    }

    fitNames(root);
    fitGallery(root);

    // lightbox
    var lb = root.querySelector('.wl-lb'), lbImg = lb.querySelector('img'), lbI = 0, slug = (v.p1 + '-' + v.p2).toLowerCase().replace(/[^a-z0-9]+/g, '-');
    function lbShow(i) {
      lbI = (i + v.photos.length) % v.photos.length;
      var src = v.photos[lbI];
      lbImg.src = src;
      lb.querySelector('.wl-lb-c').textContent = (lbI + 1) + ' / ' + v.photos.length;
      var dl = lb.querySelector('.wl-lb-d');
      dl.href = src + (src.indexOf('/m/') === 0 ? (src.indexOf('?') > -1 ? '&' : '?') + 'dl=1' : '');
      dl.setAttribute('download', slug + '-' + (lbI + 1) + '.jpg');
      lb.hidden = false;
    }
    root.querySelectorAll('.wl-ph').forEach(function (btn) { btn.addEventListener('click', function () { lbShow(+btn.dataset.i); }); });
    lb.addEventListener('click', function (e) {
      if (e.target.closest('.wl-lb-p')) return lbShow(lbI - 1);
      if (e.target.closest('.wl-lb-n')) return lbShow(lbI + 1);
      if (e.target.closest('.wl-lb-d')) return;
      if (e.target === lb || e.target === lbImg || e.target.closest('.wl-lb-x')) lb.hidden = true;
    });
    var tx = null;
    lb.addEventListener('touchstart', function (e) { tx = e.touches[0].clientX; }, { passive: true });
    lb.addEventListener('touchend', function (e) { if (tx === null) return; var dx = e.changedTouches[0].clientX - tx; if (Math.abs(dx) > 50) lbShow(lbI + (dx < 0 ? 1 : -1)); tx = null; });
    (root.ownerDocument.defaultView || w).addEventListener('keydown', function (e) {
      if (lb.hidden) return;
      if (e.key === 'Escape') lb.hidden = true; else if (e.key === 'ArrowRight') lbShow(lbI + 1); else if (e.key === 'ArrowLeft') lbShow(lbI - 1);
    });

    // gift list
    var gsec = root.querySelector('.wl-gifts');
    if (gsec) {
      var gform = gsec.querySelector('.wl-gift-form'), gmsg = gform.querySelector('.wl-form-msg'), chosen = null;
      gsec.addEventListener('click', function (e) {
        var pickBtn = e.target.closest('.wl-gift-pick');
        if (pickBtn) {
          var li = pickBtn.closest('.wl-gift');
          chosen = li.dataset.gift;
          gsec.querySelectorAll('.wl-gift').forEach(function (x) { x.classList.toggle('chosen', x === li); });
          gform.querySelector('.wl-gift-chosen').textContent = 'You picked: ' + li.querySelector('b').textContent;
          gform.hidden = false; gmsg.textContent = '';
          li.after(gform);
          gform.name.focus({ preventScroll: true });
          gform.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        if (e.target.closest('.wl-gift-cancel')) {
          gform.hidden = true; chosen = null;
          gsec.querySelectorAll('.wl-gift').forEach(function (x) { x.classList.remove('chosen'); });
        }
      });
      gform.addEventListener('submit', function (ev) {
        ev.preventDefault();
        if (mode !== 'live') { gmsg.textContent = 'Guests can reserve gifts once your invite is published.'; return; }
        var name = gform.name.value.trim();
        if (!name) { gmsg.textContent = 'Add your name so the couple knows who it is from.'; gform.name.focus(); return; }
        var btn = gform.querySelector('button[type=submit]');
        btn.disabled = true; gmsg.textContent = 'Reserving…';
        fetch('/api.php?a=gift', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ slug: v.slug, gift: chosen, name: name, phone: gform.phone.value, message: gform.message.value })
        }).then(function (r) { return r.json(); }).then(function (j) {
          btn.disabled = false;
          var li = gsec.querySelector('.wl-gift[data-gift="' + chosen + '"]');
          if (j.ok || j.taken) {
            li.classList.add('taken'); li.classList.remove('chosen');
            var b2 = li.querySelector('.wl-gift-pick'); if (b2) b2.outerHTML = '<em class="wl-gift-tag">Reserved</em>';
            var a2 = li.querySelector('a'); if (a2) a2.remove();
          }
          var all = gsec.querySelectorAll('.wl-gift').length, left = all - gsec.querySelectorAll('.wl-gift.taken').length;
          gsec.querySelector('.wl-gift-left').textContent = left ? left + ' of ' + all + ' gifts still available' : 'Every gift has been picked. Thank you!';
          if (j.ok) { gform.hidden = true; li.insertAdjacentHTML('afterend', '<li class="wl-thanks">Thank you, ' + esc(name) + '. This gift is now reserved for you.</li>'); gform.reset(); }
          else gmsg.textContent = j.error || 'Could not reserve. Try again.';
        }).catch(function () { btn.disabled = false; gmsg.textContent = 'No connection. Check your internet and try again.'; });
      });
    }

    // RSVP
    var form = root.querySelector('.wl-rsvp .wl-form');
    if (form) {
      var msg = form.querySelector('.wl-form-msg');
      var guests = form.querySelector('.wl-guests');
      var fns = form.querySelectorAll('input[name=fn]'), none = form.querySelector('input[name=none]');
      function picked() { return Array.prototype.filter.call(fns, function (c) { return c.checked; }).map(function (c) { return c.value; }); }
      form.addEventListener('change', function (e) {
        if (fns.length) {
          if (e.target === none && none.checked) fns.forEach(function (c) { c.checked = false; });
          if (e.target.name === 'fn' && e.target.checked) none.checked = false;
          guests.hidden = none.checked || !picked().length;
        } else guests.hidden = form.querySelector('input[name=attending]:checked').value === '0';
      });
      form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        if (mode !== 'live') { msg.textContent = 'RSVPs start working once your invite is published.'; return; }
        var fd = new FormData(form);
        var name = String(fd.get('name') || '').trim();
        if (!name) { msg.textContent = 'Add your name so the couple knows who replied.'; form.name.focus(); return; }
        var btn = form.querySelector('button[type=submit]');
        btn.disabled = true; msg.textContent = 'Sending…';
        fetch('/api.php?a=rsvp', {
          method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ slug: v.slug, name: name, phone: fd.get('phone'), attending: fns.length ? (picked().length && !none.checked ? '1' : '0') : fd.get('attending'), events: fns.length ? picked() : [], guests: fd.get('guests'), message: fd.get('message') })
        }).then(function (r) { return r.json(); }).then(function (j) {
          if (j.ok) { form.innerHTML = '<p class="wl-thanks">' + (LANG === 'ml' ? (LD[v.l2] ? LD[v.l2].thx.replace('{n}', esc(name)).replace('{a}', esc(v.p1)).replace('{b}', esc(v.p2)) : 'നന്ദി, ' + esc(name) + '. നിങ്ങളുടെ മറുപടി ' + esc(v.p1) + ' &amp; ' + esc(v.p2) + ' എന്നിവർക്ക് ലഭിച്ചു.') : 'Thank you, ' + esc(name) + '. Your reply has reached ' + esc(v.p1) + ' &amp; ' + esc(v.p2) + '.') + '</p>'; }
          else { btn.disabled = false; msg.textContent = j.error || 'Could not send. Try again.'; }
        }).catch(function () { btn.disabled = false; msg.textContent = 'No connection. Check your internet and try again.'; });
      });
    }
  }

  w.WL = { render: render, longDate: longDate, time12: time12, LIMITS: LIMITS, DEFAULTS: DEFAULTS, weddingIndex: weddingIndex };
})(window, document);
