<?php
/**
 * Local environment only: write outgoing e-mails to wp-content/dotalix-mail.log
 * instead of sending them (MAMP has no mail transport configured).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;


/**
 * Whether FluentSMTP is active with a real external mail provider.
 *
 * The FluentSMTP "default" provider is PHP mail(), which is not a reliable
 * external transport in the local MAMP environment.
 */
function dotalix_site_external_smtp_configured(): bool {
	$active_plugins = (array) get_option( 'active_plugins', array() );
	if ( ! in_array( 'fluent-smtp/fluent-smtp.php', $active_plugins, true ) ) {
		return false;
	}

	$settings = get_option( 'fluentmail-settings', array() );
	if ( ! is_array( $settings ) || empty( $settings['connections'] ) || ! is_array( $settings['connections'] ) ) {
		return false;
	}

	foreach ( $settings['connections'] as $connection ) {
		$provider = strtolower( (string) ( $connection['provider_settings']['provider'] ?? '' ) );
		if ( '' !== $provider && 'default' !== $provider ) {
			return true;
		}
	}
	return false;
}

/**
 * Short-circuit wp_mail() in the local environment.
 *
 * @param null|bool $short_circuit Default null.
 * @param array     $atts          wp_mail() arguments.
 * @return null|bool
 */
function dotalix_site_local_mail( $short_circuit, array $atts ) {
	if ( 'local' !== wp_get_environment_type() || dotalix_site_external_smtp_configured() ) {
		return $short_circuit;
	}
	$to      = is_array( $atts['to'] ) ? implode( ', ', $atts['to'] ) : (string) $atts['to'];
	$headers = is_array( $atts['headers'] ) ? implode( ' | ', $atts['headers'] ) : (string) $atts['headers'];
	$entry   = sprintf( "[%s]\nTo: %s\nSubject: %s\nHeaders: %s\n\n%s\n\n", gmdate( 'c' ), $to, $atts['subject'], $headers, $atts['message'] );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Local dev log.
	return false !== file_put_contents( WP_CONTENT_DIR . '/dotalix-mail.log', $entry, FILE_APPEND | LOCK_EX );
}
