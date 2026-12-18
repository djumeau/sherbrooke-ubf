# Feature 02 — Homepage

> **Status:** Built (first draft) — owner review of the text and look pending (see §5)
> **Feature type:** Public page
> **Depends on:** Feature 01 (design system)
> **Implementation rule:** Started before Feature 01's acceptance, by owner decision (2026-12-18): the homepage is built from the design-system components as they stand, and Feature 01 is finished afterwards.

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

1. The final French and English text for each section (from the flyer?). **Open:** the page has drafted text, all in the translation files, for the owner to review and replace.
2. ~~Which events appear in "What we do" until Feature 03?~~ The events from the owner's events design, without naming any private home (owner, 2026-12-18). **Open:** the exact titles, days and times; the page shows two drafted cards (Sunday worship, Wednesday Bible study "in a member's home").
3. ~~Where should "View Full Calendar" point before Feature 03 exists?~~ A placeholder page (owner, 2026-12-18).
4. ~~Which word gets the yellow highlighter?~~ Discipleship / Formation des disciples (owner, 2026-12-18).
5. Will the group photo be used? Consent was deferred (Feature 01 §12); it must be recorded before the photo appears. **Open;** the page does not use the photo.

## 6. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Homepage is Feature 02, as stated in Feature 01. | Numbering from Feature 01 |
| 2026-12-18 | Feature 02 starts before Feature 01 is accepted: the homepage is built from the design-system components as they stand, and Feature 01 (style guide page, account pages, owner acceptance) is finished afterwards. | Owner decision |
| 2026-12-18 | "View Full Calendar" links to a placeholder page (`/fr/calendar`, `/en/calendar`, kept out of search engines) until Feature 03. "Discipleship" / "Discipolat" gets the highlighter. "What we do" shows the events from the owner's design, without naming any private home. | Owner decisions |
| 2026-12-18 | Homepage built (`resources/views/pages/home/index.blade.php`): hero (ellipse title, tagline, values line, illustration), "About Our Ministry" with three icon columns and a button to "What we do", two event cards and "View Full Calendar", and a closing invitation with the Sunday worship time and the Instagram link. Pages can now pass a description (meta description, Open Graph tags, hreflang links to both languages), a sharing image and `noindex` to the public layout. The sharing image is the 1400 px illustration WebP until Feature 01 supplies a dedicated one. All text is drafted and awaits owner review. | Built; owner review pending |
| 2026-12-18 | In French, "Discipleship" is "Formation des disciples" (replaces "Discipolat"). The full phrase is too long for the values line on phones, so phones show "Formation" and screens from 640 px the full phrase; both get the highlighter. The values line component accepts a short form for any word. | Owner decision |
| 2026-12-18 | French pages use CBU (Communion biblique universitaire): the homepage title is "Sherbrooke CBU", and the French introduction and description name CBU. English pages keep UBF. | Owner decision |
| 2026-12-18 | The French site title is "CBU Sherbrooke" (replaces "Sherbrooke CBU"), on the homepage, in the browser tab, on the sign-in pages and in emails. The French description begins with it: "CBU Sherbrooke est un ministère centré sur la Bible à Sherbrooke (Québec) : …". | Owner decision |

---

**End of Feature 02.** Do not start Feature 03 until this homepage is reviewed and accepted by the owner.
