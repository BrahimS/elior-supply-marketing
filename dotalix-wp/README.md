# Dotalix — site WordPress (MAMP local)

WordPress port of the static landing `../eliorsupply-landing/`: classic theme `dotalix` plus the mu-plugin `dotalix-site`, no page builder.

- Front end: http://localhost:8888/dotalix/
- Admin: http://localhost:8888/dotalix/wp-admin/
- Issues: #33 → #42 (label `wordpress`)

## Prerequisites

- MAMP running (Apache `:8888`, MySQL `:8889`), PHP CLI `/Applications/MAMP/bin/php/php8.4.17/bin/php`
- WP-CLI, Composer, Node 20+

```bash
export PATH=/Applications/MAMP/bin/php/php8.4.17/bin:$PATH
alias wp="php /path/to/wp-cli.phar"
```

## Installation from scratch

`/Applications/MAMP/htdocs/dotalix` is a symlink to this folder (`dotalix-wp/`).

```bash
# 1. Database (MAMP root user)
/Applications/MAMP/Library/bin/mysql80/bin/mysql -uroot -p -h127.0.0.1 -P8889 \
  -e "CREATE DATABASE dotalix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. WordPress core (not versioned)
wp core download --locale=fr_FR --skip-content
wp config create --dbname=dotalix --dbuser=<user> --dbpass=<password> --dbhost=127.0.0.1:8889 --locale=fr_FR
wp config set WP_ENVIRONMENT_TYPE local
wp core install --url=http://localhost:8888/dotalix --title=Dotalix --admin_user=<admin> --admin_email=<email> --skip-email
wp option update timezone_string Europe/Paris
wp option update blog_public 0
wp rewrite structure '/%postname%/'   # .htaccess: RewriteBase /dotalix/

# 3. Theme + content
wp theme activate dotalix
wp dotalix seed            # idempotent; --force overwrites existing content
```

`wp dotalix seed` creates the Accueil page (static front page), the legal pages, the testimonials, the FAQ and the menus, using `wp-content/mu-plugins/dotalix-site/seed-data.json`.
Then `wp dotalix import-media` imports every theme image into the Media Library (with its alt text) and links the Accueil image fields, including the sharing image, to those attachments. It can be run again safely: already imported images are reused.

## Content editing

| Content | Where |
|---|---|
| All home page sections (texts, buttons, images, cards, KPIs, steps, feature tabs, demo scenes/chapters/transcript, form labels and messages), header, footer, 404 page | Admin → Accueil (one panel per section, repeatable rows, Media Library images; « Rétablir le contenu par défaut » restores the original landing copy) |
| Testimonials | Admin → Témoignages (author = title, quote = content, role/initials/avatar/"pending" = meta box) |
| FAQ (+ FAQPage JSON-LD) | Admin → FAQ (question = title, answer = content, order = "Ordre") |
| Menus | Apparence → Menus (`#section` links work from every page) |
| Contact e-mail, form recipient, GA4 ID | Réglages → Dotalix |
| Legal pages | Pages → Mentions légales / Politique de confidentialité |

## Demo form

`POST /wp-json/dotalix/v1/demo-request` (JSON, same fields as the old `api/contact.php`), protected by a nonce and a honeypot, sent with `wp_mail()` to the configured recipient (default: admin e-mail).
In the `local` environment, e-mails are written to `wp-content/dotalix-mail.log` instead of being sent.

## Quality (local only)

```bash
php composer.phar install && npm install && npx playwright install chromium
composer lint        # PHPCS + WordPress Coding Standards
composer test        # PHPUnit + Brain Monkey
npm run test:e2e     # Playwright (desktop + mobile), MAMP must be running
```

The admin editing test (`e2e/admin.spec.ts`) runs only when `DOTALIX_ADMIN_USER` and `DOTALIX_ADMIN_PASSWORD` are set; it edits the final CTA title, checks the front page, then restores the previous value.

Adding a home field: declare it in `wp-content/mu-plugins/dotalix-site/includes/home-schema/<section>.php` (type, label, default) and read it in the template with `dotalix_home_section( '<section>' )`.

## Deployment

See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
