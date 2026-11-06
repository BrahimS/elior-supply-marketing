<?php
/**
 * Front page section: final CTA (editable in Accueil → 11. Appel à l’action).
 *
 * @package Dotalix
 */

$dotalix_c         = dotalix_home_section( 'cta' );
$dotalix_secondary = $dotalix_c['secondary_url'] ? dotalix_link( $dotalix_c['secondary_url'] ) : 'mailto:' . dotalix_contact_email();
?>
    <section class="cta-banner-wrap" aria-labelledby="cta-title">
      <div class="container">
        <div class="cta-final reveal">
          <span class="cta-final__ring cta-final__ring--left" aria-hidden="true"></span>
          <span class="cta-final__ring cta-final__ring--right" aria-hidden="true"></span>
          <div class="cta-final__inner">
            <h2 id="cta-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
            <p><?php echo esc_html( $dotalix_c['text'] ); ?></p>
            <div class="cta-final__actions">
              <a class="btn btn--accent btn--lg" href="<?php echo esc_url( dotalix_link( $dotalix_c['primary_url'] ) ); ?>">
                <?php echo esc_html( $dotalix_c['primary_label'] ); ?>
                <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'cta-1' ); ?></span>
              </a>
              <?php if ( $dotalix_c['secondary_label'] ) : ?>
              <a class="btn btn--ghost-light btn--lg" href="<?php echo esc_url( $dotalix_secondary ); ?>"><?php echo esc_html( $dotalix_c['secondary_label'] ); ?></a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
