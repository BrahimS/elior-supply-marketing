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
 * Location label for a visit row.
 *
 * @param array $visit Visit row.
 */
function dotalix_analytics_location_label( array $visit ): string {
	$parts = array_filter( array( $visit['city'] ?? '', $visit['country'] ?? '' ) );
	return $parts ? implode( ', ', $parts ) : '—';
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

	$live      = dotalix_analytics_live_visits();
	$today     = dotalix_analytics_totals( 1 );
	$week      = dotalix_analytics_totals( 7 );
	$month     = dotalix_analytics_totals( 30 );
	$series    = dotalix_analytics_daily_counts( 30 );
	$recents   = dotalix_analytics_recent_visits( 50 );
	$top_pages = dotalix_analytics_top_pages();
	$top_geo   = dotalix_analytics_top_countries();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Statistiques du site', 'dotalix' ); ?></h1>
		<style>
			.dotalix-kpis{display:flex;gap:12px;flex-wrap:wrap;margin:16px 0}
			.dotalix-kpi{background:#fff;border:1px solid #dcdcde;padding:12px 18px;min-width:150px}
			.dotalix-kpi strong{display:block;font-size:24px;line-height:1.2}
			.dotalix-kpi span{color:#646970;font-size:12px}
			.dotalix-live{color:#00a32a;font-weight:600}
			.dotalix-panels{display:flex;gap:16px;flex-wrap:wrap}
			.dotalix-panel{background:#fff;border:1px solid #dcdcde;padding:12px 16px;flex:1;min-width:280px}
		</style>

		<div class="dotalix-kpis">
			<div class="dotalix-kpi"><strong class="dotalix-live"><?php echo esc_html( (string) count( $live ) ); ?></strong><span><?php esc_html_e( 'visiteurs en ce moment', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $today['visits'] ); ?></strong><span><?php esc_html_e( 'visites aujourd’hui', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $today['pageviews'] ); ?></strong><span><?php esc_html_e( 'pages vues aujourd’hui', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( dotalix_analytics_format_duration( $today['avg_duration'] ) ); ?></strong><span><?php esc_html_e( 'durée moyenne (aujourd’hui)', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $week['visits'] ); ?></strong><span><?php esc_html_e( 'visites sur 7 jours', 'dotalix' ); ?></span></div>
			<div class="dotalix-kpi"><strong><?php echo esc_html( (string) $month['visits'] ); ?></strong><span><?php esc_html_e( 'visites sur 30 jours', 'dotalix' ); ?></span></div>
		</div>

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
							<td><?php echo esc_html( (string) $visit['started_at'] ); ?></td>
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
