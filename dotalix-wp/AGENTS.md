# AGENTS.md — Dotalix WordPress

## Context
- WordPress port of the static landing `../eliorsupply-landing/` (repo `BrahimS/elior-supply-marketing`).
- MAMP local dev. Apache `:8888`, MySQL `:8889` (`127.0.0.1:8889`). Site URL: `https://www.dotalix.fr/`.
- PHP CLI: `/Applications/MAMP/bin/php/php8.4.15/bin/php` (put its `bin/` on `PATH` for Composer scripts).
- GitHub issues are the source of truth (#33–#42, label `wordpress`). One branch/PR per feature, conventional commits.
- Site content is French; code, comments and commits are English.

## Layout (only these paths are versioned, see `.gitignore`)
- `wp-content/themes/dotalix/`: classic theme. `front-page.php` assembles `template-parts/front/*.php` (one file per landing section). `inc/helpers.php` (URLs, menus), `inc/setup.php` (supports, assets), `inc/seo.php` (meta, OG, JSON-LD, GA4, robots).
- `css/style.css` and `js/main.js` are copies of the static landing; keep them in sync and put WP-only styles in `css/wp.css`.
- `wp-content/mu-plugins/dotalix-site.php` + `dotalix-site/includes/`: CPTs `dotalix_temoignage` / `dotalix_faq`, RÃ©glages â Dotalix, REST `dotalix/v1/demo-request`, local mail log, `wp dotalix seed`.
- `wp-content/plugins/dotalix-backup/`: versioned backups (database SQL dump + wp-content zip) from Outils → Sauvegardes, plus one-click restore (confirmation screen → automatic safety snapshot → SQL replay + wp-content mirror sync under `.maintenance`; `dotalix-backups/` is preserved). Archives go to `wp-content/dotalix-backups/` (htaccess-protected, NOT versioned), retention keeps the 10 newest.
- `wp-content/plugins/dotalix-analytics/`: privacy-conscious audience measurement (CNIL style: no cookies, truncated IPs, daily-rotating session ids). Custom tables `wp_dotalix_visits`/`wp_dotalix_pageviews`, heartbeat beacon at REST `dotalix/v1/analytics-hit`, dashboard under the Statistiques menu. Timestamps are consistently site-local (`wp_date`).
- `wp-content/plugins/dotalix-performance/`: static page cache for anonymous visitors (`wp-content/dotalix-cache/`, optional `advanced-cache.php` + `WP_CACHE` early serve), WebP sidecars (`<file>.webp`) for JPEG/PNG attachments with front-end URL rewriting, wp-embed removal. Performances admin menu; settings in option `dotalix_performance`. Any content change flushes the page cache.
- WordPress core, `wp-config.php`, uploads, `vendor/` and `node_modules/` are NOT versioned. Never commit credentials.
- Demo requests are always stored in the backoffice CPT `dotalix_demo_req` before mail sending. In `local` environment, `wp_mail()` is written to `wp-content/dotalix-mail.log` unless FluentSMTP has a non-`default` external provider; `PHP mail()` is not reliable under MAMP.

## Rules
- No page builder. Escape all output (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`), prefix everything with `dotalix`.
- The FAQ/testimonial sections fall back to `*-static.php` when no posts exist.
- Seed must stay idempotent.

## Verification (local only, no GitHub Actions)
- `composer lint`, `composer test`, `npm run test:e2e` (MAMP running).
- `npm run build` (esbuild) regenerates `*.min.css`/`*.min.js` next to the theme sources; they are gitignored and rebuilt by `scripts/package.sh`. The theme serves `.min` files automatically when present — rebuild after editing `css/` or `js/`.
- On macOS 12, recent Playwright versions cannot download their bundled Chromium; use the installed system Chrome (`channel: "chrome"`) in a local Playwright config for local verification.
