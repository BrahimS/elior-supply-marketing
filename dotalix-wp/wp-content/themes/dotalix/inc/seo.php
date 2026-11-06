<?php
/**
 * SEO metadata, structured data and analytics.
 *
 * @package Dotalix
 */

defined( 'ABSPATH' ) || exit;

const DOTALIX_FRONT_TITLE       = 'Dotalix — Gestion des commandes de dotation hospitalière';
const DOTALIX_FRONT_DESCRIPTION = 'Dotalix facilite la gestion des commandes de dotation hospitalière et accompagne les équipes soignantes, les responsables de cuisine et les administrateurs dans leur organisation quotidienne.';
const DOTALIX_LEGAL_SLUGS       = array( 'mentions-legales', 'politique-de-confidentialite' );

/**
 * Front page keeps the title of the static landing.
 *
 * @param string $title Pre-computed title (empty by default).
 */
function dotalix_document_title( string $title ): string {
	return is_front_page() ? DOTALIX_FRONT_TITLE : $title;
}
add_filter( 'pre_get_document_title', 'dotalix_document_title' );

/**
 * Title separator.
 */
function dotalix_title_separator(): string {
	return '—';
}
add_filter( 'document_title_separator', 'dotalix_title_separator' );

/**
 * Meta description for the current request.
 */
function dotalix_meta_description(): string {
	if ( is_front_page() ) {
		return DOTALIX_FRONT_DESCRIPTION;
	}
	if ( is_singular() ) {
		$post = get_post();
		$text = $post && $post->post_excerpt ? $post->post_excerpt : ( $post ? $post->post_content : '' );
		$text = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $text ) ), 30, '…' );
		if ( '' !== $text ) {
			return $text;
		}
	}
	return (string) get_bloginfo( 'description' );
}

/**
 * Meta description, Open Graph, Twitter card, JSON-LD and LCP preload.
 */
function dotalix_head_meta(): void {
	$title       = wp_get_document_title();
	$description = dotalix_meta_description();
	$url         = is_singular() ? (string) get_permalink() : home_url( '/' );
	$image       = dotalix_home_image_url( dotalix_home( 'site.og_image' ) );

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta property="og:type" content="website">' . "\n" );
	printf( '<meta property="og:locale" content="fr_FR">' . "\n" );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	printf( '<meta property="og:image:width" content="1200">' . "\n" );
	printf( '<meta property="og:image:height" content="630">' . "\n" );
	printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );

	if ( ! is_front_page() ) {
		return;
	}

	$screens = (array) dotalix_home( 'hero.screens' );
	if ( $screens ) {
		printf(
			'<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
			esc_url( dotalix_home_image_url( $screens[0]['image'] ) )
		);
	}

	$schema = array(
		'@context'            => 'https://schema.org',
		'@type'               => 'SoftwareApplication',
		'name'                => 'Dotalix',
		'applicationCategory' => 'BusinessApplication',
		'operatingSystem'     => 'Web',
		'description'         => 'Plateforme de gestion des commandes de dotation hospitalière pour les établissements de santé.',
		'url'                 => home_url( '/' ),
		'inLanguage'          => 'fr',
		'offers'              => array(
			'@type'    => 'Offer',
			'category' => 'SaaS',
		),
	);
	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
}
add_action( 'wp_head', 'dotalix_head_meta', 2 );

/**
 * Legal pages are not indexed (parity with the static site).
 *
 * @param array $robots Robots directives.
 * @return array
 */
function dotalix_robots( array $robots ): array {
	if ( is_page( DOTALIX_LEGAL_SLUGS ) ) {
		$robots['noindex'] = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'dotalix_robots' );

/**
 * Google Analytics 4, only when a measurement ID is configured.
 */
function dotalix_ga4(): void {
	$id = (string) get_option( 'dotalix_ga4_id', '' );
	if ( ! preg_match( '/^G-[A-Z0-9]{4,}$/', $id ) ) {
		return;
	}
	// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- Official GA4 snippet.
	printf( '<script async src="%s"></script>' . "\n", esc_url( 'https://www.googletagmanager.com/gtag/js?id=' . $id ) );
	printf(
		"<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%s');</script>\n",
		esc_js( $id )
	);
}
add_action( 'wp_head', 'dotalix_ga4', 20 );
