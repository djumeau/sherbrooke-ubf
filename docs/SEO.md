# SEO

What search engines and link previews (Facebook, WhatsApp, …) see. Back to the [README](../README.md).

## Head tags

Every page's `<head>` comes from [layout.blade.php](../resources/views/layout.blade.php) and its class [App\View\Components\Layout](../app/View/Components/Layout.php). A public page sets them through `<x-layouts::public>`:

- `title`: shown as "Page - CBU Sherbrooke" in French, or "Page - Sherbrooke UBF" in English. The home page passes none and shows the site title alone.
- `description`: the page's own text, in `lang/*/pages/<page>.php` (`descriptionLabel`). Tags are stripped and the text is cut to 160 characters. A page with a description also gets the hreflang links and the Open Graph tags.
- `image`: the picture of link previews, as a full address. Pages without one use the Sherbrooke illustration (`images/sherbrooke-illustration-winter-1400.webp`), with its size and its description (`sherbrookeIllustrationAltLabel`) for `og:image:width`, `og:image:height` and `og:image:alt`. A page's own picture gets none of these three tags.
- `noindex`: keeps a page out of search engines. The calendar placeholder has it, and so does every page of the account and login layouts (dashboard, settings, login, register, …).

The layout also writes:

- the canonical address: the page's address without its query string, so `?utm_source=…` links count as the same page. Pages with `noindex` have none;
- the hreflang links: the page in French (`fr-CA`) and English (`en-CA`), also without the query string, and French, the site's default language, as `x-default`;
- `twitter:card` with `summary_large_image`, which many apps (Slack, Discord, iMessage, …) read for large link previews.

## Languages

The address decides the language: `/fr/…` or `/en/…` (see [LOCALIZATION.md](LOCALIZATION.md)). The hreflang links and the sitemap give both versions of each page, so search engines show each visitor the one in their language.

## Sitemap and robots.txt

`/sitemap.xml` ([SitemapController](../app/Http/Controllers/SitemapController.php), [resources/views/sitemap.blade.php](../resources/views/sitemap.blade.php)) lists the public pages in both languages, each with its hreflang addresses. It is built on each request. Pages with `noindex` are not listed.

[public/robots.txt](../public/robots.txt) lets every crawler in and gives the sitemap's address.

## New public page

1. Give it a `descriptionLabel` in `lang/en_CA/pages/<page>.php` and `lang/fr_CA/pages/<page>.php`, passed as `<x-layouts::public :description="…">`.
2. Add its route name to `SitemapController::PAGES`, unless it has `noindex`.
3. When it has a picture of its own for link previews, pass it as `:image="asset('…')"`.

When a placeholder page such as the calendar becomes a real page, remove its `noindex` and add it to the sitemap.

## Not done yet

- **Structured data (JSON-LD):** event dates and places for Google, with the events calendar (Feature 03). The Montreal UBF site has an example in its `seo` component and `Event::structuredData()`.
- **Search Console:** add a Domain property for `sherbrooke.university-bible-fellowship.ca`, verify it with the TXT record Google gives, in cPanel → **Zone Editor** (keep the record afterwards), then submit `https://sherbrooke.university-bible-fellowship.ca/sitemap.xml` under Indexing → Sitemaps.
- **Page speed:** measure with [PageSpeed Insights](https://pagespeed.web.dev). Montreal UBF lets browsers keep images and Vite's files longer through `public/.htaccess`, and preloads its banner image.
