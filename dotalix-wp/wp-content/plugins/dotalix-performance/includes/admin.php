<?php
/**
 * Performances admin screen: settings, cache and image stats, actions.
 *
 * @package DotalixPerformance
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the top-level Performances menu.
 */
function dotalix_perf_add_menu(): void {
	add_menu_page(
		__( 'Performances du site', 'dotalix' ),
		__( 'Performances', 'dotalix' ),
		'manage_options',
		'dotalix-performance',
		'dotalix_perf_render_page',
		'dashicons-performance',
		80
	);
}

/**
 * Register the plugin option.
 */
function dotalix_perf_register_settings(): void {
	register_setting(
		'dotalix_performance',
		'dotalix_performance',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'dotalix_perf_sanitize_settings',
			'default'           => dotalix_perf_defaults(),
		)
	);
}

/**
 * Apply side effects after settings are saved (drop-in, WP_CACHE).
 *
 * @param array $old_value Previous settings.
 * @param array $value     New settings.
 */
function dotalix_perf_after_settings_update( $old_value, $value ): void {
	$early = ! empty( $value['early_cache'] );
	if ( $early ) {
		// (Re)write the drop-in — the TTL may also have changed.
		set_transient( 'dotalix_perf_early_error', dotalix_perf_early_cache_enable(), MINUTE_IN_SECONDS );
	} else {
		dotalix_perf_early_cache_disable();
		delete_transient( 'dotalix_perf_early_error' );
	}
}

/**
 * Handle the "Vider le cache" action.
 */
function dotalix_perf_handle_flush(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Action non autorisée.', 'dotalix' ) );
	}
	check_admin_referer( 'dotalix_perf_flush' );
	dotalix_perf_cache_flush();
	wp_safe_redirect( add_query_arg( 'dotalix_msg', 'flushed', admin_url( 'admin.php?page=dotalix-performance' ) ) );
	exit;
}

/**
 * Handle the "Convertir les images" action.
 */
function dotalix_perf_handle_webp(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Action non autorisée.', 'dotalix' ) );
	}
	check_admin_referer( 'dotalix_perf_webp' );
	$result = dotalix_perf_bulk_webp();
	wp_safe_redirect(
		add_query_arg(
			array(
				'dotalix_msg' => 'webp',
				'processed'   => $result['processed'],
				'total'       => $result['total'],
			),
			admin_url( 'admin.php?page=dotalix-performance' )
		)
	);
	exit;
}

/**
 * Render outcome messages and early-cache warnings.
 */
function dotalix_perf_admin_notices(): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only flag.
	$msg = isset( $_GET['dotalix_msg'] ) ? sanitize_key( wp_unslash( $_GET['dotalix_msg'] ) ) : '';
	if ( 'flushed' === $msg ) {
		printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html__( 'Cache vidé.', 'dotalix' ) );
	} elseif ( 'webp' === $msg ) {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display-only counts.
		$processed = isset( $_GET['processed'] ) ? absint( $_GET['processed'] ) : 0;
		$total     = isset( $_GET['total'] ) ? absint( $_GET['total'] ) : 0;
		// phpcs:enable
		printf(
			'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
			esc_html( sprintf( /* translators: %1$d: images processed, %2$d: total images. */ __( 'Conversion WebP : %1$d / %2$d images traitées.', 'dotalix' ), $processed, $total ) )
		);
	}
	$error = get_transient( 'dotalix_perf_early_error' );
	if ( 'dropin' === $error ) {
		printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html__( 'Impossible d’écrire wp-content/advanced-cache.php — vérifiez les permissions.', 'dotalix' ) );
	} elseif ( 'wp-config' === $error ) {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( "Le cache avancé est installé mais wp-config.php n'a pas pu être modifié. Ajoutez-y manuellement : define( 'WP_CACHE', true );", 'dotalix' )
		);
	}
}

/**
 * Human-readable byte size.
 *
 * @param int $bytes Size in bytes.
 */
function dotalix_perf_format_bytes( int $bytes ): string {
	if ( $bytes >= 1048576 ) {
		return number_format_i18n( $bytes / 1048576, 1 ) . ' Mo';
	}
	if ( $bytes >= 1024 ) {
		return number_format_i18n( $bytes / 1024, 1 ) . ' Ko';
	}
	return $bytes . ' o';
}

/**
 * Render the Performances page.
 */
function dotalix_perf_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Action non autorisée.', 'dotalix' ) );
	}
	$settings  = dotalix_perf_settings();
	$cache     = dotalix_perf_cache_stats();
	$webp      = dotalix_perf_webp_stats();
	$supported = dotalix_perf_webp_supported();
	$dropin    = is_file( dotalix_perf_dropin_path() );
	$wp_cache  = dotalix_perf_wp_config_has_cache();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Performances', 'dotalix' ); ?></h1>

		<h2 class="title"><?php esc_html_e( 'État', 'dotalix' ); ?></h2>
		<table class="widefat striped" style="max-width: 720px">
			<tbody>
				<tr>
					<td><?php esc_html_e( 'Pages en cache', 'dotalix' ); ?></td>
					<td>
						<?php
						echo esc_html(
							sprintf(
								/* translators: %1$d: cached pages, %2$s: cache size. */
								__( '%1$d pages — %2$s', 'dotalix' ),
								$cache['count'],
								dotalix_perf_format_bytes( $cache['bytes'] )
							)
						);
						?>
					</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Cache avancé (advanced-cache.php + WP_CACHE)', 'dotalix' ); ?></td>
					<td><?php echo esc_html( $dropin && $wp_cache ? __( 'Actif', 'dotalix' ) : __( 'Inactif', 'dotalix' ) ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Support WebP du serveur', 'dotalix' ); ?></td>
					<td><?php echo esc_html( $supported ? __( 'Oui', 'dotalix' ) : __( 'Non', 'dotalix' ) ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Images converties en WebP', 'dotalix' ); ?></td>
					<td>
						<?php
						echo esc_html(
							sprintf(
								/* translators: %1$d: converted images, %2$d: total images. */
								__( '%1$d / %2$d', 'dotalix' ),
								$webp['converted'],
								$webp['total']
							)
						);
						?>
					</td>
				</tr>
			</tbody>
		</table>

		<h2 class="title"><?php esc_html_e( 'Réglages', 'dotalix' ); ?></h2>
		<form method="post" action="options.php" style="max-width: 720px">
			<?php settings_fields( 'dotalix_performance' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Cache de pages', 'dotalix' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="dotalix_performance[cache_enabled]" value="1" <?php checked( $settings['cache_enabled'] ); ?>>
							<?php esc_html_e( 'Mettre en cache les pages pour les visiteurs anonymes', 'dotalix' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="dotalix-perf-ttl"><?php esc_html_e( 'Durée du cache', 'dotalix' ); ?></label></th>
					<td>
						<input type="number" id="dotalix-perf-ttl" name="dotalix_performance[cache_ttl]" value="<?php echo esc_attr( (string) $settings['cache_ttl'] ); ?>" min="300" max="86400" step="300" class="small-text">
						<p class="description"><?php esc_html_e( 'En secondes (300–86400). Toute modification de contenu vide le cache.', 'dotalix' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Cache avancé', 'dotalix' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="dotalix_performance[early_cache]" value="1" <?php checked( $settings['early_cache'] ); ?>>
							<?php esc_html_e( 'Servir le cache avant le chargement de WordPress (advanced-cache.php)', 'dotalix' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'TTFB le plus faible. Écrit advanced-cache.php et active WP_CACHE dans wp-config.php.', 'dotalix' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Images WebP', 'dotalix' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="dotalix_performance[webp_enabled]" value="1" <?php checked( $settings['webp_enabled'] ); ?>>
							<?php esc_html_e( 'Convertir les JPEG/PNG en WebP et les servir aux visiteurs', 'dotalix' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="dotalix-perf-quality"><?php esc_html_e( 'Qualité WebP', 'dotalix' ); ?></label></th>
					<td>
						<input type="number" id="dotalix-perf-quality" name="dotalix_performance[webp_quality]" value="<?php echo esc_attr( (string) $settings['webp_quality'] ); ?>" min="50" max="95" step="1" class="small-text">
						<p class="description"><?php esc_html_e( '50–95. S’applique aux conversions suivantes.', 'dotalix' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Enregistrer', 'dotalix' ) ); ?>
		</form>

		<h2 class="title"><?php esc_html_e( 'Actions', 'dotalix' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;margin-right:8px">
			<input type="hidden" name="action" value="dotalix_perf_flush">
			<?php wp_nonce_field( 'dotalix_perf_flush' ); ?>
			<?php submit_button( __( 'Vider le cache', 'dotalix' ), 'secondary', 'submit', false ); ?>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block">
			<input type="hidden" name="action" value="dotalix_perf_webp">
			<?php wp_nonce_field( 'dotalix_perf_webp' ); ?>
			<?php submit_button( __( 'Convertir les images en WebP', 'dotalix' ), 'secondary', 'submit', false, $supported ? array() : array( 'disabled' => 'disabled' ) ); ?>
		</form>
		<p class="description"><?php esc_html_e( 'La conversion traite la médiathèque par lots de ~25 secondes ; relancez si le total n’est pas atteint.', 'dotalix' ); ?></p>
	</div>
	<?php
}
