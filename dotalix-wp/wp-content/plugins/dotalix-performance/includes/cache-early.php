<?php
/**
 * Early page-cache serve. Loaded by advanced-cache.php before WordPress boots
 * and by the plugin itself on `plugins_loaded` — no WordPress APIs here.
 *
 * @package DotalixPerformance
 */

// phpcs:disable WordPress.Security.ValidatedSanitizedInput -- runs before WordPress loads.
// phpcs:disable WordPress.WP.AlternativeFunctions.parse_url_parse_url -- wp_parse_url() unavailable pre-boot.

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current request may be served from (or written to) the cache.
 *
 * @param string $method  HTTP method.
 * @param string $uri     Request URI (path + query).
 * @param array  $cookies Request cookies.
 */
function dotalix_perf_early_eligible( string $method, string $uri, array $cookies ): bool {
	if ( 'GET' !== $method && 'HEAD' !== $method ) {
		return false;
	}
	$path = (string) ( parse_url( $uri, PHP_URL_PATH ) ?? '/' );
	if ( preg_match( '#/(wp-admin|wp-login\.php|wp-cron\.php|xmlrpc\.php|wp-trackback\.php|wp-json)(/|$)#i', $path ) ) {
		return false;
	}
	if ( str_contains( $uri, 'rest_route=' ) || preg_match( '/\.(xml|xsl)$/i', $path ) ) {
		return false;
	}
	foreach ( $cookies as $name => $value ) {
		if ( preg_match( '/^(wordpress_logged_in|comment_author|wp-postpass|wp-resetpass)/', (string) $name ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Cache file name for a request, ignoring tracking query parameters.
 *
 * @param string $host HTTP Host header.
 * @param string $uri  Request URI.
 */
function dotalix_perf_early_key( string $host, string $uri ): string {
	$parts = parse_url( $uri );
	$path  = is_array( $parts ) ? (string) ( $parts['path'] ?? '/' ) : '/';
	$query = array();
	if ( is_array( $parts ) && isset( $parts['query'] ) ) {
		parse_str( $parts['query'], $query );
		foreach ( array_keys( $query ) as $key ) {
			if ( preg_match( '/^(utm_|fbclid|gclid|mc_cid|mc_eid|_ga)/i', (string) $key ) ) {
				unset( $query[ $key ] );
			}
		}
		ksort( $query );
	}
	return 'page-' . sha1( $host . '|' . $path . '|' . http_build_query( $query ) ) . '.html';
}

/**
 * Serve a fresh cached page if one exists.
 *
 * @param string $dir Cache directory.
 * @param int    $ttl Maximum cache age in seconds.
 * @return bool Whether a cached response was sent (caller should exit).
 */
function dotalix_perf_early_serve( string $dir, int $ttl ): bool {
	$method = (string) ( $_SERVER['REQUEST_METHOD'] ?? 'GET' );
	$uri    = (string) ( $_SERVER['REQUEST_URI'] ?? '/' );
	$host   = (string) ( $_SERVER['HTTP_HOST'] ?? '' );

	if ( ! dotalix_perf_early_eligible( $method, $uri, $_COOKIE ) ) {
		return false;
	}

	$file = $dir . '/' . dotalix_perf_early_key( $host, $uri );
	if ( ! is_file( $file ) ) {
		return false;
	}
	$mtime = (int) filemtime( $file );
	if ( $mtime < time() - $ttl ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- expired cache entry.
		unlink( $file );
		return false;
	}

	$ims = strtotime( (string) ( $_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? '' ) );
	if ( $ims && $ims >= $mtime ) {
		header( 'HTTP/1.1 304 Not Modified' );
		return true;
	}

	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'X-Dotalix-Cache: hit' );
	header( 'Cache-Control: no-cache' );
	header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s', $mtime ) . ' GMT' );
	if ( 'HEAD' !== $method ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- raw cache file.
		readfile( $file );
	}
	return true;
}
