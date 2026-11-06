<?php
/**
 * Front page section: impact banner (editable in Accueil → 5. Impact).
 *
 * @package Dotalix
 */

$dotalix_c = dotalix_home_section( 'impact' );
?>
    <section class="impact-banner" aria-label="<?php esc_attr_e( 'Indicateurs clés de la plateforme', 'dotalix' ); ?>">
      <div class="container impact-banner__grid">
        <div class="impact-banner__copy reveal">
          <p class="eyebrow eyebrow--on-dark"><?php echo esc_html( $dotalix_c['eyebrow'] ); ?></p>
          <h2><?php echo esc_html( $dotalix_c['title'] ); ?></h2>
          <p><?php echo esc_html( $dotalix_c['text'] ); ?></p>
        </div>
        <ul class="impact-kpis reveal" role="list">
        <?php foreach ( $dotalix_c['kpis'] as $dotalix_kpi ) : ?>
          <li class="impact-kpi">
            <span class="impact-kpi__value"><?php echo esc_html( $dotalix_kpi['value'] ); ?></span>
            <span class="impact-kpi__label"><?php echo esc_html( $dotalix_kpi['label'] ); ?></span>
          </li>
        <?php endforeach; ?>
        </ul>
        <?php if ( $dotalix_c['note'] ) : ?>
        <p class="impact-banner__note"><?php echo esc_html( $dotalix_c['note'] ); ?></p>
        <?php endif; ?>
      </div>
    </section>
