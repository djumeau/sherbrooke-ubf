# Feature 00 — Project Foundation and Hosting

> **Status:** Draft — owner decisions and hosting details still required  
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

- [ ] Laravel 13 application boots successfully.
- [ ] Required PHP version and extensions are documented.
- [ ] Composer dependencies install successfully using the agreed local workflow.
- [ ] Local PostgreSQL connection works.
- [ ] A clean migration run succeeds on PostgreSQL.
- [ ] Application locale defaults to `fr_CA`.
- [ ] `en_CA` is registered as a supported locale.
- [ ] Environment secrets are excluded from source control.
- [ ] Automated baseline tests pass.

### MySQL compatibility checks

- [ ] Exact production MySQL/MariaDB product and version are recorded.
- [ ] A safe MySQL test method is available.
- [ ] Migrations succeed against the target MySQL version.
- [ ] Any database-specific differences are documented and tested.

### Hosting and deployment checks

- [ ] Production PHP version and required extensions are confirmed.
- [ ] Canonical subdomain and HTTPS are working.
- [ ] Public document root is configured safely.
- [ ] Git and FileZilla responsibilities are documented.
- [ ] Composer dependency deployment method is verified.
- [ ] Production `.env` is protected from overwrite and public access.
- [ ] Production migration/Artisan operation method is verified.
- [ ] Backup and rollback procedures are documented.
- [ ] A deployment can be completed without SSH.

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

- [ ] Operating system: `________________________________`
- [ ] Local PHP version: `________________________________`
- [ ] Composer version: `________________________________`
- [ ] Local Laravel development environment/path: `________________________________`
- [ ] PostgreSQL version: `________________________________`
- [ ] Local project directory: `________________________________`
- [ ] Is local MySQL available for compatibility testing? `Yes / No / To investigate`

### Hosting

- [ ] Hosting provider and plan: `________________________________`
- [ ] Hosting control panel: `________________________________`
- [ ] Production PHP version: `________________________________`
- [ ] Production MySQL/MariaDB product and version: `________________________________`
- [ ] Required PHP extensions confirmed: `Yes / No / To investigate`
- [ ] Sherbrooke subdomain created: `Yes / No`
- [ ] Document root/path: `________________________________`
- [ ] HTTPS certificate available: `Yes / No / To investigate`
- [ ] Storage and writable-directory requirements: `________________________________`

### Git, Composer, and FileZilla

- [ ] Git hosting provider/repository location: `________________________________`
- [ ] Hosting Git integration available: `Yes / No / Unknown`
- [ ] Where Composer is run: `________________________________`
- [ ] How `vendor/` is deployed: `________________________________`
- [ ] FileZilla deployment source and destination paths: `________________________________`
- [ ] How production `.env` is protected: `________________________________`
- [ ] How production migrations are run without SSH: `________________________________`
- [ ] How Laravel cache operations are run without SSH: `________________________________`
- [ ] Backup and rollback method: `________________________________`
- [ ] Reference to the sanitized Montreal UBF deployment steps: `________________________________`

### Localization

- [ ] URL strategy: `Locale prefix / Session or cookie / Other: __________`
- [ ] Behavior when a page translation is missing: `________________________________`
- [ ] Fallback locale for missing interface translation keys: `________________________________`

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
| 2026-12-09 | Hosting workflow must not require SSH; use the established Git and FileZilla approach. | Confirmed at high level; exact steps pending |
| 2026-12-09 | Default locale is `fr_CA`; `en_CA` is also supported. | Confirmed; URL and fallback behavior pending |
| 2026-12-09 | Development proceeds one feature at a time. | Confirmed by owner |

---

**End of Feature 00.** Do not proceed to Feature 01 until this foundation is reviewed and accepted by the owner.
