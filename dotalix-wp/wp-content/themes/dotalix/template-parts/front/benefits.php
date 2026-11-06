<?php
/**
 * Front page section: benefits (editable in Accueil → 2. Piliers).
 *
 * @package Dotalix
 */

$dotalix_c     = dotalix_home_section( 'benefits' );
$dotalix_icons = array(
	'teal'   => 'benefits-1',
	'amber'  => 'benefits-2',
	'blue'   => 'benefits-3',
	'purple' => 'benefits-4',
);
?>
    <section class="section section--compact benefits" aria-labelledby="benefits-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="benefits-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
        </div>

        <ul class="benefits__grid" role="list">
        <?php foreach ( $dotalix_c['cards'] as $dotalix_card ) : ?>
          <li class="benefit-card reveal">
            <div class="benefit-card__illustration benefit-card__illustration--<?php echo esc_attr( $dotalix_card['style'] ); ?>" aria-hidden="true">
              <?php dotalix_the_icon( $dotalix_icons[ $dotalix_card['style'] ] ?? 'benefits-1' ); ?>
            </div>
            <h3><?php echo esc_html( $dotalix_card['title'] ); ?></h3>
            <p><?php echo esc_html( $dotalix_card['text'] ); ?></p>
            <?php if ( $dotalix_card['link_url'] ) : ?>
            <a class="benefit-card__link" href="<?php echo esc_url( dotalix_link( $dotalix_card['link_url'] ) ); ?>"><?php echo esc_html( $dotalix_card['link_label'] ); ?></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
        </ul>
      </div>
    </section>
