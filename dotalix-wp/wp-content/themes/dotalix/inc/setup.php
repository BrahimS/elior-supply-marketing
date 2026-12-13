<?php
/**
 * Theme supports, menus and assets.
 *
 * @package Dotalix
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and menu locations.
 */
function dotalix_setup(): void {
	load_theme_textdomain( 'dotalix', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Navigation principale', 'dotalix' ),
			'footer'  => __( 'Pied de page — Explorer', 'dotalix' ),
		)
	);
}
add_action( 'after_setup_theme', 'dotalix_setup' );

/**
 * Enqueue the design system, WordPress overrides and the landing script.
 */
function dotalix_enqueue_assets(): void {
	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URL is versioned by its query.
	wp_enqueue_style( 'dotalix-fonts', 'https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'dotalix-main', get_theme_file_uri( 'css/style.css' ), array( 'dotalix-fonts' ), DOTALIX_THEME_VERSION );
	wp_enqueue_style( 'dotalix-wp', get_theme_file_uri( 'css/wp.css' ), array( 'dotalix-main' ), DOTALIX_THEME_VERSION );

	wp_enqueue_script(
		'dotalix-main',
		get_theme_file_uri( 'js/main.js' ),
		array(),
		DOTALIX_THEME_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
	wp_localize_script(
		'dotalix-main',
		'dotalixConfig',
		array(
			'assetsUrl'    => dotalix_asset_base(),
			'contactEmail' => dotalix_contact_email(),
			'restNonce'    => wp_create_nonce( 'wp_rest' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'dotalix_enqueue_assets' );


/**
 * Remove unused core block styles from the custom landing front-end.
 */
function dotalix_dequeue_block_assets(): void {
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'dotalix_dequeue_block_assets', 100 );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls     Resource URLs.
 * @param string $relation Relation type.
 * @return array
 */
function dotalix_resource_hints( array $urls, string $relation ): array {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'dotalix_resource_hints', 10, 2 );

/**
 * SVG favicon unless a Site Icon is configured.
 */
function dotalix_favicon(): void {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( dotalix_asset_base() . 'icons/favicon.svg' ) );
}
add_action( 'wp_head', 'dotalix_favicon', 5 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_stored_styles' );
remove_action( 'wp_footer', 'wp_enqueue_stored_styles', 1 );
