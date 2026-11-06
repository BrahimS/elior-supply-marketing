<?php
/**
 * Front page section: FAQ (CPT dotalix_faq, static fallback) + FAQPage JSON-LD.
 *
 * @package Dotalix
 */

$dotalix_query = new WP_Query(
	array(
		'post_type'      => 'dotalix_faq',
		'posts_per_page' => 50,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'no_found_rows'  => true,
	)
);

if ( ! $dotalix_query->have_posts() ) {
	get_template_part( 'template-parts/front/faq', 'static' );
	return;
}

$dotalix_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
?>
    <section class="section" id="faq" aria-labelledby="faq-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow"><?php echo esc_html( dotalix_home( 'faq.eyebrow' ) ); ?></p>
          <h2 id="faq-title"><?php echo esc_html( dotalix_home( 'faq.title' ) ); ?></h2>
        </div>

        <div class="faq container--narrow">
		<?php
		while ( $dotalix_query->have_posts() ) :
			$dotalix_query->the_post();
			$dotalix_answer                 = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core hook.
			$dotalix_schema['mainEntity'][] = array(
				'@type'          => 'Question',
				'name'           => get_the_title(),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $dotalix_answer ),
				),
			);
			?>
          <details class="faq__item reveal">
            <summary><?php the_title(); ?></summary>
            <div class="faq__answer">
              <?php echo wp_kses_post( $dotalix_answer ); ?>
            </div>
          </details>
		<?php endwhile; ?>
        </div>
      </div>
    </section>
    <script type="application/ld+json"><?php echo wp_json_encode( $dotalix_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
<?php
wp_reset_postdata();
