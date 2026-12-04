# Offer: The Whole-Wedding Invite (founder-offer, 4 Dec 2026)

Method: the Offers lens (summary of a published framework; see founder-board/lenses.md).
Inputs: founder/idea.md, founder/board.md, founder/numbers.json, founder/pricing.md, and the live product code.
**Missing: no buyer panel yet** (`founder/panel/results.md` does not exist), so the objections below come from the board memos, the live funnel and what couples face in Kerala. They are informed guesses, not buyers' own words.

## 1. Problem list (in the couple's words)

**Before buying**
1. "A PDF or photo on WhatsApp is enough. Why a website?"
2. "Will Ammachi and the older relatives manage to open a link?"
3. "Why should I give my phone number to a site I don't know?"
4. "I don't have the photos or the final venue yet; I'll do it later."
5. "Is ₹699 a real price, or will it be cheaper next week?"
6. "What if it looks bad, or I pay and don't like it?"
7. "Is this site safe to pay on?"
8. "The photographer is already making us a video invite."
9. "I'm not good with this stuff. It will take hours."

**During use**
10. "We have 3 or 4 functions with different guests and times."
11. "Some relatives want it in Malayalam."
12. "The time or venue might change after we send it."
13. "I don't know how many people are coming for the food count."
14. "Calling everyone to confirm takes days."
15. "Guests forget; we need to remind them before each function."

**After / on the day**
16. "What if the link stops working on the wedding day?"
17. "My parents want the head count too, not just me."
18. "Will guests find the venue easily?"
19. "Will it look cheap with an advert or badge on it?"
20. "Is it still there after the wedding, for memories?"

## 2. Solutions, scored (value 1–5, cost to deliver 1–5)

| # | Solution | Solves | Value | Cost | Status |
|---|---|---|:-:|:-:|---|
| A | One link with every function, map, time, in Malayalam or English | 1, 10, 11, 18 | 5 | 1 | **built** |
| B | One-tap RSVP + head count shown to the couple, emailed as replies come in | 13, 14 | 5 | 1 | **built** (p.php list, rsvp_digest mail) |
| C | "Send head count to family" WhatsApp button (count + list, one tap) | 17 | 4 | 1 | **to build** (small) |
| D | Ready-made Malayalam + English reminder messages per function, one tap to send | 15, 2 | 4 | 1 | **to build** (wording already in blog) |
| E | Edit anytime, same link updates | 12 | 4 | 1 | **built** |
| F | See your invite free, share with family before giving a number | 3, 4, 6 | 5 | 1 | **to build** (board condition; trade-off: fewer numbers) |
| G | Free WhatsApp help: "send us details, we set it up with you" | 9, 4 | 4 | 3 (founder time) | partly built (Built for You is paid); offer a free 10-min help chat |
| H | "Send to my parents" message with how-to-open in Malayalam | 2 | 3 | 1 | **built** |
| I | 7-day money-back + wedding-day link guarantee | 6, 7, 16 | 4 | 2 | **built**, shown on p.php |
| J | No badge on Premium | 19 | 3 | 1 | **built** |
| K | Honest, fixed price (no fake strike-through) | 5 | 3 | 0 | **to change** (settings only) |
| L | Add the photographer's video into the page | 8 | 3 | 1 | **built** (Premium video) |
| M | Live for a year, keeps the memories | 20 | 2 | 1 | **built** |
| ✗ | Automatic SMS/WhatsApp reminders sent by us | 15 | 4 | 5 | **cut**: needs WhatsApp Business API, paid per message, plus template approval |
| ✗ | Printed card bundle | 1 | 3 | 5 | **cut**: physical stock, delivery |

Most of the stack is already built. The problem is that it's sold as a feature list ("RSVP, 15 photos, music, gift list") and not as the jobs it does for the couple.

## 3. The stack

**Name:** *The Whole-Wedding Invite*: one link for every function, every guest and every reply.

**Core (A + B + E):** "Guests tap one link on WhatsApp, see every function in Malayalam or English, and reply in one tap. You see who is coming without calling anyone."

**Bonuses (each kills one objection):**
1. **Family head count** (C): one tap sends the latest head count to Amma, Appa or the caterer. Kills "my parents want the count too".
2. **Reminder kit** (D): ready Malayalam and English messages for 1 week before, 1 day before and the morning of each function, with the link included. Kills "guests forget".
3. **We'll help you set it up** (G): free WhatsApp help to finish your invite. Kills "I'm not good with this" and "I'll do it later". Cap it at about 10 minutes per couple, or it eats the margin.

**Guarantee (I, already live, now said up front):** "Love it within 7 days or your money back. If your link stops working before the wedding and we can't fix it within 24 hours, full refund."
- Cost model: margin ≈ ₹628 a sale. At a 5% refund rate that's ≈ ₹35 a sale; at 10%, ≈ ₹70. Affordable. The wedding-day clause costs nothing if hosting holds; the board asked for a hosting backup plan.
- Do **not** extend the money-back window to after the wedding: people could use it fully and then refund.

**Urgency (true only):** the wedding date itself. "Send it 3 to 6 weeks before; most couples finish in one evening."
- **Drop** "~~₹999~~ until 15 Dec" unless ₹999 truly returns (see `founder/pricing.md`).
- If you want a launch offer: a dated code such as KALYANAM (₹100 off until 31 Jan) that really ends.

**Price:** ₹699 stays the regular price. The Offers lens suggests a later test of the bigger stack at ₹899–₹999 against ₹699, once there are ~20 trials a week.

## 4. Value equation (1–10; higher is better for the buyer)

| Element | Before | After | What moves it |
|---|:-:|:-:|---|
| Dream outcome ("everyone comes, nobody missed, no calling around") | 5 | 7 | Core reframed as head count without calls; family head count bonus |
| Perceived likelihood it works for us | 5 | 7 | Share with family before giving a number (F); guarantee stated up front; "send to parents" message for elders |
| Time to result (lower wait = higher score) | 8 | 8 | Already fast: invite in 5 minutes |
| Effort and sacrifice (less = higher score) | 5 | 7 | No phone number up front; free set-up help; ready-made reminder messages |
| **Total** | **23** | **29** | |

## 5. Re-test

**Not run yet.** The skill re-tests the new pitch on a quick consumer panel, but:
- There's no earlier panel to compare against.
- The panel needs a target-customer profile that the founder should check first.

Plan: run `/founder-consumer --quick` on `founder/pitch-v1.md` and then `founder/pitch.md` with the same seed. Report the buy rate and the objections that dropped. If nothing moves, the problem is the market (the free PDF is good enough), not the offer.

**Before pitch v2 goes on the site:** build C, D and F, change K (pricing settings), and decide how G is capped. Until then, v2 promises things the site doesn't do yet.

Next: `/founder-cfo` with real hosting and ad spend, then `/founder-marketing`.
