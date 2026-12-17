<?php
/**
 * Static page cache for anonymous visitors.
 *
 * Pages are stored as flat HTML files in wp-content/dotalix-cache/ and served
 * either by the advanced-cache.php drop-in (before WordPress boots, when the
 * "early_cache" setting is on) or on `plugins_loaded`.
 *
 * @package DotalixPerformance
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache directory inside wp-content.
 */
function dotalix_perf_cache_dir(): string {
	return WP_CONTENT_DIR . '/dotalix-cache';
}

/**
 * Try to serve a cached response and stop the request early.
 */
function dotalix_perf_cache_serve_request(): void {
	$settings = dotalix_perf_settings();
	if (
		! $settings['cache_enabled']
		|| is_admin()
		|| ( defined( 'REST_REQUEST' ) && REST_REQUEST )
		|| ( defined( 'DOING_AJAX' ) && DOING_AJAX )
		|| ( defined( 'DOING_CRON' ) && DOING_CRON )
		|| ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST )
		|| ( defined( 'WP_CLI' ) && WP_CLI )
	) {
		return;
	}
	if ( dotalix_perf_early_serve( dotalix_perf_cache_dir(), (int) $settings['cache_ttl'] ) ) {
		exit;
	}
}

/**
 * Whether the current request's response may be stored in the cache.
 */
function dotalix_perf_cache_storable(): bool {
	if ( is_user_logged_in() || is_404() || is_search() || is_preview() || is_trackback() ) {
		return false;
	}
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : 'GET';
	$uri    = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- names only, never values.
	return 'GET' === $method && dotalix_perf_early_eligible( $method, $uri, $_COOKIE );
}

/**
 * Start output buffering so the rendered page can be stored.
 */
function dotalix_perf_cache_start(): void {
	$settings = dotalix_perf_settings();
	if ( $settings['cache_enabled'] && dotalix_perf_cache_storable() ) {
		ob_start( 'dotalix_perf_cache_store' );
	}
}

/**
 * Persist the rendered HTML (ob_start callback) and return it unchanged.
 *
 * @param string $html Rendered page.
 */
function dotalix_perf_cache_store( string $html ): string {
	if ( 200 !== http_response_code() || '' === trim( $html ) ) {
		return $html;
	}
	foreach ( headers_list() as $header ) {
		if ( 0 === stripos( $header, 'Set-Cookie' ) ) {
			return $html;
		}
	}

	$dir = dotalix_perf_cache_dir();
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$file = $dir . '/' . dotalix_perf_early_key( $host, $uri );
	$tmp  = $file . '.' . wp_generate_uuid4() . '.tmp';
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- flat cache file.
	if ( false !== file_put_contents( $tmp, $html, LOCK_EX ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename -- atomic cache write.
		rename( $tmp, $file );
	}
	if ( ! headers_sent() ) {
		header( 'X-Dotalix-Cache: miss' );
	}
	return $html;
}

/**
 * Cached page files matching a glob pattern.
 *
 * @param string $pattern File name pattern inside the cache dir.
 * @return string[]
 */
function dotalix_perf_cache_files( string $pattern = 'page-*.html' ): array {
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_glob -- own cache dir.
	$files = glob( dotalix_perf_cache_dir() . '/' . $pattern );
	return is_array( $files ) ? $files : array();
}

/**
 * Delete every cached page.
 */
function dotalix_perf_cache_flush(): void {
	foreach ( dotalix_perf_cache_files( 'page-*.html*' ) as $file ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- cache purge.
		unlink( $file );
	}
}

/**
 * Number and size of cached pages.
 *
 * @return array{count:int,bytes:int}
 */
function dotalix_perf_cache_stats(): array {
	$count = 0;
	$bytes = 0;
	foreach ( dotalix_perf_cache_files() as $file ) {
		++$count;
		$bytes += (int) filesize( $file );
	}
	return array(
		'count' => $count,
		'bytes' => $bytes,
	);
}

/**
 * Prepare the cache directory (and block direct web access to it).
 */
function dotalix_perf_cache_setup_dir(): void {
	$dir = dotalix_perf_cache_dir();
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	$htaccess = $dir . '/.htaccess';
	if ( ! is_file( $htaccess ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- own cache dir.
		file_put_contents( $htaccess, "Require all denied\nDeny from all\n" );
	}
}

/**
 * Plugin activation: create the cache directory.
 */
function dotalix_perf_activate(): void {
	dotalix_perf_cache_setup_dir();
}

/**
 * Path of the advanced-cache.php drop-in.
 */
function dotalix_perf_dropin_path(): string {
	return WP_CONTENT_DIR . '/advanced-cache.php';
}

/**
 * Content of the generated advanced-cache.php drop-in.
 *
 * @param int $ttl Baked-in cache TTL (seconds).
 */
function dotalix_perf_dropin_contents( int $ttl ): string {
	$loader = __DIR__ . '/cache-early.php';
	$dir    = dotalix_perf_cache_dir();
	return '<?php' . "\n"
		. '/* Generated by dotalix-performance — early page cache loader. */' . "\n"
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- generating PHP code.
		. '$dotalix_perf_loader = ' . var_export( $loader, true ) . ';' . "\n"
		. "if ( file_exists( \$dotalix_perf_loader ) ) {\n"
		. "	require \$dotalix_perf_loader;\n"
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_var_export -- generating PHP code.
		. '	if ( function_exists( \'dotalix_perf_early_serve\' ) && dotalix_perf_early_serve( ' . var_export( $dir, true ) . ", {$ttl} ) ) {\n"
		. "		exit;\n"
		. "	}\n"
		. "}\n";
}

/**
 * Whether wp-config.php already defines WP_CACHE.
 */
function dotalix_perf_wp_config_has_cache(): bool {
	foreach ( array( ABSPATH . 'wp-config.php', dirname( ABSPATH ) . '/wp-config.php' ) as $config ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- config probe.
		if ( is_file( $config ) && preg_match( '/define\s*\(\s*[\'"]WP_CACHE/', (string) file_get_contents( $config ) ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Add `define( 'WP_CACHE', true );` to wp-config.php when missing.
 *
 * @return bool True when the constant is present after the call.
 */
function dotalix_perf_wp_config_enable_cache(): bool {
	if ( dotalix_perf_wp_config_has_cache() ) {
		return true;
	}
	foreach ( array( ABSPATH . 'wp-config.php', dirname( ABSPATH ) . '/wp-config.php' ) as $config ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_is_writable -- plain config file probe.
		if ( ! is_file( $config ) || ! is_writable( $config ) ) {
			continue;
		}
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- config edit.
		$contents = (string) file_get_contents( $config );
		$updated  = preg_replace( '/^<\?php/', "<?php\ndefine( 'WP_CACHE', true );", $contents, 1 );
		if ( $updated && $updated !== $contents ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- config edit.
			return false !== file_put_contents( $config, $updated, LOCK_EX );
		}
	}
	return false;
}

/**
 * Install the advanced-cache.php drop-in and enable WP_CACHE.
 *
 * @return string Empty string on success, error key otherwise.
 */
function dotalix_perf_early_cache_enable(): string {
	$settings = dotalix_perf_settings();
	dotalix_perf_cache_setup_dir();
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- drop-in install.
	if ( false === file_put_contents( dotalix_perf_dropin_path(), dotalix_perf_dropin_contents( (int) $settings['cache_ttl'] ), LOCK_EX ) ) {
		return 'dropin';
	}
	return dotalix_perf_wp_config_enable_cache() ? '' : 'wp-config';
}

/**
 * Remove our advanced-cache.php drop-in (leaves WP_CACHE, harmless alone).
 */
function dotalix_perf_early_cache_disable(): void {
	$file = dotalix_perf_dropin_path();
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- drop-in probe.
	if ( is_file( $file ) && str_contains( (string) file_get_contents( $file ), 'dotalix-performance' ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- own drop-in.
		unlink( $file );
	}
}
