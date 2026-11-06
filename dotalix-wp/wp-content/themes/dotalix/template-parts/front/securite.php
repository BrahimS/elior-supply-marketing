<?php
/**
 * Front page section: trust & security (editable in Accueil → 9. Confiance & sécurité).
 *
 * @package Dotalix
 */

$dotalix_c = dotalix_home_section( 'securite' );
?>
    <section class="section section--alt" id="securite" aria-labelledby="trust-title">
      <div class="container trust-layout">
        <div class="trust-layout__intro reveal">
          <p class="eyebrow"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="trust-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
          <div class="trust-AuditPreview">
            <?php
            dotalix_the_image(
            	$dotalix_c['image'],
            	array(
            		'sizes'   => '(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px',
            		'alt'     => $dotalix_c['image_alt'],
            		'width'   => 800,
            		'height'  => 500,
            		'loading' => 'lazy',
            	)
            );
            ?>
            <?php if ( $dotalix_c['image_pill'] ) : ?>
            <span class="trust-AuditPreview__pill"><?php echo esc_html( $dotalix_c['image_pill'] ); ?></span>
            <?php endif; ?>
          </div>
          <?php if ( $dotalix_c['cta_label'] ) : ?>
          <a class="btn btn--accent" href="<?php echo esc_url( dotalix_link( $dotalix_c['cta_url'] ) ); ?>">
            <?php echo esc_html( $dotalix_c['cta_label'] ); ?>
            <span class="btn__icon-circle" aria-hidden="true"><?php dotalix_the_icon( 'securite-1' ); ?></span>
          </a>
          <?php endif; ?>
        </div>

        <ul class="trust__grid" role="list">
        <?php foreach ( $dotalix_c['cards'] as $dotalix_card ) : ?>
          <li class="trust-card reveal">
            <span class="trust-card__badge trust-card__badge--<?php echo esc_attr( $dotalix_card['color'] ); ?>" aria-hidden="true"><?php dotalix_the_icon( $dotalix_card['icon'] ); ?></span>
            <h3><?php echo esc_html( $dotalix_card['title'] ); ?></h3>
            <p><?php echo esc_html( $dotalix_card['text'] ); ?></p>
          </li>
        <?php endforeach; ?>
        </ul>
      </div>
    </section>
