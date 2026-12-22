# Feature 00 — Project Foundation and Hosting

> **Status:** Accepted by the owner on 2026-12-18. Deferred items are noted in the checklists and the decision log.
> **Feature type:** Technical foundation
> **Implementation rule:** Do not begin application changes until the owner has reviewed this brief, completed the open decisions that affect implementation, and approved the implementation plan.

## 1. Purpose

Establish an independent, maintainable Laravel 13 project for Sherbrooke University Bible Fellowship (Sherbrooke UBF). Configure the project for local development, production hosting, bilingual content, database portability, and the owner's deployment workflow.

This feature covers project and environment foundations only. It does **not** include the public homepage, design system, event calendar, administration dashboard, authentication screens, or content-management features. Those will be specified and implemented separately.

## 2. Confirmed project decisions

The following are owner-confirmed requirements and must not be silently changed:

| Area | Confirmed decision |
|---|---|
| Organization | Sherbrooke UBF is a separate entity from Montreal UBF. |
| Application | Its own independent Laravel 13 installation. |
| Production database | Its own MySQL database on the hosting server. |
| Local database | PostgreSQL on the owner's local machine, managed with pgAdmin 4. |
| Hosting | PHP hosting environment. Exact provider, plan, PHP version, and control-panel capabilities remain to be confirmed. |
| SSH | No SSH access is available. Do not design a workflow that requires SSH. |
| Source/deployment workflow | Git updates and file transfer using FileZilla, following the established Montreal UBF workflow. Confirm the exact steps before implementation. |
| Composer | Must fit the existing no-SSH Git/FileZilla workflow. Do not assume Composer can run on the production host. Confirm where Composer is run and how dependencies are deployed. |
| Domain | `sherbrooke.university-bible-fellowship.ca` is the intended canonical website address. |
| External domain | `sherbrookeubf.org` is intended to redirect to the Sherbrooke subdomain, following the Montreal UBF pattern. Confirm registrar/DNS and redirect configuration separately. |
| Localization | Canadian French (`fr_CA`) is the default language; Canadian English (`en_CA`) is also supported. |
| Framework localization | Use Laravel 13's localization facilities. |
| Development approach | Build incrementally, one approved feature at a time. Do not generate the entire website at once. |
| Administration | The site will eventually have its own administration dashboard for managing website content. Dashboard features are out of scope for this foundation feature. |
| Relationship to Montreal UBF | No shared Laravel installation, database, user accounts, authentication, storage, or application runtime. Reuse development patterns only where appropriate. |

## 3. Independence and separation requirements

Sherbrooke UBF must remain technically independent from Montreal UBF.

- Create a separate Laravel project and deployment location.
- Use a separate production MySQL database and separate database credentials.
- Use a separate local PostgreSQL database and local environment configuration.
- Maintain a separate `.env` file, application key, session configuration, cache configuration, mail configuration, storage, logs, backups, and user accounts.
- Do not connect to or query Montreal UBF's database.
- Do not share authentication sessions, user tables, uploaded files, or private data between the sites.
- Do not introduce cross-site dependencies without the owner's explicit approval.
- Shared visual ideas, coding conventions, or reusable knowledge from Montreal UBF are acceptable; shared infrastructure is not.

## 4. Scope

### Included in this feature

1. Confirm the project starting point and local development environment.
2. Establish environment-specific configuration for local PostgreSQL and production MySQL.
3. Establish the French-first localization baseline.
4. Define safe configuration and secret-management practices.
5. Document the no-SSH Composer, Git, and FileZilla deployment workflow.
6. Identify how production database migrations and other required Laravel commands can be run without SSH.
7. Define basic verification, backup, rollback, and release checks appropriate to the hosting capabilities.
8. Record unresolved hosting and deployment constraints before implementation.

### Explicitly out of scope

- Public-facing pages or homepage implementation.
- Brand styles, fonts, paper textures, shared UI components, or responsive page layouts.
- Events, calendar, Bible studies, resources, inquiries, or media-library features.
- Admin dashboard, roles, permissions, or user-management screens.
- Production data migration from Montreal UBF.
- Automatic deployment pipelines or hosting features not confirmed as available.
- Any public web route that executes arbitrary Artisan commands or exposes deployment credentials.

## 5. Environment and configuration requirements

### 5.1 Local development

- Use the owner's local Laravel development setup. Confirm the exact PHP version, Composer version, web server/runtime, and project path before setup.
- Configure the local database connection for PostgreSQL.
- Manage the local PostgreSQL database using pgAdmin 4.
- Keep local credentials in the local `.env` file; never commit that file.
- Confirm required PHP extensions for Laravel 13 and the selected application dependencies.
- Document the commands the owner can run locally, including dependency installation, application-key generation for a new environment, cache clearing, and test execution.

### 5.2 Production

- Configure the production database connection for MySQL using credentials supplied by the owner/hosting provider.
- Confirm the exact MySQL or MariaDB product and version supported by the host; do not assume compatibility based only on the label “MySQL”.
- Confirm the host's PHP version and required extensions satisfy Laravel 13 and all selected dependencies.
- Keep production secrets in the hosting environment's protected configuration or production `.env` file. Never commit or overwrite production secrets during deployment.
- Ensure `APP_DEBUG=false` and an appropriate production `APP_ENV` value before public launch.
- Ensure the web server's document root points to Laravel's `public` directory, or document the host-approved equivalent if the hosting layout requires a different arrangement.
- Do not expose `.env`, source files, logs, backups, private uploads, or Composer files through the public web root.

### 5.3 Environment-specific settings

Use Laravel's environment configuration rather than hardcoding environment-specific values. At minimum, document and configure as applicable:

- `APP_ENV`, `APP_DEBUG`, `APP_URL`, and `APP_KEY`.
- Database connection, host, port, database name, username, and password.
- Session, cache, and filesystem settings.
- Mail transport and sender details, when mail is configured in a later feature.
- Logging configuration.
- Default locale and fallback locale.

Never include real secrets in this feature brief, source control, screenshots, or generated documentation.

## 6. Database portability: PostgreSQL locally and MySQL in production

The application must work with PostgreSQL in the local development environment and MySQL in production.

- Use Laravel's database abstractions, Eloquent, and portable query-builder operations wherever practical.
- Use migrations that are compatible with both database engines.
- Avoid engine-specific raw SQL, operators, functions, column definitions, and migration assumptions unless the owner approves a documented exception.
- Pay particular attention to JSON column behavior, boolean values, date/time handling, text and string limits, indexes, unique constraints, foreign keys, nullable columns, case sensitivity/collations, and reserved identifiers.
- Do not assume a migration passing on PostgreSQL proves it will pass on production MySQL.
- Before deploying a schema change, verify that the migration and relevant queries work against the MySQL version used by the host. If the local environment cannot run MySQL, agree on a safe MySQL test/staging method before the first production migration.
- Keep production data separate from local development data. Never copy production personal data to a local machine unless the owner explicitly authorizes it and an appropriate privacy-safe process is agreed.
- Define a database backup and restore procedure before applying production migrations that could affect existing data.

**Open decision:** Will the owner be able to run a local MySQL test instance, or must MySQL compatibility be verified through a separate staging database or another approved method?

## 7. Localization baseline

The site must support:

- Canadian French: `fr_CA` — default locale.
- Canadian English: `en_CA` — secondary locale.

Requirements:

- Configure Laravel's application locale to `fr_CA` by default.
- Configure the supported locale list centrally; do not scatter locale codes throughout controllers and views.
- Use Laravel localization files and conventions for interface strings.
- Keep user-facing strings out of hardcoded templates where they should be translatable.
- Ensure locale switching preserves the current page when a translation exists, subject to the URL strategy approved by the owner.
- Ensure dates, times, and number formatting are appropriate for the selected locale and the site's Canadian context.
- Do not automatically publish machine-translated ministry, theological, or event content without owner review.
- Plan for content records to have French and English versions when later content-management features are designed.

**Open decisions:**

1. Should the locale be represented in the URL (for example, `/fr/...` and `/en/...`), or should the site use another approved strategy?
2. If a page has not yet been translated, should the site show the available language with a notice, hide the language switch for that page, or use another behavior?
3. What should Laravel's fallback locale be for missing interface translation keys? The default visitor locale remains `fr_CA`; fallback-key behavior is a separate decision.

## 8. Domain and URL configuration

Intended canonical address:

- `https://sherbrooke.university-bible-fellowship.ca`

Intended redirect:

- `https://sherbrookeubf.org` → `https://sherbrooke.university-bible-fellowship.ca`

Requirements:

- Configure `APP_URL` to the canonical HTTPS address in production.
- Confirm HTTPS certificate availability for the subdomain and redirect domain.
- Confirm whether the redirect should preserve paths and query strings.
- Avoid duplicate indexing of the same site under multiple hostnames; use one canonical host and configure redirects accordingly.
- Do not modify DNS, registrar settings, or domain redirects without the owner's approval and access to the relevant service.

## 9. Composer, Git, and FileZilla deployment constraints

The owner has no SSH access. Deployment must not depend on SSH commands or a shell session on the production server.

The expected workflow uses Git updates and FileZilla file transfer, consistent with the existing Montreal UBF process. The exact working process must be documented from the owner's current setup rather than guessed.

Before implementation, confirm:

- Where the Git repository is hosted and how updates are obtained.
- Whether the hosting control panel provides Git Version Control and what operations it supports.
- Whether FileZilla is used to upload the whole release, selected changed files, or only files not managed by Git.
- Where Composer is executed (local computer, hosting control panel feature, or another approved environment).
- How the `vendor/` directory is generated and transferred if Composer cannot run on the host.
- How production `.env` and other host-specific files are protected from accidental overwrite.
- How public assets are built and deployed if the selected frontend stack requires a build step.
- How storage permissions and Laravel's public storage link are handled without SSH.
- How the owner can run or apply production migrations and required cache operations without SSH.
- What backup and rollback steps are available through the hosting control panel and FileZilla.

Important safeguards:

- Do not assume `composer install` can be executed on production.
- Do not assume a Git update automatically installs dependencies or runs Laravel commands.
- Do not commit `.env`, production credentials, user uploads, logs, backups, or generated secrets.
- Do not delete or overwrite production user uploads during code deployment.
- Do not create an unauthenticated or publicly accessible Artisan/deployment endpoint as a workaround for missing SSH.
- Do not run destructive migrations or clear production data as part of a deployment script.
- Document the exact release procedure and obtain owner approval before the first production deployment.

**Open decision:** The owner should provide or describe the working Montreal UBF deployment procedure, with secrets and private details removed, so the Sherbrooke procedure can follow the same proven approach while remaining independent.

## 10. Production migrations and Artisan operations without SSH

Laravel deployments may require database migrations, cache operations, storage setup, and other Artisan commands. Because SSH is unavailable, the project must identify an approved way to perform each required operation.

- First investigate the hosting control panel's supported capabilities and the owner's existing Montreal UBF procedure.
- Prefer a hosting-provider-supported method that does not expose privileged operations publicly.
- If no safe supported method exists for a required operation, stop and present the limitation and alternatives to the owner before implementation or deployment.
- Do not build a general-purpose browser-based Artisan runner.
- Do not place credentials or privileged command parameters in URLs.
- Do not run migrations automatically on every public request.
- Back up the production database before applying migrations that could alter or remove existing data.
- Keep migrations small, reviewed, and reversible where practical. Explain any migration that cannot be safely rolled back.

A production migration method is a release prerequisite, not an assumption.

## 11. Security and operational baseline

- Keep `.env` and all credentials out of Git.
- Use a unique application key for Sherbrooke UBF; do not reuse Montreal UBF's key.
- Use HTTPS in production.
- Disable debug output in production.
- Keep Laravel, PHP dependencies, and frontend dependencies on supported versions and update them deliberately.
- Restrict file permissions according to the hosting provider's recommendations; do not use world-writable permissions as a shortcut.
- Ensure only intended directories are writable by the application.
- Keep logs and backups inaccessible from the public web.
- Configure CSRF protection and secure session-cookie settings when user-facing forms and authentication are implemented.
- Do not create admin accounts with hardcoded passwords or credentials in seeders intended for production.
- Establish database and file backup procedures before storing real ministry content or personal information.
- Record how errors are monitored and how the owner can access logs through the hosting control panel.

Authentication, role design, content permissions, analytics, privacy notices, and upload validation will be specified in their own feature briefs.

## 12. Testing and verification

Before this foundation feature is considered complete, verify the following to the extent the environments are available:

### Local checks

- [x] Laravel 13 application boots successfully.
- [x] Required PHP version and extensions are documented.
- [x] Composer dependencies install successfully using the agreed local workflow.
- [x] Local PostgreSQL connection works.
- [x] A clean migration run succeeds on PostgreSQL.
- [x] Application locale defaults to `fr_CA`.
- [x] `en_CA` is registered as a supported locale.
- [x] Environment secrets are excluded from source control.
- [x] Automated baseline tests pass.

### MySQL compatibility checks

- [x] Exact production MySQL/MariaDB product and version are recorded.
- [ ] A safe MySQL test method is available. Deferred: no local MySQL; migrations are checked on production after a phpMyAdmin backup (see docs/ROLLBACK.md).
- [x] Migrations succeed against the target MySQL version.
- [x] Any database-specific differences are documented and tested. The host defaults to MyISAM; `config/database.php` forces InnoDB (docs/DEPLOYMENT.md).

### Hosting and deployment checks

- [x] Production PHP version and required extensions are confirmed.
- [x] Canonical subdomain and HTTPS are working.
- [x] Public document root is configured safely.
- [x] Git and FileZilla responsibilities are documented.
- [x] Composer dependency deployment method is verified.
- [x] Production `.env` is protected from overwrite and public access.
- [x] Production migration/Artisan operation method is verified.
- [x] Backup and rollback procedures are documented.
- [x] A deployment can be completed without SSH.

## 13. Acceptance criteria

This feature is complete only when:

1. The owner has approved the hosting and local-environment decisions.
2. A separate Sherbrooke UBF Laravel 13 project is configured without dependencies on Montreal UBF's application or database.
3. Local PostgreSQL configuration works.
4. Production MySQL configuration is documented and verified against the host's actual database version.
5. French (`fr_CA`) is the default locale and English (`en_CA`) is configured as a supported locale.
6. The no-SSH Composer, Git, and FileZilla workflow is documented and has been tested in an approved deployment environment.
7. A safe production migration method is documented and verified.
8. Production secrets, application files, uploads, logs, and backups are protected appropriately.
9. The owner has reviewed and approved the foundation before the next feature begins.

## 14. Owner completion checklist

Fill in the known details before asking Claude Code to implement this feature.

### Local machine

- [x] Operating system: `Windows-11-10.0.26300-SP0`
- [x] Local PHP version: `8.5.14` — Herd site isolated to PHP 8.5 to match production (Herd's global default stays 8.4 for other sites). Run CLI commands in this project with `herd php artisan …` and `herd composer …`; plain `php`/`composer` use 8.4.
- [x] Composer version: `2.9.5`
- [x] Local Laravel development environment/path: Laravel Herd, `http://sherbrooke-ubf.test`, `C:\Users\djume\Herd\sherbrooke-ubf`
- [x] PostgreSQL version: `18.4` (database `sherbrooke_ubf`; connection and initial migrations verified)
- [x] Local project directory: `C:\Users\djume\Herd\sherbrooke-ubf`
- [x] Is local MySQL available for compatibility testing? `No`

### Hosting

- [x] Hosting provider and plan: `HostPapa.ca`
- [x] Hosting control panel: `cPanel`
- [x] Production PHP version: `8.5` (cPanel PHP Selector)
- [x] Production MySQL/MariaDB product and version: `8.4.13-cll-lve - MySQL Community Server - GPL`
- [x] Required PHP extensions confirmed: `Yes` — all extensions required by the locked dependencies are enabled (ctype, date, dom, fileinfo, filter, hash, iconv, json, libxml, mbstring, openssl, pcre, session, tokenizer), plus pdo, intl, bcmath, gd, zip and opcache. The MySQL drivers are `nd_pdo_mysql` / `nd_mysqli`; leave `pdo_mysql` / `mysqli` unchecked, as enabling both variants conflicts.
- [x] Sherbrooke subdomain created: `Yes`
- [x] Document root/path: `/home/mont8773/sherbrooke.university-bible-fellowship.ca/public` (Laravel project root, holding `artisan` and the production `.env`: `/home/mont8773/sherbrooke.university-bible-fellowship.ca`)
- [x] HTTPS certificate available: `Yes`
- [ ] Storage and writable-directory requirements: `storage/app/` uploaded via File Manager (not in Git). Writable permissions and the public storage link are deferred until a feature adds file uploads.

### Git, Composer, and FileZilla

- [x] Git hosting provider/repository location: `https://github.com/djumeau/sherbrooke-ubf`
- [x] Hosting Git integration available: `Yes`
- [x] Where Composer is run: `Local`
- [x] How `vendor/` is deployed: `zip`
- [x] FileZilla deployment source and destination paths: Code via cPanel Git Version Control (**Update from Remote**); `vendor/`, `public/build/` and `storage/app/` zipped locally and extracted inside the matching server folder with cPanel File Manager. Exact server paths, under the project root `/home/mont8773/sherbrooke.university-bible-fellowship.ca` (the cPanel Git clone): `vendor/` → `…/vendor`, `public/build/` → `…/public/build`, `storage/app/` → `…/storage/app`.
- [x] How production `.env` is protected: Not in Git, so **Update from Remote** never overwrites it; never uploaded from local.
- [x] How production migrations are run without SSH: Same as Montreal UBF — a sign-in-only `/run-migrations` route, uncommented for the one deploy that needs it, then commented out again. For the first deploy only, the route has no sign-in check (no user exists yet) and is commented out right after; once roles exist it will be Admin-only (owner decision). **Superseded 2026-12-18:** the route became always on and Admin-only, then was replaced the same day by the **Run migrations** button on the Admin-only Maintenance page (`/fr/maintenance`; see the decision log).
- [x] How Laravel cache operations are run without SSH: **Clear caches** button on the Admin-only Maintenance page (`/fr/maintenance`, `optimize:clear`), after each deploy. It replaced the `/clear-all` link on 2026-12-18 (see the decision log).
- [x] Backup and rollback method: **Backup**: export `mont8773_sherbrookeubf` via cPanel phpMyAdmin (Export) before any deploy with migrations; when replacing `vendor/` or `public/build/`, rename the old folder (`vendor_old`, `build_old`) instead of deleting it until the site is checked. **Rollback**: code — `git revert` the bad commit locally, push, then **Update from Remote**; `vendor/` or `public/build/` — delete the new folder and rename the `_old` one back; database — restore the export via phpMyAdmin (drop the tables, then Import), since there is no rollback-migration route. Steps in [docs/ROLLBACK.md](../ROLLBACK.md). Not yet tested: the test is **deferred** (owner decision, 2026-12-18) until before the site stores real content or personal information (Feature 05, uploads, or Feature 07, inquiries). Test the database restore on a scratch database, never the live one.
- [x] Reference to the sanitized Montreal UBF deployment steps: [docs/DEPLOYMENT.md](../DEPLOYMENT.md) (adapted for Sherbrooke UBF)

### Localization

- [x] URL strategy: `Locale prefix`
- [x] Behavior when a page translation is missing: Show the available language with a short notice that the page is not yet available in the requested language.
- [x] Fallback locale for missing interface translation keys: `fr_CA`

## 15. Questions Claude Code must ask before implementation

If the owner has not completed the relevant fields above, ask only the questions needed for the next implementation step. Do not overwhelm the owner with unrelated questions.

At minimum, resolve these blockers before a production-ready foundation is claimed:

1. What PHP version and required extensions does the hosting plan provide?
2. What exact MySQL/MariaDB version is available in production?
3. How is Composer currently run and how are its dependencies deployed for Montreal UBF?
4. How are production migrations and required Artisan operations performed without SSH?
5. What is the actual Git and FileZilla release sequence?
6. How will MySQL compatibility be tested when local development uses PostgreSQL?
7. What URL strategy should be used for French and English pages?

## 16. Claude Code implementation instructions

When asked to work on this feature:

1. Read the root `CLAUDE.md` and this entire feature brief.
2. Inspect the existing project before changing files. Do not assume the repository is empty or that a new Laravel installation is required.
3. Report the current state, blockers, and any mismatch between the repository and this brief.
4. Ask for missing information that blocks a safe implementation. Do not invent hosting capabilities, credentials, paths, versions, or deployment steps.
5. Propose a small, ordered implementation plan and identify every file/configuration area that will change.
6. Wait for owner approval before making changes.
7. Implement only the approved foundation scope. Do not start the homepage, design system, events, or dashboard.
8. Add/update concise setup and deployment documentation and relevant tests.
9. Never request or print passwords, API keys, private keys, or the contents of a real `.env` file. Ask for redacted configuration details only.
10. Report what was changed, commands the owner must run locally, what remains unverified, and what requires hosting-panel/FileZilla action.
11. Update this brief's status and decision log only after the owner confirms the work is accepted.

## 17. Decision log

| Date | Decision | Status / notes |
|---|---|---|
| 2026-12-09 | Sherbrooke UBF will have an independent Laravel 13 installation and database, separate from Montreal UBF. | Confirmed by owner |
| 2026-12-09 | Production database is MySQL; local development database is PostgreSQL managed with pgAdmin 4. | Confirmed by owner |
| 2026-12-09 | Hosting workflow must not require SSH; use the established Git and FileZilla approach. | Confirmed; steps documented in docs/DEPLOYMENT.md and docs/ROLLBACK.md |
| 2026-12-09 | Default locale is `fr_CA`; `en_CA` is also supported. | Confirmed; URL and fallback behavior decided 2026-12-17 (see below) |
| 2026-12-09 | Development proceeds one feature at a time. | Confirmed by owner |
| 2026-12-17 | Production keeps using the existing MySQL user `mont8773_djumeau` (which also has access to the Montreal UBF database) instead of a dedicated Sherbrooke user. | Deferred by owner; exception to §3 "separate database credentials". Switch later by creating a dedicated user with privileges on `mont8773_sherbrookeubf` only and updating `DB_USERNAME`/`DB_PASSWORD` in the production `.env`; no code change needed. |
| 2026-12-17 | Locale URL strategy: every page is prefixed (`/fr/...`, `/en/...`), including Fortify's account pages. A page missing a translation shows the available language with a notice; the fallback locale for missing interface strings is `fr_CA`. | Confirmed by owner; implemented (see docs/LOCALIZATION.md) |
| 2026-12-17 | Production migrations run through the Montreal UBF-style `/run-migrations` route, kept commented out between uses. It has no sign-in check because it was needed before any user existed; it will be restricted to Admin users once roles exist. | Confirmed by owner; exception to §9/§10 "no unauthenticated Artisan endpoint" |
| 2026-12-18 | The French interface translations (`lang/fr_CA.json`, `lang/fr_CA/`) were drafted by Claude Code. | Accepted with the foundation; owner review of the wording still to do |
| 2026-12-18 | Feature 00 accepted. Deferred: a safe MySQL test method (migrations are checked on production after a phpMyAdmin backup), and storage permissions and the public storage link (until a feature adds uploads). | Accepted by owner |
| 2026-12-18 | Roles exist: Guest, Member, Leader and Admin (`App\Enums\UserRole`, `users.role`); only Admin grants anything so far. New accounts are Guests (owner decision, 2026-12-18; at first they were Members); the role cannot be set through any form. The owner was made Admin on production by the `promote_site_admin` migration, which reads `ADMIN_EMAIL` from the server's `.env` so the address stays out of Git. `/run-migrations` is now always on and Admin-only (others get 403), replacing the commented-out route of 2026-12-17 and closing its exception to §9/§10. | Confirmed by owner; roles were out of scope in §3 and were added at the owner's request, outside a feature brief |
| 2026-12-18 | `/clear-all` and `/migration-status` are now Admin-only like `/run-migrations` (others get 403). Registration is open (closed on 2026-12-22, see below), so any visitor could create a Guest account and clear the production caches or read the migration list. All three routes share one gate, `use-maintenance-routes`, applied to the whole maintenance group. | Confirmed by owner |
| 2026-12-18 | `.env.example` now matches §5.1: `APP_NAME="Sherbrooke UBF"`, `APP_URL=http://sherbrooke-ubf.test`, and PostgreSQL placeholders (`pgsql`, `127.0.0.1:5432`, database `sherbrooke_ubf`, no password) instead of the starter kit's SQLite. The GitHub tests workflow sets `DB_CONNECTION=sqlite` for its setup step, since CI has no PostgreSQL server; the tests themselves still use in-memory SQLite (`phpunit.xml`). Existing local and production `.env` files are not affected. | Confirmed by owner |
| 2026-12-18 | Server paths for the File Manager uploads recorded in §14 and docs/DEPLOYMENT.md: `vendor/`, `public/build/` and `storage/app/` go to the same folders under the project root `/home/mont8773/sherbrooke.university-bible-fellowship.ca`. | Confirmed by owner in cPanel File Manager |
| 2026-12-18 | The maintenance links (`/clear-all`, `/migration-status`, `/run-migrations`) are replaced by an Admin-only **Maintenance** page (`/fr/maintenance`, `/en/maintenance`, linked in the dashboard sidebar): **Clear caches** and **Run migrations** buttons (the latter asks for confirmation), and the migration status shown on the page. The buttons are Livewire actions (POST with a CSRF token) and check the `use-maintenance-routes` gate themselves, so a link opened by an Admin can no longer run them. The old links return 404. Steps updated in docs/DEPLOYMENT.md and docs/ROLLBACK.md. | Confirmed by owner |
| 2026-12-18 | **Run migrations** is active only when a migration file has not been run; the page lists the waiting files. Otherwise it is disabled, with a note that it becomes active once a new migration file is deployed. The action also refuses to run when nothing is pending. | Confirmed by owner |
| 2026-12-18 | The one-time rollback test (docs/ROLLBACK.md) is deferred. Do it before Feature 05 (uploads) or Feature 07 (inquiries), whichever comes first: swap a copy of `public/build` in File Manager, and restore a phpMyAdmin export into a scratch database (cPanel → MySQL Databases), never into `mont8773_sherbrookeubf`. | Deferred by owner |
| 2026-12-22 | **Public registration is closed.** Only an Admin creates accounts: from a registration request on the contact form (Feature 07 §4) or on the Users page (Feature 08 §4). Fortify's registration feature is off in `config/fortify.php`, `/fr/register` returns 404, and the sign-in page has no "Sign up" link. New users choose their own password from an email; none is ever sent. The `promote_site_admin` migration needs an existing account, so on a new site created the same way, the first Admin needs another way in. | Decided by owner; done |

---

**End of Feature 00.** Do not proceed to Feature 01 until this foundation is reviewed and accepted by the owner.
