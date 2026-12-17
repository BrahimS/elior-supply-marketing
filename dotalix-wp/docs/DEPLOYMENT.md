# Deployment — localhost → https://dotalix.fr

## 1. Package (local)

```bash
WP="php /path/to/wp-cli.phar" scripts/package.sh   # → build/dotalix-code-<date>.zip + build/dotalix-db-<date>.sql
```

The archive contains `wp-content/themes/dotalix`, `wp-content/mu-plugins/dotalix-site*`, `wp-content/plugins/dotalix-{backup,analytics,performance}` and `wp-content/.htaccess`. The SQL dump has the URLs already rewritten to `https://dotalix.fr` (override with `PROD_URL=`).

## 2. Server

1. PHP ≥ 8.1, MySQL/MariaDB, HTTPS (Let's Encrypt) and an HTTP → HTTPS redirect.
2. Install WordPress fr_FR (`wp core download --locale=fr_FR`) and create a dedicated DB user.
3. `wp-config.php`: new DB credentials, new salts (`wp config shuffle-salts`), `WP_ENVIRONMENT_TYPE` = `production`, `DISALLOW_FILE_EDIT` = `true`, `WP_DEBUG` = `false`.
4. Unzip the archive into `wp-content/`, then import the dump: `wp db import dotalix-db-<date>.sql`. The archive ships a `wp-content/.htaccess` enabling far-future caching and text compression for all assets under `wp-content/` (requires `mod_expires`, `mod_deflate`, `mod_headers` — enabled by default on most hosts).
5. Pretty permalinks: `.htaccess` with `RewriteBase /`, then `wp rewrite flush`. Append the following block to the root `.htaccess` so the HTML document and core assets are also compressed/cached:

```apache
<IfModule mod_deflate.c>
AddOutputFilterByType DEFLATE text/html text/css application/javascript text/javascript image/svg+xml application/json
</IfModule>
<IfModule mod_expires.c>
ExpiresActive On
ExpiresByType text/html "access plus 0 seconds"
</IfModule>
```

## 3. Production settings

- Activate the shipped plugins (`dotalix-backup`, `dotalix-analytics`, `dotalix-performance`), then in **Performances**: enable the page cache + "Cache avancé" (writes `advanced-cache.php` and `WP_CACHE` into `wp-config.php`) and run "Convertir les images en WebP" once.
- `wp option update blog_public 1` (allow indexing).
- Réglages → Dotalix: real GA4 ID (`G-…`), public contact e-mail, demo form recipient.
- SMTP: install an SMTP plugin (e.g. WP Mail SMTP) with an authenticated, SPF/DKIM-aligned sender, then send a test demo request. Outside the `local` environment, `wp_mail()` is no longer redirected to `dotalix-mail.log`.
- Check the canonical URLs, `og:image`, `/wp-sitemap.xml` and `/robots.txt`.
- Complete the legal pages (placeholders between brackets).

## 4. Security checklist

- Enforce HTTPS at the virtual-host level and redirect HTTP before WordPress is reached.
- File permissions: directories `755`, files `644`, `wp-config.php` `600` or `640`; the deployment user must not be the PHP worker user.
- Database user limited to the WordPress database, without `DROP`, `ALTER`, `GRANT` or file privileges.
- Protect the admin account with a unique non-obvious username, a long unique password and two-factor authentication.
- Keep automatic minor core updates enabled; test major core/plugin updates on staging before production.
- Disable directory listing at the web server level and block direct access to sensitive dotfiles.
- Keep the host WAF/rate limiting enabled for `/wp-login.php`, `/xmlrpc.php` and `/wp-json/`.
- Monitor PHP, web-server and WordPress authentication logs; alert on repeated 401/403/429 responses.

## 5. Operations

- Backups: the `dotalix-backup` plugin (Outils → Sauvegardes) creates full archives — SQL dump + `wp-content` zip — in the htaccess-protected `wp-content/dotalix-backups/` directory, keeping the 10 newest. Download them off-server regularly; the archives contain all site data.
- Daily automated copies of the backup directory, kept off-server, with a restore test.
- Core/plugin updates: `wp core update && wp plugin update --all`, after testing on staging.

## 6. Rehearsal on a local staging copy

```bash
mysql -uroot -p -h127.0.0.1 -P8889 -e "CREATE DATABASE dotalix_staging"
wp db export - | mysql -uroot -p -h127.0.0.1 -P8889 dotalix_staging
# point a second WP install (htdocs/dotalix-staging) at dotalix_staging, then:
wp search-replace http://localhost:8888/dotalix http://localhost:8888/dotalix-staging --all-tables
```

Then run `DOTALIX_BASE_URL=http://localhost:8888/dotalix-staging/ npm run test:e2e`.
