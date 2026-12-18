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
3. Log in with an Admin account, open **Maintenance** in the dashboard sidebar (`/fr/maintenance`), and click **Clear caches** (**Vider les caches**).

Use `herd composer` and `herd php`, not plain `composer` and `php`: Herd runs this site on PHP 8.5 (to match production) while its global default is 8.4.

The production `.env` is not in Git, so **Update from Remote** never touches it. Never upload a local `.env` to the server.

When replacing `vendor/` or `public/build/`, rename the old folder (`vendor_old`, `build_old`) instead of deleting it until the site is checked. To undo a bad deploy, see [ROLLBACK.md](ROLLBACK.md).

## Database changes

Before a deploy that includes migrations, back up the production database (cPanel → **phpMyAdmin** → Export).

Migrations are run from the Maintenance page (see below). Migrations must also work on MySQL 8.4: local development uses PostgreSQL, so avoid engine-specific SQL.

The server creates MySQL tables as MyISAM by default. [config/database.php](../config/database.php) forces InnoDB for the `mysql` connection; tables showing **MyISAM** in phpMyAdmin were created without it.

## Maintenance page

The server has no shell, so Artisan runs from the **Maintenance** page: `/fr/maintenance` or `/en/maintenance`, linked in the dashboard sidebar under **Admin**. Only Admin accounts can open it or use its buttons (others get 403). An Admin is made with the `promote_site_admin` migration and `ADMIN_EMAIL` in the server's `.env`.

- **Clear caches**: runs `optimize:clear`; the page reloads and shows the result.
- **Run migrations**: active only when a migration file has not been run yet; the page then lists the waiting files. It asks for confirmation, then runs `config:clear` and `migrate --force`. Back up the database first (see above). When every migration has run, the button is greyed out with a note that it becomes active once a new migration file is deployed.
- **Migration status**: always shown on the page, listing migrations as Ran / Pending.

The buttons send a form request with a CSRF token, so a link alone cannot run them. They replace the `/clear-all`, `/migration-status` and `/run-migrations` links (2026-12-18), which now return 404. The page is defined in [resources/views/pages/admin/⚡maintenance.blade.php](../resources/views/pages/admin/⚡maintenance.blade.php).

If a deploy breaks the dashboard itself so that the page cannot open, use [ROLLBACK.md](ROLLBACK.md).

Do not add actions or routes that wipe data (fresh or reset migrations, seeders that replace content) to production.
