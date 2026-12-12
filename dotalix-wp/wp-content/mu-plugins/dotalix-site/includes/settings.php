<?php
/**
 * Réglages → Dotalix: contact e-mail, form recipient, GA4 ID.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalize a GA4 measurement ID; invalid values are dropped.
 *
 * @param mixed $value Raw value.
 */
function dotalix_site_sanitize_ga4_id( $value ): string {
	$value = strtoupper( trim( (string) $value ) );
	return preg_match( '/^G-[A-Z0-9]{4,}$/', $value ) ? $value : '';
}

/**
 * Recipient of demo requests (falls back to the admin e-mail).
 */
function dotalix_site_form_recipient(): string {
	$recipient = sanitize_email( (string) get_option( 'dotalix_form_recipient', '' ) );
	return $recipient ? $recipient : (string) get_option( 'admin_email' );
}

/**
 * Register options and fields.
 */
function dotalix_site_register_settings(): void {
	register_setting(
		'dotalix',
		'dotalix_contact_email',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_email',
			'default'           => 'support@dotalix.fr',
		)
	);
	register_setting(
		'dotalix',
		'dotalix_form_recipient',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_email',
			'default'           => '',
		)
	);
	register_setting(
		'dotalix',
		'dotalix_ga4_id',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'dotalix_site_sanitize_ga4_id',
			'default'           => '',
		)
	);

	add_settings_section( 'dotalix_main', __( 'Paramètres du site', 'dotalix' ), '__return_false', 'dotalix' );

	$fields = array(
		'dotalix_contact_email'  => array( __( 'E-mail de contact public', 'dotalix' ), 'email', __( 'Affiché sur le site (FAQ, CTA, footer).', 'dotalix' ) ),
		'dotalix_form_recipient' => array( __( 'Destinataire des demandes de démo', 'dotalix' ), 'email', __( 'Vide : e-mail de l’administrateur.', 'dotalix' ) ),
		'dotalix_ga4_id'         => array( __( 'ID de mesure GA4', 'dotalix' ), 'text', __( 'Format G-XXXXXXXXXX. Vide : aucun script Analytics chargé.', 'dotalix' ) ),
	);
	foreach ( $fields as $name => $field ) {
		add_settings_field(
			$name,
			$field[0],
			'dotalix_site_render_field',
			'dotalix',
			'dotalix_main',
			array(
				'label_for'   => $name,
				'type'        => $field[1],
				'description' => $field[2],
			)
		);
	}
}

/**
 * Render a settings input.
 *
 * @param array $args Field args.
 */
function dotalix_site_render_field( array $args ): void {
	$name = $args['label_for'];
	printf(
		'<input type="%1$s" id="%2$s" name="%2$s" value="%3$s" class="regular-text"><p class="description">%4$s</p>',
		esc_attr( $args['type'] ),
		esc_attr( $name ),
		esc_attr( (string) get_option( $name, '' ) ),
		esc_html( $args['description'] )
	);
}

/**
 * Add the settings page.
 */
function dotalix_site_add_settings_page(): void {
	add_options_page( 'Dotalix', 'Dotalix', 'manage_options', 'dotalix', 'dotalix_site_render_settings_page' );
}

/**
 * Render the settings page.
 */
function dotalix_site_render_settings_page(): void {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Réglages Dotalix', 'dotalix' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'dotalix' );
			do_settings_sections( 'dotalix' );
			submit_button();
			?>
		</form>

		<?php if ( function_exists( 'dotalix_site_external_smtp_configured' ) && 'local' === wp_get_environment_type() ) : ?>
			<div class="notice notice-info inline">
				<?php if ( dotalix_site_external_smtp_configured() ) : ?>
					<p><strong><?php esc_html_e( 'E-mails : envoi réel activé.', 'dotalix' ); ?></strong></p>
					<p><?php esc_html_e( 'Un connecteur SMTP externe FluentSMTP est configuré ; les messages ne sont plus interceptés localement.', 'dotalix' ); ?></p>
				<?php else : ?>
					<p><strong><?php esc_html_e( 'E-mails : journal local uniquement.', 'dotalix' ); ?></strong></p>
					<p>
						<?php esc_html_e( 'Environnement local MAMP : les messages ne quittent pas la machine tant qu’un connecteur SMTP externe n’est pas configuré dans FluentSMTP. Ils sont écrits dans :', 'dotalix' ); ?>
						<code><?php echo esc_html( WP_CONTENT_DIR . '/dotalix-mail.log' ); ?></code>
					</p>
				<?php endif; ?>
				<p><?php echo esc_html( sprintf( /* translators: %s: recipient e-mail address. */ __( 'Destinataire actuel des demandes : %s', 'dotalix' ), dotalix_site_form_recipient() ) ); ?></p>
				<p>
					<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'options-general.php?page=fluent-mail' ) ); ?>"><?php esc_html_e( 'Configurer FluentSMTP', 'dotalix' ); ?></a>
					<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'edit.php?post_type=dotalix_demo_req' ) ); ?>"><?php esc_html_e( 'Voir les demandes reçues', 'dotalix' ); ?></a>
				</p>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
