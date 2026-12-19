****# Feature 01 — Design System

> **Status:** Draft — owner assets and decisions required (see §12)
> **Feature type:** Visual foundation
> **Depends on:** Feature 00 (accepted 2026-12-18)
> **Implementation rule:** Do not begin application changes until the owner has supplied the brand assets in §12, made the open decisions, and approved the implementation plan.

## 1. Purpose

Give Sherbrooke UBF its own visual identity, built once as a design system that every later page uses: colours, typography, spacing, logo, and a small set of shared components (page layout, header, footer, buttons, form fields, notices).

The site must look like Sherbrooke UBF, not like Laravel's starter kit and not like Montreal UBF. Pages built in later features (homepage, events, Bible studies, resources) should only assemble these pieces, without inventing new styles.

## 2. Confirmed project decisions

| Area | Confirmed decision |
|---|---|
| Identity | Sherbrooke UBF has its own visual identity, distinct from Montreal UBF. Montreal's palette and layouts are not reused. |
| Brand assets | The owner has an existing logo, brand colours, fonts, and photos. The design system is built from them rather than invented. |
| Visual direction | From the owner's mood board (2026-12-18): **warm ivory paper** backgrounds with a subtle texture; **high-contrast, elegant serif headings** in an editorial, magazine style; a **muted sage-green accent** with hand-lettered details; **event cards that look like torn, deckled-edge paper**. Calm, warm and reverent rather than corporate. |
| Logos | UBF and CBU marks supplied as SVG (§6). The mood-board photos are references only and are not published on the site (no licence). |
| Homepage design | The owner's homepage mockup (2026-12-18) is the reference the design system must support: the title "SHERBROOKE UBF" in classical serif capitals circled by a hand-drawn dark-red ellipse; the tagline "A Bible-Centered Ministry" in a sage brush script; a letter-spaced "WORSHIP • DISCIPLESHIP • COMMUNITY" line with a yellow highlighter on one word; a watercolour illustration of Sherbrooke (river, bridge, church, autumn trees) that fades into the paper; an "About Our Ministry" heading with a sage brush-stroke underline; three columns with thin line icons (open book, people, sprout) and fine vertical dividers; a sage pill button with an arrow. The homepage itself is built in Feature 02. |
| Event cards | From the owner's events design (2026-12-18), shown under "What we do": a vertical list of torn-paper cards. Each card has a sage number ("01") with a short dark-red underline and a bold serif title on the left, a fine vertical divider, and on the right the timing in sage ("Every Wednesday", "Sunday, December 20") above smaller lines for dates, hours and place. The list ends with a sage pill button with a calendar icon and an arrow ("View Full Calendar"). Real events and the calendar come in a later feature; this feature builds the card and shows sample events on the style guide page. |
| Process | This brief is reviewed and approved before any code; the implementation plan is approved separately. |
| Languages | Every component works in French and English: labels go through Laravel's translation files, and layouts leave room for French text, which is usually 15–30% longer than English. |
| Stack | Tailwind CSS 4 theme values (`resources/css/app.css`), Blade components, and Flux UI for forms and controls, as already installed. No new front-end dependency without the owner's approval. |

## 3. Scope

### Included in this feature

1. **Design tokens** in Tailwind's theme: brand colour palette (with text and background roles), typography (font families, sizes, line heights), spacing scale, border radius, shadows.
2. **Fonts**: load the brand fonts, served from the site's own domain (not a third-party font service at runtime), in the weights actually used.
3. **Logo and icons**: logo for the header (light and, if used, dark versions), favicon, Apple touch icon, and a social-sharing image.
4. **Public page layout**: header (logo, main navigation placeholder, language switch), main content area, footer (address, contact, social links placeholders, language switch). Responsive from phone to desktop.
5. **Shared components**: buttons (primary sage pill with an optional leading icon and trailing arrow, secondary, text link), headings, body text and links, cards (including torn-paper cards and the numbered event card), form fields (Flux, themed to the brand), the language switch, the untranslated-page notice, a success/error message banner. Decorative pieces from the homepage design: hand-drawn ellipse around a word or title, brush-stroke underline, yellow highlighter mark, letter-spaced small-capitals label with dot separators, script tagline, line-icon feature columns with fine dividers, and an illustration band that fades into the paper.
6. **Account pages**: restyle the login, registration and settings pages to use the brand, without changing how they work.
7. **Style guide page**: one page, visible to signed-in users only and kept out of search engines, showing every token and component in French and English, for the owner to review and for future features to copy from.
8. **Accessibility baseline**: WCAG 2.2 AA colour contrast, visible keyboard focus, readable font sizes, correct heading order, alt text on images.

### Explicitly out of scope

- Homepage content and layout (Feature 02 or later), and any page's real content.
- Events, calendar, Bible studies, resources, inquiries, media library, admin dashboard.
- Final main-navigation items: the header gets a placeholder until the site map is decided.
- New photography; this feature only prepares how photos are displayed (sizes, crops, compression).
- Animations beyond simple hover and focus states.

## 4. Brand tokens

Each colour gets a role so later pages never pick raw colours. **Proposed** values, from the logo files and the mood board; the owner confirms or replaces them (§12). Contrast ratios are checked during implementation and recorded here.

| Role | Used for | Proposed value | Source |
|---|---|---|---|
| Primary | Logo, favicon, main buttons, links, active navigation | `#1c1b19` (ink black) | Owner decision 2026-12-18: black logo on the paper background |
| Primary (hover) | Hover and pressed states | `#3a3833` | Derived |
| Accent (sage) | Script tagline, brush underline, primary pill button, icons | `#8a9a80` for decoration; `#5f6f55` for the button background (white text) | Mood board, homepage design |
| Accent (dark red) | Hand-drawn ellipse, heading underlines | `#8b2c2c` | Flyer, homepage design |
| Highlighter (yellow) | Highlighter mark behind a word | `#f2e08a` | Flyer, homepage design |
| Accent (text) | Sage used as text on ivory | `#55654f` (darkened sage) | Derived for contrast |
| Background | Page background | `#f3ece0` (warm ivory paper) | Mood board |
| Surface | Cards, event "paper" cards | `#fbf8f2` (white paper) | Mood board |
| Text | Body text and headings | `#1c1b19` (near-black ink) | Mood board typography |
| Text (muted) | Captions, secondary text | `#5c5850` | Derived |
| Border | Dividers (decorative) | `#d8ccb8` | Derived |
| Border (strong) | Form field outlines, which need 3:1 | `#857b6c` | Derived for contrast (step 3) |
| Success / Error / Warning | Messages and validation | `#3d6b46` (muted green), `#a1352b` (brick red), `#7a5410` (ochre) | Derived for contrast (step 3) |

**Tailwind names** (step 3, `resources/css/app.css`): `ink`, `ink-soft`, `muted`, `paper`, `surface`, `line`, `line-strong`, `sage`, `sage-strong`, `sage-hover` (`#4c5a44`), `sage-ink`, `brick`, `highlight`, `success`, `error`, `warning`; for example `bg-paper text-ink`, `bg-sage-strong hover:bg-sage-hover text-white`. Fonts: `font-serif` (the default for the whole site), `font-display`, `font-display-alt`, `font-script`, `font-script-alt`. Aliases (owner decision): `primary` = `sage-strong` (with `primary-hover` and `primary-ink` for sage text), `secondary` = `ink` (with `secondary-hover`); for example `bg-primary hover:bg-primary-hover text-white`.

**Contrast checked** (WCAG 2.2, step 3): ink 14.7:1 on paper and 16.2:1 on surface; muted 6.0:1 and 6.7:1; sage text 5.3:1 and 5.9:1; white on the sage button 5.4:1 (7.4:1 on hover); dark red as text 7.2:1; ink on the highlighter 13.0:1; strong border 3.5:1 and 3.9:1; success 5.3:1, error 5.9:1, warning 5.8:1 on paper. The light sage (2.6:1) and the light border (1.5:1) are for decoration only.

Every text and background pair used together must reach WCAG AA contrast (4.5:1 for body text, 3:1 for large text and controls). The sage accent is too light for small text (white on sage is about 3:1), so white lettering on sage is limited to large display text, and sage text uses the darkened shade. If any brand colour fails, the brief records an adjusted shade for text use, approved by the owner.

The supplied logo files are blue (`#234575` and `#0e4672`); on the site they are recoloured to ink black (owner decision, 2026-12-18), so blue is not part of the palette. The original blue files are kept unchanged for other uses (print, Montreal UBF material).

## 5. Typography

The homepage design calls for classical serif capitals for the site title, a sturdy book serif for headings and body text, and a flowing brush script for short accents (taglines, verse references), used sparingly.

**Chosen** (owner decision, 2026-12-18, to match the homepage design; all free, open-licence fonts that allow self-hosting and support French accents):

- Display font, for the site title and large capitals: **Cinzel** or **Cormorant** (classical Roman capitals) — final pick made on the style guide page, where both are shown side by side.
- Heading and body font: **Source Serif 4** (a sturdy book serif) — weights: 400, 600, 700; italic 400.
- Script, for taglines and short accents: **Sacramento** or **Allura** (flowing brush script) — final pick on the style guide page; short phrases only, never for body text or navigation.

Bodoni Moda and Caveat, chosen earlier the same day, were replaced by these to match the homepage design.

- Body text at least 16 px (18 px preferred with a serif body font); line length about 60–80 characters.
- French typography: accented capitals render correctly (É, À); no forced uppercase that drops accents.
- Font licences allow web use and self-hosting.

**How fonts are installed** (owner decision, 2026-12-18): the fonts come from npm as [Fontsource](https://fontsource.org) packages (`@fontsource/cinzel`, `@fontsource-variable/source-serif-4`, `@fontsource/sacramento`, plus the alternatives while the final picks are open). Vite copies the font files into `public/build`, so they are served from the site's own domain and deployed with the build; no font CDN is used at runtime. Updates come through `npm update`, like Tailwind CSS. Only the Latin subsets (which include French accents) and the weights listed above are imported.

## 6. Logo, photos and images

Supplied logo files (SVG, 2026-12-18):

| File | Mark | Supplied colour | Proposed use on the site (recoloured to ink black `#1c1b19`) |
|---|---|---|---|
| `logo_ubf_blue.svg` | UBF | `#234575` | Header logo on English pages, in black |
| `logo_cbu_blue.svg` | CBU | `#234575` | Header logo on French pages, in black |
| `logo_cbu_white.svg` | CBU | white | On dark or photo backgrounds (French), kept white |
| `logo_ubf_favicon.svg`, `favicon.svg` | UBF (cropped) | `#0e4672` | Browser favicon and app icons, in black |

- **Black logo and favicon** (owner decision, 2026-12-18), to suit the beige paper background. A black favicon would disappear on a dark browser tab, so the SVG favicon switches itself to the ivory colour when the visitor's browser is in dark mode; the PNG fallbacks (Apple touch icon, older browsers) get an ivory background.

- **Logo by language** (owner decision, 2026-12-18): CBU, the French name, on French pages; UBF on English pages. The favicon follows the page language too (owner decision, 2026-12-18, replacing the earlier single UBF favicon): CBU icons on French pages, UBF icons on English pages, in `public/favicons/`. The root `/favicon.ico` and `/apple-touch-icon.png` are copies of the CBU icons for browsers that request them directly. Some browsers keep the first icon they saw for a site in tabs and bookmarks, so a visitor may still see the other mark there. A white UBF version is needed only if English pages use dark or photo backgrounds.
- The 512 × 512 logo files contain a transparent square around the mark; implementation crops them to the mark's own bounds for the header.
- The site name next to the logo ("Sherbrooke") is set in the heading font, in the page language.

Paper effects:

- The ivory paper texture and the deckled card edges are drawn by the site itself (CSS and SVG), not taken from the mood-board photos, so there is no licence question and nothing heavy to download.
- Textures stay subtle: text over them must still meet contrast requirements, and they are turned off for visitors who ask their system for reduced transparency or motion where relevant.

Photos:

- Logo files in vector form (SVG) if available, otherwise a high-resolution PNG with transparent background. Light and dark variants if the logo is used on both kinds of backgrounds.
- Photos are resized and compressed before upload; each gets alt text in French and English.
- Photos showing identifiable people are used only with their consent (Quebec privacy law, Law 25). The owner confirms consent for each photo used on the site.
- Photo files are not committed to Git if they are large or private; the storage approach follows Feature 00's deferred storage decision.

## 7. Light and dark mode

The starter kit forces dark mode on every page (`class="dark"` in the layouts) and lets signed-in users pick Light / Dark / System in their settings.

**Decision** (owner, 2026-12-18): no dark mode on the public site; it always shows the ivory paper look. The forced `class="dark"` is removed from the layouts. Signed-in users keep the Light / Dark / System choice in their settings for the account pages only.

## 8. Layout and responsiveness

- Mobile first; tested at phone (360 px), tablet (768 px) and desktop (1280 px) widths.
- Header collapses to a menu button on phones; the language switch stays visible.
- Content width limited for reading; full-width bands allowed for photos.

## 9. Accessibility

- WCAG 2.2 AA as the target for all components.
- Every interactive element is usable with a keyboard and has a visible focus style.
- `<html lang>` is correct (already done in Feature 00); the language switch links carry `hreflang` and `lang`.
- Text in images is avoided; if unavoidable, the same text is in the alt text.

## 10. Testing and verification

- Feature tests: the public layout renders the logo, language switch and footer in both languages; account pages still work after restyling (existing tests stay green).
- The style guide page renders in French and English.
- Manual checks by the owner on phone and desktop, in a real browser, in both languages.
- Contrast of each colour pair checked and recorded in §4.

## 11. Acceptance criteria

This feature is complete only when:

1. The brand tokens in §4 and fonts in §5 are filled in from the owner's assets and approved.
2. The public layout, shared components and style guide page exist and use only the design tokens.
3. Account pages use the brand and still pass their tests.
4. Every colour pair used for text meets WCAG AA.
5. Everything displays correctly in French and English, on phone and desktop.
6. The owner has reviewed the style guide page and approved the look.

## 12. Owner completion checklist

Provide these before implementation. Files can be placed in a folder on your computer and the path given to Claude Code; do not commit large or private files.

### Brand assets

- [x] Logo file(s): `logo_ubf_blue.svg`, `logo_cbu_blue.svg`, `logo_cbu_white.svg`, `logo_ubf_favicon.svg`, `favicon.svg` (supplied 2026-12-18; see §6). Location on disk: CBU artwork from `montreal-ubf/public/images/icons/logo_cbu_white.svg`, UBF artwork from `franco2026/public/icons/logo_ubf_blue.svg` and `montreal-ubf/public/logo_ubf_favicon.svg` (recoloured to ink in this project)
- [x] Logo and favicon colour: black (ink `#1c1b19`) on the paper background (owner decision, 2026-12-18).
- [x] Brand colours: palette in §4 confirmed by the owner (2026-12-18); contrast to be checked during implementation.
- [x] Fonts: Cinzel or Cormorant (display), Source Serif 4 (headings and body), Sacramento or Allura (script), self-hosted (owner decision, 2026-12-18; see §5).
- [x] Photos supplied 2026-12-18 (in the conversation, not yet saved in the project): a group photo at a restaurant table (four adults, two children; other diners visible in the background), and a photo of the printed 2026 flyer.
- [ ] Consent confirmed for photos showing identifiable people: **deferred** (owner decision, 2026-12-18); the group photo is not used anywhere until consent is recorded here. It needs consent from each adult shown and from the parents of both children; background diners must be cropped or blurred: `________________________________`
- [x] Visual direction: mood board supplied 2026-12-18 (warm ivory paper, high-contrast serif headings, sage hand-lettered accent, torn-paper event cards); see §2.
- [x] Brand in use: the printed 2026 flyer ("Who are we? / What do we do?") shows ivory paper, bold serif headings in sentence case, a thin dark-red underline under headings, a yellow highlighter on "And MORE!", and a small letter-spaced "SHERBROOKE UBF" label. Dark red and yellow join the palette (they appear in the homepage design too; see §4).
- [x] Homepage illustration (watercolour of Sherbrooke): owned by the ministry and may be published (owner, 2026-12-18). Full-resolution file: `resources/images/sherbrooke-illustration.png` (2089 × 753, transparent background, supplied 2026-12-18); web versions in `public/images/sherbrooke-illustration-{800,1400,2089}.webp`. Winter version shown on the homepage since 2026-12-19: `public/images/watercolor_town_panorama_winter.png` (1672 × 941), cropped to its visible area (no extra edge fade: the image has its own soft edges) and served as `public/images/sherbrooke-illustration-winter-{800,1400,1672}.webp`.

### Decisions

- [x] UBF on English pages and CBU on French pages (§6): `Yes` (owner decision, 2026-12-18).
- [x] Dark mode on the public site (§7): `No`, paper look only (owner decision, 2026-12-18).
- [x] Who can see the style guide page: `Signed-in users only` (owner decision, 2026-12-18).
- [ ] Footer content: the only street address is the public Sunday worship venue, never a private home (owner, 2026-12-18); shows "Sherbrooke, QC", Sunday worship (9:00 to 11:30 AM at Caffucino, 1700 Rue King Ouest, Sherbrooke, QC J1J 2C9; `sunday_worship_*` in `config/ministry.php`), and Instagram and WhatsApp links. Instagram: `https://www.instagram.com/sherbrookeubf` (owner, 2026-12-18, set in `config/ministry.php`). Sunday worship time: 9:00 AM (owner, 2026-12-18, `sunday_worship_time` in `config/ministry.php`). WhatsApp address and contact email: **deferred** (owner decision, 2026-12-18); each stays hidden in the footer until set in `config/ministry.php` (a contact email would need a new setting): `________________________________`

## 13. Questions Claude Code must ask before implementation

1. ~~Consent for the group photo (each adult, and the parents of both children)?~~ Deferred (owner, 2026-12-18): the design system does not need the photo; it stays unused until consent is recorded in §12.
2. ~~WhatsApp address, and a contact email if any?~~ Deferred (owner, 2026-12-18); Instagram and the Sunday worship time were supplied.
3. ~~Where is the full-resolution homepage illustration?~~ Supplied 2026-12-18 (see §12).

## 14. Claude Code implementation instructions

1. Read the root instructions and this brief.
2. Inspect the brand assets the owner provides; report any problem (low-resolution logo, colours that fail contrast, fonts without a web licence) before writing code.
3. Propose a small, ordered implementation plan listing every file that will change, and wait for approval.
4. Build tokens first, then the layout, then components, then the style guide page, then restyle the account pages.
5. Keep all user-facing text in the translation files (see docs/LOCALIZATION.md).
6. Run the affected tests after each step; report what changed and what the owner must check by eye.
7. Update this brief's status and decision log only after the owner accepts the work.

## 15. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-18 | Sherbrooke UBF gets its own visual identity, distinct from Montreal UBF. | Confirmed by owner |
| 2026-12-18 | The design system is built from the owner's existing logo, brand colours, fonts and photos. | Confirmed by owner; logos and mood board supplied, photos and fonts pending |
| 2026-12-18 | Visual direction: warm ivory paper, high-contrast editorial serif headings, sage hand-lettered accent, torn-paper event cards. | From the owner's mood board; palette and fonts in §4–§5 are proposals awaiting confirmation |
| 2026-12-18 | Logo and favicon are shown in black (ink `#1c1b19`) to suit the beige paper background; blue is not used on the site. | Confirmed by owner |
| 2026-12-18 | CBU logo on French pages, UBF on English pages; one UBF favicon. Fonts: Bodoni Moda, Source Serif 4, Caveat. No dark mode on the public site. Style guide page for signed-in users only. | Confirmed by owner |
| 2026-12-18 | Owner supplied a group photo and a photo of the printed 2026 flyer. The flyer is a reference for the brand in use and for homepage content (Feature 02); the group photo may be used only with the consent recorded in §12. | Photos are not committed to Git until the storage approach is decided |
| 2026-12-18 | Owner supplied the homepage design. Dark red (`#8b2c2c`) and highlighter yellow (`#f2e08a`) join ink, ivory and sage in the palette; the design's decorative pieces (ellipse, brush underline, highlighter, script tagline, icon columns, illustration band) become design-system components. | Confirmed by owner's design; font match still open (§5) |
| 2026-12-18 | Fonts changed to match the homepage design: Cinzel or Cormorant (display), Source Serif 4 (headings and body), Sacramento or Allura (script); final picks on the style guide page. Palette in §4 confirmed. Homepage illustration owned by the ministry. Footer shows no street address. | Confirmed by owner |
| 2026-12-18 | Owner supplied the events design: numbered torn-paper event cards and a "View Full Calendar" button become design-system components. Event content naming a private home ("David & Connie's home") is shown only with their agreement and never with an address. | Confirmed by owner's design |
| 2026-12-18 | Fonts are self-hosted from npm (Fontsource packages) and bundled by Vite; no font or icon CDN at runtime. Front-end libraries are updated periodically with npm. | Confirmed by owner; adding these npm packages is approved as part of step 2 of the plan |
| 2026-12-18 | Font Awesome Free 7 (brands, solid and regular styles) installed from npm by the owner and imported in `resources/js/app.js`; used for brand logos (Instagram, WhatsApp) and other icons as needed. Flux components keep their built-in Heroicons. Fonts registered in `vite.config.js` through the Laravel Vite plugin's `fontsource()` provider; all five candidate fonts are bundled until the final picks. | Done by owner; build verified |
| 2026-12-18 | The favicon follows the page language like the logo: CBU on French pages, UBF on English pages (replaces "one UBF favicon"). Logo and favicons are Blade components (`<x-brand-logo />`, `<x-favicons />`). | Confirmed by owner |
| 2026-12-18 | Owner supplied the watercolour Sherbrooke illustration (river, bridge, church, autumn trees, mountains) as the homepage hero image. Its soft transparent edges already blend into the paper, so no extra fade is needed on the sides. Served as WebP in three widths for phones, tablets and desktops; the original PNG is kept in `resources/images/`. Alt text approved: "Watercolour of Sherbrooke: a river, a bridge, a church and autumn trees" (French wording to be reviewed with the other French copy). | Confirmed by owner |
| 2026-12-18 | Consent for the group photo deferred; it does not block Feature 01. The photo is not used on the site until consent from each adult and the parents of both children is recorded in §12. | Deferred by owner |
| 2026-12-18 | Instagram address supplied: `https://www.instagram.com/sherbrookeubf`, shown in the footer's "Follow us" column. WhatsApp stays hidden until its address is supplied. | Confirmed by owner |
| 2026-12-18 | Sunday worship is at 9:00 AM; the footer shows it in the page language ("Adoration le dimanche à 9h00" / "Sunday worship at 9:00 AM"; owner wording for the French). Times use the translatable format `__('timeFormat')`: `H[h]mm` in French (9h00, 14h00), `h:mm A` in English. | Confirmed by owner |
| 2026-12-18 | In the public header and footer, the language switch is an outlined two-letter button: **EN** on French pages, **FR** on English pages (`<x-language-switch compact />`). Screen readers hear the full name ("English", "Français"). The sign-in and registration pages keep the full name, "English" / "Français" (owner decision). The account sidebar got the same button the same day, with dark-mode hover and focus colours. | Confirmed by owner |
| 2026-12-18 | WhatsApp address and contact email deferred; they do not block Feature 01. The footer shows neither until they are supplied. The contact email also relates to Feature 07 (inquiries). | Deferred by owner |
| 2026-12-18 | Sunday worship details added to the footer and the contact page from the owner's flyer: every Sunday, 9:00 to 11:30 AM, at Caffucino, 1700 Rue King Ouest, Sherbrooke, QC J1J 2C9. The venue is a public café, so its address is shown; this replaces "footer shows no street address", and private homes are still never given an address. Shown by `<x-sunday-worship />` in the page language ("Chaque dimanche, de 9h00 à 11h30" / "Every Sunday, 9:00 AM to 11:30 AM"). | Supplied by owner; French wording to be reviewed |
| 2026-12-19 | Torn-paper cards (`<x-ui.card torn>`, so every event card) are now torn on all four sides, like the activity boxes on the owner's Christmas flyer; before, only the top and bottom were torn. New `paper-torn-sides` CSS utility, nested around `paper-torn`. | Requested by owner |
| 2026-12-19 | A cross added on top of the winter panorama's spire, in the spire's navy blue, replacing its small top ball. Made a little larger the same day and applied to the full-size file itself, `public/images/watercolor_town_panorama_winter.png`; the WebP files are rebuilt from it (1672 × 673 at full size). | Requested by owner |
| 2026-12-19 | The Christmas panorama was then replaced by the plain winter one (snow, no Christmas decorations), converted as supplied, with no added edge fade (its own soft edges blend into the paper); files renamed `sherbrooke-illustration-winter-{800,1400,1672}.webp`, 93, 221 and 312 KB. Alt text: "Watercolour of Sherbrooke in winter: a river, a bridge, a church and snow-covered trees" / "Aquarelle de Sherbrooke en hiver : une rivière, un pont, une église et des arbres enneigés". | Requested by owner; French alt text to be reviewed |
| 2026-12-19 | Homepage illustration replaced by the winter Christmas panorama (snow, a bridge with Christmas lights, a decorated tree). Cropped to its visible area and converted to WebP in three widths (84, 194 and 283 KB, from a 1.9 MB PNG). The autumn files stay in `public/images/` for a later season. New alt text: "Watercolour of Sherbrooke in winter: a river, a bridge, a church and snow-covered trees" / "Aquarelle de Sherbrooke en hiver : une rivière, un pont, une église et des arbres enneigés". | Requested by owner; French alt text to be reviewed |
| 2026-12-18 | Shared components built (§3.5), in `resources/views/components/ui/`: `<x-ui.button>` (primary sage pill, secondary ink outline, text link; optional icon and arrow), `<x-ui.heading>` (levels 1–4; dark-red line or sage brush underline), `<x-ui.prose>` (body text and links), `<x-ui.card>` (plain or `torn`), `<x-ui.event-card>`, `<x-ui.alert>` (success, error, warning, info), `<x-ui.ellipse>`, `<x-ui.brush-underline>`, `<x-ui.highlight>`, `<x-ui.label>` (letter-spaced words with dots, one highlighted), `<x-ui.tagline>`, `<x-ui.feature-columns>` with `<x-ui.feature-column>` (Heroicons, or `<x-ui.icon-sprout />`), and `<x-ui.illustration-band>`. The torn edge and highlighter are CSS (`paper-torn`, `highlighter` in `resources/css/app.css`). The untranslated-page notice now uses the info banner. Brand-themed form fields move to §3.6 with the account pages, the only place forms appear so far. French alt text for the illustration drafted: "Aquarelle de Sherbrooke : une rivière, un pont, une église et des arbres d’automne" (owner to review). | Built; owner review of the look pending |

---

**End of Feature 01.** Do not start Feature 02 until this design system is reviewed and accepted by the owner.
