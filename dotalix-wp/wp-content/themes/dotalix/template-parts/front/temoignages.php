<?php
/**
 * Front page section: testimonials (CPT dotalix_temoignage, static fallback).
 *
 * @package Dotalix
 */

$dotalix_query = new WP_Query(
	array(
		'post_type'      => 'dotalix_temoignage',
		'posts_per_page' => 12,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'no_found_rows'  => true,
	)
);

if ( ! $dotalix_query->have_posts() ) {
	get_template_part( 'template-parts/front/temoignages', 'static' );
	return;
}
?>
    <section class="section" id="temoignages" aria-labelledby="testimonials-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow"><?php esc_html_e( 'Témoignages', 'dotalix' ); ?></p>
          <h2 id="testimonials-title"><?php esc_html_e( 'Les retours du terrain comptent', 'dotalix' ); ?></h2>
          <p class="lead">
            <?php esc_html_e( 'Nous recueillons actuellement les retours des équipes qui utilisent la plateforme. Les témoignages ci-dessous seront publiés après validation par leurs auteurs.', 'dotalix' ); ?>
          </p>
        </div>

        <ul class="testimonials__grid" role="list">
		<?php
		while ( $dotalix_query->have_posts() ) :
			$dotalix_query->the_post();
			$dotalix_pending  = (bool) get_post_meta( get_the_ID(), '_dotalix_pending', true );
			$dotalix_avatar   = (string) get_post_meta( get_the_ID(), '_dotalix_avatar', true );
			$dotalix_avatar   = in_array( $dotalix_avatar, array( 'teal', 'amber', 'blue' ), true ) ? $dotalix_avatar : 'teal';
			$dotalix_initials = (string) get_post_meta( get_the_ID(), '_dotalix_initials', true );
			$dotalix_role     = (string) get_post_meta( get_the_ID(), '_dotalix_role', true );
			?>
          <li class="testimonial-card<?php echo $dotalix_pending ? ' testimonial-card--pending' : ''; ?> reveal">
            <div class="testimonial-card__top">
              <svg class="testimonial-card__quote" viewBox="0 0 24 24" width="28" height="28" aria-hidden="true">
                <path d="M9.5 7C6.5 8.3 5 10.4 5 13.6V17h5v-5H7.4c.2-1.7 1-2.8 2.6-3.6L9.5 7zM18.5 7c-3 1.3-4.5 3.4-4.5 6.6V17h5v-5h-2.6c.2-1.7 1-2.8 2.6-3.6L18.5 7z" fill="currentColor" />
              </svg>
			<?php if ( $dotalix_pending ) : ?>
              <p class="testimonial-card__status"><?php esc_html_e( 'Témoignage en cours de collecte', 'dotalix' ); ?></p>
			<?php endif; ?>
            </div>
            <p class="testimonial-card__slot"><?php echo esc_html( wp_strip_all_tags( get_the_content() ) ); ?></p>
            <footer class="testimonial-card__footer">
              <span class="testimonial-card__avatar testimonial-card__avatar--<?php echo esc_attr( $dotalix_avatar ); ?>" aria-hidden="true"><?php echo esc_html( $dotalix_initials ); ?></span>
              <span>
                <span class="testimonial-card__name"><?php the_title(); ?></span>
                <span class="testimonial-card__role"><?php echo esc_html( $dotalix_role ); ?></span>
              </span>
            </footer>
          </li>
		<?php endwhile; ?>
        </ul>
      </div>
    </section>
<?php
wp_reset_postdata();
