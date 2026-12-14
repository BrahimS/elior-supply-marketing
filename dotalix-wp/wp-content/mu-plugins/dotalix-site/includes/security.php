<?php
/**
 * Security hardening for the public site and REST API.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Replace the core XML-RPC server by the disabled implementation.
 */
function dotalix_site_xmlrpc_server_class(): string {
	return Dotalix_XMLRPC_Disabled_Server::class;
}

/**
 * Content-Security-Policy for the public site.
 *
 * WordPress and the landing scripts use inline configuration blobs, so inline
 * scripts/styles are allowed; external origins are still restricted tightly.
 *
 * @param bool $secure Whether the current request uses HTTPS.
 */
function dotalix_site_content_security_policy( bool $secure ): string {
	$directives = array(
		"default-src 'self'",
		"script-src 'self' 'unsafe-inline' https://www.googletagmanager.com",
		"style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
		"img-src 'self' data: https://www.googletagmanager.com https://www.google-analytics.com",
		"font-src 'self' data: https://fonts.gstatic.com",
		"connect-src 'self' https://www.google-analytics.com https://region1.google-analytics.com https://www.googletagmanager.com",
		"object-src 'none'",
		"frame-src 'none'",
		"frame-ancestors 'self'",
		"base-uri 'self'",
		"form-action 'self'",
		"manifest-src 'self'",
	);
	if ( $secure ) {
		$directives[] = 'upgrade-insecure-requests';
	}
	return implode( '; ', $directives );
}

/**
 * Security headers sent with front-end responses.
 *
 * @param bool $secure Whether the current request uses HTTPS.
 * @return array<string, string>
 */
function dotalix_site_security_headers( bool $secure ): array {
	$headers = array(
		'X-Content-Type-Options'  => 'nosniff',
		'X-Frame-Options'         => 'SAMEORIGIN',
		'Referrer-Policy'         => 'strict-origin-when-cross-origin',
		'Permissions-Policy'      => 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=(), browsing-topics=()',
		'Content-Security-Policy' => dotalix_site_content_security_policy( $secure ),
	);
	if ( $secure ) {
		$headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
	}
	return $headers;
}

/**
 * Hide the PHP version banner when the server exposes it.
 */
function dotalix_site_hide_php_version(): void {
	if ( ! headers_sent() ) {
		header_remove( 'X-Powered-By' );
	}
}

/**
 * Send hardening headers, stripping line breaks defensively.
 */
function dotalix_site_send_security_headers(): void {
	if ( headers_sent() ) {
		return;
	}
	dotalix_site_hide_php_version();

	$headers = apply_filters( 'dotalix_security_headers', dotalix_site_security_headers( is_ssl() ) );
	if ( ! is_array( $headers ) ) {
		return;
	}

	foreach ( $headers as $name => $value ) {
		if ( ! is_string( $name ) || ! preg_match( '/^[A-Za-z0-9-]+$/', $name ) || ! is_scalar( $value ) ) {
			continue;
		}
		$value = trim( str_replace( array( "\r", "\n" ), '', (string) $value ) );
		if ( '' !== $value ) {
			header( $name . ': ' . $value );
		}
	}
}

/**
 * Remove the XML-RPC pingback advertisement from front-end headers.
 *
 * @param array<string, string> $headers Response headers.
 * @return array<string, string>
 */
function dotalix_site_remove_pingback_header( array $headers ): array {
	unset( $headers['X-Pingback'], $headers['x-pingback'] );
	return $headers;
}

/**
 * Hide public user REST routes from unauthenticated visitors.
 *
 * @param array<string, mixed> $endpoints Registered REST endpoints.
 * @return array<string, mixed>
 */
function dotalix_site_hide_user_endpoints( array $endpoints ): array {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( preg_match( '#^/wp/v2/users(?:/|$)#', $route ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}

/**
 * Remove the users XML sitemap provider, which exposes author archive slugs.
 *
 * @param mixed  $provider Sitemap provider.
 * @param string $name     Provider name.
 * @return mixed
 */
function dotalix_site_disable_user_sitemap_provider( $provider, string $name ) {
	return 'users' === $name ? false : $provider;
}

/**
 * Do not resolve author scans to public author archive URLs.
 */
function dotalix_site_block_author_scan(): void {
	if ( ! is_author() || is_user_logged_in() ) {
		return;
	}

	wp_safe_redirect( home_url( '/' ), 301 );
	exit;
}

/**
 * Generic login error that does not confirm whether a username exists.
 */
function dotalix_site_generic_login_error(): string {
	return esc_html__( 'Identifiant ou mot de passe incorrect.', 'dotalix' );
}

/**
 * Normalize a fixed-window entry, resetting it when expired.
 *
 * @param mixed $entry  Stored entry.
 * @param int   $now    Current timestamp.
 * @param int   $window Window length in seconds.
 * @return array{start:int,count:int}
 */
function dotalix_site_fixed_window_entry( $entry, int $now, int $window ): array {
	$start = is_array( $entry ) ? (int) ( $entry['start'] ?? 0 ) : 0;
	$count = is_array( $entry ) ? (int) ( $entry['count'] ?? 0 ) : 0;

	if ( $start <= 0 || $start <= ( $now - $window ) ) {
		return array(
			'start' => $now,
			'count' => 0,
		);
	}
	return array(
		'start' => $start,
		'count' => $count,
	);
}

/**
 * Fixed-window rate-limit bucket.
 *
 * @param mixed $entry  Stored entry.
 * @param int   $now    Current timestamp.
 * @param int   $window Window length in seconds.
 * @param int   $max    Maximum requests per window.
 * @return array{limited:bool,entry:array{start:int,count:int},retry_after:int}
 */
function dotalix_site_rate_limit_bucket( $entry, int $now, int $window, int $max ): array {
	$current = dotalix_site_fixed_window_entry( $entry, $now, $window );
	$count   = $current['count'] + 1;

	return array(
		'limited'     => $count > $max,
		'entry'       => array(
			'start' => $current['start'],
			'count' => $count,
		),
		'retry_after' => max( 1, $window - ( $now - $current['start'] ) ),
	);
}

/**
 * Best-effort client IP; intentionally ignores spoofable forwarding headers.
 */
function dotalix_site_client_ip(): string {
	$raw_ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return filter_var( $raw_ip, FILTER_VALIDATE_IP ) ? $raw_ip : 'unknown';
}

/**
 * Rate-limit demo requests by the hashed client IP.
 *
 * @return array{limited:bool,retry_after:int}
 */
function dotalix_site_demo_request_rate_limited(): array {
	if ( defined( 'WP_ENVIRONMENT_TYPE' ) && 'local' === WP_ENVIRONMENT_TYPE ) {
		return array(
			'limited'     => false,
			'retry_after' => 0,
		);
	}

	$ip     = dotalix_site_client_ip();
	$key    = 'dotalix_demo_rl_' . hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) );
	$window = max( MINUTE_IN_SECONDS, (int) apply_filters( 'dotalix_demo_rate_limit_window', HOUR_IN_SECONDS ) );
	$max    = max( 1, (int) apply_filters( 'dotalix_demo_rate_limit_max', 5 ) );
	$now    = time();
	$result = dotalix_site_rate_limit_bucket( get_transient( $key ), $now, $window, $max );

	set_transient( $key, $result['entry'], $window );
	return array(
		'limited'     => $result['limited'],
		'retry_after' => $result['retry_after'],
	);
}

/**
 * Hashed login-throttle key for one username/client combination.
 *
 * @param string $username Login username.
 */
function dotalix_site_login_throttle_key( string $username ): string {
	$subject = strtolower( trim( $username ) ) . '|' . dotalix_site_client_ip();
	return 'dotalix_login_rl_' . hash_hmac( 'sha256', $subject, wp_salt( 'nonce' ) );
}

/**
 * Login throttle window in seconds.
 */
function dotalix_site_login_throttle_window(): int {
	return max( MINUTE_IN_SECONDS, (int) apply_filters( 'dotalix_login_throttle_window', 15 * MINUTE_IN_SECONDS ) );
}

/**
 * Maximum failed login attempts per window.
 */
function dotalix_site_login_throttle_max(): int {
	return max( 1, (int) apply_filters( 'dotalix_login_throttle_max', 5 ) );
}

/**
 * Whether this username/client combination is currently throttled.
 *
 * @param string $username Login username.
 */
function dotalix_site_login_is_throttled( string $username ): bool {
	if ( defined( 'WP_ENVIRONMENT_TYPE' ) && 'local' === WP_ENVIRONMENT_TYPE ) {
		return false;
	}

	$key   = dotalix_site_login_throttle_key( $username );
	$entry = dotalix_site_fixed_window_entry( get_transient( $key ), time(), dotalix_site_login_throttle_window() );
	return $entry['count'] >= dotalix_site_login_throttle_max();
}

/**
 * Stop password brute-force attempts before authentication.
 *
 * @param mixed  $user     Existing authentication result.
 * @param string $username Login username.
 * @param string $password Login password.
 * @return mixed
 */
function dotalix_site_filter_login_attempt( $user, string $username, string $password ) {
	if ( '' === trim( $username ) || '' === $password || ! dotalix_site_login_is_throttled( $username ) ) {
		return $user;
	}

	return new WP_Error(
		'dotalix_login_throttled',
		esc_html__( 'Trop de tentatives de connexion. Réessayez dans quelques minutes.', 'dotalix' )
	);
}

/**
 * Count a failed login in its fixed window.
 *
 * @param string $username Login username.
 */
function dotalix_site_record_login_failure( string $username ): void {
	if ( defined( 'WP_ENVIRONMENT_TYPE' ) && 'local' === WP_ENVIRONMENT_TYPE ) {
		return;
	}

	$key            = dotalix_site_login_throttle_key( $username );
	$window         = dotalix_site_login_throttle_window();
	$entry          = dotalix_site_fixed_window_entry( get_transient( $key ), time(), $window );
	$entry['count'] = (int) $entry['count'] + 1;
	set_transient( $key, $entry, $window );
}

/**
 * Clear the throttle after a successful login.
 *
 * @param string $username Login username.
 */
function dotalix_site_clear_login_failures( string $username ): void {
	delete_transient( dotalix_site_login_throttle_key( $username ) );
}
