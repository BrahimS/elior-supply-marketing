<?php
/**
 * Statistiques admin screen: live visitors, sessions, graphs.
 *
 * @package DotalixAnalytics
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.DB.DirectDatabaseQuery -- bespoke measurement tables, aggregates only.

/**
 * Register the top-level Statistiques menu.
 */
function dotalix_analytics_add_menu(): void {
	add_menu_page(
		__( 'Statistiques du site', 'dotalix' ),
		__( 'Statistiques', 'dotalix' ),
		'manage_options',
		'dotalix-analytics',
		'dotalix_analytics_render_page',
		'dashicons-chart-line',
		4
	);
}

/**
 * Count visits seen within the last minutes.
 *
 * @param int $minutes Activity window.
 */
function dotalix_analytics_live_count( int $minutes = 5 ): int {
	global $wpdb;
	return (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->prefix}dotalix_visits WHERE last_seen_at >= %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			wp_date( 'Y-m-d H:i:s', time() - $minutes * MINUTE_IN_SECONDS )
		)
	);
}

/**
 * Aggregate counters for a day range ending today.
 *
 * @param int $days Number of days (including today).
 * @return array{visits:int,pageviews:int,avg_duration:int}
 */
function dotalix_analytics_totals( int $days ): array {
	global $wpdb;
	$since = wp_date( 'Y-m-d 00:00:00', time() - ( $days - 1 ) * DAY_IN_SECONDS );
	$row   = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT COUNT(*) AS visits, COALESCE(SUM(pageviews), 0) AS pageviews, COALESCE(AVG(duration), 0) AS avg_duration FROM {$wpdb->prefix}dotalix_visits WHERE started_at >= %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$since
		),
		ARRAY_A
	);
	$row   = is_array( $row ) ? $row : array();
	return array(
		'visits'       => (int) ( $row['visits'] ?? 0 ),
		'pageviews'    => (int) ( $row['pageviews'] ?? 0 ),
		'avg_duration' => (int) ( $row['avg_duration'] ?? 0 ),
	);
}

/**
 * Daily visit counts for the bar chart.
 *
 * @param int $days Number of days.
 * @return array<string,int> Date => visits.
 */
function dotalix_analytics_daily_counts( int $days ): array {
	global $wpdb;
	$since = wp_date( 'Y-m-d', time() - ( $days - 1 ) * DAY_IN_SECONDS );
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT DATE(started_at) AS day, COUNT(*) AS visits FROM {$wpdb->prefix}dotalix_visits WHERE started_at >= %s GROUP BY DATE(started_at)", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$since . ' 00:00:00'
		),
		ARRAY_A
	);

	$counts = array();
	foreach ( (array) $rows as $row ) {
		$counts[ $row['day'] ] = (int) $row['visits'];
	}

	$series = array();
	for ( $i = $days - 1; $i >= 0; $i-- ) {
		$day            = wp_date( 'Y-m-d', time() - $i * DAY_IN_SECONDS );
		$series[ $day ] = $counts[ $day ] ?? 0;
	}
	return $series;
}

/**
 * Recent visits with geo, duration and pages.
 *
 * @param int $limit Max rows.
 */
function dotalix_analytics_recent_visits( int $limit = 50 ): array {
	global $wpdb;
	return (array) $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}dotalix_visits ORDER BY started_at DESC LIMIT %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$limit
		),
		ARRAY_A
	);
}

/**
 * Visits active within the last minutes.
 *
 * @param int $minutes Activity window.
 */
function dotalix_analytics_live_visits( int $minutes = 5 ): array {
	global $wpdb;
	return (array) $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM {$wpdb->prefix}dotalix_visits WHERE last_seen_at >= %s ORDER BY last_seen_at DESC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			wp_date( 'Y-m-d H:i:s', time() - $minutes * MINUTE_IN_SECONDS )
		),
		ARRAY_A
	);
}

/**
 * Most viewed pages over a day range.
 *
 * @param int $days  Number of days.
 * @param int $limit Max rows.
 */
function dotalix_analytics_top_pages( int $days = 30, int $limit = 10 ): array {
	global $wpdb;
	return (array) $wpdb->get_results(
		$wpdb->prepare(
			"SELECT url, COUNT(*) AS hits FROM {$wpdb->prefix}dotalix_pageviews WHERE viewed_at >= %s GROUP BY url ORDER BY hits DESC LIMIT %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			wp_date( 'Y-m-d 00:00:00', time() - ( $days - 1 ) * DAY_IN_SECONDS ),
			$limit
		),
		ARRAY_A
	);
}

/**
 * Most frequent countries over a day range.
 *
 * @param int $days  Number of days.
 * @param int $limit Max rows.
 */
function dotalix_analytics_top_countries( int $days = 30, int $limit = 10 ): array {
	global $wpdb;
	return (array) $wpdb->get_results(
		$wpdb->prepare(
			"SELECT country, COUNT(*) AS visits FROM {$wpdb->prefix}dotalix_visits WHERE started_at >= %s AND country <> '' GROUP BY country ORDER BY visits DESC LIMIT %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			wp_date( 'Y-m-d 00:00:00', time() - ( $days - 1 ) * DAY_IN_SECONDS ),
			$limit
		),
		ARRAY_A
	);
}

/**
 * Visitor coordinates for the world map, aggregated over a day range.
 *
 * @param int $days Number of days.
 * @return array<int,array{lat:float,lng:float,city:string,country:string,visits:int}>
 */
function dotalix_analytics_map_points( int $days = 30 ): array {
	global $wpdb;
	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT MAX(lat) AS lat, MAX(lng) AS lng, MAX(city) AS city, MAX(country) AS country, COUNT(*) AS visits FROM {$wpdb->prefix}dotalix_visits WHERE started_at >= %s AND lat IS NOT NULL AND lng IS NOT NULL GROUP BY ROUND(lat, 1), ROUND(lng, 1) ORDER BY visits DESC LIMIT 200", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			wp_date( 'Y-m-d 00:00:00', time() - ( $days - 1 ) * DAY_IN_SECONDS )
		),
		ARRAY_A
	);
	return array_map(
		static function ( array $row ): array {
			return array(
				'lat'     => (float) $row['lat'],
				'lng'     => (float) $row['lng'],
				'city'    => (string) $row['city'],
				'country' => (string) $row['country'],
				'visits'  => (int) $row['visits'],
			);
		},
		(array) $rows
	);
}

/**
 * Convert coordinates to percentage offsets matching the equirectangular map.
 *
 * @param float $lat Latitude.
 * @param float $lng Longitude.
 * @return array{x:float,y:float}
 */
function dotalix_analytics_project( float $lat, float $lng ): array {
	return array(
		'x' => ( $lng + 180 ) / 360 * 100,
		'y' => ( 90 - $lat ) / 180 * 100,
	);
}

/**
 * Render the world map panel with visitor dots.
 *
 * @param array $points Aggregated recent coordinates.
 * @param array $live   Live visit rows.
 */
function dotalix_analytics_render_map( array $points, array $live ): void {
	$svg_file = dirname( __DIR__ ) . '/assets/world.svg';
	if ( ! file_exists( $svg_file ) ) {
		return;
	}

	$live_keys = array();
	foreach ( $live as $visit ) {
		if ( null !== $visit['lat'] && null !== $visit['lng'] ) {
			$live_keys[ round( (float) $visit['lat'], 1 ) . '|' . round( (float) $visit['lng'], 1 ) ] = $visit;
		}
	}

	$counts     = array_map( static fn( array $p ): int => $p['visits'], $points );
	$max_visits = $counts ? max( 1, max( $counts ) ) : 1;
	?>
	<div class="dotalix-map-panel">
		<div class="dotalix-map-head">
			<h2><?php esc_html_e( 'Carte des visiteurs', 'dotalix' ); ?></h2>
			<div class="dotalix-map-legend">
				<span><i class="dotalix-dot live"></i> <?php esc_html_e( 'en direct', 'dotalix' ); ?></span>
				<span><i class="dotalix-dot recent"></i> <?php esc_html_e( '30 derniers jours', 'dotalix' ); ?></span>
			</div>
			<?php
			$live_places = array();
			foreach ( $live as $visit ) {
				$place = dotalix_analytics_location_label( $visit );
				if ( '—' !== $place ) {
					$live_places[] = $place;
				}
			}
			$live_places = array_unique( $live_places );
			?>
			<?php if ( ! empty( $live_places ) ) : ?>
				<p class="dotalix-map-live-text">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: comma-separated list of live visitor locations. */
							__( 'En direct : %s', 'dotalix' ),
							implode( ' · ', $live_places )
						)
					);
					?>
				</p>
			<?php endif; ?>
		</div>
		<div class="dotalix-map">
			<?php echo file_get_contents( $svg_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents,WordPress.Security.EscapeOutput.OutputNotEscaped -- static generated asset, no user input. ?>
			<?php foreach ( $points as $point ) : ?>
				<?php
				$pos     = dotalix_analytics_project( $point['lat'], $point['lng'] );
				$key     = round( $point['lat'], 1 ) . '|' . round( $point['lng'], 1 );
				$is_live = isset( $live_keys[ $key ] );
				$size    = 6 + (int) round( ( $point['visits'] / $max_visits ) * 10 );
				$where   = dotalix_analytics_location_label(
                    array(
						'city'    => $point['city'],
						'country' => $point['country'],
                    )
                );
				/* translators: 1: location, 2: visit count. */
				$dot_label = sprintf( __( '%1$s — %2$d visite(s)', 'dotalix' ), '—' === $where ? $point['country'] : $where, $point['visits'] );
				?>
				<span
					class="dotalix-visitor-dot <?php echo $is_live ? 'live' : 'recent'; ?>"
					style="left:<?php echo esc_attr( (string) round( $pos['x'], 2 ) ); ?>%;top:<?php echo esc_attr( (string) round( $pos['y'], 2 ) ); ?>%;width:<?php echo esc_attr( (string) $size ); ?>px;height:<?php echo esc_attr( (string) $size ); ?>px"
					title="<?php echo esc_attr( $dot_label ); ?>"
				></span>
			<?php endforeach; ?>
			<?php if ( empty( $points ) ) : ?>
				<p class="dotalix-map-empty"><?php esc_html_e( 'Les positions apparaîtront ici dès les premières visites géolocalisées.', 'dotalix' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Location label for a visit row.
 *
 * @param array $visit Visit row.
 */
function dotalix_analytics_location_label( array $visit ): string {
	$parts = array_filter( array( $visit['city'] ?? '', $visit['country'] ?? '' ) );
	return $parts ? implode( ', ', $parts ) : '—';
}

/**
 * Format a stored datetime in French long form, e.g. "samedi 5 décembre 2026 à 15:58".
 *
 * @param string $mysql_datetime Site-local datetime string.
 */
function dotalix_analytics_format_datetime( string $mysql_datetime ): string {
	$timestamp = strtotime( $mysql_datetime );
	if ( ! $timestamp ) {
		return $mysql_datetime;
	}
	return date_i18n( 'l j F Y \\à H:i', $timestamp );
}

/**
 * Shorten a URL to its path for compact display.
 *
 * @param string $url Full URL.
 */
function dotalix_analytics_short_url( string $url ): string {
	$path = wp_parse_url( $url, PHP_URL_PATH );
	return $path ? $path : $url;
}

/**
 * Render an inline SVG bar chart of daily visits.
 *
 * @param array<string,int> $series Date => visits.
 */
function dotalix_analytics_render_chart( array $series ): void {
	$max    = max( 1, max( $series ) );
	$width  = 720;
	$height = 140;
	$count  = count( $series );
	$bar_w  = $count ? max( 4, intdiv( $width, $count ) - 3 ) : 8;

	echo '<svg viewBox="0 0 ' . esc_attr( (string) $width ) . ' ' . esc_attr( (string) $height ) . '" style="width:100%;max-width:100%;height:auto;background:#fff;border:1px solid #dcdcde" role="img" aria-label="' . esc_attr__( 'Visites par jour', 'dotalix' ) . '">';
	$x     = 0;
	$index = 0;
	foreach ( $series as $day => $visits ) {
		$bar_h = (int) round( ( $visits / $max ) * ( $height - 30 ) );
		$y     = $height - 20 - $bar_h;
		echo '<rect x="' . esc_attr( (string) $x ) . '" y="' . esc_attr( (string) $y ) . '" width="' . esc_attr( (string) $bar_w ) . '" height="' . esc_attr( (string) max( 1, $bar_h ) ) . '" fill="#2271b1">';
		echo '<title>' . esc_html( $day . ' : ' . $visits ) . '</title></rect>';
		if ( 0 === $index % 5 ) {
			echo '<text x="' . esc_attr( (string) $x ) . '" y="' . esc_attr( (string) ( $height - 5 ) ) . '" font-size="9" fill="#646970">' . esc_html( gmdate( 'd/m', strtotime( $day ) ) ) . '</text>';
		}
		$x += $bar_w + 3;
		++$index;
	}
	echo '</svg>';
}

/**
 * Render the Statistiques screen.
 */
function dotalix_analytics_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Accès refusé.', 'dotalix' ), 403 );
	}

	$live       = dotalix_analytics_live_visits();
	$today      = dotalix_analytics_totals( 1 );
	$week       = dotalix_analytics_totals( 7 );
	$month      = dotalix_analytics_totals( 30 );
	$series     = dotalix_analytics_daily_counts( 30 );
	$recents    = dotalix_analytics_recent_visits( 50 );
	$top_pages  = dotalix_analytics_top_pages();
	$top_geo    = dotalix_analytics_top_countries();
	$map_points = dotalix_analytics_map_points( 30 );
	?>
	<div class="wrap">
		<div class="dotalix-title-row">
			<h1><?php esc_html_e( 'Statistiques du site', 'dotalix' ); ?></h1>
			<span class="dotalix-live-badge"><i></i><?php echo esc_html( sprintf( /* translators: %d: live visitor count. */ _n( '%d visiteur en ligne', '%d visiteurs en ligne', count( $live ), 'dotalix' ), count( $live ) ) ); ?></span>
			<span class="dotalix-refresh-note"><?php esc_html_e( 'Actualisation automatique toutes les 60 s', 'dotalix' ); ?></span>
		</div>
		<style>
			.dotalix-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin:16px 0 20px}
			.dotalix-kpi{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:14px 18px;box-shadow:0 1px 2px rgba(0,0,0,.04);border-top:3px solid #2271b1;transition:box-shadow .15s}
			.dotalix-kpi:hover{box-shadow:0 2px 6px rgba(0,0,0,.1)}
			.dotalix-kpi strong{display:block;font-size:26px;line-height:1.2;color:#1d2327}
			.dotalix-kpi span{color:#646970;font-size:12px;text-transform:uppercase;letter-spacing:.4px}
			.dotalix-kpi.accent-live{border-top-color:#00a32a}
			.dotalix-kpi.accent-live strong{color:#00a32a}
			.dotalix-panels{display:flex;gap:16px;flex-wrap:wrap;margin-top:20px}
			.dotalix-panel{background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:14px 18px;flex:1;min-width:280px;box-shadow:0 1px 2px rgba(0,0,0,.04)}
			.dotalix-panel h2{margin-top:4px}
			.dotalix-map-panel{background:#0c1f33;border-radius:10px;padding:16px 20px 20px;margin:20px 0;box-shadow:0 2px 8px rgba(0,0,0,.25)}
			.dotalix-map-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap}
			.dotalix-map-head h2{color:#fff;font-size:16px;margin:0 0 10px}
			.dotalix-map-legend{display:flex;gap:16px;color:#a8c2da;font-size:12px;margin-bottom:10px}
			.dotalix-map-legend span{display:inline-flex;align-items:center;gap:6px}
			.dotalix-dot{display:inline-block;width:8px;height:8px;border-radius:50%}
			.dotalix-dot.live{background:#2ce08a}
			.dotalix-dot.recent{background:#4ea3e8}
			.dotalix-map{position:relative;border-radius:8px;overflow:hidden;background:#0b2239}
			.dotalix-map svg{display:block;width:100%;height:auto}
			.dotalix-map svg use{fill:#1e4062}
			.dotalix-visitor-dot{position:absolute;border-radius:50%;transform:translate(-50%,-50%);cursor:default;z-index:2}
			.dotalix-visitor-dot.recent{background:#4ea3e8;box-shadow:0 0 6px 1px rgba(78,163,232,.8);opacity:.9}
			.dotalix-visitor-dot.live{background:#2ce08a;box-shadow:0 0 8px 2px rgba(44,224,138,.9);animation:dotalix-pulse 1.6s ease-out infinite}
			@keyframes dotalix-pulse{0%{box-shadow:0 0 0 0 rgba(44,224,138,.7)}70%{box-shadow:0 0 0 9px rgba(44,224,138,0)}100%{box-shadow:0 0 0 0 rgba(44,224,138,0)}}
			.dotalix-map-empty{position:absolute;inset:auto 0 12px;text-align:center;color:#7d9bbd;font-size:13px;margin:0}
			.dotalix-map-live-text{color:#c8e6d4;font-size:13px;margin:0 0 12px}
			.dotalix-live-badge{display:inline-flex;align-items:center;gap:8px;background:#e7f6ec;border:1px solid #00a32a33;color:#00a32a;border-radius:20px;padding:4px 14px;font-weight:600;font-size:13px;margin-left:12px}
			.dotalix-live-badge i{width:8px;height:8px;border-radius:50%;background:#00a32a;animation:dotalix-pulse 1.6s ease-out infinite}
			.dotalix-refresh-note{color:#787c82;font-size:12px;margin-left:auto}
			.dotalix-title-row{display:flex;align-items:center;flex-wrap:wrap;gap:8px}
			.wrap .widefat{border-radius:6px;overflow:hidden}
			h2 .dotalix-h2{font-size:15px}
		</style>
		<script>
		(function(){
			setInterval(function(){
				if(document.visibilityState==='visible'){window.location.reload();}
			},60000);
		})();
		</script>

		<div class="dotalix-kpis">
			<div class="dotalix-kpi accent-live"><strong><?php echo esc_html( (string) count( $live ) ); ?></strong><span><?php esc_html_e( 'visiteurs en ce moment', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $today['visits'] ); ?></strong><span><?php esc_html_e( 'visites aujourd’hui', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $today['pageviews'] ); ?></strong><span><?php esc_html_e( 'pages vues aujourd’hui', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( dotalix_analytics_format_duration( $today['avg_duration'] ) ); ?></strong><span><?php esc_html_e( 'durée moyenne (aujourd’hui)', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $week['visits'] ); ?></strong><span><?php esc_html_e( 'visites sur 7 jours', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $month['visits'] ); ?></strong><span><?php esc_html_e( 'visites sur 30 jours', 'dotalix' ); ?></span></div>
		</div>

		<?php dotalix_analytics_render_map( $map_points, $live ); ?>

		<h2><?php esc_html_e( 'Visites par jour (30 derniers jours)', 'dotalix' ); ?></h2>
		<?php dotalix_analytics_render_chart( $series ); ?>

		<h2><?php esc_html_e( 'Visiteurs en direct', 'dotalix' ); ?></h2>
		<table class="widefat striped">
			<thead><tr>
				<th><?php esc_html_e( 'Localisation', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Page actuelle', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Durée', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Pages', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Appareil', 'dotalix' ); ?></th>
			</tr></thead>
			<tbody>
				<?php if ( empty( $live ) ) : ?>
					<tr><td colspan="5"><?php esc_html_e( 'Aucun visiteur actif dans les 5 dernières minutes.', 'dotalix' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $live as $visit ) : ?>
						<tr>
							<td><?php echo esc_html( dotalix_analytics_location_label( $visit ) ); ?></td>
							<td><code><?php echo esc_html( dotalix_analytics_short_url( (string) $visit['last_page'] ) ); ?></code></td>
							<td><?php echo esc_html( dotalix_analytics_format_duration( (int) $visit['duration'] ) ); ?></td>
							<td><?php echo esc_html( (string) $visit['pageviews'] ); ?></td>
							<td><?php echo esc_html( trim( ( $visit['browser'] ?? '' ) . ' / ' . ( $visit['device'] ?? '' ), ' /' ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<div class="dotalix-panels">
			<div class="dotalix-panel">
				<h2><?php esc_html_e( 'Pages les plus vues (30 jours)', 'dotalix' ); ?></h2>
				<table class="widefat striped">
					<tbody>
						<?php if ( empty( $top_pages ) ) : ?>
							<tr><td><?php esc_html_e( 'Pas encore de données.', 'dotalix' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $top_pages as $page ) : ?>
								<tr>
									<td><code><?php echo esc_html( dotalix_analytics_short_url( (string) $page['url'] ) ); ?></code></td>
									<td style="text-align:right"><?php echo esc_html( (string) $page['hits'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
			<div class="dotalix-panel">
				<h2><?php esc_html_e( 'Pays des visiteurs (30 jours)', 'dotalix' ); ?></h2>
				<table class="widefat striped">
					<tbody>
						<?php if ( empty( $top_geo ) ) : ?>
							<tr><td><?php esc_html_e( 'Pas encore de données.', 'dotalix' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $top_geo as $geo ) : ?>
								<tr>
									<td><?php echo esc_html( (string) $geo['country'] ); ?></td>
									<td style="text-align:right"><?php echo esc_html( (string) $geo['visits'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<h2><?php esc_html_e( 'Sessions récentes', 'dotalix' ); ?></h2>
		<table class="widefat striped">
			<thead><tr>
				<th><?php esc_html_e( 'Début', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Localisation', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Durée', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Pages', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Entrée → sortie', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Provenance', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Navigateur / OS', 'dotalix' ); ?></th>
				<th><?php esc_html_e( 'Appareil', 'dotalix' ); ?></th>
			</tr></thead>
			<tbody>
				<?php if ( empty( $recents ) ) : ?>
					<tr><td colspan="8"><?php esc_html_e( 'Aucune session enregistrée pour le moment.', 'dotalix' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $recents as $visit ) : ?>
						<?php
						$referrer = (string) $visit['referrer'];
						$ref_host = $referrer ? wp_parse_url( $referrer, PHP_URL_HOST ) : '';
						?>
						<tr>
							<td><?php echo esc_html( dotalix_analytics_format_datetime( (string) $visit['started_at'] ) ); ?></td>
							<td><?php echo esc_html( dotalix_analytics_location_label( $visit ) ); ?></td>
							<td><?php echo esc_html( dotalix_analytics_format_duration( (int) $visit['duration'] ) ); ?></td>
							<td><?php echo esc_html( (string) $visit['pageviews'] ); ?></td>
							<td>
								<code><?php echo esc_html( dotalix_analytics_short_url( (string) $visit['entry_page'] ) ); ?></code>
								→
								<code><?php echo esc_html( dotalix_analytics_short_url( (string) $visit['last_page'] ) ); ?></code>
							</td>
							<td><?php echo esc_html( $ref_host ? (string) $ref_host : __( 'directe', 'dotalix' ) ); ?></td>
							<td><?php echo esc_html( trim( ( $visit['browser'] ?? '' ) . ' / ' . ( $visit['os'] ?? '' ), ' /' ) ); ?></td>
							<td><?php echo esc_html( (string) $visit['device'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php
		global $wpdb;
		$geo_stats = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT COUNT(*) AS total, SUM(CASE WHEN lat IS NOT NULL THEN 1 ELSE 0 END) AS geolocated FROM {$wpdb->prefix}dotalix_visits WHERE started_at >= %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				wp_date( 'Y-m-d H:i:s', time() - 30 * DAY_IN_SECONDS )
			),
			ARRAY_A
		);
		$geo_total = (int) ( $geo_stats['total'] ?? 0 );
		$geo_done  = (int) ( $geo_stats['geolocated'] ?? 0 );
		$own_ip    = dotalix_analytics_visitor_ip();
		?>
		<p class="description">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: geolocated visits, 2: total visits, 3: detected IP type. */
					__( 'Géolocalisation : %1$d/%2$d visites positionnées sur 30 jours — votre connexion est vue comme une adresse %3$s.', 'dotalix' ),
					$geo_done,
					$geo_total,
					dotalix_analytics_is_local_ip( $own_ip ) ? __( 'locale/privée', 'dotalix' ) : __( 'publique', 'dotalix' )
				)
			);
			?>
		</p>
		<p class="description">
			<?php esc_html_e( 'Mesure d’audience sans cookie ni identifiant individuel : IP anonymisée, sessions recalculées chaque jour, robots et utilisateurs connectés exclus.', 'dotalix' ); ?>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %d: retention in days. */
					__( 'Les données sont supprimées automatiquement après %d jours.', 'dotalix' ),
					dotalix_analytics_retention_days()
				)
			);
			?>
		</p>
	</div>
	<?php
}
