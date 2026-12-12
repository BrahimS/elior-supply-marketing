<?php
/**
 * Site footer (texts editable in Accueil → 13. En-tête & pied de page).
 *
 * @package Dotalix
 */

$dotalix_site  = dotalix_home_section( 'site' );
$dotalix_legal = array( 'mentions-legales', 'politique-de-confidentialite' );
?>
  </main>

  <footer class="site-footer">
    <div class="container site-footer__grid">
      <div class="site-footer__brand">
        <a class="brand brand--light" href="<?php echo esc_url( dotalix_anchor( 'top' ) ); ?>" aria-label="<?php esc_attr_e( 'Dotalix — retour en haut de page', 'dotalix' ); ?>">
          <?php dotalix_the_icon( 'footer-1' ); ?>
          <span class="brand__name">otalix</span>
        </a>
        <p><?php echo esc_html( $dotalix_site['footer_tagline'] ); ?></p>
      </div>

      <nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Navigation de pied de page', 'dotalix' ); ?>">
        <div class="site-footer__col">
          <h2 class="site-footer__heading"><?php echo esc_html( $dotalix_site['heading_explore'] ); ?></h2>
          <ul role="list"><?php dotalix_nav_menu( 'footer' ); ?></ul>
        </div>
        <div class="site-footer__col">
          <h2 class="site-footer__heading"><?php echo esc_html( $dotalix_site['heading_product'] ); ?></h2>
          <ul role="list">
            <li><a href="<?php echo esc_url( dotalix_app_url() ); ?>"><?php echo esc_html( $dotalix_site['product_app_label'] ); ?></a></li>
            <li><a href="<?php echo esc_url( dotalix_anchor( 'demo' ) ); ?>"><?php echo esc_html( $dotalix_site['product_demo_label'] ); ?></a></li>
          </ul>
        </div>
        <div class="site-footer__col">
          <h2 class="site-footer__heading"><?php echo esc_html( $dotalix_site['heading_contact'] ); ?></h2>
          <ul role="list">
            <li><a href="<?php echo esc_url( 'mailto:' . dotalix_contact_email() ); ?>"><?php echo esc_html( dotalix_contact_email() ); ?></a></li>
          </ul>
        </div>
        <div class="site-footer__col">
          <h2 class="site-footer__heading"><?php echo esc_html( $dotalix_site['heading_legal'] ); ?></h2>
          <ul role="list">
          <?php foreach ( $dotalix_legal as $dotalix_slug ) : ?>
            <?php $dotalix_page = get_page_by_path( $dotalix_slug ); ?>
            <li><a href="<?php echo esc_url( dotalix_page_url( $dotalix_slug ) ); ?>"><?php echo esc_html( $dotalix_page ? get_the_title( $dotalix_page ) : ucfirst( str_replace( '-', ' ', $dotalix_slug ) ) ); ?></a></li>
          <?php endforeach; ?>
          </ul>
        </div>
      </nav>
    </div>
    <div class="container site-footer__bottom">
      <p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $dotalix_site['copyright'] ); ?></p>
    </div>
  </footer>

  <dialog class="lightbox" id="lightbox" aria-labelledby="lightbox-caption">
    <div class="lightbox__body"><img id="lightbox-img" src="" alt=""></div>
    <div class="lightbox__bar">
      <p class="lightbox__caption" id="lightbox-caption"></p>
      <button type="button" class="lightbox__close" id="lightbox-close"><?php echo esc_html( $dotalix_site['lightbox_close'] ); ?></button>
    </div>
  </dialog>
<?php wp_footer(); ?>
</body>
</html>
