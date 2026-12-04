# Board brief: TheWedLink

## The idea

- What it is: a wedding invitation website builder. A couple picks a design, types their names and date, and gets one link (thewedlink.in/i/<name>) with their invite, events, photos, map, RSVP and gift list to send to every guest on WhatsApp.
- Who it is for: couples in Kerala (Hindu, Christian and Muslim weddings, with Malayalam support) planning a wedding in the next few months, usually the bride, groom or a sibling sending invites on WhatsApp. Second audience: wedding professionals (photographers, decorators, makeup artists) who refer couples through a partner program.
- What it sells, at what price: one-time payment per wedding. Free (1 event, TheWedLink badge) → Standard ₹199 → Premium ₹699 (all events, RSVP, 15 photos and video, music, gift list, no badge). Premium currently shows "₹999 struck through, ₹699 offer until 15 Dec". 3-day free trial of the live link after giving a WhatsApp number.
- Where and how: online only. Customers come from Instagram ads, WhatsApp sharing (every invite is seen by 100s of guests) and partner referral links (partner earns 45% of the sale, couple gets 10% off). Delivered instantly as a website.
- Budget and constraints: solo founder, product already built and live (PHP + SQLite on shared hosting). Hosting and ad spend figures are not confirmed (working assumption ₹400/month hosting, about ₹6,000/month ads).

## Where it stands (Dec 2026, real numbers from the live site)
- The product is live at thewedlink.in. The create flow is short: pick a design → names + date → "See my website" shows the couple their own invite.
- Last 7 days: 63 people made and saw their own invite → 8 gave a WhatsApp number to go live → 4 started the 3-day trial → 1 paid. In 30 days, 2 people started checkout and did not pay.
- Total real paying customers so far: 1 (₹699, 2 Dec 2026).
- Every invite page has a personal link-preview card (couple's names, date, photo) so it looks good when shared on WhatsApp. Guests who open an invite see a small "made with TheWedLink" link.
- Partner program is live: wedding professionals sign up, get a code and ready-made WhatsApp Status posters, earn 45% of each sale they refer; the couple gets 10% off. Number of active partners and partner sales: not yet meaningful.
- A 30-second Malayalam/English video ad for recruiting partners is being produced with AI-generated clips.

## Unit economics (founder/numbers.json)
- Premium ₹699 − ~2% gateway (₹14) − blended partner commission (~₹57, assuming 20% of sales via partners) ≈ ₹628 left per sale.
- Fixed costs per month (ASSUMPTIONS, not confirmed): hosting ₹400, Instagram ads ₹6,000.
- Cost to acquire a paying customer: unknown (too few sales).

## Competitors (one-time prices, from their own pages)
ShareInvite ₹199; InvitaForYou ₹500 / ₹750 / ₹1,000; Invitra ₹499 / ₹999 / ₹1,999; eInvit ₹499 to ₹4,999; YouInvite ₹899 to ₹2,699 (season offer); Invitation Nest ₹1,499 to ₹4,999; Shubhweds ₹1,799; Kerala video e-invite designers ₹800 to ₹3,999. Many couples also use free alternatives: a PDF or image card or a video made by their photographer, sent on WhatsApp, plus Google Maps links.

## What is not known
- Market size (weddings per year in Kerala that would pay for a digital invite).
- Why 55 of 63 people who saw their own invite left without giving a number.
- Real ad spend, real cost per paying customer, repeat or referral rate.
- How many weddings happen per month in the target window for any given visitor (seasonality).
