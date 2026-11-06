<?php
/**
 * Site header.
 *
 * @package Dotalix
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#133A3E">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <a class="skip-link" href="<?php echo esc_url( dotalix_anchor( 'main' ) ); ?>">Aller au contenu principal</a>

  <header class="site-header" id="site-header" data-nav-open="false">
    <div class="container site-header__inner">
      <a class="brand" href="<?php echo esc_url( dotalix_anchor( 'top' ) ); ?>" aria-label="Dotalix — retour en haut de page">
        <svg class="brand__mark" viewBox="0 0 79.24 90.48" width="22" height="25" aria-hidden="true">
          <path fill="#FFFFFF" fill-rule="evenodd" d="M71.12,19.46 L49.85,29.56 C51.09,31.24 52.12,33.09 52.92,35.16 C53.18,35.85 53.41,36.55 53.61,37.26 L75.35,26.93 C74.15,24.27 72.74,21.78 71.12,19.46 Z M0,69.35 L0,78.83 L23.52,67.66 L23.52,58.17 L0,69.35 Z M0,46.63 L23.52,35.45 L23.52,25.97 L0,37.14 L0,46.63 Z M39.72,21.84 C41.85,22.69 43.73,23.78 45.42,25.05 L67.28,14.67 C66.95,14.31 66.63,13.96 66.30,13.62 C64.45,11.73 62.45,10.03 60.32,8.49 L35.05,20.49 C36.69,20.81 38.25,21.25 39.72,21.84 Z M48.99,62.17 C48.65,62.58 48.31,62.98 47.94,63.36 C45.74,65.60 43.04,67.36 39.84,68.64 C37.34,69.64 34.57,70.24 31.54,70.46 L0,85.45 L0,90.48 L34.80,90.48 C41.04,90.48 46.86,89.24 52.26,86.76 C57.66,84.28 62.38,80.96 66.42,76.80 C70.46,72.64 73.62,67.82 75.90,62.34 C77.85,57.66 78.96,52.81 79.24,47.80 L48.99,62.17 Z M23.52,51.55 L23.52,42.07 L0,53.24 L0,62.73 L23.52,51.55 Z M54.25,4.75 C53.56,4.40 52.85,4.05 52.14,3.72 C46.74,1.24 40.96,0.00 34.80,0.00 L0,0.00 L0,30.53 L54.25,4.75 Z M79.13,41.23 C78.87,38.27 78.32,35.37 77.46,32.54 L54.64,43.39 C54.68,44.00 54.72,44.61 54.72,45.24 C54.72,48.13 54.35,50.83 53.63,53.35 L79.13,41.23 Z" />
        </svg>
        <span class="brand__name">otalix</span>
      </a>

      <nav class="site-nav" aria-label="Navigation principale">
        <button
          class="nav-toggle"
          type="button"
          aria-expanded="false"
          aria-controls="nav-menu"
          aria-label="Ouvrir le menu"
        >
          <svg class="nav-toggle__icon" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
          </svg>
        </button>
        <ul class="site-nav__list" id="nav-menu" role="list">
          <?php dotalix_nav_menu( 'primary' ); ?>
          <li class="site-nav__actions-mobile">
            <a
              class="btn btn--ghost-light"
              href="<?php echo esc_url( dotalix_app_url() ); ?>"
            >Se connecter</a>
            <a class="btn btn--accent" href="<?php echo esc_url( dotalix_anchor( 'demo' ) ); ?>">
              Demander une démo
              <span class="btn__icon-circle" aria-hidden="true">
                <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
            </a>
          </li>
        </ul>
      </nav>

      <div class="site-header__actions">
        <a
          class="site-header__login"
          href="<?php echo esc_url( dotalix_app_url() ); ?>"
        >Se connecter</a>
        <a class="btn btn--accent" href="<?php echo esc_url( dotalix_anchor( 'demo' ) ); ?>">
          Demander une démo
          <span class="btn__icon-circle" aria-hidden="true">
            <svg viewBox="0 0 16 16" width="12" height="12"><path d="M3.5 8h9M8.5 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
        </a>
      </div>
    </div>
    <div class="scroll-progress" aria-hidden="true">
      <span class="scroll-progress__bar" id="scroll-progress-bar"></span>
    </div>
  </header>

  <main id="main">
