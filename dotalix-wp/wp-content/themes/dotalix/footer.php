<?php
/**
 * Site footer.
 *
 * @package Dotalix
 */

?>
  </main>

  <!-- ============================================================
       FOOTER
       ============================================================ -->
  <footer class="site-footer">
    <div class="container site-footer__grid">
      <div class="site-footer__brand">
        <a class="brand brand--light" href="<?php echo esc_url( dotalix_anchor( 'top' ) ); ?>" aria-label="Dotalix — retour en haut de page">
          <svg class="brand__mark" viewBox="0 0 79.24 90.48" width="22" height="25" aria-hidden="true">
          <path fill="#FFFFFF" fill-rule="evenodd" d="M71.12,19.46 L49.85,29.56 C51.09,31.24 52.12,33.09 52.92,35.16 C53.18,35.85 53.41,36.55 53.61,37.26 L75.35,26.93 C74.15,24.27 72.74,21.78 71.12,19.46 Z M0,69.35 L0,78.83 L23.52,67.66 L23.52,58.17 L0,69.35 Z M0,46.63 L23.52,35.45 L23.52,25.97 L0,37.14 L0,46.63 Z M39.72,21.84 C41.85,22.69 43.73,23.78 45.42,25.05 L67.28,14.67 C66.95,14.31 66.63,13.96 66.30,13.62 C64.45,11.73 62.45,10.03 60.32,8.49 L35.05,20.49 C36.69,20.81 38.25,21.25 39.72,21.84 Z M48.99,62.17 C48.65,62.58 48.31,62.98 47.94,63.36 C45.74,65.60 43.04,67.36 39.84,68.64 C37.34,69.64 34.57,70.24 31.54,70.46 L0,85.45 L0,90.48 L34.80,90.48 C41.04,90.48 46.86,89.24 52.26,86.76 C57.66,84.28 62.38,80.96 66.42,76.80 C70.46,72.64 73.62,67.82 75.90,62.34 C77.85,57.66 78.96,52.81 79.24,47.80 L48.99,62.17 Z M23.52,51.55 L23.52,42.07 L0,53.24 L0,62.73 L23.52,51.55 Z M54.25,4.75 C53.56,4.40 52.85,4.05 52.14,3.72 C46.74,1.24 40.96,0.00 34.80,0.00 L0,0.00 L0,30.53 L54.25,4.75 Z M79.13,41.23 C78.87,38.27 78.32,35.37 77.46,32.54 L54.64,43.39 C54.68,44.00 54.72,44.61 54.72,45.24 C54.72,48.13 54.35,50.83 53.63,53.35 L79.13,41.23 Z" />
        </svg>
          <span class="brand__name">otalix</span>
        </a>
        <p>
          La plateforme de gestion des commandes de dotation pour les
          établissements de santé.
        </p>
      </div>

      <nav class="site-footer__nav" aria-label="Navigation de pied de page">
        <div class="site-footer__col">
          <h2 class="site-footer__heading">Explorer</h2>
          <ul role="list">
            <?php dotalix_nav_menu( 'footer' ); ?>
          </ul>
        </div>

        <div class="site-footer__col">
          <h2 class="site-footer__heading">Produit</h2>
          <ul role="list">
            <li>
              <a href="<?php echo esc_url( dotalix_app_url() ); ?>">
                Accéder à l’application
              </a>
            </li>
            <li><a href="<?php echo esc_url( dotalix_anchor( 'demo' ) ); ?>">Demander une démonstration</a></li>
          </ul>
        </div>

        <div class="site-footer__col">
          <h2 class="site-footer__heading">Contact</h2>
          <ul role="list">
            <li>
              <a href="mailto:<?php echo esc_html( dotalix_contact_email() ); ?>"><?php echo esc_html( dotalix_contact_email() ); ?></a>
            </li>
          </ul>
        </div>

        <div class="site-footer__col">
          <h2 class="site-footer__heading">Légal</h2>
          <ul role="list">
            <!-- À publier avant la mise en production : contenus juridiques
                 réels (éditeur, RGPD, cookies). Voir README. -->
            <li><a href="<?php echo esc_url( dotalix_page_url( 'mentions-legales' ) ); ?>">Mentions légales</a></li>
            <li><a href="<?php echo esc_url( dotalix_page_url( 'politique-de-confidentialite' ) ); ?>">Politique de confidentialité</a></li>
          </ul>
        </div>
      </nav>
    </div>

    <div class="container site-footer__bottom">
      <p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Dotalix — Tous droits réservés.</p>
    </div>
  </footer>

  <!-- Visionneuse plein écran pour les captures réelles -->
  <dialog class="lightbox" id="lightbox" aria-labelledby="lightbox-caption">
    <div class="lightbox__body">
      <img id="lightbox-img" src="" alt="">
    </div>
    <div class="lightbox__bar">
      <p class="lightbox__caption" id="lightbox-caption"></p>
      <button type="button" class="lightbox__close" id="lightbox-close">Fermer</button>
    </div>
  </dialog>
<?php wp_footer(); ?>
</body>
</html>

