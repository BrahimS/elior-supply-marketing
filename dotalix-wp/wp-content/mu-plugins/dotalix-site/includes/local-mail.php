<?php
/**
 * Local environment only: write outgoing e-mails to wp-content/dotalix-mail.log
 * instead of sending them (MAMP has no mail transport configured).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Short-circuit wp_mail() in the local environment.
 *
 * @param null|bool $short_circuit Default null.
 * @param array     $atts          wp_mail() arguments.
 * @return null|bool
 */
function dotalix_site_local_mail( $short_circuit, array $atts ) {
	if ( 'local' !== wp_get_environment_type() ) {
		return $short_circuit;
	}
	$to      = is_array( $atts['to'] ) ? implode( ', ', $atts['to'] ) : (string) $atts['to'];
	$headers = is_array( $atts['headers'] ) ? implode( ' | ', $atts['headers'] ) : (string) $atts['headers'];
	$entry   = sprintf( "[%s]\nTo: %s\nSubject: %s\nHeaders: %s\n\n%s\n\n", gmdate( 'c' ), $to, $atts['subject'], $headers, $atts['message'] );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Local dev log.
	return false !== file_put_contents( WP_CONTENT_DIR . '/dotalix-mail.log', $entry, FILE_APPEND | LOCK_EX );
}
