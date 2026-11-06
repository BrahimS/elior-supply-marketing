<?php
/**
 * Helpers to render editable home content (values come from the dotalix-site mu-plugin).
 *
 * @package Dotalix
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inline SVG icon shipped with the theme (assets/icons/svg/<name>.svg).
 *
 * @param string $name Icon name.
 */
function dotalix_icon( string $name ): string {
	$file = get_theme_file_path( 'assets/icons/svg/' . sanitize_file_name( $name ) . '.svg' );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Trusted theme file.
	return is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : '';
}

/**
 * Print a theme icon.
 *
 * @param string $name Icon name.
 */
function dotalix_the_icon( string $name ): void {
	echo dotalix_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Trusted theme SVG.
}

/**
 * Link target from an editable URL field ("#section" anchors work from every page).
 *
 * @param string $url URL or anchor.
 */
function dotalix_link( string $url ): string {
	return str_starts_with( $url, '#' ) ? dotalix_anchor( substr( $url, 1 ) ) : $url;
}

/**
 * Responsive variants of a theme asset image ("images/x.webp" → -800w / -1200w files).
 *
 * @param mixed $value Image value.
 * @return string[] Asset paths with width descriptors.
 */
function dotalix_asset_variants( $value ): array {
	if ( ! is_string( $value ) || ! preg_match( '/^(.+)\.webp$/', $value, $m ) ) {
		return array();
	}
	$variants = array();
	foreach ( array( 800, 1200 ) as $width ) {
		if ( file_exists( get_theme_file_path( "assets/{$m[1]}-{$width}w.webp" ) ) ) {
			$variants[] = "{$m[1]}-{$width}w.webp {$width}w";
		}
	}
	if ( $variants ) {
		$variants[] = $value . ' 2400w';
	}
	return $variants;
}

/**
 * Srcset attribute value for an image value (attachment or theme asset).
 *
 * @param mixed $value Image value.
 */
function dotalix_image_srcset( $value ): string {
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		return (string) wp_get_attachment_image_srcset( (int) $value, 'full' );
	}
	$candidates = array();
	foreach ( dotalix_asset_variants( $value ) as $variant ) {
		list( $path, $descriptor ) = explode( ' ', $variant, 2 );
		$candidates[]              = get_theme_file_uri( 'assets/' . $path ) . ' ' . $descriptor;
	}
	return implode( ', ', $candidates );
}

/**
 * Print an editable image.
 *
 * @param mixed $value Image value.
 * @param array $attrs Attributes.
 */
function dotalix_the_image( $value, array $attrs = array() ): void {
	echo dotalix_home_image( $value, $attrs, dotalix_asset_variants( $value ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in dotalix_home_image().
}
