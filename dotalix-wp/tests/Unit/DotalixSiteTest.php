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
}
