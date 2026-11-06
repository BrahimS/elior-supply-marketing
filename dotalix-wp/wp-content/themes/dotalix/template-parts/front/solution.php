<?php
/**
 * Front page section: solution (editable in Accueil → 3. La solution).
 *
 * @package Dotalix
 */

$dotalix_c = dotalix_home_section( 'solution' );
?>
    <section class="section section--warm" id="solution" aria-labelledby="solution-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2 id="solution-title"><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p class="lead"><?php echo esc_html( $dotalix_c['lead'] ); ?></p>
        </div>

        <div class="compare">
        <?php foreach ( array( 'before', 'after' ) as $dotalix_i => $dotalix_col ) : ?>
          <div class="compare__col<?php echo 'after' === $dotalix_col ? ' compare__col--after' : ''; ?> reveal">
            <div class="compare__header">
              <span class="compare__badge compare__badge--<?php echo esc_attr( $dotalix_col ); ?>"><?php echo esc_html( $dotalix_c[ $dotalix_col . '_badge' ] ); ?></span>
              <h3 class="compare__title">
                <?php dotalix_the_icon( 'solution-' . ( $dotalix_i + 1 ) ); ?>
                <?php echo esc_html( $dotalix_c[ $dotalix_col . '_title' ] ); ?>
              </h3>
            </div>
            <ul class="compare__list" role="list">
            <?php foreach ( dotalix_lines( $dotalix_c[ $dotalix_col . '_items' ] ) as $dotalix_item ) : ?>
              <li><?php echo esc_html( $dotalix_item ); ?></li>
            <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
        </div>
      </div>
    </section>
