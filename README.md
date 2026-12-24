# Sherbrooke UBF

House church ministry website for Sherbrooke University Bible Fellowship (Sherbrooke UBF), based in Sherbrooke, QC, and a sister church of Montreal UBF.

This is an independent Laravel application, separate from Montreal UBF's application, database and infrastructure.

- **Canonical address:** https://sherbrooke.university-bible-fellowship.ca
- **Languages:** Canadian French (`fr_CA`, default) and Canadian English (`en_CA`)

## Stack

- Laravel 13, PHP 8.5
- Livewire 4, Flux UI, Tailwind CSS 4, Vite
- Pest for testing
- Database: PostgreSQL locally, MySQL in production

## Documentation

All project documentation lives in [`docs/`](docs/).

- [`docs/features/`](docs/features/) has the feature briefs, implemented one at a time in numerical order.
  - [00 — Project Foundation and Hosting](docs/features/00-project-foundation.md) — accepted
  - [01 — Design System](docs/features/01-design-system.md) — in progress
  - [02 — Homepage](docs/features/02-homepage.md) — draft outline
  - [03 — Events and Calendar](docs/features/03-events-calendar.md) — draft outline
  - [04 — Bible Studies](docs/features/04-bible-studies.md) — draft outline
  - [05 — Media Library](docs/features/05-media-library.md) — media gallery built, owner review pending
  - [06 — Resources](docs/features/06-resources.md) — draft outline
  - [07 — Inquiries and Privacy Notice](docs/features/07-inquiries.md) — draft outline
  - [08 — Admin Dashboard](docs/features/08-admin-dashboard.md) — draft outline
- [`docs/LOCALIZATION.md`](docs/LOCALIZATION.md): French and English pages and text.
- [`docs/SEO.md`](docs/SEO.md): what search engines and link previews see, and the sitemap.
- [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) and [`docs/ROLLBACK.md`](docs/ROLLBACK.md): updating the live site, and undoing a bad deploy.

## Status

Feature 00 (foundation) is accepted, and the site is live with it. Feature 01 (design system) is being implemented. Features 02–08 are draft outlines awaiting the owner's decisions. Deployment instructions are in [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md).

## License

[MIT](LICENSE)
