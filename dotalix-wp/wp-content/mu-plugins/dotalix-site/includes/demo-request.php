<?php
/**
 * REST endpoint for the demo request form (replaces api/contact.php).
 *
 * POST /wp-json/dotalix/v1/demo-request
 * Body (JSON): name, email, organization, role, phone, message, website (honeypot), _dotalix_nonce.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the route.
 */
function dotalix_site_register_rest_routes(): void {
	register_rest_route(
		'dotalix/v1',
		'/demo-request',
		array(
			'methods'             => 'POST',
			'callback'            => 'dotalix_site_handle_demo_request',
			'permission_callback' => '__return_true',
		)
	);
}

/**
 * Single-line field: trimmed, no CR/LF (header injection), length-capped.
 *
 * @param mixed $value Raw value.
 * @param int   $max   Max length.
 */
function dotalix_site_clean_line( $value, int $max ): string {
	$value = trim( str_replace( array( "\r\n", "\r", "\n" ), ' ', (string) $value ) );
	return mb_substr( $value, 0, $max );
}

/**
 * Validate and sanitize a demo request payload.
 *
 * @param array $data Raw payload.
 * @return array{ok:bool,spam?:bool,fields?:string[],data?:array<string,string>}
 */
function dotalix_site_validate_demo_request( array $data ): array {
	if ( ! empty( $data['website'] ) ) {
		return array(
			'ok'   => true,
			'spam' => true,
		);
	}

	$clean = array(
		'name'         => sanitize_text_field( dotalix_site_clean_line( $data['name'] ?? '', 120 ) ),
		'email'        => sanitize_email( dotalix_site_clean_line( $data['email'] ?? '', 190 ) ),
		'organization' => sanitize_text_field( dotalix_site_clean_line( $data['organization'] ?? '', 190 ) ),
		'role'         => sanitize_text_field( dotalix_site_clean_line( $data['role'] ?? '', 190 ) ),
		'phone'        => sanitize_text_field( dotalix_site_clean_line( $data['phone'] ?? '', 40 ) ),
		'message'      => sanitize_textarea_field( mb_substr( trim( (string) ( $data['message'] ?? '' ) ), 0, 4000 ) ),
	);

	$errors = array();
	foreach ( array( 'name', 'organization', 'role' ) as $required ) {
		if ( '' === $clean[ $required ] ) {
			$errors[] = $required;
		}
	}
	if ( ! is_email( $clean['email'] ) ) {
		$errors[] = 'email';
	}

	if ( $errors ) {
		return array(
			'ok'     => false,
			'fields' => $errors,
		);
	}

	return array(
		'ok'   => true,
		'spam' => false,
		'data' => $clean,
	);
}

/**
 * Plain-text e-mail body for a validated request.
 *
 * @param array<string,string> $d Clean data.
 */
function dotalix_site_demo_request_body( array $d ): string {
	return implode(
		"\n",
		array(
			'Nom :            ' . $d['name'],
			'E-mail :         ' . $d['email'],
			'Établissement :  ' . $d['organization'],
			'Fonction :       ' . $d['role'],
			'Téléphone :      ' . ( '' !== $d['phone'] ? $d['phone'] : '—' ),
			'',
			'Message :',
			'' !== $d['message'] ? $d['message'] : '—',
			'',
			'—',
			'Envoyé depuis le formulaire ' . wp_parse_url( home_url(), PHP_URL_HOST ),
		)
	);
}


/**
 * Store a validated request in the backoffice inbox.
 *
 * This keeps a usable copy even when the local or production mail transport fails.
 *
 * @param array<string,string> $d Clean data.
 * @return int Post ID, or 0 when storage failed.
 */
function dotalix_site_store_demo_request( array $d ): int {
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'dotalix_demo_req',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%1$s — %2$s', $d['name'], $d['organization'] ),
			'post_content' => $d['message'],
		),
		true
	);
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 0;
	}

	$meta = array(
		'_dotalix_email'        => $d['email'],
		'_dotalix_organization' => $d['organization'],
		'_dotalix_role'         => $d['role'],
		'_dotalix_phone'        => $d['phone'],
		'_dotalix_message'      => $d['message'],
	);
	foreach ( $meta as $key => $value ) {
		update_post_meta( (int) $post_id, $key, $value );
	}
	return (int) $post_id;
}

/**
 * Handle POST /dotalix/v1/demo-request.
 *
 * @param WP_REST_Request $request Request.
 */
function dotalix_site_handle_demo_request( WP_REST_Request $request ): WP_REST_Response {
	$data = $request->get_json_params();
	if ( ! is_array( $data ) || ! $data ) {
		$data = $request->get_body_params();
	}

	$nonce = isset( $data['_dotalix_nonce'] ) ? (string) $data['_dotalix_nonce'] : '';
	if ( ! wp_verify_nonce( $nonce, 'dotalix_demo_request' ) ) {
		return new WP_REST_Response(
			array(
				'ok'    => false,
				'error' => 'invalid_nonce',
			),
			403
		);
	}

	$result = dotalix_site_validate_demo_request( $data );
	if ( ! $result['ok'] ) {
		return new WP_REST_Response(
			array(
				'ok'     => false,
				'error'  => 'invalid_fields',
				'fields' => $result['fields'],
			),
			422
		);
	}
	if ( $result['spam'] ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	$rate_limit = dotalix_site_demo_request_rate_limited();
	if ( $rate_limit['limited'] ) {
		$response = new WP_REST_Response(
			array(
				'ok'    => false,
				'error' => 'rate_limited',
			),
			429
		);
		if ( $rate_limit['retry_after'] > 0 ) {
			$response->header( 'Retry-After', (string) $rate_limit['retry_after'] );
		}
		return $response;
	}

	$d        = $result['data'];
	$store_id = dotalix_site_store_demo_request( $d );
	$sent     = wp_mail(
		dotalix_site_form_recipient(),
		'Demande de démonstration — ' . $d['organization'],
		dotalix_site_demo_request_body( $d ),
		array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: %s <%s>', $d['name'], $d['email'] ),
		)
	);

	if ( ! $sent ) {
		return new WP_REST_Response(
			array(
				'ok'    => false,
				'error' => 'mail_failed',
			),
			500
		);
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}
