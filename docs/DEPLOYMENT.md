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

**Never replace `storage/app/` on the server.** `storage/app/private/media` holds the media gallery's files, which exist nowhere else. Its folder must be writable, and PHP needs the GD extension with WebP support, and `upload_max_filesize` and `post_max_size` of at least 8M (cPanel → **Select PHP Version**).

## Database changes

Before a deploy that includes migrations, back up the production database (cPanel → **phpMyAdmin** → Export).

Migrations are run from the Maintenance page (see below). Migrations must also work on MySQL 8.4: local development uses PostgreSQL, so avoid engine-specific SQL.

The server creates MySQL tables as MyISAM by default. [config/database.php](../config/database.php) forces InnoDB for the `mysql` connection; tables showing **MyISAM** in phpMyAdmin were created without it.

## Email

HostPapa blocks outgoing connections to outside mail servers: sending through `smtp.gmail.com` fails with `Connection refused`. Production therefore sends through a mailbox in the same cPanel account, `admin@sherbrooke.university-bible-fellowship.ca` (cPanel → **Email Accounts**; its server and port are under **Connect Devices**). Montreal UBF does the same with its own mailbox. Local development can still send through Gmail.

The mail lines in the production `.env` (each line once only):

```
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=sherbrooke.university-bible-fellowship.ca
MAIL_PORT=465
MAIL_USERNAME=admin@sherbrooke.university-bible-fellowship.ca
MAIL_PASSWORD="<the mailbox password>"
MAIL_FROM_ADDRESS="admin@sherbrooke.university-bible-fellowship.ca"
MAIL_FROM_NAME="${APP_NAME}"
```

- Put the password in quotes. A value with spaces or `#` and no quotes stops the whole site from loading (500 on every page).
- `MAIL_SCHEME` takes `null`, `smtp` or `smtps`. `tls` is not a valid value, and every send then fails.
- After changing `.env`, click **Clear caches** on the Maintenance page.

The address that receives a copy of each new inquiry is set on the dashboard, not in `.env` (see [Feature 07](features/07-inquiries.md)). It is `sherbrookeubf@gmail.com`. When it is empty, copies go to `MAIL_FROM_ADDRESS`.

The DKIM and DMARC records that keep the site's mail out of spam were added on 2026-12-22 with cPanel → **Email Deliverability** → **Repair** on the `sherbrooke.university-bible-fellowship.ca` row. The domain's DNS is managed by HostPapa.

Mail errors don't show on the page: the contact form and the inbox log them and carry on. The cause is in `storage/logs/laravel.log`, under the newest `production.ERROR` entry:

| Error contains | Cause |
|---|---|
| `"tls" scheme is not supported` | `MAIL_SCHEME` has a wrong value |
| `Connection refused` or `timed out` | the host blocks the mail server: use the cPanel mailbox |
| `Expected response code 235` or `Username and Password not accepted` | wrong username or password |

## Maintenance page

The server has no shell, so Artisan runs from the **Maintenance** page: `/fr/maintenance` or `/en/maintenance`, linked in the dashboard sidebar under **Admin**. Only Admin accounts can open it or use its buttons (others get 403). An Admin is made with the `promote_site_admin` migration and `ADMIN_EMAIL` in the server's `.env`.

- **Clear caches**: runs `optimize:clear`; the page reloads and shows the result.
- **Run migrations**: active only when a migration file has not been run yet; the page then lists the waiting files. It asks for confirmation, then runs `config:clear` and `migrate --force`. Back up the database first (see above). When every migration has run, the button is greyed out with a note that it becomes active once a new migration file is deployed.
- **Site features**: a table of the site's features, from [config/site-features.php](../config/site-features.php) (names and descriptions in `lang/*/pages/admin/maintenance.php`, `featureListLabel`), with **Download (Word)** for a `.docx` copy in the page language. Add a feature to that file when it is planned or built.
- **Privacy policy flag**: a live feature that handles personal data (`personal_data`) and went live after the privacy policy's date (`privacy_policy_updated` in the same file, also shown at the top of the policy page) is marked **Update needed**, with a warning on the page and a badge on the sidebar's Maintenance link. It clears once the policy text is updated together with its date, or once the feature gets a `privacy_reviewed` date because the policy needed no change.
- **Migration status**: always shown on the page, listing migrations as Ran / Pending.

The buttons send a form request with a CSRF token, so a link alone cannot run them. They replace the `/clear-all`, `/migration-status` and `/run-migrations` links (2026-12-18), which now return 404. The page is defined in [resources/views/pages/admin/⚡maintenance.blade.php](../resources/views/pages/admin/⚡maintenance.blade.php).

If a deploy breaks the dashboard itself so that the page cannot open, use [ROLLBACK.md](ROLLBACK.md).

Do not add actions or routes that wipe data (fresh or reset migrations, seeders that replace content) to production.
