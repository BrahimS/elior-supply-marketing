<?php
/**
 * Unit tests for the dotalix-site mu-plugin pure functions.
 *
 * @package DotalixSite
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

final class DotalixSiteTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\stubs(
			array(
				'sanitize_text_field'     => static fn( $v ) => trim( strip_tags( (string) $v ) ),
				'sanitize_textarea_field' => static fn( $v ) => trim( strip_tags( (string) $v ) ),
				'sanitize_email'          => static fn( $v ) => filter_var( trim( (string) $v ), FILTER_SANITIZE_EMAIL ),
				'is_email'                => static fn( $v ) => false !== filter_var( $v, FILTER_VALIDATE_EMAIL ),
			)
		);
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	private function valid_payload(): array {
		return array(
			'name'         => 'Marie Dupont',
			'email'        => 'marie@chu.fr',
			'organization' => 'CHU de Test',
			'role'         => 'Cadre de santé',
			'phone'        => '',
			'message'      => "Bonjour,\nune démo svp.",
		);
	}

	public function test_valid_payload_is_accepted_and_sanitized(): void {
		$result = dotalix_site_validate_demo_request( $this->valid_payload() );

		$this->assertTrue( $result['ok'] );
		$this->assertFalse( $result['spam'] );
		$this->assertSame( 'CHU de Test', $result['data']['organization'] );
		$this->assertStringContainsString( "\n", $result['data']['message'] );
	}

	public function test_honeypot_is_silently_accepted_as_spam(): void {
		$result = dotalix_site_validate_demo_request( array( 'website' => 'http://spam.example' ) + $this->valid_payload() );

		$this->assertTrue( $result['ok'] );
		$this->assertTrue( $result['spam'] );
		$this->assertArrayNotHasKey( 'data', $result );
	}

	public function test_missing_and_invalid_fields_are_reported(): void {
		$result = dotalix_site_validate_demo_request(
			array(
				'name'  => ' ',
				'email' => 'not-an-email',
			)
		);

		$this->assertFalse( $result['ok'] );
		$this->assertSame( array( 'name', 'organization', 'role', 'email' ), $result['fields'] );
	}

	public function test_line_breaks_are_stripped_from_single_line_fields(): void {
		$payload         = $this->valid_payload();
		$payload['name'] = "Marie\r\nBcc: victim@example.com";

		$result = dotalix_site_validate_demo_request( $payload );

		$this->assertStringNotContainsString( "\n", $result['data']['name'] );
		$this->assertStringNotContainsString( "\r", $result['data']['name'] );
	}

	public function test_ga4_id_sanitization(): void {
		$this->assertSame( 'G-ABC123XYZ', dotalix_site_sanitize_ga4_id( ' g-abc123xyz ' ) );
		$this->assertSame( '', dotalix_site_sanitize_ga4_id( 'G-XXXX<script>' ) );
		$this->assertSame( '', dotalix_site_sanitize_ga4_id( 'UA-12345-1' ) );
	}

	public function test_testimonial_meta_sanitization(): void {
		$meta = dotalix_site_sanitize_testimonial_meta(
			array(
				'role'     => 'Infirmière · CHU',
				'initials' => 'abcd',
				'avatar'   => 'red',
				'pending'  => '1',
			)
		);

		$this->assertSame( 'ABC', $meta['_dotalix_initials'] );
		$this->assertSame( 'teal', $meta['_dotalix_avatar'] );
		$this->assertSame( '1', $meta['_dotalix_pending'] );
	}

	public function test_demo_request_storage_writes_post_and_meta(): void {
		$inserted = array();
		$meta     = array();
		Functions\when( 'wp_insert_post' )->alias(
			static function ( $args ) use ( &$inserted ) {
				$inserted = $args;
				return 42;
			}
		);
		Functions\when( 'is_wp_error' )->justReturn( false );
		Functions\when( 'update_post_meta' )->alias(
			static function ( $post_id, $key, $value ) use ( &$meta ) {
				$meta[ $key ] = $value;
				return true;
			}
		);

		$post_id = dotalix_site_store_demo_request( $this->valid_payload() );

		$this->assertSame( 42, $post_id );
		$this->assertSame( 'dotalix_demo_req', $inserted['post_type'] );
		$this->assertSame( 'private', $inserted['post_status'] );
		$this->assertSame( 'marie@chu.fr', $meta['_dotalix_email'] );
		$this->assertSame( 'CHU de Test', $meta['_dotalix_organization'] );
	}

	public function test_external_smtp_is_detected_only_for_non_php_mail_providers(): void {
		Functions\when( 'get_option' )->alias(
			static function ( $key, $default = false ) {
				if ( 'active_plugins' === $key ) {
					return array( 'fluent-smtp/fluent-smtp.php' );
				}
				if ( 'fluentmail-settings' === $key ) {
					return array(
						'connections' => array(
							array( 'provider_settings' => array( 'provider' => 'smtp' ) ),
						),
					);
				}
				return $default;
			}
		);

		$this->assertTrue( dotalix_site_external_smtp_configured() );
	}

	public function test_php_mail_provider_is_not_treated_as_external_smtp(): void {
		Functions\when( 'get_option' )->alias(
			static function ( $key, $default = false ) {
				if ( 'active_plugins' === $key ) {
					return array( 'fluent-smtp/fluent-smtp.php' );
				}
				if ( 'fluentmail-settings' === $key ) {
					return array(
						'connections' => array(
							array( 'provider_settings' => array( 'provider' => 'default' ) ),
						),
					);
				}
				return $default;
			}
		);

		$this->assertFalse( dotalix_site_external_smtp_configured() );
	}

	public function test_content_security_policy_restricts_external_origins(): void {
		$csp = dotalix_site_content_security_policy( false );

		$this->assertStringContainsString( "object-src 'none'", $csp );
		$this->assertStringContainsString( "frame-ancestors 'self'", $csp );
		$this->assertStringContainsString( 'https://fonts.gstatic.com', $csp );
		$this->assertStringNotContainsString( 'upgrade-insecure-requests', $csp );
		$this->assertStringContainsString( 'upgrade-insecure-requests', dotalix_site_content_security_policy( true ) );
	}

	public function test_security_headers_include_hsts_only_on_https(): void {
		$insecure = dotalix_site_security_headers( false );
		$secure   = dotalix_site_security_headers( true );

		$this->assertSame( 'nosniff', $insecure['X-Content-Type-Options'] );
		$this->assertSame( 'SAMEORIGIN', $insecure['X-Frame-Options'] );
		$this->assertArrayNotHasKey( 'Strict-Transport-Security', $insecure );
		$this->assertSame( 'max-age=31536000; includeSubDomains', $secure['Strict-Transport-Security'] );
	}

	public function test_pingback_header_is_removed(): void {
		$headers = dotalix_site_remove_pingback_header(
			array(
				'X-Pingback'   => 'https://example.com/xmlrpc.php',
				'Content-Type' => 'text/html',
			)
		);

		$this->assertArrayNotHasKey( 'X-Pingback', $headers );
		$this->assertSame( 'text/html', $headers['Content-Type'] );
	}

	public function test_user_rest_routes_are_hidden_from_guests(): void {
		Functions\when( 'is_user_logged_in' )->justReturn( false );

		$endpoints = dotalix_site_hide_user_endpoints(
			array(
				'/wp/v2/users'                  => array(),
				'/wp/v2/users/(?P<id>[0-9]+)' => array(),
				'/wp/v2/users/me'             => array(),
				'/wp/v2/pages'                => array(),
			)
		);

		$this->assertArrayNotHasKey( '/wp/v2/users', $endpoints );
		$this->assertArrayNotHasKey( '/wp/v2/users/(?P<id>[0-9]+)', $endpoints );
		$this->assertArrayNotHasKey( '/wp/v2/users/me', $endpoints );
		$this->assertArrayHasKey( '/wp/v2/pages', $endpoints );
	}

	public function test_user_rest_routes_remain_available_when_logged_in(): void {
		Functions\when( 'is_user_logged_in' )->justReturn( true );

		$endpoints = dotalix_site_hide_user_endpoints( array( '/wp/v2/users' => array() ) );

		$this->assertArrayHasKey( '/wp/v2/users', $endpoints );
	}

	public function test_user_sitemap_provider_is_disabled(): void {
		$provider = new stdClass();

		$this->assertFalse( dotalix_site_disable_user_sitemap_provider( $provider, 'users' ) );
		$this->assertSame( $provider, dotalix_site_disable_user_sitemap_provider( $provider, 'posts' ) );
	}

	public function test_rate_limit_bucket_uses_a_fixed_window(): void {
		$first = dotalix_site_rate_limit_bucket( false, 1000, 3600, 2 );
		$this->assertFalse( $first['limited'] );
		$this->assertSame( 1, $first['entry']['count'] );

		$second = dotalix_site_rate_limit_bucket( $first['entry'], 1001, 3600, 2 );
		$this->assertFalse( $second['limited'] );
		$this->assertSame( 2, $second['entry']['count'] );

		$third = dotalix_site_rate_limit_bucket( $second['entry'], 1002, 3600, 2 );
		$this->assertTrue( $third['limited'] );
		$this->assertSame( 3, $third['entry']['count'] );
		$this->assertGreaterThan( 0, $third['retry_after'] );

		$new_window = dotalix_site_rate_limit_bucket( $third['entry'], 4601, 3600, 2 );
		$this->assertFalse( $new_window['limited'] );
		$this->assertSame( 4601, $new_window['entry']['start'] );
		$this->assertSame( 1, $new_window['entry']['count'] );
	}

}
