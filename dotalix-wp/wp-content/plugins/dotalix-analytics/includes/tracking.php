<?php
/**
 * Privacy-conscious visitor tracking: sessions, pageviews, heartbeat, geolocation.
 *
 * Privacy model (CNIL audience-measurement exemption style):
 * - no cookies and no cross-day tracking: the session id is a keyed hash of the
 *   truncated IP, the user agent and the current date, so it rotates daily;
 * - only truncated IPs are stored (v4 /24, v6 /48); the full IP is used once,
 *   in memory, for the geolocation lookup and never written anywhere;
 * - logged-in users, bots and Do-Not-Track visitors are not tracked;
 * - data older than the retention window is deleted daily.
 *
 * @package DotalixAnalytics
 */

defined( 'ABSPATH' ) || exit;

// Storage is append-only measurement data written and read back as aggregates;
// caching and the WordPress query APIs do not apply to bespoke tables.
// phpcs:disable WordPress.DB.DirectDatabaseQuery

/**
 * Visits table name.
 */
function dotalix_analytics_visits_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'dotalix_visits';
}

/**
 * Pageviews table name.
 */
function dotalix_analytics_pageviews_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'dotalix_pageviews';
}

/**
 * Create or upgrade the tables and schedule the daily cleanup.
 */
function dotalix_analytics_activate(): void {
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	global $wpdb;
	$charset_collate = $wpdb->get_charset_collate();
	$visits          = dotalix_analytics_visits_table();
	$pageviews       = dotalix_analytics_pageviews_table();

	$sql = "CREATE TABLE {$visits} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		session_hash char(64) NOT NULL,
		ip_truncated varchar(45) NOT NULL DEFAULT '',
		started_at datetime NOT NULL,
		last_seen_at datetime NOT NULL,
		duration int(10) unsigned NOT NULL DEFAULT 0,
		pageviews smallint(5) unsigned NOT NULL DEFAULT 1,
		entry_page text NOT NULL,
		last_page text NOT NULL,
		referrer text NOT NULL,
		country varchar(100) NOT NULL DEFAULT '',
		country_code varchar(4) NOT NULL DEFAULT '',
		city varchar(100) NOT NULL DEFAULT '',
		lat decimal(9,6) DEFAULT NULL,
		lng decimal(9,6) DEFAULT NULL,
		browser varchar(100) NOT NULL DEFAULT '',
		os varchar(100) NOT NULL DEFAULT '',
		device varchar(20) NOT NULL DEFAULT '',
		PRIMARY KEY  (id),
		KEY session_hash (session_hash),
		KEY started_at (started_at),
		KEY last_seen_at (last_seen_at)
	) {$charset_collate};

	CREATE TABLE {$pageviews} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		visit_id bigint(20) unsigned NOT NULL,
		url text NOT NULL,
		viewed_at datetime NOT NULL,
		PRIMARY KEY  (id),
		KEY visit_id (visit_id),
		KEY viewed_at (viewed_at)
	) {$charset_collate};";

	dbDelta( $sql );

	update_option( 'dotalix_analytics_db_version', 3 );

	if ( ! wp_next_scheduled( 'dotalix_analytics_cleanup' ) ) {
		wp_schedule_event( time(), 'daily', 'dotalix_analytics_cleanup' );
	}
}

/**
 * Upgrade the schema for existing installations (dbDelta is idempotent).
 */
function dotalix_analytics_maybe_upgrade(): void {
	$version = (int) get_option( 'dotalix_analytics_db_version', 0 );
	if ( $version < 2 ) {
		dotalix_analytics_activate();
		return;
	}
	if ( $version < 3 ) {
		// Version 3 fixes reverse-proxy IP detection: purge cached geo lookups so
		// previously failed or empty results are retried immediately.
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '%transient%dotalix_geo_%'" );
		update_option( 'dotalix_analytics_db_version', 3 );
	}
}

/**
 * Remove the cleanup schedule (data is kept: deletion is an explicit choice).
 */
function dotalix_analytics_deactivate(): void {
	wp_clear_scheduled_hook( 'dotalix_analytics_cleanup' );
}

/**
 * Retention window in days (CNIL exemption caps audience data at 13 months).
 */
function dotalix_analytics_retention_days(): int {
	return min( 395, max( 1, (int) apply_filters( 'dotalix_analytics_retention_days', 180 ) ) );
}

/**
 * Truncate an IP so the stored form can no longer identify an individual.
 *
 * @param mixed $ip Raw IP address.
 */
function dotalix_analytics_anonymize_ip( $ip ): string {
	$ip = trim( (string) $ip );
	if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
		$parts    = explode( '.', $ip );
		$parts[3] = '0';
		return implode( '.', $parts );
	}
	if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
		$packed = inet_pton( $ip );
		if ( false !== $packed ) {
			// Keep the first 48 bits, zero the interface identifier.
			$anon = substr( $packed, 0, 6 ) . str_repeat( "\0", 10 );
			$full = inet_ntop( $anon );
			return is_string( $full ) ? $full : '';
		}
	}
	return '';
}

/**
 * Whether the IP is loopback/private/reserved (not routable, no geolocation).
 *
 * @param mixed $ip Raw IP address.
 */
function dotalix_analytics_is_local_ip( $ip ): bool {
	$ip = trim( (string) $ip );
	if ( '' === $ip ) {
		return true;
	}
	return ! filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );
}

/**
 * Loose bot detection on the user agent.
 *
 * @param mixed $ua User agent string.
 */
function dotalix_analytics_is_bot( $ua ): bool {
	$ua = strtolower( (string) $ua );
	if ( '' === $ua ) {
		return true;
	}
	return 1 === preg_match( '/bot|crawl|spider|slurp|fetch|headless|phantom|pingdom|uptime|lighthouse|curl|wget|python-requests|scrapy/', $ua );
}

/**
 * Classify the device family from the user agent.
 *
 * @param mixed $ua User agent string.
 */
function dotalix_analytics_device_type( $ua ): string {
	$ua = strtolower( (string) $ua );
	if ( preg_match( '/tablet|ipad/', $ua ) ) {
		return 'tablette';
	}
	if ( preg_match( '/mobile|iphone|android.*mobile|phone/', $ua ) ) {
		return 'mobile';
	}
	return 'ordinateur';
}

/**
 * Extract a short browser name from the user agent.
 *
 * @param mixed $ua User agent string.
 */
function dotalix_analytics_browser_name( $ua ): string {
	$ua = (string) $ua;
	if ( preg_match( '/Edg(?:e|A|iOS)?\//', $ua ) ) {
		return 'Edge';
	}
	if ( preg_match( '/OPR\/|Opera/', $ua ) ) {
		return 'Opera';
	}
	if ( preg_match( '/Firefox\//', $ua ) ) {
		return 'Firefox';
	}
	if ( preg_match( '/SamsungBrowser\//', $ua ) ) {
		return 'Samsung Internet';
	}
	if ( preg_match( '/Chrome\//', $ua ) ) {
		return 'Chrome';
	}
	if ( preg_match( '/Safari\//', $ua ) && preg_match( '/Version\//', $ua ) ) {
		return 'Safari';
	}
	return __( 'Autre', 'dotalix' );
}

/**
 * Extract a short OS name from the user agent.
 *
 * @param mixed $ua User agent string.
 */
function dotalix_analytics_os_name( $ua ): string {
	$ua = (string) $ua;
	if ( preg_match( '/Windows NT/', $ua ) ) {
		return 'Windows';
	}
	if ( preg_match( '/iPhone|iPad/', $ua ) ) {
		return 'iOS';
	}
	if ( preg_match( '/Mac OS X/', $ua ) ) {
		return 'macOS';
	}
	if ( preg_match( '/Android/', $ua ) ) {
		return 'Android';
	}
	if ( preg_match( '/Linux/', $ua ) ) {
		return 'Linux';
	}
	return __( 'Autre', 'dotalix' );
}

/**
 * Format a duration in seconds as a short French label.
 *
 * @param mixed $seconds Duration in seconds.
 */
function dotalix_analytics_format_duration( $seconds ): string {
	$seconds = max( 0, (int) $seconds );
	if ( $seconds < 60 ) {
		return sprintf( '%d s', $seconds );
	}
	$minutes = intdiv( $seconds, 60 );
	if ( $minutes < 60 ) {
		return sprintf( '%d min %02d s', $minutes, $seconds % 60 );
	}
	return sprintf( '%d h %02d min', intdiv( $minutes, 60 ), $minutes % 60 );
}

/**
 * Compute the daily-rotating session id (never reversible to the IP).
 *
 * @param string $truncated_ip Anonymized IP.
 * @param string $ua           User agent.
 * @param string $date         Y-m-d date.
 */
function dotalix_analytics_session_hash( string $truncated_ip, string $ua, string $date ): string {
	$salt = defined( 'AUTH_SALT' ) ? AUTH_SALT : 'dotalix-analytics';
	return hash_hmac( 'sha256', $truncated_ip . '|' . $ua . '|' . $date, $salt );
}

/**
 * Whether the current request must not be tracked.
 */
function dotalix_analytics_should_skip(): bool {
	if ( is_admin() || is_user_logged_in() || wp_doing_ajax() || wp_is_json_request() ) {
		return true;
	}
	if ( is_robots() || is_feed() || is_trackback() || is_preview() || is_customize_preview() ) {
		return true;
	}
	if ( isset( $_SERVER['HTTP_DNT'] ) && '1' === $_SERVER['HTTP_DNT'] ) {
		return true;
	}
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	return dotalix_analytics_is_bot( $ua );
}

/**
 * Pick the public client IP when the server sits behind a reverse proxy.
 *
 * Shared hosts commonly route requests through a local proxy: REMOTE_ADDR is
 * then a private address and the real visitor IP only exists in X-Forwarded-For.
 * The header is only trusted in that situation; with a public REMOTE_ADDR it is
 * ignored because clients can spoof it freely.
 *
 * @param string $remote_addr REMOTE_ADDR value.
 * @param string $forwarded   X-Forwarded-For value (comma-separated chain).
 */
function dotalix_analytics_extract_public_ip( string $remote_addr, string $forwarded ): string {
	$remote_addr = trim( $remote_addr );
	if ( ! filter_var( $remote_addr, FILTER_VALIDATE_IP ) ) {
		return '';
	}
	if ( ! dotalix_analytics_is_local_ip( $remote_addr ) ) {
		return $remote_addr;
	}
	foreach ( explode( ',', $forwarded ) as $candidate ) {
		$candidate = trim( $candidate );
		if ( filter_var( $candidate, FILTER_VALIDATE_IP ) && ! dotalix_analytics_is_local_ip( $candidate ) ) {
			return $candidate;
		}
	}
	// No public address in the chain: keep the original (local development).
	return $remote_addr;
}

/**
 * Current visitor IP from the server superglobal.
 */
function dotalix_analytics_visitor_ip(): string {
	$remote    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$forwarded = isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) : '';
	return dotalix_analytics_extract_public_ip( $remote, $forwarded );
}

/**
 * Resolve the geolocation for an IP, cached per truncated IP for a week.
 *
 * The full IP is used for this single lookup and never stored; only the
 * country/city result is kept.
 *
 * @param string $ip           Full visitor IP (in memory only).
 * @param string $truncated_ip Anonymized IP used as the cache key.
 * @return array{country:string,country_code:string,city:string}
 */
function dotalix_analytics_geolocate( string $ip, string $truncated_ip ): array {
	$empty = array(
		'country'      => '',
		'country_code' => '',
		'city'         => '',
		'lat'          => null,
		'lng'          => null,
	);

	if ( '' === $ip || dotalix_analytics_is_local_ip( $ip ) ) {
		return array_merge( $empty, array( 'country' => __( 'Réseau local', 'dotalix' ) ) );
	}

	$cache_key = 'dotalix_geo_' . md5( $truncated_ip );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$response = wp_remote_get(
		'https://ipwho.is/' . rawurlencode( $ip ) . '?fields=success,country,country_code,city,latitude,longitude',
		array(
			'timeout'    => 5,
			'user-agent' => 'DotalixAnalytics/1.0',
		)
	);

	$result = $empty;
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
		if ( is_array( $body ) && ! empty( $body['success'] ) ) {
			$result = array(
				'country'      => isset( $body['country'] ) ? (string) $body['country'] : '',
				'country_code' => isset( $body['country_code'] ) ? (string) $body['country_code'] : '',
				'city'         => isset( $body['city'] ) ? (string) $body['city'] : '',
				'lat'          => isset( $body['latitude'] ) && is_numeric( $body['latitude'] ) ? (float) $body['latitude'] : null,
				'lng'          => isset( $body['longitude'] ) && is_numeric( $body['longitude'] ) ? (float) $body['longitude'] : null,
			);
		}
	}

	// Only successful lookups are cached for a long time: a transient network
	// failure must not hide a visitor's location for a week.
	set_transient( $cache_key, $result, '' !== $result['country'] ? WEEK_IN_SECONDS : 5 * MINUTE_IN_SECONDS );
	return $result;
}

/**
 * Insert or update the visit for the current request and record the pageview.
 *
 * @param string $url    Page URL being viewed.
 * @param bool   $bump   Whether to count a new pageview (false for heartbeats).
 * @return int Visit id or 0 when skipped.
 */
function dotalix_analytics_record_hit( string $url, bool $bump = true ): int {
	global $wpdb;

	$ip = dotalix_analytics_visitor_ip();
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === $ip || dotalix_analytics_is_bot( $ua ) ) {
		return 0;
	}

	$truncated  = dotalix_analytics_anonymize_ip( $ip );
	$today      = current_time( 'Y-m-d' );
	$hash       = dotalix_analytics_session_hash( $truncated, $ua, $today );
	$now        = current_time( 'mysql' );
	$visits     = dotalix_analytics_visits_table();
	$url        = substr( $url, 0, 2000 );
	$referrer   = isset( $_SERVER['HTTP_REFERER'] ) ? substr( esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ), 0, 2000 ) : '';
	$site_host  = wp_parse_url( home_url(), PHP_URL_HOST );
	$refer_host = $referrer ? wp_parse_url( $referrer, PHP_URL_HOST ) : '';

	$visit_id = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT id FROM {$visits} WHERE session_hash = %s AND started_at >= %s ORDER BY id DESC LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$hash,
			$today . ' 00:00:00'
		)
	);

	if ( $visit_id ) {
		$existing   = $wpdb->get_row( $wpdb->prepare( "SELECT started_at, country FROM {$visits} WHERE id = %d", $visit_id ), ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$started_at = (string) ( $existing['started_at'] ?? $now );
		// Retry the lookup for sessions whose first attempt failed: without this a
		// single timeout would hide the location for the whole session lifetime.
		if ( '' === (string) ( $existing['country'] ?? '' ) && ! dotalix_analytics_is_local_ip( $ip ) ) {
			dotalix_analytics_defer_geolocation( $ip, $truncated, $hash, $today );
		}
		$wpdb->query(
			$wpdb->prepare(
				"UPDATE {$visits} SET last_seen_at = %s, duration = %d, last_page = %s, pageviews = pageviews + %d WHERE id = %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$now,
				max( 0, strtotime( $now ) - strtotime( $started_at ) ),
				$url,
				$bump ? 1 : 0,
				$visit_id
			)
		);
	} else {
		$geo = array(
			'country'      => '',
			'country_code' => '',
			'city'         => '',
			'lat'          => null,
			'lng'          => null,
		);
		// Local/private IPs resolve synchronously (no network); public lookups are deferred.
		if ( dotalix_analytics_is_local_ip( $ip ) ) {
			$geo = dotalix_analytics_geolocate( $ip, $truncated );
		} else {
			dotalix_analytics_defer_geolocation( $ip, $truncated, $hash, $today );
		}

		$row = array(
			'session_hash' => $hash,
			'ip_truncated' => $truncated,
			'started_at'   => $now,
			'last_seen_at' => $now,
			'duration'     => 0,
			'pageviews'    => 1,
			'entry_page'   => $url,
			'last_page'    => $url,
			'referrer'     => ( $referrer && $refer_host !== $site_host ) ? $referrer : '',
			'country'      => $geo['country'],
			'country_code' => $geo['country_code'],
			'city'         => $geo['city'],
			'browser'      => dotalix_analytics_browser_name( $ua ),
			'os'           => dotalix_analytics_os_name( $ua ),
			'device'       => dotalix_analytics_device_type( $ua ),
		);
		if ( null !== $geo['lat'] && null !== $geo['lng'] ) {
			$row['lat'] = $geo['lat'];
			$row['lng'] = $geo['lng'];
		}
		$wpdb->insert( $visits, $row );
		$visit_id = (int) $wpdb->insert_id;
	}

	if ( $visit_id && $bump ) {
		$wpdb->insert(
			dotalix_analytics_pageviews_table(),
			array(
				'visit_id'  => $visit_id,
				'url'       => $url,
				'viewed_at' => $now,
			)
		);
	}

	return $visit_id;
}

/**
 * Resolve the geolocation after the response has been sent when possible.
 *
 * @param string $ip           Full IP (memory only).
 * @param string $truncated_ip Anonymized cache key.
 * @param string $hash         Session hash of the visit to update.
 * @param string $today        Y-m-d date scoping the session.
 */
function dotalix_analytics_defer_geolocation( string $ip, string $truncated_ip, string $hash, string $today ): void {
	register_shutdown_function(
		static function () use ( $ip, $truncated_ip, $hash, $today ): void {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			}
			$geo = dotalix_analytics_geolocate( $ip, $truncated_ip );
			if ( empty( $geo['country'] ) ) {
				return;
			}
			global $wpdb;
			if ( null !== $geo['lat'] && null !== $geo['lng'] ) {
				$wpdb->query(
					$wpdb->prepare(
						"UPDATE {$wpdb->prefix}dotalix_visits SET country = %s, country_code = %s, city = %s, lat = %f, lng = %f WHERE session_hash = %s AND started_at >= %s AND country = ''",
						$geo['country'],
						$geo['country_code'],
						$geo['city'],
						$geo['lat'],
						$geo['lng'],
						$hash,
						$today . ' 00:00:00'
					)
				);
			} else {
				$wpdb->query(
					$wpdb->prepare(
						"UPDATE {$wpdb->prefix}dotalix_visits SET country = %s, country_code = %s, city = %s WHERE session_hash = %s AND started_at >= %s AND country = ''",
						$geo['country'],
						$geo['country_code'],
						$geo['city'],
						$hash,
						$today . ' 00:00:00'
					)
				);
			}
		}
	);
}

/**
 * Track a front-end page load.
 */
function dotalix_analytics_track(): void {
	if ( ! is_singular() && ! is_front_page() && ! is_home() && ! is_archive() && ! is_search() && ! is_404() ) {
		return;
	}
	if ( dotalix_analytics_should_skip() ) {
		return;
	}

	// Only the path is kept: query strings may carry personal data and add no measurement value here.
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$path        = strtok( $request_uri, '?' );
	$home_path   = (string) wp_parse_url( home_url(), PHP_URL_PATH );
	if ( '' !== $home_path && str_starts_with( $path, $home_path ) ) {
		$path = substr( $path, strlen( $home_path ) );
	}
	$url = home_url( $path );
	dotalix_analytics_record_hit( $url, true );
}

/**
 * Enqueue the heartbeat tracker for non-logged-in visitors.
 */
function dotalix_analytics_enqueue_tracker(): void {
	if ( dotalix_analytics_should_skip() ) {
		return;
	}

	wp_enqueue_script(
		'dotalix-analytics-tracker',
		plugins_url( 'assets/tracker.js', __DIR__ ),
		array(),
		(string) filemtime( __DIR__ . '/../assets/tracker.js' ),
		true
	);
	wp_add_inline_script(
		'dotalix-analytics-tracker',
		'window.dotalixAnalytics=' . wp_json_encode(
			array(
				'endpoint' => esc_url_raw( rest_url( 'dotalix/v1/analytics-hit' ) ),
				'interval' => 30,
			)
		) . ';',
		'before'
	);
}

/**
 * Register the heartbeat endpoint.
 */
function dotalix_analytics_register_rest_routes(): void {
	register_rest_route(
		'dotalix/v1',
		'/analytics-hit',
		array(
			'methods'             => 'POST',
			'callback'            => 'dotalix_analytics_rest_heartbeat',
			'permission_callback' => '__return_true',
		)
	);
}

/**
 * Heartbeat: refresh last_seen/duration without counting a pageview.
 *
 * @param WP_REST_Request $request Request.
 */
function dotalix_analytics_rest_heartbeat( WP_REST_Request $request ): WP_REST_Response {
	$url  = (string) $request->get_param( 'url' );
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( '' === $url || wp_parse_url( home_url(), PHP_URL_HOST ) !== $host ) {
		$url = home_url( '/' );
	}

	dotalix_analytics_record_hit( $url, false );

	return new WP_REST_Response( null, 204 );
}

/**
 * Delete measurements older than the retention window.
 */
function dotalix_analytics_prune_old_data(): void {
	global $wpdb;
	$cutoff = wp_date( 'Y-m-d H:i:s', time() - dotalix_analytics_retention_days() * DAY_IN_SECONDS );

	$visits = dotalix_analytics_visits_table();
	$pages  = dotalix_analytics_pageviews_table();

	$wpdb->query(
		$wpdb->prepare(
			"DELETE p FROM {$pages} p LEFT JOIN {$visits} v ON p.visit_id = v.id WHERE v.id IS NULL OR v.started_at < %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$cutoff
		)
	);
	$wpdb->query( $wpdb->prepare( "DELETE FROM {$visits} WHERE started_at < %s", $cutoff ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
}
