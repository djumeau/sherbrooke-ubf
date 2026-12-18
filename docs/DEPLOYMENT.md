# Deployment

How the live site is updated. Back to the [README](../README.md).

Production runs on HostPapa shared cPanel hosting (PHP 8.5, MySQL 8.4) with no SSH access. The process is the same one used for Montreal UBF; the two sites share no files, database or accounts.

## Updating the site

1. Push to GitHub, then in cPanel → **Git Version Control**, click **Update from Remote**.
2. `vendor/`, `public/build/` and `storage/app/` are not in Git, so upload them through cPanel's File Manager when they change:
   - after a dependency change: run `herd composer install --no-dev --optimize-autoloader`, zip `vendor/`, then run `herd composer install` to restore the dev tools locally;
   - after any CSS/JS or Blade class change: `npm run build`, then zip `public/build/`.
   - Zip with `tar -a -cf name.zip *` from **inside** the folder, and extract the zip **inside** the matching folder on the server.
   - Server folders, under the project root `/home/mont8773/sherbrooke.university-bible-fellowship.ca` (where **Update from Remote** writes the code, next to `artisan` and the production `.env`):

     | Local folder | Server folder |
     |---|---|
     | `vendor/` | `/home/mont8773/sherbrooke.university-bible-fellowship.ca/vendor` |
     | `public/build/` | `/home/mont8773/sherbrooke.university-bible-fellowship.ca/public/build` |
     | `storage/app/` | `/home/mont8773/sherbrooke.university-bible-fellowship.ca/storage/app` |
3. Log in with an Admin account, then visit `/clear-all` to clear Laravel's caches.

Use `herd composer` and `herd php`, not plain `composer` and `php`: Herd runs this site on PHP 8.5 (to match production) while its global default is 8.4.

The production `.env` is not in Git, so **Update from Remote** never touches it. Never upload a local `.env` to the server.

When replacing `vendor/` or `public/build/`, rename the old folder (`vendor_old`, `build_old`) instead of deleting it until the site is checked. To undo a bad deploy, see [ROLLBACK.md](ROLLBACK.md).

## Database changes

Before a deploy that includes migrations, back up the production database (cPanel → **phpMyAdmin** → Export).

Migrations are run through a maintenance route, the same way as for Montreal UBF (see below). Migrations must also work on MySQL 8.4: local development uses PostgreSQL, so avoid engine-specific SQL.

The server creates MySQL tables as MyISAM by default. [config/database.php](../config/database.php) forces InnoDB for the `mysql` connection; tables showing **MyISAM** in phpMyAdmin were created without it.

## Maintenance routes

[routes/web.php](../routes/web.php) has a few helper routes that run Artisan over HTTP, since the server has no shell:

- `/clear-all`: always on, **Admin accounts only** (others get 403); clears caches (`optimize:clear`).
- `/migration-status`: always on, **Admin accounts only** (others get 403); lists migrations as Ran / Pending.
- `/run-migrations`: always on, **Admin accounts only** (others get 403); runs `config:clear`, then `migrate --force`. Back up the database first (see above). It was briefly open without a sign-in check for the first deploy, before any account existed; it became admin-only once the Admin role existed (2026-12-18). An Admin is made with the `promote_site_admin` migration and `ADMIN_EMAIL` in the server's `.env`.

Do not add routes that wipe data (fresh or reset migrations, seeders that replace content) to production.
