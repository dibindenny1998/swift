# Trial-to-Paid Conversion for a Low-Price, One-Time Consumer Product (TheWedLink, ₹699, 3-day trial, manual WhatsApp follow-up)

Context used in inferences: 30 phone numbers -> 9 trials started (30%) -> 6 opened checkout (67% of trials) -> 1 paid (11% of trials; 17% of checkout openers). Most of the loss is between "opened checkout" and "paid" (5 of 6), and between "gave number" and "started trial" (21 of 30).

Evidence quality note: most published benchmarks are for subscription SaaS or mobile apps, not one-time ₹699 consumer purchases. India-specific evidence is almost entirely vendor case studies (WhatsApp BSPs, payment gateways). I found no published study of digital wedding invitation trial conversion.

## 1. Benchmarks: opt-in trial, reverse trial, freemium vs trial, trial length, guarantee instead of trial

### Takeaway
No-card (opt-in) trials typically convert roughly 8-25% of trial starters; TheWedLink's 1 of 9 (11%) sits inside that range but the sample is far too small to judge. The best rigorous evidence on trial length (a 337k-user field experiment) found shorter trials converted slightly better, and procrastination research suggests short, hard deadlines help; this supports keeping a short trial but making the deadline align with the moment the couple actually sends invites.

### Cited Findings
- Opt-out (card required) trials convert ~48.8% vs ~18.2% for opt-in, per FirstPageSage data aggregated from 86 SaaS companies (Q1 2022-Q3 2025); freemium-to-paid ~2.6% in the same table; opt-in trials attract 3-4x more signups — [CrazyEgg summary](https://www.crazyegg.com/blog/free-to-paid-conversion-rate/)
- Appcues gives 8-25% for opt-in trials and 50-75% for opt-out trials — [Appcues](https://www.appcues.com/blog/free-to-paid-conversion-strategies)
- Adapty (mobile apps): opt-out 49-60%, opt-in 18-25% — [Adapty](https://adapty.io/blog/markdown/trial-conversion-rates-for-in-app-subscriptions.md)
- Freemium commonly 3-5% (exceptional 6-8%); Databox survey of SMB SaaS: 3-10% free-to-paid — [Adapty freemium](https://adapty.io/blog/freemium-to-premium-conversion-techniques); [CrazyEgg](https://www.crazyegg.com/blog/free-to-paid-conversion-rate/)
- RevenueCat State of Subscription Apps 2026: hard-paywall apps' Day-35 trial-to-paid median 10.7% vs 2.1% for freemium; revenue per install at day 60 $3.09 vs $0.38 (~8x) — [RevenueCat 2026 benchmarks](https://revenuecat.com/blog/growth/subscription-app-trends-benchmarks-2026)
- RevenueCat 2026: trials of 17-32 days convert at 42.5% median vs 25.5% for <=4-day trials (cross-app correlation, not experiment); 46.5% of apps now use trials of <=4 days; 55.4% of 3-day trial cancellations happen on Day 0 and 84% by Day 1 — [RevenueCat 2026 benchmarks](https://revenuecat.com/blog/growth/subscription-app-trends-benchmarks-2026)
- RevenueCat trial-length article (Sept 2026): weekly plans <=4-day vs 5-9-day trial conversion 22.3% vs 24.3%; monthly plans 39.6% (<=4) vs 45.9% (5-9); recommends choosing by time-to-value and testing, says no single length wins — [RevenueCat, free trial length](https://www.revenuecat.com/blog/growth/free-trial-length)
- RevenueCat's own 7- vs 14-day test: longer trial got slightly more starts but fewer conversions overall, attributed to activation not improving — [RevenueCat search summary of 7-day trial post](https://www.revenuecat.com/blog/growth/7-day-trial-subscription-app)
- Field experiment (Yoganarasimhan, Barzegary & Pani, Management Science 2023), 337,724 SaaS users randomised to 7/14/30-day trials: subscription rates 15.36% (7-day), 14.96% (14-day), 14.67% (30-day); "shorter trial lengths (surprisingly) maximize customer acquisition, retention, and profitability"; mechanism is consumer learning, and "long stretches of inactivity at the end of the trial are associated with lower conversions"; beginners respond better to short trials — [Management Science paper PDF](https://faculty.washington.edu/hemay/Free_Trial.pdf) (DOI 10.1287/mnsc.2022.4507)
- Shu & Gneezy (2010, Journal of Marketing Research): people redeemed café gift certificates less when they had a 2-month expiry than a 3-week expiry; longer deadlines on free movie tickets also lowered use, because people expect future free time that never arrives — [UCLA Anderson coverage](https://www.uclahealth.org/news/release/when-delayed-gratification-backfires); [EconBiz record](https://econbiz.de/Record/procrastination-of-enjoyable-experiences-shu-suzanne/10008666363)
- Reverse trial (full premium, then downgrade to free): Elena Verna reports 10-40% lift in freemium-to-premium conversion vs plain freemium (~5% baseline) — [CXL, Elena Verna](https://cxl.com/blog/reverse-trial-strategy); third-party figures conflict (e.g. 7-21% for reverse trials vs 3-15% freemium) — [Userpilot](https://userpilot.com/blog/freemium-saas/)
- Money-back guarantee vs trial: one seller's $197 product test found a 7-day card-upfront trial got ~2x the starts and ~18% more revenue than guarantee-only; adding a guarantee on top of a trial made little difference — [Quick Sprout](https://quicksprout.com/what-converts-better-free-trial-versus-money-back-guarantee); contradicted by RevenueCat clients (Reading.com / Teaching.com) where replacing the trial with a 30-day money-back guarantee slightly lowered conversion but raised revenue/LTV, and pay-upfront + guarantee raised overall paid conversion — [RevenueCat, money-back guarantee](https://www.revenuecat.com/blog/growth/money-back-guarantee)
- Indian wedding-invite market comparators: Wedence is freemium with no trial, one-time tiers ₹3,999 / ₹7,999 / ₹19,999; e-invite makers from ~₹200; IndiaMART video e-invites ₹299-₹1,499/piece; custom designers ₹3,000-₹25,000 — [search summary of Position Is Everything / LBB / IndiaMART listings](https://www.positioniseverything.net/tools/wedence/); [LBB](https://lbb.in/delhi/websites-wedding-invitations-online); [IndiaMART](https://m.indiamart.com/impcat/wedding-invites.html)

### Inferences
- With n=9 trials, the 95% Wilson interval for 1/9 is roughly 2%-44% (my calculation), so "11%" is not distinguishable from either a poor or a strong opt-in trial.
- The gating is unusual: guests see the full site during the trial, so the "aha" (guests opening, RSVPs arriving) only happens if the couple actually shares the link inside the 3 days. The Management Science inactivity finding implies the main risk is a trial that expires while the couple has not yet sent invites. Consider starting the 3-day clock at first share / first guest open rather than at phone-number capture (a "usage-triggered" trial), keeping the short deadline the procrastination research favours.
- Wedding invitations are an event-driven, one-shot job; the purchase deadline that matters is the invite-send date, not an arbitrary trial clock. A guarantee-based or "pay before you share widely" design may suit better than a long trial; at ₹699 a 7-day refund-if-not-happy guarantee is cheap to honour.
- 21 of 30 number-givers never started a trial — that step deserves as much attention as trial-to-paid.

### Gaps
- No benchmark found for one-time-purchase (non-subscription) consumer web products with opt-in trials, nor for Indian consumers specifically.
- No controlled 3-day vs 7-day comparison found; closest is <=4 vs 5-9 days (correlational) and 7/14/30 (experimental).
- No primary Lenny's Newsletter/Reforge/OpenView/ChartMogul trial benchmark retrieved directly; reverse-trial numbers are second-hand.

## 2. Lifecycle messaging: timing, channel (India), content, WhatsApp templates and click-to-chat

### Takeaway
WhatsApp is the dominant channel in India and read rates are far higher than email, but published open/click figures are vendor-reported and inconsistent. The strongest research-backed content rules are: make reminders specific to the user's own goal and send them close to a deadline. Meta's pricing rules matter: free-form personal messages are only possible inside a 24-hour window after the couple messages you, so design flows that get the couple to message first.

### Cited Findings
- WhatsApp read rates: commonly cited ~98% open (vs ~21% email, ~45% SMS, attributed to AiSensy/Wati India data); a more cautious measured figure is ~68% read rate for opt-in marketing broadcasts. CTR claims range from 2-5% to 15-45% — figures conflict and definitions differ — [Ominiflow 2026 benchmark](https://ominiflow.com/blog/whatsapp-api-benchmark-2026); [Hyperleap India stats](https://hyperleap.ai/blog/whatsapp-statistics-india-2026); [Bird guide](https://bird.com/guides/measure-whatsapp-performance-against-benchmarks)
- India email benchmark (GetResponse 2024 via CampaignHQ): open rate 25.84%, click-through 8.22% — [CampaignHQ](https://blog.campaignhq.co/email-whatsapp-marketing-benchmarks-india/)
- Meta WhatsApp Business Platform: per-message pricing since 1 July 2025; a 24-hour customer service window opens when the user messages and resets with each user message; outside it only templates can be sent; user-initiated messages are free; utility replies inside the window were free from July 2025 but are charged from 1 Oct 2026; click-to-WhatsApp ad conversations open a free entry point window of up to 7 days; India marketing rates increased 1 Jan 2026 — [Meta pricing docs](https://developers.facebook.com/documentation/business-messaging/whatsapp/pricing)
- Indicative India per-message rates (July 2025, third-party): marketing ~₹0.86, utility ~₹0.115-0.13, service free; later sources differ — verify against Meta's rate card — [MyOperator](https://support.myoperator.com/portal/en/kb/articles/whatsapp-has-shifted-to-per-message-pricing-effective-july-1-2025-based-on-message-categories-and-your-recipient-s-country-in-india-there-are-three-paid-categories); [Wati](https://www.wati.io/blog/whatsapp-api-pricing-guide)
- Reminders (Karlan, McConnell, Mullainathan & Zinman, Management Science 2016; field experiments): reminders raised saving 6% and goal attainment by 3 pp; reminders mentioning the person's specific goal raised saving 16% while generic reminders had no significant effect — [NBER w16205](https://www.nber.org/papers/w16205)
- Short trials lose most users at the very start: 84% of 3-day trial cancellations happen on Day 0-1 — [RevenueCat 2026](https://revenuecat.com/blog/growth/subscription-app-trends-benchmarks-2026)
- Speed of first contact: HBR/InsideSales-derived claims that contacting a lead within 5 minutes vs 30 minutes gives ~21x higher qualification odds and ~100x contact odds; exact multipliers are disputed and refer to contact/qualification, not sales — [Vendasta critique](https://vendasta.com/blog/lead-response-time); [Workato](https://workato.com/the-connector/lead-response-time-study)
- Indian D2C WhatsApp abandoned-checkout recovery (vendor case studies): Carryallco ~20% of abandoned carts recovered (AiSensy); Daivik 225 orders from ~4,500 messages (~5%) (Spur); Renee Cosmetics 31% conversion among those who clicked, and the 2nd reminder converted ~2x the first (QuickReply) — [AiSensy](https://aisensy.com/case-studies/carryallco); [Spur](https://www.spurnow.com/en/case-studies/daivik-abandoned-checkout); [QuickReply](https://www.quickreply.ai/case-study/renee-cosmetics-2-step-abandoned-cart-recovery)

### Inferences
- Suggested cadence for a 3-day trial (founder-sent, personal):
  - Minute 0-5 after number capture: personal WhatsApp "here's your link, send it to 3 family members now and watch the opens" — the goal is to get the first share and a reply from the couple (which opens the free 24-h window).
  - Day 0 evening: if no share yet, nudge with a ready-to-forward message/card.
  - Day 1: goal-specific stats ("12 guests opened, 3 RSVPs, Masi hasn't seen it yet") — this is the Karlan "specific reminder" pattern.
  - Day 2 (~24 h before expiry): deadline message stating exactly what guests will lose (full view -> preview) plus a one-tap UPI payment link.
  - Expiry (+0-2 h): "your guests now see a preview" with link; offer help.
  - Expiry +24 h and +72 h: win-back (see section 3); then stop.
- Send payment links as UPI deep links/payment links inside WhatsApp, not a redirect to a web checkout, to reduce steps.
- Every message should ask a question that invites a reply, to keep the 24-h service window open and avoid needing paid marketing templates.
- Email and calendar reminders are low-cost backups; WhatsApp should carry the deadline messages.

### Gaps
- No primary Interakt or Gupshup benchmark report found; Meta case studies for WhatsApp in Indian consumer services not retrieved.
- No evidence comparing founder-personal messages vs automated templates for conversion.

## 3. Offers at expiry: grace periods, free extensions, downsells, pay-what-you-want, instalments, bundles

### Takeaway
I found no rigorous evidence specific to expiry offers for a ₹699 one-time product. Research on deadlines suggests one short, credible extension can work as a second deadline, but repeated or open-ended extensions undermine urgency. At ₹699, instalments and pay-what-you-want are poor fits; a cheaper tier, a guarantee, or vendor bundles are more plausible and should be tested as single changes.

### Cited Findings
- Shorter deadlines increase follow-through on enjoyable activities (Shu & Gneezy 2010) — [UCLA](https://www.uclahealth.org/news/release/when-delayed-gratification-backfires)
- Second reminder in a WhatsApp recovery flow converted ~2x the first (vendor case) — [QuickReply Renee](https://www.quickreply.ai/case-study/renee-cosmetics-2-step-abandoned-cart-recovery)
- Unexpected extra costs are a leading checkout-abandonment reason (Baymard: 40%; another citation gives 48%); 18% abandon because of forced account creation; ~13% if the preferred payment method is missing — [Baymard](https://baymard.com/blog/cart-abandonment-rate); [Contentsquare](https://contentsquare.com/en/guides/cart-abandonment/stats/)
- Competitor Wedence uses freemium with one-time tiers from ₹3,999 — [Position Is Everything](https://www.positioniseverything.net/tools/wedence/)

### Inferences
- "Extend 24 h free if you share with 5 more guests now" ties the extension to activation, which addresses the inactivity mechanism, rather than just delaying.
- A grace period where guests still see the full site for 24 h after expiry protects the couple's reputation and avoids a negative experience, but should be paired with a firm final deadline.
- Downsell test: e.g. a cheaper "invite card only" option vs full website; or a price-anchored ladder (₹699 base, ₹1,499 done-for-you) — premium tier may raise perceived value of the base.
- Bundles with photographers/planners/decorators are a distribution channel more than a conversion tactic; worth a few manual partnerships.
- Instalments: not worth it at ₹699. Pay-what-you-want: not recommended; no supporting evidence found for this category.

### Gaps
- No studies found on free-extension or grace-period effects for trials; no data on pay-what-you-want or instalments at sub-₹1,000 price points in India.

## 4. Sales-assist for low-ticket products: calls, done-for-you setup, scripts

### Takeaway
There is little published evidence on sales-assist for products this cheap, but the funnel data show the leak is at checkout (5 of 6 who opened checkout did not pay), which is exactly where a quick personal touch and payment help can recover sales. Treat the founder's WhatsApp as concierge onboarding plus checkout recovery, and offer done-for-you setup as the default rather than an upsell.

### Cited Findings
- UPI payments are generally reliable (~0.8% technical decline Nov 2024 per a vendor), but gateway blogs report 90-95% success in practice, evening peak slowdowns of 8-12 pp, and claim ~70% of Indian cart abandonment is due to payment failures (vendor claim, no methodology) — [Razorpay](https://razorpay.com/blog/payment-success-rate-optimization-india/); [Cashfree docs](https://www.cashfree.com/docs/payments/manage/payment-methods/upi-success-rates)
- WhatsApp checkout-recovery case studies report 5-20% recovery of abandoned carts — [AiSensy](https://aisensy.com/case-studies/carryallco); [Spur](https://www.spurnow.com/en/case-studies/daivik-abandoned-checkout)
- Fast first contact raises contact/qualification odds (direction consistent; multipliers disputed) — [Vendasta](https://vendasta.com/blog/lead-response-time)
- Beginners benefit from short, guided trials; inactivity late in the trial lowers conversion — [Management Science paper](https://faculty.washington.edu/hemay/Free_Trial.pdf)

### Inferences
- First action: check gateway logs (e.g. Cashfree/Razorpay dashboard) for the 5 non-paying checkout sessions — failed UPI attempts vs never-attempted. If failures, fix payment flow (UPI intent/QR, fallback methods) before any messaging experiment.
- Within 15 minutes of an abandoned checkout, send a personal WhatsApp: "Saw you were about to activate — did the payment go through? Here's a direct UPI link / QR if easier."
- Short call (5 min) is worth offering when: the couple has many guests, family elders are involved, or they ask a question; at ₹699 the founder's time limits calls to warm leads only.
- Script skeleton: (1) congratulate + date of wedding; (2) "Who's sending the invites — you or parents?"; (3) "What do you need guests to know/do?"; (4) offer to set up details for them; (5) "Want me to send the payment link so it stays live for everyone?"; (6) if no: "What would make it worth it?" and log answer.
- Done-for-you setup (founder fills in details from a WhatsApp voice note/photo of the card) removes effort, likely the main barrier for elders/busy couples; test it as the default onboarding.

### Gaps
- No published data on phone-call or concierge lift for sub-$10 consumer purchases.

## 5. Measuring and experimenting with tiny volumes

### Takeaway
At ~10 trials/period, classic A/B tests cannot detect anything but huge effects. Use sequential (before/after) changes one at a time, track the full funnel per couple, set decision rules in advance, and lean on qualitative interviews with non-buyers (JTBD style) to find the main objection.

### Cited Findings
- Bayesian methods are marketed as suited to limited data, but the prior weighs heavily with small samples and early stopping on noise remains a risk — [Statsig](https://statsig.com/glossary/bayesian-ab-test); [Dynamic Yield guide](https://www.mastercard.com/us/en/business/consumer-acquisition-and-engagement/personalization/dynamic-yield/learning-paths/a-b-testing-optimization/guidelines-for-running-effective-bayesian-a-b-tests.html)
- Weekly cycles mean tests should run at least two weeks — [Dynamic Yield guide](https://www.mastercard.com/us/en/business/consumer-acquisition-and-engagement/personalization/dynamic-yield/learning-paths/a-b-testing-optimization/guidelines-for-running-effective-bayesian-a-b-tests.html)
- JTBD switch interviews (Bob Moesta) reconstruct the timeline of a real decision; the first reason given is rarely the real one, so dig deeper; comfort, not pressure, gets honest answers — [Intercom podcast](https://www.intercom.com/blog/podcasts/bob-moesta-on-unpacking-customer-motivations-with-jobs-to-be-done); [jobstobedone.org](https://jobstobedone.org/radio/switch-workshop-recap-with-nick-owsley/)

### Inferences
- Log per couple: number given time, trial start, first share, guest opens, RSVPs, messages sent/replied, checkout opened, payment attempt result, paid, wedding date, reason lost.
- Change one thing per batch of ~15-20 trials (e.g. trial clock starts at first share; then a WhatsApp UPI link; then done-for-you default). Keep a written decision rule: adopt if paid count clearly rises, or if qualitative reasons shift.
- Watch leading indicators with more events than "paid": % trials with a share within 24 h, guest opens per trial, checkout payment success rate.
- Non-buyer interview questions (5-10 min WhatsApp call or voice note): "When did you first start thinking about invites?"; "What did you use/plan to use instead?"; "What happened when you reached the payment page?"; "Who else had a say?"; "What almost made you pay?"; "What would have had to be true for ₹699 to feel obviously worth it?"
- Also interview the one payer: what triggered the decision and when.

### Gaps
- No source found giving concrete minimum sample sizes or sequential-testing procedures tailored to ~10-conversion-per-month businesses; guidance above is inference.
