<?php
/**
 * Cleanup on plugin deletion: option, page cache and drop-in.
 *
 * WebP sidecar files are kept — they are inert without the URL rewriting.
 *
 * @package DotalixPerformance
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'dotalix_performance' );

// phpcs:disable WordPress.WP.AlternativeFunctions -- uninstall cleanup.

$dotalix_cache = WP_CONTENT_DIR . '/dotalix-cache';
$dotalix_files = glob( $dotalix_cache . '/*' );
foreach ( is_array( $dotalix_files ) ? $dotalix_files : array() as $dotalix_file ) {
	unlink( $dotalix_file );
}
is_dir( $dotalix_cache ) && rmdir( $dotalix_cache );

$dotalix_dropin = WP_CONTENT_DIR . '/advanced-cache.php';
if ( is_file( $dotalix_dropin ) && str_contains( (string) file_get_contents( $dotalix_dropin ), 'dotalix-performance' ) ) {
	unlink( $dotalix_dropin );
}
