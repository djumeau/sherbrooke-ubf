# Rollback

How to undo a bad deploy. Back to [Deployment](DEPLOYMENT.md).

These steps follow the [deployment process](DEPLOYMENT.md) and have not been tested yet. The test is deferred until before Feature 05 or Feature 07 (see the [Feature 00 brief](features/00-project-foundation.md), decision log).

## Before every deploy

- **Database**: before a deploy that includes migrations, export the database in cPanel → **phpMyAdmin** → `mont8773_sherbrookeubf` → **Export** (Quick, SQL), and keep the file on your computer.
- **Media gallery files**: regularly, and with each database export, zip and download `storage/app/private/media` in File Manager. The database and this folder go together: restoring one without the other leaves media without a picture.
- **`vendor/` or `public/build/`**: when replacing either folder, rename the old one (`vendor_old`, `build_old`) in File Manager instead of deleting it. Delete the `_old` folder only once the site has been checked.

## Undoing a deploy

Undo only the part that changed.

### Code

1. On your computer, revert the bad commit and push:
   ```powershell
   git revert <commit>
   git push
   ```
2. In cPanel → **Git Version Control**, click **Update from Remote**.
3. Log in with an Admin account, open **Maintenance** (`/fr/maintenance`), and click **Clear caches**.

`git revert` adds a new commit that undoes the old one, so the history on GitHub and on the server stays in step. Do not rewrite history (`git reset`, force-push): **Update from Remote** may then fail.

### `vendor/` or `public/build/`

1. In File Manager, delete the new folder.
2. Rename `vendor_old` (or `build_old`) back to `vendor` (or `build`).
3. On the **Maintenance** page, click **Clear caches**.

If the code change that needed the new folder is also being undone, revert the code first (see above).

### Database

There is no route for rolling back migrations, so the database is restored from the export taken before the deploy. Anything saved on the site after that export is lost.

1. In phpMyAdmin, open **`mont8773_sherbrookeubf`**. Check the name: the same user can also reach `mont8773_montrealubf`, Montreal UBF's live database.
2. **Check all** tables, then **With selected → Drop**, and confirm.
3. Open **Import**, choose the export file, and click **Import**.
4. Revert the code that added the migrations (see **Code**), so the next deploy does not run them again.
5. On the **Maintenance** page, click **Clear caches**, then load the home page and `/login` to check the site.
