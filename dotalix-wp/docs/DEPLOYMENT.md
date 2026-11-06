# Deployment — localhost → https://dotalix.fr

## 1. Package (local)

```bash
WP="php /path/to/wp-cli.phar" scripts/package.sh   # → build/dotalix-code-<date>.zip + build/dotalix-db-<date>.sql
```

The archive contains `wp-content/themes/dotalix` and `wp-content/mu-plugins/dotalix-site*`. The SQL dump has the URLs already rewritten to `https://dotalix.fr` (override with `PROD_URL=`).

## 2. Server

1. PHP ≥ 8.1, MySQL/MariaDB, HTTPS (Let's Encrypt) and an HTTP → HTTPS redirect.
2. Install WordPress fr_FR (`wp core download --locale=fr_FR`) and create a dedicated DB user.
3. `wp-config.php`: new DB credentials, new salts (`wp config shuffle-salts`), `WP_ENVIRONMENT_TYPE` = `production`, `DISALLOW_FILE_EDIT` = `true`, `WP_DEBUG` = `false`.
4. Unzip the archive into `wp-content/`, then import the dump: `wp db import dotalix-db-<date>.sql`.
5. Pretty permalinks: `.htaccess` with `RewriteBase /`, then `wp rewrite flush`.

## 3. Production settings

- `wp option update blog_public 1` (allow indexing).
- Réglages → Dotalix: real GA4 ID (`G-…`), public contact e-mail, demo form recipient.
- SMTP: install an SMTP plugin (e.g. WP Mail SMTP) with an authenticated, SPF/DKIM-aligned sender, then send a test demo request. Outside the `local` environment, `wp_mail()` is no longer redirected to `dotalix-mail.log`.
- Check the canonical URLs, `og:image`, `/wp-sitemap.xml` and `/robots.txt`.
- Complete the legal pages (placeholders between brackets).

## 4. Operations

- Daily DB backups plus a weekly `wp-content` backup, kept off-server.
- Core/plugin updates: `wp core update && wp plugin update --all`, after testing on staging.

## 5. Rehearsal on a local staging copy

```bash
mysql -uroot -p -h127.0.0.1 -P8889 -e "CREATE DATABASE dotalix_staging"
wp db export - | mysql -uroot -p -h127.0.0.1 -P8889 dotalix_staging
# point a second WP install (htdocs/dotalix-staging) at dotalix_staging, then:
wp search-replace http://localhost:8888/dotalix http://localhost:8888/dotalix-staging --all-tables
```

Then run `DOTALIX_BASE_URL=http://localhost:8888/dotalix-staging/ npm run test:e2e`.
