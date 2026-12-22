# SEO

What search engines and link previews (Facebook, WhatsApp, …) see. Back to the [README](../README.md).

## Head tags

Every page's `<head>` comes from [layout.blade.php](../resources/views/layout.blade.php) and its class [App\View\Components\Layout](../app/View/Components/Layout.php). A public page sets them through `<x-layouts::public>`:

- `title`: shown as "Page - CBU Sherbrooke" in French, or "Page - Sherbrooke UBF" in English. The home page passes none and shows the site title alone.
- `description`: the page's own text, in `lang/*/pages/<page>.php` (`descriptionLabel`). Tags are stripped and the text is cut to 160 characters. A page with a description also gets the hreflang links and the Open Graph tags.
- `image`: the picture of link previews, as a full address. Pages without one use the Sherbrooke illustration (`images/sherbrooke-illustration-winter-1400.webp`), with its size and its description (`sherbrookeIllustrationAltLabel`) for `og:image:width`, `og:image:height` and `og:image:alt`. A page's own picture gets none of these three tags.
- `structured-data`: schema.org data for search engines, printed as JSON-LD (see [Structured data](#structured-data)). Pages with `noindex` leave it out.
- `noindex`: keeps a page out of search engines. The calendar placeholder has it, and so does every page of the account and login layouts (dashboard, settings, login, register, …).

The layout also writes:

- the canonical address: the page's address without its query string, so `?utm_source=…` links count as the same page. Pages with `noindex` have none;
- the hreflang links: the page in French (`fr-CA`) and English (`en-CA`), also without the query string, and French, the site's default language, as `x-default`;
- `twitter:card` with `summary_large_image`, which many apps (Slack, Discord, iMessage, …) read for large link previews.

## Structured data

[App\Support\StructuredData](../app/Support/StructuredData.php) builds the data; the layout prints it in the `<head>` as `<script type="application/ld+json">`. Text is escaped so it can't end the tag early.

The homepage gives, in its language:

- **WebSite**: the site's name ("CBU Sherbrooke" in French, "Sherbrooke UBF" in English), the other language's name as `alternateName`, and the site's address. Google can show this name in search results instead of the address.
- **Organization**: the same names, the homepage address, the logo of the page language (`favicons/cbu-apple-touch-icon.png` or `favicons/ubf-apple-touch-icon.png`), the home page description, the city (Sherbrooke, QC), and the public pages in `config/ministry.php` (Instagram, WhatsApp) as `sameAs`.

It gives no street or postal code by default: the meeting place (Caffucino, in `config/ministry.php`) is not the ministry's address, and its own address is a private home, published only when the owner decides to. To publish it, add `MINISTRY_ORGANIZATION_STREET_ADDRESS` and `MINISTRY_ORGANIZATION_POSTAL_CODE` to the production `.env` (in quotes), then click **Clear caches**. Never write it in Git. The Rich Results Test then stops warning about the missing `streetAddress` and `postalCode`, which are optional.

Check it with Google's [Rich Results Test](https://search.google.com/test/rich-results) or the [Schema Markup Validator](https://validator.schema.org), on the production address.

## Languages

The address decides the language: `/fr/…` or `/en/…` (see [LOCALIZATION.md](LOCALIZATION.md)). The hreflang links and the sitemap give both versions of each page, so search engines show each visitor the one in their language.

## Sitemap and robots.txt

`/sitemap.xml` ([SitemapController](../app/Http/Controllers/SitemapController.php), [resources/views/sitemap.blade.php](../resources/views/sitemap.blade.php)) lists the public pages (home, contact, privacy policy) in both languages, each with its hreflang addresses. It is built on each request. Pages with `noindex` are not listed.

[public/robots.txt](../public/robots.txt) lets every crawler in and gives the sitemap's address.

## Search Console

[Search Console](https://search.google.com/search-console) has a Domain property for `sherbrooke.university-bible-fellowship.ca`, verified on 2026-12-22 with a TXT record (`google-site-verification=…`) in cPanel → **Zone Editor**, on the `sherbrooke.university-bible-fellowship.ca.` name. Keep that record: removing it ends the verification. It sits next to the subdomain's SPF record (`v=spf1 …`), which the site's mail needs; they are two separate records, and neither may be merged into the other.

The sitemap (`https://sherbrooke.university-bible-fellowship.ca/sitemap.xml`) was submitted on 2026-12-22 under Indexing → Sitemaps. Google reads it again on its own, so a new page added to `SitemapController::PAGES` needs no new submission.

## New public page

1. Give it a `descriptionLabel` in `lang/en_CA/pages/<page>.php` and `lang/fr_CA/pages/<page>.php`, passed as `<x-layouts::public :description="…">`.
2. Add its route name to `SitemapController::PAGES`, unless it has `noindex`. A page whose address differs by language (a localized slug, see [LOCALIZATION.md](LOCALIZATION.md)) is listed under its own word in each language.
3. When it has a picture of its own for link previews, pass it as `:image="asset('…')"`.

When a placeholder page such as the calendar becomes a real page, remove its `noindex` and add it to the sitemap.

## Page speed

Measure with [PageSpeed Insights](https://pagespeed.web.dev), on the production address.

- [public/.htaccess](../public/.htaccess) lets browsers keep images 30 days, and Vite's CSS, JS and fonts (`public/build/assets`) a year. Vite gives those files a new name at each build, so a deploy is picked up at once. An image in `public/images` is not renamed: replaced under the same name, it can show its old version to a returning visitor for up to 30 days, so give a changed image a new file name.
- The same file sends `www.sherbrooke.university-bible-fellowship.ca` to `sherbrooke.university-bible-fellowship.ca` (301), so the site has one address.
- Images are WebP in several widths (`srcset`), and the browser picks the one that fits the screen. The homepage illustration is loaded first (`loading="eager"`, `fetchpriority="high"`, in [illustration-band](../resources/views/components/ui/illustration-band.blade.php)); images further down load when they are scrolled to (`loading="lazy"`).
- The body font is preloaded (`@fonts`), and the server compresses CSS and JS.

The `.htaccess` rules run only on the production server (Apache); Herd serves the local site with nginx, which ignores them.

## Cookies and consent

The site has no cookie banner, and doesn't need one as built. It sets only first-party cookies it needs to work: the session, the form protection against forged requests, and "Remember me" when ticked. Under Law 25 these need no consent, only disclosure, which the privacy policy's "Cookies" item gives. The site calls no outside service: no analytics, maps, videos or social widgets.

A banner, with a "Cookie preferences" link in the footer, becomes necessary as soon as a page loads an outside service: an embedded Google Map (for example of the meeting place), a YouTube or Vimeo video, an analytics service or a social media widget. The outside service must then load only after the visitor accepts, and the privacy policy must name it. The Montreal UBF site has such a banner, because its event pages show Google Maps. A plain link to Google Maps needs no consent.

## Not done yet

- **Event structured data:** event dates and places for Google, with the event pages of the events calendar (Feature 03). Google reads events from a page about each event, so the homepage's hand-written events have none. The Montreal UBF site has an example in `Event::structuredData()`.
