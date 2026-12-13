<?php
/**
 * SEO metadata, structured data and analytics.
 *
 * @package Dotalix
 */

defined( 'ABSPATH' ) || exit;

const DOTALIX_FRONT_TITLE       = 'Dotalix — Gestion des commandes de dotation hospitalière';
const DOTALIX_FRONT_DESCRIPTION = 'Dotalix centralise les commandes de dotation hospitalière : catalogue, suivi, préparation et rapports pour les équipes soignantes, cuisine et diététique.';
const DOTALIX_LEGAL_SLUGS       = array( 'mentions-legales', 'politique-de-confidentialite' );


/**
 * Editable front-page SEO title, with the static landing title as fallback.
 */
function dotalix_front_title(): string {
	$custom = function_exists( 'dotalix_home' ) ? trim( (string) dotalix_home( 'site.seo_title' ) ) : '';
	return '' !== $custom ? $custom : DOTALIX_FRONT_TITLE;
}

/**
 * Editable front-page SEO description, with an optimized fallback.
 */
function dotalix_front_description(): string {
	$custom = function_exists( 'dotalix_home' ) ? trim( (string) dotalix_home( 'site.seo_description' ) ) : '';
	return '' !== $custom ? $custom : DOTALIX_FRONT_DESCRIPTION;
}

/**
 * Front page keeps the title of the static landing.
 *
 * @param string $title Pre-computed title (empty by default).
 */
function dotalix_document_title( string $title ): string {
	return is_front_page() ? dotalix_front_title() : $title;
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
		return dotalix_front_description();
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
	$image_alt   = trim( (string) dotalix_home( 'site.og_image_alt' ) );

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
	if ( '' !== $image_alt ) {
		printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $image_alt ) );
	}
	printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
	if ( '' !== $image_alt ) {
		printf( '<meta name="twitter:image:alt" content="%s">' . "\n", esc_attr( $image_alt ) );
	}

	if ( ! is_front_page() ) {
		return;
	}

	$screens = (array) dotalix_home( 'hero.screens' );
	if ( $screens ) {
		$preload_srcset = function_exists( 'dotalix_image_srcset' ) ? dotalix_image_srcset( $screens[0]['image'] ) : '';
		if ( $preload_srcset ) {
			printf(
				'<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="%s" fetchpriority="high">' . "\n",
				esc_url( dotalix_home_image_url( $screens[0]['image'] ) ),
				esc_attr( $preload_srcset ),
				esc_attr( '(max-width: 760px) 100vw, (max-width: 1300px) 62vw, 760px' )
			);
		} else {
			printf(
				'<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
				esc_url( dotalix_home_image_url( $screens[0]['image'] ) )
			);
		}
	}

	$home_url = home_url( '/' );
	$schema   = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type' => 'Organization',
				'@id'   => $home_url . '#organization',
				'name'  => 'Dotalix',
				'url'   => $home_url,
				'email' => dotalix_contact_email(),
			),
			array(
				'@type'      => 'WebSite',
				'@id'        => $home_url . '#website',
				'url'        => $home_url,
				'name'       => 'Dotalix',
				'inLanguage' => 'fr-FR',
				'publisher'  => array( '@id' => $home_url . '#organization' ),
			),
			array(
				'@type'               => 'SoftwareApplication',
				'@id'                 => $home_url . '#software',
				'name'                => 'Dotalix',
				'applicationCategory' => 'BusinessApplication',
				'operatingSystem'     => 'Web',
				'description'         => dotalix_front_description(),
				'url'                 => $home_url,
				'image'               => $image,
				'inLanguage'          => 'fr-FR',
				'publisher'           => array( '@id' => $home_url . '#organization' ),
				'isPartOf'            => array( '@id' => $home_url . '#website' ),
				'audience'            => array(
					'@type'        => 'Audience',
					'audienceType' => 'Établissements de santé et équipes hospitalières',
				),
				'featureList'         => array(
					'Commandes de dotation hospitalière',
					'Catalogue produits et panier',
					'Suivi des statuts et préparation en cuisine',
					'Rapports hebdomadaires et exports Excel',
					'Gestion des profils et permissions',
				),
				'offers'              => array(
					'@type'    => 'Offer',
					'category' => 'SaaS',
				),
			),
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
		return $robots;
	}

	$robots['max-image-preview'] = 'large';
	$robots['max-snippet']       = '-1';
	$robots['max-video-preview'] = '-1';
	return $robots;
}
add_filter( 'wp_robots', 'dotalix_robots' );


/**
 * Keep intentionally noindexed legal pages out of the XML sitemap.
 *
 * @param array  $args      Sitemap query args.
 * @param string $post_type Post type.
 * @return array
 */
function dotalix_sitemap_query_args( array $args, string $post_type ): array {
	if ( 'page' !== $post_type ) {
		return $args;
	}
	$excluded = array();
	foreach ( DOTALIX_LEGAL_SLUGS as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$excluded[] = (int) $page->ID;
		}
	}
	if ( $excluded ) {
		$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), $excluded );
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'dotalix_sitemap_query_args', 10, 2 );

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

remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
