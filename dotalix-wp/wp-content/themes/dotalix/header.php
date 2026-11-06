<?php
/**
 * Site header (texts editable in Accueil → 13. En-tête & pied de page).
 *
 * @package Dotalix
 */

$dotalix_site = dotalix_home_section( 'site' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#133A3E">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <a class="skip-link" href="<?php echo esc_url( dotalix_anchor( 'main' ) ); ?>"><?php echo esc_html( $dotalix_site['skip_link'] ); ?></a>

  <header class="site-header" id="site-header" data-nav-open="false">
    <div class="container site-header__inner">
      <a class="brand" href="<?php echo esc_url( dotalix_anchor( 'top' ) ); ?>" aria-label="<?php esc_attr_e( 'Dotalix — retour en haut de page', 'dotalix' ); ?>">
        <?php dotalix_the_icon( 'header-1' ); ?>
        <span class="brand__name">otalix</span>
      </a>

      <nav class="site-nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'dotalix' ); ?>">
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-menu" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'dotalix' ); ?>">
          <?php dotalix_the_icon( 'header-2' ); ?>
        </button>
        <ul class="site-nav__list" id="nav-menu" role="list">
          <?php dotalix_nav_menu( 'primary' ); ?>
          <li class="site-nav__actions-mobile">
            <a class="btn btn--ghost-light" href="<?php echo esc_url( dotalix_app_url() ); ?>"><?php echo esc_html( $dotalix_site['login_label'] ); ?></a>
            <a class="btn btn--accent" href="<?php echo esc_url( dotalix_link( $dotalix_site['header_cta_url'] ) ); ?>">
              <?php echo esc_html( $dotalix_site['header_cta_label'] ); ?>
              <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'header-3' ); ?></span>
            </a>
          </li>
        </ul>
      </nav>

      <div class="site-header__actions">
        <a class="site-header__login" href="<?php echo esc_url( dotalix_app_url() ); ?>"><?php echo esc_html( $dotalix_site['login_label'] ); ?></a>
        <a class="btn btn--accent" href="<?php echo esc_url( dotalix_link( $dotalix_site['header_cta_url'] ) ); ?>">
          <?php echo esc_html( $dotalix_site['header_cta_label'] ); ?>
          <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'header-4' ); ?></span>
        </a>
      </div>
    </div>
    <div class="scroll-progress" aria-hidden="true"><span class="scroll-progress__bar" id="scroll-progress-bar"></span></div>
  </header>

  <main id="main">
