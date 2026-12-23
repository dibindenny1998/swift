/* Sample couples used by the landing demo, per tradition. */
window.WL_SAMPLES = (function () {
  function isoIn(days) {
    var d = new Date(Date.now() + days * 864e5);
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }
  var S = {
    hindu: { c: 'Rajan Menon', p1: 'Arjun', p2: 'Meera', p1_family: 'Son of Rajan & Latha Menon, Thrissur', p2_family: 'Daughter of Suresh & Anitha Nair, Kochi',
      events: [['Engagement', 70, '17:00', 'Lulu Convention Centre', 'Puzhakkal, Thrissur'], ['Muhurtham', 72, '10:30', 'Sree Krishna Temple', 'Guruvayur, Kerala'], ['Reception', 72, '18:30', 'Grand Hyatt', 'Bolgatty, Kochi']] },
    christian: { c: 'Thomas Mathew', p1: 'Joel', p2: 'Anna', p1_family: 'Son of Thomas & Mary Mathew, Kottayam', p2_family: 'Daughter of George & Elizabeth Kurian, Kochi',
      about_p1: 'An engineer in Bengaluru, a terrible singer and a very good cook.',
      about_p2: 'A teacher from Kochi who starts every morning with filter coffee and an old Malayalam song.',
      story: 'We met at a friend\'s wedding in 2022, both hiding from the dance floor. Two cities and a lot of video calls later, Joel asked on the beach at Fort Kochi. She said yes before he finished the question.',
      photos: [1, 2, 3, 4, 5, 6, 7, 8].map(function (n) { return '/assets/img/couple/aj-' + n + '.jpg'; }),
      events: [['Betrothal', 64, '16:00', "St. George's Church", 'Edappally, Kochi'], ['Holy Matrimony', 72, '11:00', "St. Mary's Forane Church", 'Kottayam, Kerala'], ['Reception', 72, '18:30', 'Le Méridien', 'Maradu, Kochi']] },
    muslim: { c: 'Abdul Rahman', p1: 'Ayaan', p2: 'Zara', p1_family: 'Son of Abdul Rahman & Fathima, Kozhikode', p2_family: 'Daughter of Ismail & Ayesha, Malappuram',
      events: [['Mehendi', 71, '18:00', 'Family home', 'Kottakkal, Malappuram'], ['Nikah', 72, '11:00', 'Juma Masjid', 'Kozhikode, Kerala'], ['Walima', 73, '19:00', 'Hotel Raviz', 'Kozhikode']] },
    sikh: { c: 'Gurpreet Singh', p1: 'Harman', p2: 'Simran', p1_family: 'Son of Gurpreet & Manjeet Singh, Ludhiana', p2_family: 'Daughter of Jaswinder & Harpreet Kaur, Amritsar',
      events: [['Mehendi', 71, '17:00', 'Family home', 'Model Town, Ludhiana'], ['Anand Karaj', 72, '10:00', 'Gurudwara Sahib', 'Sarabha Nagar, Ludhiana'], ['Reception', 72, '19:00', 'Hyatt Regency', 'Ludhiana']] },
    modern: { c: 'Vikram Rao', p1: 'Rahul', p2: 'Ananya', p1_family: 'Son of Vikram & Priya Rao, Bengaluru', p2_family: 'Daughter of Anil & Kavita Shetty, Mangaluru',
      events: [['Sangeet', 71, '19:00', 'The Tamarind Tree', 'Kanakapura Road, Bengaluru'], ['Wedding', 72, '11:00', 'The Leela Palace', 'Old Airport Road, Bengaluru'], ['Reception', 72, '19:30', 'The Leela Palace', 'Bengaluru']] }
  };
  var PRIMARY = { memoir: 'christian', kolam: 'hindu', satin: 'christian', kumkum: 'christian', kayal: 'christian', rosewood: 'christian', reel: 'modern', mono: 'christian', noor: 'muslim', qamar: 'muslim', chapel: 'christian', grace: 'christian', kesar: 'sikh', champagne: 'modern', velvet: 'modern', gulmohar: 'modern' };
  return {
    faith: function (theme) { return PRIMARY[theme] || 'hindu'; },
    get: function (faith) {
      var s = S[faith] || S.hindu;
      return {
        p1: s.p1, p2: s.p2, p1_family: s.p1_family, p2_family: s.p2_family,
        message: 'With the blessings of our elders, we warmly invite you and your family to share our joy.',
        about_p1: s.about_p1 || 'Loves cricket, filter coffee and long drives. Makes everyone laugh.',
        about_p2: s.about_p2 || 'Paints on weekends, sings in the car and never says no to dessert.',
        story: s.story || 'We met at a friend\'s wedding and argued about the music all evening. Two years, many coffees and one very nervous proposal later, we are getting married.',
        notes: 'Parking is available at the venue. Rooms are booked nearby for guests travelling from afar.',
        dress: 'Traditional wear in rich wine, blush and gold tones.', dress_colors: 'Wine, blush, gold, ivory',
        events: s.events.map(function (e) { return { name: e[0], date: isoIn(e[1]), time: e[2], venue: e[3], address: e[4] }; }),
        contact_name: s.c, photos: s.photos ? s.photos.slice() : undefined, contact_phone: '9876543210', plan: 'premium'
      };
    }
  };
})();
