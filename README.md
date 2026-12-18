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
  - [00 — Project Foundation and Hosting](docs/features/00-project-foundation.md)
- [`docs/LOCALIZATION.md`](docs/LOCALIZATION.md): French and English pages and text.
- [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md) and [`docs/ROLLBACK.md`](docs/ROLLBACK.md): updating the live site, and undoing a bad deploy.

## Status

The project is in the foundation phase. Setup and deployment instructions will be added to `docs/` once Feature 00 is approved and implemented.

## License

[MIT](LICENSE)
