# Landing-page, builder and checkout design patterns for TheWedLink (mobile-first India)

Scope note: Sources are tagged **[India]** when the data or example is India-specific and **[Generic]** when it is Western or global. Almost all of the measured "lifts" in this area come from vendor case studies (Razorpay, Cashfree, PayU, WhatsApp BSPs). They are marketing material, not controlled experiments, so treat them as directional. I found no published A/B test for a wedding e-invite or website-builder landing page in India.

Funnel context used for the inferences: 2,550 visits; home 385 views vs /create 93; 122 invites started, 96 leave within 1 minute; 30 give phone/email; 9 trials; 6 open checkout; 1 paid. About 65% of traffic is Instagram's in-app browser on Android, average active time is about 1 minute, and scroll depth is about 40%.

## (b) First 60 seconds of the builder: time-to-value, pre-filled examples, progressive profiling, magic moment

### Takeaway
The evidence consistently says to show the product working before asking for anything. That means starting from a pre-filled template or sample, deferring registration until the user has to register to go on, and making the "aha moment" reachable in the first session. For TheWedLink, the aha moment is most likely "I see a beautiful invite with OUR names on it". It should arrive within about 2 taps and before photos, venue or contact details are asked for.

### Cited Findings
- [Generic] Appcues defines time-to-value as the time from signup to first meaningful value. It says the aha moment must be "accessible to the majority of new users, ideally in their first session". — [Appcues: Time to value](https://www.appcues.com/blog/time-to-value); [Appcues: Aha moment examples](https://www.appcues.com/blog/aha-moment-examples)
- [Generic] Appcues separates the *aha moment* (the user realizes the value) from *activation* (the measurable behaviour proving it). — [Appcues: Aha moment examples](https://www.appcues.com/blog/aha-moment-examples)
- [Generic] Recommended tactic: populate the first screen with sample data or templates that show the product in use, as Notion's pre-built templates do. Appcues' value-first course advises building templates for the 4–5 most common use cases, and notes that some companies offer "template-loaded sign-ups" straight from the website. — [Appcues: Value-first onboarding](https://www.appcues.com/product-adoption-academy/value-first-onboarding); [Appcues: Onboarding optimization](https://appcues.com/blog/onboarding-optimization)
- [Generic] Practitioner guidance: "Load sample data. Pre-fill forms. Show the product first, configure it later." It also cites a 5–15 min target for reaching the aha moment and treats under 50% onboarding completion as a leak. These benchmarks come from a single author, not a standard. — [dev.to: Subscription onboarding](https://dev.to/daniel_layfield_210727e0e/subscription-onboarding-how-to-drive-activation-in-the-first-7-days-4bni)
- [Generic] Appcues credits Reforge (Dan Wolchonok, 2015) with showing that a 15% improvement in first-week retention compounded into nearly 2x retained users. — [Appcues: Time to value](https://www.appcues.com/blog/time-to-value)
- [Generic] NN/g: forcing account creation before access is "only justified in rare cases". In their usability tests, users were rarely more annoyed than by a login wall. Apply reciprocity, and if the benefit is not evident, drop the wall. — [NN/g: Login walls](https://www.nngroup.com/articles/login-walls/)
- [Generic] Gradual engagement (lazy registration) means postponing registration until the user must register to progress. The trade-off is fewer total registrations, and so fewer leads. — [Appcues: Gradual engagement](https://www.appcues.com/blog/gradual-engagement-mobile-app-first-screen); [Auth0](https://auth0.com/blog/should-you-give-users-access-before-they-register/)
- [Generic] CXL example: Geni has users build a family tree before any registration form appears. — [CXL: Sign-up flows](https://cxl.com/blog/saas-signup-flows/)
- [Generic] Mobile form guidance: remove every non-essential field, use a single "full name" field instead of split fields, and let 20–60% of default fields be hidden. Baymard found checkout forms average about 15 fields. — [Smashing Magazine (citing Baymard)](https://www.smashingmagazine.com/2018/08/best-practices-for-mobile-form-design)
- [India competitor] Bigdates (Kerala): its 4-step builder is choose design → add details (names, photos, dates, venue) → review/edit → activate and pay. It offers "Preview free for 30 minutes. Pay once when you're ready to activate." — [Bigdates Kerala Christian page](https://www.bigdate.events/create_christian_wedding_website_kerala)
- [Generic competitor] Zola's flow is described as pick template → add details → publish. A 2018 review says account signup came before entering wedding info and choosing a design. I could not confirm Zola's current pre-signup preview. — [Zola wedding website](https://www.zola.com/wedding-planning/website); [Junebug review](https://junebugweddings.com/wedding-blog/?p=597881)

### Inferences
- 96 of 122 starters (79%) leave within 1 minute. That points to the first builder screen asking for effort (a form, photo uploads, possibly contact details) before showing a result. Suggested first-minute flow:
  1. **Design-first, pre-filled.** Open /create on a swipeable carousel of the top 6–8 designs, each already rendered with sample names, date and photos. Show the "best for Kerala Christian / Hindu / Muslim" filters before all 40 designs.
  2. **One screen, two fields.** Ask only "Bride's name" and "Groom's name", then re-render the chosen design live with their names. That is the magic moment. Date can be a third field with a native date picker.
  3. **Photos and venue later.** Keep the sample couple photo and a placeholder venue. Prompt "Add your photo" as an optional, clearly skippable step after the preview.
  4. **Ask for phone/email at a natural "save/share" moment.** For example, "Save your invite and get a preview link on WhatsApp". Phone with WhatsApp OTP is the India-native choice (see the checkout section). Do not ask for contact details at the start of the builder.
  5. **Instrument the drop.** Use Clarity session recordings and a per-step event, such as "names entered" or "preview seen", to find the exact screen where the 96 leave.
- The 385 home vs 93 /create pageview gap suggests the CTA is not compelling or not visible within the ~40% scroll depth. Put the CTA and a live demo in the first viewport.

### Gaps
- I could not retrieve Reforge's own activation guide or a Lenny's Newsletter piece with measured lifts. The Appcues "start in the middle" page did not contain the expected content.
- I found no published experiment that measures lazy registration vs upfront signup specifically for website or invite builders.
- I could not verify Canva's or WedMeGood's current invite-builder first-run flows.

## (a) Mobile landing page for India: speed, vernacular, WhatsApp CTA, trust, price, testimonials, demo

### Takeaway
Speed is the biggest generic lever. Regional language and WhatsApp have the strongest India-specific evidence, though it is anecdotal or vendor-sourced. A direct Kerala competitor (Bigdates) already uses the structure that fits these findings: an outcome headline, a price anchored against paper cards, a free preview, sample invitations, couple testimonials with a count, a floating WhatsApp chat button and Manglish copy. TheWedLink should match or beat it.

### Cited Findings
- [Generic] Google/SOASTA mobile e-commerce data: bounce probability rises 32% as load time goes from 1s to 3s, 90% from 1s to 5s and 123% from 1s to 10s. This is 2016–17 data, not India-specific. — [Think with Google: Mobile page speed](https://business.google.com/in/think/marketing-strategies/mobile-page-speed-load-time/); [Deloitte: Milliseconds Make Millions](https://www2.deloitte.com/content/dam/Deloitte/ie/Documents/Consulting/Milliseconds_Make_Millions_report.pdf)
- [India] A Google India deck notes that India has one of the slowest 4G speeds in the world. — [Think with Google: State of Mobile India (PDF)](https://www.thinkwithgoogle.com/_qs/documents/6374/TWG_APAC_IN_TheStateOfMobile_uuPuYPN.pdf)
- [India] Mobile is about 78% of India's web traffic and Android about 95% of mobile traffic. Pages that take 8–10s to become usable are likely to be abandoned. Keep critical-path JS under 150KB compressed, and defer third-party scripts. Razorpay sourced the statistics inconsistently. — [Razorpay: Mobile checkout India](https://razorpay.com/blog/mobile-checkout-india-reduce-load-failures/)
- [India] Think with Google: 45% of local-language users prefer reading exclusively in regional languages. A Policy Bazaar local-language campaign drove a 22% incremental conversion rate at 13% lower cost per account. HDFC Mutual Fund built a Hindi landing page. — [Think with Google: App/website localization for Indian users](https://thinkwithgoogle.com/intl/en-apac/future-of-marketing/creativity/app-website-localization-indian-users); [Think with Google: Speak my language](https://thinkwithgoogle.com/intl/en-apac/consumer-insights/consumer-trends/speak-my-language-how-local-language-messaging-can-help-brands-offer-richer-experiences)
- [India] Google's Indic design guidance favours visuals over abstract icons for Indian-language users. — [MMA/Google Indic presentation (PDF)](https://www.MMAglobal.com/files/speaker_presentations/mma_presentation_indic_pratyush_sinha.pdf)
- [India competitor] Bigdates landing page:
  - Headline: "Kerala's Most Elegant Wedding Website".
  - CTAs: "Start Now" / "Create My Invitation Website", plus a floating WhatsApp "Chat with us" button.
  - Price: "from ₹99", anchored against paper cards at ₹15–₹50 per card × 500 guests = ₹7,500–₹25,000.
  - Offer: "Preview free for 30 minutes".
  - Social proof: "6,000+ happy Malayali couples", "100+ designs", three named couple testimonials.
  - Demo: "Explore sample invitation" links.
  - Language: an English page with a Manglish WhatsApp mock-chat.
  - These are self-reported claims. — [Bigdates](https://www.bigdate.events/create_christian_wedding_website_kerala)
- [India competitors] The Wedding Company offers free digital invitations in 11 languages, including Malayalam. Invifest positions on community-specific templates (Hindu, Muslim, Sikh, Christian, South Indian). Varumo (Malayalam-named) was built because people "were still forwarding PDFs on WhatsApp". — [Business News This Week](https://businessnewsthisweek.com/?p=457242); [Invifest Trustpilot](https://www.trustpilot.com/review/invifest.in); [Varumo on DEV](https://dev.to/nasvih/varumo-builds-beautiful-wedding-invitation-websites-17m)
- [India, vendor] Click-to-WhatsApp:
  - The 1% Club lost about 20% of ad leads between Instagram/Facebook ads and the landing page. Going straight to WhatsApp claimed 3x conversions.
  - E-Startup India claims 60% less lead drop-off and about one-fifth the acquisition cost.
  - Stylesplash saw 3.5x more conversations: conversations, not purchases.
  - None of these has a control group. — [AiSensy: 1% Club](https://aisensy.com/case-studies/onepercentclub); [WhatChimp: E-Startup India](https://whatchimp.com/case-studies/e-startup-india-cuts-lead-drop-off-by-60-and-doubles-conversions-with-click-to-whatsapp-ads/); [WhatsApp Business: Stylesplash](https://whatsappbusiness.com/resources/success-stories/stylesplash/)
- [Generic] Trust badges: Joann.com +5.5% and Orientalfurniture.com +7.6% conversion after adding them. Optimizely notes that badges do not always lift conversion. — [Optimizely: Free-trial landing page CRO](https://blog.optimizely.com/2017/02/21/improve-cro-free-trial-landing-pages/)

### Inferences
- **First viewport (most users never pass ~40% scroll):**
  - Headline with a Malayalam/Manglish line, for example "നിങ്ങളുടെ കല്യാണ ക്ഷണം, ഒരു WhatsApp ലിങ്കിൽ" plus an English subline.
  - A looping 6–10s muted video or GIF of a real invite scrolling on a phone. Keep it lightweight (under ~300KB WebP/MP4, lazy-loaded poster).
  - A primary CTA, "Try free – see your names on a design", that deep-links into the pre-filled builder.
  - The price chip "₹699 once · 3 days free · no card needed".
- **Price anchoring:** Follow Bigdates and compare against printed cards (for example "500 printed cards ≈ ₹10,000+; one link to every guest = ₹699"). ₹699 is about 7x Bigdates' ₹99, so the page must justify the premium with design quality, features and support. Benchmarking price is out of scope here, but flag it to the pricing researcher.
- **Social proof:** Show 3–6 real couple testimonials with photos, names and town (Kerala towns), and a live "invites created" counter if honest. Link 2–3 real live invites as demos ("See Anu & Joel's invite").
- **WhatsApp:** Add a floating "Chat on WhatsApp" button and a "Get a free sample invite on WhatsApp" secondary CTA. In the Instagram in-app browser a wa.me link should hand off to the app, but test it. This also captures leads from people not ready to build.
- **Speed:** Target LCP under 2.5s on a mid-range Android device over 4G. Inline critical CSS, serve WebP/AVIF design thumbnails, defer analytics and chat widgets, and avoid heavy JS frameworks on the landing route.
- **Vernacular:** A full Malayalam page is an experiment, not a given. Start with Malayalam/Manglish headlines and CTA, and A/B test them against English.

### Gaps
- I found no India-specific study quantifying page speed vs conversion on 4G/in-app browsers, and no Lite-page data.
- I found no A/B test data on Malayalam-language landing pages, testimonials with photos, or video demos for Indian consumer web products.
- I could not verify the WedMeGood website builder's or Canva invites' current landing page structure.

## (c) Trial and checkout pages: UPI intent, prefill, reassurance, in-app-browser failures

### Takeaway
On Android mobile web, UPI Intent (app-to-app) is the default to use. Vendors report 92–95%+ success, and NPCI reportedly restricted manual-VPA Collect on mobile from February 2026. The biggest risk specific to TheWedLink is Instagram's in-app browser, which may silently fail to open UPI apps or intent:// links. The checkout must detect it and offer fallbacks: a QR code, an "open in Chrome" prompt, and a WhatsApp payment link. Other levers are pre-filled contact details, no account requirement, the total amount clearly shown and refund reassurance. Vendor India case studies report checkout lifts of about 15–18% from phone/OTP prefill.

### Cited Findings
- [India, vendor] UPI Intent success is about 92–95%, and Collect runs 6–15% lower. The same article elsewhere says 10–15%, so it is internally inconsistent. Intent takes 4–5 steps against 6+ for Collect. NPCI restricted manual VPA-entry Collect for mobile-native transactions from February 2026. Use smart fallback when Intent is unavailable, and show a QR for desktop users. (Razorpay, Apr 2026.) — [Razorpay: UPI intent vs collect](https://razorpay.com/blog/upi-intent-vs-collect-success-rates/)
- [India, vendor] Another Razorpay post cites about 98% Intent success and puts the NPCI restriction at 28 Feb 2026, from a single secondary source. Verify against the NPCI circular. — [Razorpay: Mobile checkout India](https://razorpay.com/blog/mobile-checkout-india-reduce-load-failures/)
- [India, vendor] PayU reports 8–10% higher success rates for Intent than the previous Collect-only experience. — [PayU blog](https://payu.in/blog/?p=8743)
- [India, Cashfree docs] "Use UPI Intent whenever your customer checks out on a mobile device." Hosted Checkout works in a mobile browser or via full-page redirect. Cashfree also warns:
  - Some in-app browsers, such as those in social media apps, "may not open UPI app links and show no error". The docs flag this for iOS and suggest dynamic QR or UPI Collect as fallbacks.
  - In a WebView, the UPI option "appears but does nothing when tapped".
  - Never treat the customer returning to the site as proof of payment. Confirm by webhook or the Get Payments API. — [Cashfree: UPI Intent docs](https://www.cashfree.com/docs/payments/manage/payment-methods/upi-intent)
- [India] Razorpay docs: UPI Intent is the only payment method that appears on Instagram/Facebook browsers, because they do not support methods that open in a pop-up. — [Razorpay troubleshooting FAQs](https://razorpay.com/docs/payments/payment-gateway/web-integration/custom/troubleshooting-faqs?preferred-country=IN)
- [Generic, Android] A Meta developer community thread reports that the Android Instagram in-app browser does not support launching intent:// URLs. Mozilla's bug tracker records an older (2023) Instagram intent bug as fixed. There is no reliable automatic way to force Instagram links into the default browser; the manual route is ⋮ → "Open in Chrome". — [Meta dev community](https://developers.secure.facebook.com/community/threads/470205278761649); [Mozilla bug 1834832](https://bugzilla.mozilla.org/show_bug.cgi?id=1834832); [Frontend Masters: Pitfalls of in-app browsers](https://frontendmasters.com/blog/the-pitfalls-of-in-app-browsers/); [Linkly](https://linklyhq.com/blog/open-instragram-link-in-browser)
- [Generic] Baymard: the average cart abandonment rate is about 70% (50 studies). Reasons include 40% for extra costs at checkout and 18% for not wanting to create an account. 42% of US shoppers abandon because they were "just browsing". — [Baymard: Cart abandonment](https://baymard.com/blog/cart-abandonment-rate); [Baymard: Reduce cart abandonment](https://baymard.com/learn/reduce-cart-abandonment)
- [India, vendor] Razorpay puts forced account creation at about 26% of drop-offs. It recommends guest checkout, OTP login, and an optional save-details step after purchase. It also recommends trust elements: security badges, bank/UPI logos, a clear refund statement, and the final amount near the pay button. Further advice: one-tap retry on soft declines that keeps entered data, an extra 15–30s session timeout for slow networks, and polling payment status rather than relying only on callbacks. — [Razorpay: Mobile checkout India](https://razorpay.com/blog/mobile-checkout-india-reduce-load-failures/)
- [India, vendor] Phone-number prefill and OTP:
  - Primebook: +18% checkout conversion after replacing passwords with WhatsApp OTP/Truecaller login.
  - Atomic Pharmacy: 29% → 33% checkout conversion (~15% uplift) with Cashfree One Click Checkout.
  - Razorpay Magic Checkout (Isak): the customer enters only a phone number and everything else auto-fills. — [Cashfree: Primebook](https://www.cashfree.com/case-study/how-primebook-increased-checkout-conversions-by-18-with-cashfree-one-click-checkout/); [Cashfree: Atomic Pharmacy](https://www.cashfree.com/case-study/how-atomic-pharmacy-improved-checkout-conversion-from-29-to-33-with-cashfree’s-new-one-click-checkout-flow/); [Razorpay: Isak](https://razorpay.com/blog/magic-checkout-case-study-isak-cr/)
- [Generic] Free trial vs money-back guarantee: in one Neil Patel test on a $197 product, a guarantee lifted revenue about 6.5%, and a 7-day free trial roughly doubled starts vs guarantee-only. Adding a 30-day guarantee to the trial did not change trial starts. RevenueCat also argues that alongside a free trial, a money-back guarantee adds little lift. — [Quick Sprout](https://quicksprout.com/what-converts-better-free-trial-versus-money-back-guarantee); [RevenueCat](https://www.revenuecat.com/blog/growth/money-back-guarantee)

### Inferences
- **In-app-browser handling is likely the #1 checkout fix.** With about 65% of users in the Instagram Android in-app browser and 6 checkouts → 1 paid, test Cashfree Hosted Checkout inside Instagram on 3–4 real Android phones (GPay, PhonePe, Paytm installed). If UPI app hand-off fails:
  - Detect the in-app browser (the UA contains "Instagram").
  - On the checkout page, show a dynamic UPI QR code, which can be scanned from another phone or saved and opened in GPay via "scan from gallery".
  - Show a one-tap "Open in Chrome to pay" instruction with a screenshot of the ⋮ menu.
  - Offer a "Send me a payment link on WhatsApp" option using a Cashfree Payment Link, so payment happens outside Instagram.
- **Prefill everything known.** Carry the phone number and email captured in the builder into the Cashfree order (customer_phone, customer_email) so the user only taps "Pay ₹699 via UPI". Show the final ₹699 inclusive of GST, with no surprises (Baymard: 40% leave over extra costs).
- **Trial page.** During the 3-day trial:
  - Keep the invite fully usable and shareable with a small "Trial" watermark or ribbon, so guests seeing it creates urgency.
  - Show a countdown ("2 days 4 hrs left").
  - Send WhatsApp reminders at about 24h and 2h before expiry.
  - Frame payment as "Keep your invite live forever – ₹699 once".
  The evidence suggests a guarantee adds little on top of a free trial. A short "Not happy? Full refund within 7 days" line near the pay button is still cheap reassurance in India, where online pre-payment trust is lower. That last point is an inference; I have no India data.
- **Reassurance block near the pay button:** UPI app logos (GPay, PhonePe, Paytm), "Secured by Cashfree", "one-time payment, no subscription", a refund line, and a WhatsApp "Need help paying?" link to a human.
- **Retry flow.** If a payment fails or is pending, poll status. Show "Payment pending – don't pay again" and "Try another UPI app / QR" without losing state. Confirm by webhook before marking the invite paid, per Cashfree.

### Gaps
- I found no Cashfree, Razorpay, Juspay or PhonePe dataset specifically on UPI success rates inside Instagram or Facebook in-app browsers on Android. The Cashfree warning is framed for iOS, and the Android evidence is a community thread. TheWedLink should check its own data with the Cashfree MCP tools (get_checkout_conversion_funnel, get_payment_performance).
- I found no Juspay or PhonePe published UPI success or abandonment figures in this pass.
- I could not confirm the NPCI Feb 2026 Collect restriction from the NPCI circular itself.
- I found no measured effect of refund guarantees or "COD-like" reassurance on Indian digital-product checkouts.
- I could not document the checkout structures of WedMeGood, Zola, The Knot or Canva in this pass.
