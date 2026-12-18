# Feature 02 — Homepage

> **Status:** Draft outline — not started; owner decisions required (see §5)
> **Feature type:** Public page
> **Depends on:** Feature 01 (design system)
> **Implementation rule:** Do not begin application changes until Feature 01 is accepted, the owner has made the decisions in §5, and the implementation plan is approved.

## 1. Purpose

Build the public homepage of Sherbrooke UBF in French and English, assembled only from the Feature 01 design-system components.

## 2. What the existing documents already decide

| Area | Decision | Source |
|---|---|---|
| Design | The owner's homepage mockup (2026-12-18): "SHERBROOKE UBF" in classical serif capitals circled by a hand-drawn dark-red ellipse; tagline "A Bible-Centered Ministry" in a sage brush script; a letter-spaced "WORSHIP • DISCIPLESHIP • COMMUNITY" line with a yellow highlighter on one word; the watercolour illustration of Sherbrooke; an "About Our Ministry" heading with a brush-stroke underline; three line-icon columns (open book, people, sprout); a sage pill button with an arrow. | Feature 01 §2 |
| Hero image | Watercolour illustration of Sherbrooke, owned by the ministry, served as WebP in three widths. Alt text approved in English; French wording to review. | Feature 01 §12, decision log |
| "What we do" | Numbered torn-paper event cards ending with a "View Full Calendar" button. Until Feature 03 exists, the cards show content entered by hand. | Feature 01 §2 |
| Content source | The printed 2026 flyer ("Who are we? / What do we do?") is a reference for the homepage text. | Feature 01 decision log |
| Privacy | Event content naming a private home is shown only with the hosts' agreement and never with an address. Photos of identifiable people only with consent (Law 25). | Feature 01 §6, decision log |
| Languages | French at `/fr`, English at `/en`; all text through the translation files. Machine-translated ministry content is not published without owner review. | Feature 00 §7, docs/LOCALIZATION.md |

## 3. Scope

### Proposed for this feature

1. Hero: site title, tagline, values line, illustration.
2. "About Our Ministry" section with the three icon columns.
3. "What we do" section with the numbered event cards (fixed content until Feature 03).
4. Calls to action (for example, worship time, contact), pointing to pages that exist.
5. Page title, description and social-sharing tags in both languages.
6. Feature tests: the homepage renders in French and English.

### Out of scope

- The events calendar and event management (Feature 03).
- The contact form (Feature 07).
- Editing homepage content from an admin screen (Feature 08).

## 4. Acceptance criteria (draft)

1. The homepage matches the owner's mockup, using only design-system components.
2. All text is in the translation files, reviewed by the owner in French and English.
3. It displays correctly on phone and desktop in both languages.
4. The owner has reviewed and approved the page.

## 5. Questions for the owner

1. The final French and English text for each section (from the flyer?).
2. Which events appear in "What we do" until Feature 03, and do the hosts of any private home agree to be named?
3. Where should "View Full Calendar" point before Feature 03 exists: hidden, or a placeholder?
4. Which word gets the yellow highlighter, in each language?
5. Will the group photo be used? Consent was deferred (Feature 01 §12); it must be recorded before the photo appears.

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Homepage is Feature 02, as stated in Feature 01. | Numbering from Feature 01 |

---

**End of Feature 02.** Do not start Feature 03 until this homepage is reviewed and accepted by the owner.
