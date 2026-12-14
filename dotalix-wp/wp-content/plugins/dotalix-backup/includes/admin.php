<?php
/**
 * Outils → Sauvegardes Dotalix: creation, download, deletion.
 *
 * @package DotalixBackup
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the backups screen under Outils.
 */
function dotalix_backup_add_menu(): void {
	add_management_page(
		__( 'Sauvegardes Dotalix', 'dotalix' ),
		__( 'Sauvegardes', 'dotalix' ),
		'manage_options',
		'dotalix-backup',
		'dotalix_backup_render_page'
	);
}

/**
 * Require the manage_options capability or die.
 */
function dotalix_backup_require_capability(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Accès refusé.', 'dotalix' ), 403 );
	}
}

/**
 * Redirect back to the backups screen with a status flag.
 *
 * @param string $status Status code for the admin notice.
 * @param array  $args   Extra query args.
 */
function dotalix_backup_redirect( string $status, array $args = array() ): void {
	wp_safe_redirect(
		add_query_arg(
			array_merge( array( 'backup-status' => $status ), $args ),
			admin_url( 'tools.php?page=dotalix-backup' )
		)
	);
	exit;
}

/**
 * Handle the "create backup" action.
 */
function dotalix_backup_handle_create(): void {
	dotalix_backup_require_capability();
	check_admin_referer( 'dotalix_backup_create' );

	$backup = dotalix_backup_create();
	if ( is_wp_error( $backup ) ) {
		dotalix_backup_redirect( 'error', array( 'backup-error' => rawurlencode( $backup->get_error_message() ) ) );
	}

	dotalix_backup_redirect( 'created' );
}

/**
 * Handle a backup deletion.
 */
function dotalix_backup_handle_delete(): void {
	dotalix_backup_require_capability();

	$filename = isset( $_POST['file'] ) ? sanitize_file_name( wp_unslash( $_POST['file'] ) ) : '';
	check_admin_referer( 'dotalix_backup_delete_' . $filename );

	dotalix_backup_redirect( dotalix_backup_delete( $filename ) ? 'deleted' : 'error' );
}

/**
 * Stream a backup archive after capability, nonce and filename checks.
 */
function dotalix_backup_handle_download(): void {
	dotalix_backup_require_capability();

	$filename = isset( $_GET['file'] ) ? sanitize_file_name( wp_unslash( $_GET['file'] ) ) : '';
	check_admin_referer( 'dotalix_backup_download_' . $filename );

	if ( ! dotalix_backup_is_valid_filename( $filename ) ) {
		wp_die( esc_html__( 'Fichier de sauvegarde invalide.', 'dotalix' ), 400 );
	}

	$path = dotalix_backup_dir() . '/' . $filename;
	if ( ! file_exists( $path ) || ! is_readable( $path ) ) {
		wp_die( esc_html__( 'Sauvegarde introuvable.', 'dotalix' ), 404 );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	nocache_headers();
	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
	exit;
}

/**
 * Render the backups screen.
 */
function dotalix_backup_render_page(): void {
	dotalix_backup_require_capability();

	// Display-only flags set by our own redirects; state-changing actions are nonce-verified in the handlers.
	$status = isset( $_GET['backup-status'] ) ? sanitize_key( wp_unslash( $_GET['backup-status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$error  = isset( $_GET['backup-error'] ) ? sanitize_text_field( wp_unslash( $_GET['backup-error'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$backups = dotalix_backup_list();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Sauvegardes Dotalix', 'dotalix' ); ?></h1>

		<?php if ( 'created' === $status ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Sauvegarde créée.', 'dotalix' ); ?></p></div>
		<?php elseif ( 'deleted' === $status ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Sauvegarde supprimée.', 'dotalix' ); ?></p></div>
		<?php elseif ( 'error' === $status ) : ?>
			<div class="notice notice-error is-dismissible">
				<p><?php echo esc_html( $error ? $error : __( 'L’opération a échoué.', 'dotalix' ) ); ?></p>
			</div>
		<?php endif; ?>

		<p>
			<?php esc_html_e( 'Chaque sauvegarde est une archive zip contenant l’export SQL de la base de données et les fichiers de wp-content (thème, extensions, médias).', 'dotalix' ); ?>
			<?php
			echo esc_html(
				sprintf(
					/* translators: %d: number of backups kept. */
					__( 'Les %d sauvegardes les plus récentes sont conservées.', 'dotalix' ),
					dotalix_backup_retention()
				)
			);
			?>
		</p>
		<p>
			<strong><?php esc_html_e( 'Important :', 'dotalix' ); ?></strong>
			<?php esc_html_e( 'ces archives contiennent toutes les données du site. Téléchargez-les régulièrement et conservez-les en dehors du serveur.', 'dotalix' ); ?>
		</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="dotalix_backup_create">
			<?php wp_nonce_field( 'dotalix_backup_create' ); ?>
			<?php submit_button( __( 'Créer une sauvegarde maintenant', 'dotalix' ), 'primary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Sauvegardes disponibles', 'dotalix' ); ?></h2>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Fichier', 'dotalix' ); ?></th>
					<th><?php esc_html_e( 'Date (UTC)', 'dotalix' ); ?></th>
					<th><?php esc_html_e( 'Taille', 'dotalix' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'dotalix' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $backups ) ) : ?>
					<tr><td colspan="4"><?php esc_html_e( 'Aucune sauvegarde pour le moment.', 'dotalix' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $backups as $backup ) : ?>
						<?php
						$filename     = $backup['filename'];
						$download_url = wp_nonce_url(
							add_query_arg(
								array(
									'action' => 'dotalix_backup_download',
									'file'   => $filename,
								),
								admin_url( 'admin-post.php' )
							),
							'dotalix_backup_download_' . $filename
						);
						$raw_date     = $backup['date'];
						$date         = DateTimeImmutable::createFromFormat( 'Ymd-His', $raw_date, new DateTimeZone( 'UTC' ) );
						?>
						<tr>
							<td><code><?php echo esc_html( $filename ); ?></code></td>
							<td><?php echo esc_html( $date ? $date->format( 'd/m/Y H:i:s' ) : $raw_date ); ?></td>
							<td><?php echo esc_html( size_format( (float) $backup['size'], 2 ) ); ?></td>
							<td>
								<a class="button button-secondary" href="<?php echo esc_url( $download_url ); ?>"><?php esc_html_e( 'Télécharger', 'dotalix' ); ?></a>
								<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline" onsubmit="return confirm('<?php echo esc_js( __( 'Supprimer définitivement cette sauvegarde ?', 'dotalix' ) ); ?>');">
									<input type="hidden" name="action" value="dotalix_backup_delete">
									<input type="hidden" name="file" value="<?php echo esc_attr( $filename ); ?>">
									<?php wp_nonce_field( 'dotalix_backup_delete_' . $filename ); ?>
									<?php submit_button( __( 'Supprimer', 'dotalix' ), 'delete', 'submit', false ); ?>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<p class="description">
			<?php echo esc_html( sprintf( /* translators: %s: backup directory path. */ __( 'Dossier de stockage : %s (protégé contre l’accès web direct).', 'dotalix' ), dotalix_backup_dir() ) ); ?>
		</p>
	</div>
	<?php
}
