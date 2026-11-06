<?php
/**
 * Front page section: how it works (editable in Accueil → 7. Comment ça marche).
 *
 * @package Dotalix
 */

$dotalix_c     = dotalix_home_section( 'fonctionnement' );
$dotalix_icons = array(
	'teal'  => 'fonctionnement-1',
	'amber' => 'fonctionnement-2',
	'blue'  => 'fonctionnement-3',
);
?>
    <section class="section section--warm" id="fonctionnement" aria-labelledby="steps-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="steps-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
        </div>

        <ol class="steps-staggered reveal" role="list">
        <?php foreach ( $dotalix_c['steps'] as $dotalix_i => $dotalix_step ) : ?>
          <li class="step-card step-card--<?php echo esc_attr( (string) ( $dotalix_i % 3 + 1 ) ); ?>">
            <span class="step-card__icon step-card__icon--<?php echo esc_attr( $dotalix_step['icon'] ); ?>" aria-hidden="true">
              <?php dotalix_the_icon( $dotalix_icons[ $dotalix_step['icon'] ] ?? 'fonctionnement-1' ); ?>
            </span>
            <div class="step-card__body">
              <h3><?php echo esc_html( $dotalix_step['title'] ); ?></h3>
              <p><?php echo esc_html( $dotalix_step['text'] ); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
        </ol>
      </div>
    </section>
