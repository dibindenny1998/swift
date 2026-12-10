# Consumer psychology levers for converting TheWedLink trial couples (₹699 digital wedding invite, Kerala)

Scope note: web research ran to ~16 searches. Where a finding comes from a classic paper that I know from the literature but did not re-open in this session, it is marked **[lit, not re-fetched]** with a DOI link; the report writer should treat its numbers as standard textbook figures and verify before quoting exactly. India-specific evidence is marked **[INDIA]**; everything else is general (mostly US/EU samples).

Context assumed throughout: 3-day no-card trial, ~10 guest opens per shared invite, guests see a limited preview after trial unless the couple pays ₹699 (₹999 after 15 Dec), wedding usually within a month, 1/9 trial couples paid (~11%).

---

## 1. Endowment / IKEA effect / sunk effort in free trials; opt-in vs opt-out trial benchmarks

### Takeaway
Letting couples build and share first is psychologically sound (ownership and effort raise valuation), but the IKEA effect only holds when the work is *completed* and the "loss" is felt; benchmark data say no-card trials convert at ~4-15%, so TheWedLink's ~11% is already "good-to-great" for an opt-in trial. The bigger levers are making the built invite feel finished and owned, shortening time-to-value, and making the post-trial loss concrete, not switching to card-upfront.

### Cited Findings
- Benchmarks (ChartMogul/Kyle Poyar data as summarised): card-required (opt-out) trials ~30% free-to-paid ("good" 25-35%, "great" 50-60%); no-card (opt-in) trials "good" 4-6%, "great" 10-15%. — [CrazyEgg: Free-to-Paid Conversion Rates](https://www.crazyegg.com/blog/free-to-paid-conversion-rate/)
- FirstPageSage dataset (86 SaaS cos, 2022-2025): opt-out trial-to-paid 48.8% vs 18.2% for no-card, but opt-out visitor-to-trial only 2.5%; opt-in trials attract ~3-4x more signups. — [Userpilot: how does a free trial work](https://userpilot.com/blog/how-does-a-free-trial-work); [dev.to trial strategy summary](https://dev.to/daniel_layfield_210727e0e/free-trial-strategy-how-to-convert-trial-users-into-paid-subscribers-4jcl)
- Card-required lift is largely a *selection filter* (different, higher-intent population), not a better funnel; comparing benchmarks across the two compares unlike groups. — [AWS Builder Center: card-required trial is a selection filter](https://builder.aws.com/content/3MH0HtMQRgvh39SRjktjrfdnNd6/stop-reading-the-card-required-trial-as-a-better-funnel-it-is-a-selection-filter)
- Randomised field experiment (SaaS, 7 vs 14 vs 30-day trials): *shorter* trials maximised acquisition, retention and profit; a uniform short trial beat ML-personalised trial lengths. — [Yoganarasimhan, Barzegary & Pani, Management Science 2023](https://pubsonline.informs.org/doi/fpi/10.1287/mnsc.2022.4507); [arXiv version](https://ar5iv.labs.arxiv.org/html/2006.13420)
- 2-year field experiment, 680,588 users, 3-day vs 7-day trial: longer trial raised trial adoption and *delayed* conversion but had no significant effect on immediate conversion. — [Zhang & Duan, Frontiers in Psychology 2025](https://www.ncbi.nlm.nih.gov/pmc/articles/PMC12217587/)
- IKEA effect: people value things they build themselves more (Norton, Mochon & Ariely 2012, J. Consumer Psychology 22:453-460; four studies with IKEA boxes, origami, Lego). Pride is proposed as the mediator (Mochon, Norton & Ariely 2012, IJRM). The popular "63% more" figure is secondary (Wikipedia) and not confirmed in the primary text. — [Harvard DASH: Norton, Mochon, Ariely](https://dash.harvard.edu/bitstream/handle/1/12136084/norton%20mochon%20ariely%20third%20round[1].pdf); [Wikipedia: IKEA effect](https://en.wikipedia.org/wiki/IKEA_effect); [Mochon, Norton, Ariely "Bolstering"](https://dash.harvard.edu/bitstream/1/11320608/1/mochon,norton,ariely_bolstering.pdf)
- **[lit, not re-fetched]** In the IKEA paper, the valuation premium disappeared when participants built and then destroyed their creation, or did not complete it — labour leads to love only when it results in successful completion. — [Norton et al. 2012, DOI 10.1016/j.jcps.2011.08.002](https://doi.org/10.1016/j.jcps.2011.08.002)
- **[lit, not re-fetched]** Endowment effect: in Kahneman, Knetsch & Thaler (1990) mug experiments, owners' median selling price was roughly 2x buyers' median buying price. — [KKT 1990, JPE, DOI 10.1086/261737](https://doi.org/10.1086/261737)
- The endowment effect broadly replicates, though a critique argues the classic mug gap partly reflects procedural misconceptions (Plott & Zeiler). Practitioner evidence: Irrational Labs gave 1,200 non-owners tiny vs larger Bitcoin endowments; even near-zero endowments raised wallet creation, with no difference by size. — [Atticus Li summary of replication debate](https://atticusli.com/blog/endowment-effect/); [Irrational Labs case study](https://irrationallabs.com/case-studies/how-to-boost-product-engagement-with-the-endowment-effect-a-case-study-in-bitcoin/)
- No peer-reviewed study was found that isolates the endowment effect as the cause of free-trial conversion; most claims are blog inference. — [Monetizely](https://www.getmonetizely.com/articles/how-does-the-endowment-effect-make-free-trials-so-powerful)

### Inferences
- TheWedLink's 11% (1/9) is within the "great" range for no-card trials, but n=9 is far too small to judge; one more payer would be 22%. Do not over-react to the number.
- Card-upfront is a poor fit: UPI autopay/mandates and card-on-file are uncommon for a ₹699 one-off, and it would cut signups 3-4x. Better: keep no-card, but make the paid moment a *one-tap UPI* payment.
- IKEA application: the couple's effort (photos, names, venue map, story) only creates value if the invite feels *complete and beautiful*. Offer a "finish your invite" checklist (photos, map pin, schedule, Malayalam/English toggle) with progress; send WhatsApp nudge on items not done. An unfinished trial invite gets no IKEA premium.
- Endowment application: the strongest ownership signal is *guests already using it* — "Your invite has been opened 14 times; 6 RSVPs (Ammayi, Rajan uncle...)". Show names/counts on the couple dashboard and in the paywall.
- 3 days is short (good per Yoganarasimhan), but the wedding is weeks away — the trial ends before most family has seen it. Consider anchoring the trial to *usage* ("free until your first 10-15 guest opens" or "until 3 days after you share") so the loss is felt after value is proven. Test, don't assume.

### Gaps
- No exact effect size for IKEA effect in the primary paper confirmed this session (403/405 on PDF).
- No benchmark specific to one-time-payment (non-subscription) consumer products or to India.

---

## 2. Loss aversion & framing; deadlines and scarcity; when urgency feels manipulative in India

### Takeaway
Loss framing alone ("goes offline") is not reliably more persuasive than gain framing — meta-analyses put the mean difference near zero — but *concrete, real* losses of something already owned (guests' RSVPs, a link already forwarded to 40 relatives) tap endowment. Short, real deadlines raise action substantially; fake urgency is now explicitly illegal in India (CCPA Dark Patterns Guidelines 2023), so the ₹999-after-15-Dec step must be genuine.

### Cited Findings
- O'Keefe & Jensen meta-analyses: gain vs loss framed persuasion mean r = .02 (165 effects, N=50,780); update r = .01 (219 studies, N=62,836) — no general advantage for loss framing. Gain frames slightly better for prevention behaviours; detection behaviours lean (non-significantly) to loss frames. — [O'Keefe & Jensen via PMC review](https://pmc.ncbi.nlm.nih.gov/articles/PMC3397368); [Gallagher & Updegraff, Ann Behav Med](https://link.springer.com/content/pdf/10.1007/s12160-011-9308-7.pdf)
- O'Keefe & Hoeken (2021): persuasive message-design effects are generally small and heterogeneous. — [Frontiers in Psychology 2021](https://www.frontiersin.org/articles/10.3389/fpsyg.2021.664160/pdf)
- **[lit, not re-fetched]** Prospect theory: losses loom larger than equivalent gains (loss-aversion coefficient ~2); framing reverses choices in the "Asian disease" problem (Tversky & Kahneman 1981). — [Science, DOI 10.1126/science.7455683](https://doi.org/10.1126/science.7455683)
- Deadlines: Shu & Gneezy (2010, JMR) — under 10% redeemed a gift certificate valid 2 months vs >30% for one valid 2 weeks; non-redeemers said "I kept thinking I could do it later." — [Scientific American summary](https://www.scientificamerican.com/blog/mind-guest-blog/the-deadline-made-me-do-it/)
- Field experiment (N=3,276): response rates were lowest with a 1-month deadline, higher with 1-week, highest with no deadline — deadline length has a non-monotonic effect; medium-length deadlines invite procrastination. — [Knowles, Servátka, Sullivan & Genç, MPRA 2021](https://mpra.ub.uni-muenchen.de/109501/1/MPRA_paper_109501.pdf)
- Scarcity meta-analysis (Barton, Zlatevska & Oppewal 2022, J. Retailing; 416 effect sizes, 131 studies): scarcity raises purchase intention; time-based scarcity is most effective for *high-involvement* products; demand-based scarcity for utilitarian products; supply-based for experiences. — [Monash research portal](https://research.monash.edu/en/publications/scarcity-tactics-in-marketing-a-meta-analysis-of-product-scarcity/); [Bond PDF](https://pure.bond.edu.au/ws/portalfiles/portal/182976505/Scarcity_tactics_in_marketing.pdf)
- Ladeira et al. (2023, Psychology & Marketing) meta-analysis: demand-driven scarcity ("many are buying") increased purchase likelihood; *urgency* scarcity (limited quantity / limited time) did not. — [Oxford Brookes RADAR](https://radar.brookes.ac.uk/radar/items/609e47cf-0367-4af7-82ac-9ab7154e2a2c/1)
- **[INDIA]** CCPA (Central Consumer Protection Authority) Guidelines for Prevention and Regulation of Dark Patterns, 2023 (notified 30 Nov 2023, under s.18 Consumer Protection Act 2019) list 13 dark patterns including **false urgency** ("deceptive portrayal or insinuation of urgency or scarcity to deceive a user into making an immediate purchase"), **drip pricing**, **subscription trap**, **confirm shaming**, **nagging**, **basket sneaking**. Apply to all sellers/platforms offering goods or services in India. — [PIB press release](https://pib.gov.in/PressReleasePage.aspx?PRID=1983994); [Deloitte summary](https://www2.deloitte.com/content/dam/Deloitte/in/Documents/tax/in-tax-gbt-the-guidelines-for-prevention-and-regulation-of-dark-patterns-noexp.pdf); [JSA Prism note](https://jsalaw.com/wp-content/uploads/2023/12/JSA-Prism-Consumer-Protection-Guidelines-for-Prevention-and-Regulation-of-Dark-Patterns-20233-Final.pdf)
- **[INDIA]** LocalCircles 2024: 52% of surveyed consumers had experienced one or more dark patterns on online payment platforms; ~8 in 10 users report dark patterns in digital payments/banking. — [LocalCircles dark patterns press release](https://www.localcircles.com/a/press/page/online-payment-dark-patterns)

### Inferences
- Frame the loss as *concrete and social*, not abstract: "Rajan uncle and 9 others have opened your invite. After today they'll see only a preview — the venue map and RSVP button will be hidden." This uses endowment (already-built, already-shared) rather than relying on frame wording.
- The ₹699 → ₹999 on 15 Dec step is a real, short, dated deadline — good (Shu & Gneezy) and legal *if genuine*. Never extend it quietly or reset countdowns per user; that is "false urgency" under CCPA 2023 and easily discovered when relatives compare notes on WhatsApp. After 15 Dec, the next honest deadline is the wedding date itself ("guests need the map 2 days before").
- Avoid medium/vague deadlines ("offer ends this month") — Knowles et al. show they invite procrastination. Use a few days, tied to a real event (trial end, price change, wedding date minus N days).
- Wedding invites are high-involvement, so time-based scarcity fits (Barton et al.), but Ladeira finds demand-based scarcity ("37 Kerala couples chose TheWedLink this month") outperforms pure time pressure. Combine with social proof (section 3).
- "Nagging" is a named CCPA dark pattern: cap WhatsApp follow-ups (e.g., 3 total around trial end) and give an easy opt-out. Do not "confirm-shame" ("No, I don't care about my guests").

### Gaps
- No India-specific experiment on perceived manipulativeness of countdown timers found; only the regulatory definition and LocalCircles prevalence survey.
- Pooled effect sizes (g/r) from the scarcity meta-analyses were not visible in abstracts.

---

## 3. Social proof formats that work in India; herd behaviour in wedding purchases

### Takeaway
Descriptive norms ("most couples like you do X"), especially from *similar, nearby* others, are among the most robust levers; the closest Indian analogue is visible use by people in the same community and family WhatsApp groups. No India-specific field experiment on social-proof format (numbers vs photos vs screenshots) was found — this must be tested.

### Cited Findings
- Melnyk et al. meta-analysis (297 studies): descriptive norms (what others do) predict *behaviour* more strongly than injunctive norms (what others approve); injunctive norms relate more to intentions; norm specificity and source moderate effects. — [AMA summary / Journal of Marketing 2022](https://www.ama.org/the-influence-of-social-norms-on-consumer-behavior-a-meta-analysis/); [UTS repository](https://opus.lib.uts.edu.au/handle/10453/164195)
- Same meta-analysis: norm effects on approved behaviour are stable across cultures; effects on *disapproved* behaviour are stronger in survival/traditional cultures. — [AMA](https://ama.org/2021/08/05/the-influence-of-social-norms-on-consumer-behavior-a-meta-analysis)
- **[lit, not re-fetched]** Goldstein, Cialdini & Griskevicius (2008, JCR) hotel field experiment: towel reuse 35.1% with standard environmental message vs 44.1% with "most guests reuse"; 49.3% with "most guests *who stayed in this room*" — the more local/similar the reference group, the stronger the effect. — [JCR, DOI 10.1086/586910](https://doi.org/10.1086/586910)
- Field experiment, 96,065 users of an online investment platform: disclosing social information increased referrals. — [Eller/Univ. of Arizona working paper](https://eller.arizona.edu/sites/default/files/1Social%20Information%20as%20a%20Strategic%20Tool-Evidence%20from%20a%20Randomized%20Field%20Experiment.pdf)
- **[INDIA]** Small student study: social-proof tags on an Indian two-wheeler e-commerce site had no significant effect on consideration — generic tags are not automatically effective. — [Journal of Emerging Investigators](https://emerginginvestigators.org/articles/24-157/pdf)
- **[INDIA]** Capterra survey (500 Indian consumers): 67% go for brands they trust most when buying new products online; quality (73%) ranked above price as a reason to try a new brand. — [Capterra India](https://www.capterra.in/blog/6479/online-shopping-trends-and-landscape)
- **[INDIA]** A wedding-planning interview notes one family member (bride's brother, uncle) often acts as "main organiser" — family-led planning, no percentages. — [Newsgram: evolving role of families](https://www.newsgram.com/india/2023/05/21/indian-wedding-culture-the-evolving-role-of-families)

### Inferences
- Use the most *local, similar* reference group available: "Couples in Thrissur/Kottayam who used TheWedLink this season", Malayalam names, Kerala venues (church/temple/auditorium), real photos with permission. Per Goldstein, similarity beats volume.
- The invite itself is the best social proof engine: ~10 guest opens per invite means each shared invite exposes relatives (future brides' parents) to the product. Put a tasteful "Made with TheWedLink" footer on the guest page; ask paying couples for a one-line testimonial plus permission to show their invite as an example.
- WhatsApp screenshots of real guest reactions ("Super invite mol!") and RSVP counts are culturally native proof; get consent and blur numbers.
- Present a descriptive norm on the paywall: "Most couples keep their invite live until the wedding" — only once true. Stating a fabricated norm is a misleading claim.
- With 9 trial couples, avoid big numbers ("1000s of couples") — false and checkable. Use specific, small, real proof ("Anu & Jithin, Kochi, 212 guest opens").

### Gaps
- No India-specific evidence comparing photo testimonials vs numbers vs WhatsApp screenshots vs family endorsements.
- No survey with percentages on parental involvement in Indian wedding vendor decisions (Statista 3,500-couple dataset is paywalled: [Statista](https://www.statista.com/statistics/1617087/india-factors-affecting-weddings)).

---

## 4. Payment anxiety and trust in India for small online purchases from unknown brands

### Takeaway
Indian shoppers carry high fraud exposure and low recourse, which makes "pay an unknown website" the main friction, not the ₹699 amount. Trust devices with evidence: reduce perceived risk (COD analogue = "you've already seen it working"; money-back guarantee), visible human accountability, and familiar payment rails (UPI). Money-back guarantees raise purchases but also returns; for a digital product with clear value delivery, refund abuse risk is low.

### Cited Findings
- **[INDIA]** LocalCircles 2024 (~23,000 respondents, 302 districts): 47% of urban households report ≥1 financial fraud in 3 years; among them 43% card fraud, 30% UPI fraud. — [Business Today](https://www.businesstoday.in/personal-finance/news/story/47-urban-indian-households-report-one-or-more-financial-frauds-upi-credit-card-frauds-most-common-433392-2024-06-15)
- **[INDIA]** LocalCircles 2025 (32,000+ respondents, 365 districts): 1 in 5 UPI users faced fraud in 3 years; 51% did not complain. Earlier survey: only 17% of Indians defrauded online got their money back. — [Business Standard](https://www.business-standard.com/finance/news/upi-transaction-fraud-india-survey-one-in-five-users-hit-localcircles-125062601141_1.html); [Quartz](https://qz.com/only-17-of-indians-tricked-online-get-their-money-back-1849393832)
- **[INDIA]** UPI fee sensitivity: 75% of UPI users would stop using UPI if a transaction fee were introduced (Sept 2024, 44,000+ consumers) — signals extreme sensitivity to any surcharge at checkout. — [LocalCircles UPI survey](https://m-www.localcircles.com/a/press/page/upi-payments-survey)
- **[INDIA]** COD persists as a risk-reducer for new brands: Shopflo (Dec 2024) — COD "allows consumers to take risks with new brands" with a non-trivial conversion increase; ET Prime (2024, secondary) ~60-65% of e-commerce orders are COD. Contradicted by Shiprocket survey: 76% prefer prepaid, using COD only when uncertain. — [YourStory on Shopflo](https://yourstory.com/2024/12/d2c-brands-cash-delivery-delivery); [Razorpay blog](https://razorpay.com/blog/cash-on-delivery-and-the-challenges/)
- **[INDIA]** Bain/Flipkart "How India Shops Online": shoppers doubled to 290-300M over five years; Bharat (Tier 2+) ~half of incremental orders in 2025; incumbents' moat is "brand trust". — [Bain How India Shops Online 2026](https://www.bain.com/insights/how-india-shops-online-2026/); [2025 edition](https://bain.com/insights/how-india-shops-online-2025)
- Money-back guarantees: Janakiraman et al. (2016, J. Retailing) meta-analysis of return-policy leniency — lenient policies (e.g., 100% money-back) increase purchases but can also increase returns. — [AMA: lenient return policies increase sales](https://www.ama.org/2017/09/20/lenient-return-policies-can-increase-sales/)
- Field experiments at a European online retailer: money-back guarantee increased product returns; product reviews decreased returns. — [Electronic Markets 2017, DOI 10.1007/s12525-017-0259-0](https://unpaywall.org/10.1007%2Fs12525-017-0259-0)
- Andreoni lab experiments: "satisfaction guaranteed" builds trust and improves market efficiency (caveat: student lab). — [AEA Research Highlight](https://www.aeaweb.org/research/satisfaction-guarantee-buyer-seller-trust); [Andreoni, AEJ Micro](https://econweb.ucsd.edu/~jandreon/Publications/Publications/SatisfactionAEJMicro.pdf)

### Inferences
- TheWedLink's trial *is* "pay after you see" — the Indian COD instinct. Say it explicitly: "You've seen it work with your family. Pay only now."
- Add a simple, honest guarantee ("If your guests can't open the invite, full refund — WhatsApp us") — low cost for a digital good; boosts purchase per Janakiraman, and return abuse is limited because the couple has already used the product.
- Human face: founder name, photo, Kerala location, WhatsApp number on the paywall and receipt. Given 17% recovery after fraud, the fear is "if something goes wrong nobody will answer" — a reachable human answers that directly. (Inference; no study found specifically on founder-face effects in India.)
- Payment: UPI intent/QR first (GPay/PhonePe/Paytm logos), no convenience fee, show the merchant name the UPI app will display so it matches the brand. Any surcharge risks disproportionate abandonment (75% fee aversion).
- Let *someone else pay*: a shareable payment link a parent/sibling can pay from their own UPI (ties to section 5 family decision-making).

### Gaps
- No found study on founder-face/phone-number trust effects for Indian D2C.
- No NPCI/PhonePe Pulse figure on average UPI P2M ticket size retrieved this session.

---

## 5. Price perception: anchoring vs printed cards, charm pricing, decoys, elders as deciders, ritual meaning

### Takeaway
The natural anchor is the printed-card spend (often ₹15-100+ per card × hundreds of guests), which makes ₹699 look trivial — but the digital invite is perceived as a *supplement*, not a replacement, because printed cards carry ritual weight with elders. Position as "for the relatives you'll only WhatsApp anyway" rather than "replace your cards". Charm pricing and decoys have mixed/contested evidence; test cheaply.

### Cited Findings
- **[INDIA]** Printed card prices (vendor sources, not surveys, conflicting): budget ₹10-50/card, luxury ₹500-2,000+; couples "typically" spend ₹15-40/card; IndiaMART listings ₹80-92/card; WedMeGood vendor starting prices often ₹100-400/card. — [King of Cards](https://kingofcards.in/blogs/ultimate-wedding-planning-checklist/how-much-do-wedding-invitation-cards-cost-in-india); [Vishakha Collections](https://vishakhacollections.com/blogs/wedding-cards/how-much-do-wedding-cards-cost-in-india); [IndiaMART](https://m.indiamart.com/impcat/luxury-wedding-invitations.html); [WedMeGood vendors](https://www.wedmegood.com/vendors/delhi-ncr/wedding-cards/)
- **[INDIA]** Printed cards still preferred for close relatives and important guests (vendor blog opinion). — [Vishakha Collections price guide](https://vishakhacollections.com/blogs/wedding-cards/shadi-card-design-price-guide-wedding-invitation-cost-in-india)
- **[lit, not re-fetched]** Anchoring: arbitrary anchors shift willingness to pay (Ariely, Loewenstein & Prelec 2003, "Coherent arbitrariness", QJE). — [DOI 10.1162/00335530360535153](https://doi.org/10.1162/00335530360535153)
- Left-digit effect documented (Thomas & Morwitz 2005), but a large online PLOS ONE (2022) experiment failed to reproduce left-digit or fluency effects; .99 endings also signal "discount" to some and are rounded up by others. — [Wikipedia: Psychological pricing](https://en.wikipedia.org/wiki/Psychological_pricing); [Nature Index topic page](https://www.nature.com/nature-index/topics/l4/psychological-pricing-strategies-in-consumer-behavior); [Univ. of Missouri](https://business.missouri.edu/news/99-ending-prices-are-they-really-effective-we-assume)
- **[INDIA]** IIM Bangalore (Tejas): Indian consumers read 9-endings as a sale signal and process prices left-to-right (Bata case). Mumbai survey (unverified methodology): ~70% found ₹99-ending prices more attractive. — [IIMB Tejas](https://tejas.iimb.ac.in/articles/08.php); [Upstox](https://upstox.com/news/upstox-originals/investing/why-india-loves-a-good-99-deal/article-181614)
- Decoy (asymmetric dominance): Huber, Payne & Puto (2014, JMR) argue it replicates when original conditions are reproduced; robustness is disputed elsewhere and the effect weakens when people have strong prior preferences. — [Huber, Payne & Puto 2014](https://people.duke.edu/~jch8/bio/Papers/HuberPaynePutoJMR%202014.pdf); [Müller, Schliwa & Lehmann 2014 (IJRM)](https://econpapers.repec.org/RePEc:eee:ijrema:v:31:y:2014:i:4:p:457-460)
- **[INDIA]** Family role: weddings were traditionally planned by parents/elders; couples now have more say; ~40% of families "contributed" (undefined, weak source); IMRB-Shaadi: 63% cite fulfilling parents' wishes as a reason to marry. — [Newsgram](https://www.newsgram.com/india/2023/05/21/indian-wedding-culture-the-evolving-role-of-families); [Shaadi.com/IMRB "Shadi Aaj Kal"](https://www.scribd.com/document/81428739/Shaadi-com-Shadi-Aaj-Kal); [Ipsos IndiaBus](https://www.ipsos.com/en-in/indiabus/node/1012421)

### Inferences
- Anchor copy: "Less than the cost of 10 printed cards — reaches every relative on WhatsApp" (at ₹70/card ≈ ₹700). Use a mid-range per-card figure that is defensible; don't claim the higher WedMeGood numbers as typical.
- Do not pitch "replace printed cards" — that triggers elder resistance and ritual loss (handing the card in person, *kuri*/visit customs). Pitch as the companion: map, timings, livestream link, RSVP, for the ~70% of the list who would only get a WhatsApp forward anyway.
- ₹699 is already a charm price; evidence for further tuning is weak. The ₹699→₹999 jump is a meaningful anchor in itself ("₹300 more after 15 Dec") — honest and effective.
- Decoy tiers: with one product, a decoy is artificial. A genuine 2-tier test is possible (e.g., ₹699 invite vs ₹1,199 invite + Malayalam/English versions + save-the-date + thank-you page), which makes ₹699 look moderate (compromise/anchor). Evidence is contested; keep it simple.
- Elders as deciders: give the couple a parent-facing asset — a 20-second video/preview link "Show Amma/Appa" — and a pay link a parent can pay. The ritual meaning of invitations means elders care that it looks dignified (traditional motifs, Malayalam text, family names of parents on the invite as in printed Kerala cards).

### Gaps
- No credible survey of average printed-card spend per Kerala wedding or number of cards printed.
- No evidence found on who (couple vs parents) pays for invitations specifically.

---

## 6. Commitment & consistency, reciprocity, personalised outreach

### Takeaway
Small prior commitments (sharing the link, choosing a template) increase follow-through; unexpected, personal help creates reciprocity obligations; personalised, human messages outperform generic broadcasts. Classic evidence is strong but mostly Western; in India these map well onto WhatsApp-first, relationship-driven commerce, but over-messaging is a regulated dark pattern ("nagging").

### Cited Findings
- **[lit, not re-fetched]** Foot-in-the-door (Freedman & Fraser 1966): agreeing to a small request roughly doubled-to-tripled compliance with a later large request (~76% vs ~17% for a yard sign). — [JPSP, DOI 10.1037/h0023552](https://doi.org/10.1037/h0023552)
- **[lit, not re-fetched]** Reciprocity: Regan (1971) — an unsolicited Coke from a confederate doubled raffle-ticket purchases. Strohmetz et al. (2002) — mints with the bill raised tips (≈3% for one mint, ≈14% for two-plus-"personal" gesture), showing personalisation amplifies reciprocity. — [Regan 1971, DOI 10.1016/0022-1031(71)90025-4](https://doi.org/10.1016/0022-1031(71)90025-4); [Strohmetz et al. 2002, DOI 10.1111/j.1559-1816.2002.tb00242.x](https://doi.org/10.1111/j.1559-1816.2002.tb00242.x)
- Field experiment: disclosing social information changed referral frequency and characteristics (96,065 users). — [Eller working paper](https://eller.arizona.edu/sites/default/files/1Social%20Information%20as%20a%20Strategic%20Tool-Evidence%20from%20a%20Randomized%20Field%20Experiment.pdf)
- **[INDIA]** "Nagging" (repeated requests to make a choice) and "confirm shaming" are among the 13 dark patterns in CCPA's 2023 guidelines. — [PIB](https://pib.gov.in/PressReleasePage.aspx?PRID=1983994); [Mondaq summary](https://www.mondaq.com/india/consumer-trading-unfair-trading/1398262/ccpa-issues-guidelines-for-prevention-and-regulation-of-dark-patterns-2023-effective-30-november-2023)

### Inferences
- Commitment ladder: (1) pick template, (2) add names/date, (3) share with *one* family member, (4) share to family group, (5) pay. Each step public-ish to family = consistency pressure that is benign. Asking couples to "send it to Amma first for approval" also brings the decision-maker in early.
- Reciprocity: free, unexpected, personal help *before* the paywall — founder fixes Malayalam typography, uploads photos, writes the venue directions — then asks. The help must be genuinely unconditional or it reads as a trick.
- Personalised WhatsApp follow-ups (from a named founder, not a bot): reference specifics ("Saw 12 relatives opened your invite — Lekha aunty RSVP'd for 4!"). Limit to ~3 messages around trial end; include "reply STOP".
- Suggested sequence: Day 0 share-help; Day 2 progress + guest stats + "trial ends tomorrow"; Day 3 end with UPI link + guarantee; one final message 2-3 days before the price step or wedding.

### Gaps
- No India- or WhatsApp-specific experiment found on personalised vs templated sales messages.
- Classic Western effect sizes may not transfer; India-specific replications not located.

---

## What backfires (cross-cutting)
- **Fake or reset deadlines / countdowns** — illegal "false urgency" under CCPA 2023 and destroys trust when relatives compare. [PIB](https://pib.gov.in/PressReleasePage.aspx?PRID=1983994)
- **Hidden fees at UPI checkout** — "drip pricing" under CCPA 2023; 75% of UPI users say a fee would make them quit UPI. [Deloitte](https://www2.deloitte.com/content/dam/Deloitte/in/Documents/tax/in-tax-gbt-the-guidelines-for-prevention-and-regulation-of-dark-patterns-noexp.pdf); [LocalCircles](https://m-www.localcircles.com/a/press/page/upi-payments-survey)
- **Holding guests hostage too aggressively** (e.g., showing a "pay to unlock" message to *guests*) — embarrasses the couple in front of elders; frame guest-side preview neutrally ("Full invite coming soon") and put the pressure only on the couple. (Inference.)
- **Generic urgency ("Hurry!")** — Ladeira et al. find urgency scarcity alone doesn't lift purchase; demand-based social signals work better. [Brookes](https://radar.brookes.ac.uk/radar/items/609e47cf-0367-4af7-82ac-9ab7154e2a2c/1)
- **Inflated social proof** — specific, small, real proof beats unverifiable big claims; generic tags showed no effect in an Indian e-commerce study. [JEI](https://emerginginvestigators.org/articles/24-157/pdf)
- **Pitching as a replacement for printed cards** — conflicts with elders' ritual expectations (inference from vendor-reported preference for printed cards for close relatives).
- **Unfinished invites** — IKEA effect vanishes for incomplete work; a half-built trial invite carries no ownership premium.
- **Long trials** — field evidence favours short trials for conversion; extending trial length mainly delays decisions. [Management Science](https://pubsonline.informs.org/doi/fpi/10.1287/mnsc.2022.4507); [Frontiers 2025](https://www.ncbi.nlm.nih.gov/pmc/articles/PMC12217587/)
