<?php
/**
 * Template helpers.
 *
 * @package Dotalix
 */

defined( 'ABSPATH' ) || exit;

/**
 * Base URL of the theme static assets, with a trailing slash.
 */
function dotalix_asset_base(): string {
	return trailingslashit( get_theme_file_uri( 'assets' ) );
}

/**
 * Public contact e-mail (Réglages → Dotalix).
 */
function dotalix_contact_email(): string {
	$email = sanitize_email( (string) get_option( 'dotalix_contact_email', '' ) );
	return $email ? $email : 'support@dotalix.fr';
}

/**
 * URL of the Dotalix web application.
 */
function dotalix_app_url(): string {
	$url = function_exists( 'dotalix_home' ) ? (string) dotalix_home( 'site.app_url' ) : '';
	return (string) apply_filters( 'dotalix_app_url', '' !== $url ? $url : 'https://commande-ambulatoire-dotataion-production.up.railway.app/' );
}

/**
 * Link to a front page section, usable from any page.
 *
 * @param string $id Section id, without the hash.
 */
function dotalix_anchor( string $id ): string {
	$hash = '#' . $id;
	return is_front_page() ? $hash : home_url( '/' . $hash );
}

/**
 * Permalink of a page by slug, with a predictable fallback.
 *
 * @param string $slug Page slug.
 */
function dotalix_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );
	return $page ? (string) get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Default anchor menu used until a menu is assigned to a location.
 *
 * @return array<string, string> Section id => label.
 */
function dotalix_default_menu_items(): array {
	return array(
		'solution'        => __( 'La solution', 'dotalix' ),
		'fonctionnalites' => __( 'Fonctionnalités', 'dotalix' ),
		'demonstration'   => __( 'Démonstration', 'dotalix' ),
		'temoignages'     => __( 'Témoignages', 'dotalix' ),
		'faq'             => __( 'FAQ', 'dotalix' ),
	);
}

/**
 * Print the <li> items of a menu location (assigned menu or anchor fallback).
 *
 * @param string $location Menu location: primary|footer.
 */
function dotalix_nav_menu( string $location ): void {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'items_wrap'     => '%3$s',
				'fallback_cb'    => false,
				'depth'          => 1,
			)
		);
		return;
	}

	foreach ( dotalix_default_menu_items() as $id => $label ) {
		if ( 'primary' === $location ) {
			printf( '<li><a class="site-nav__link" href="%1$s">%2$s</a></li>', esc_url( dotalix_anchor( $id ) ), esc_html( $label ) );
		} else {
			printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( dotalix_anchor( $id ) ), esc_html( $label ) );
		}
	}
}

/**
 * Menu links: header class + make "#section" links work from inner pages.
 *
 * @param array<string, string> $atts Link attributes.
 * @param WP_Post               $item Menu item.
 * @param stdClass              $args wp_nav_menu() arguments.
 * @return array<string, string>
 */
function dotalix_nav_menu_link_attributes( array $atts, $item, $args ): array {
	if ( isset( $atts['href'] ) && str_starts_with( $atts['href'], '#' ) ) {
		$atts['href'] = dotalix_anchor( substr( $atts['href'], 1 ) );
	}
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$atts['class'] = trim( ( $atts['class'] ?? '' ) . ' site-nav__link' );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'dotalix_nav_menu_link_attributes', 10, 3 );
