<?php
/**
 * Unit tests for the structured home content (schema, defaults, sanitization).
 *
 * @package DotalixSite
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

final class HomeContentTest extends TestCase {

	/**
	 * Value returned by the get_option() stub.
	 *
	 * @var mixed
	 */
	private $saved = array();

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\stubTranslationFunctions();
		Functions\stubs(
			array(
				'sanitize_text_field'     => static fn( $v ) => trim( preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( (string) $v ) ) ),
				'sanitize_textarea_field' => static fn( $v ) => trim( strip_tags( (string) $v ) ),
				'wp_kses_post'            => static fn( $v ) => strip_tags( (string) $v, '<p><strong><em><a><br>' ),
				'esc_url_raw'             => static fn( $v ) => preg_match( '#^(https?:|mailto:|tel:|\#|/)#i', (string) $v ) ? (string) $v : '',
				'get_option'              => fn() => $this->saved,
			)
		);
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	public function test_schema_covers_every_front_page_section(): void {
		$ids = array_keys( dotalix_site_home_schema() );

		foreach ( array( 'hero', 'benefits', 'solution', 'fonctionnalites', 'feature_nurse', 'feature_kitchen', 'feature_dietitian', 'feature_admin', 'impact', 'demonstration', 'fonctionnement', 'temoignages', 'securite', 'faq', 'cta', 'demo', 'site' ) as $id ) {
			$this->assertContains( $id, $ids );
		}
	}

	public function test_every_field_has_a_known_type_and_label(): void {
		$types = array( 'text', 'textarea', 'html', 'lines', 'url', 'image', 'select', 'repeater' );

		foreach ( dotalix_site_home_schema() as $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				$this->assertContains( $field['type'], $types, $key );
				$this->assertNotEmpty( $field['label'], $key );
				foreach ( $field['fields'] ?? array() as $sub_key => $sub_field ) {
					$this->assertContains( $sub_field['type'], $types, $sub_key );
				}
			}
		}
	}

	public function test_defaults_reproduce_the_static_landing(): void {
		$hero = dotalix_home_section( 'hero' );

		$this->assertCount( 4, $hero['screens'] );
		$this->assertCount( 4, dotalix_home( 'impact.kpis' ) );
		$this->assertCount( 12, dotalix_home( 'demonstration.scenes' ) );
		$this->assertCount( 4, dotalix_home( 'demonstration.chapters' ) );
		$this->assertCount( 4, dotalix_home( 'feature_nurse.screens' ) );
		$this->assertSame( 'Questions fréquentes', dotalix_home( 'faq.title' ) );
		$this->assertSame( '', dotalix_home( 'unknown.key' ) );
	}

	public function test_saved_values_override_defaults(): void {
		$this->saved = array(
			'cta'    => array( 'title' => 'Titre modifié' ),
			'impact' => array(
				'kpis' => array(
					array( 'value' => '42' ),
				),
			),
		);

		$this->assertSame( 'Titre modifié', dotalix_home( 'cta.title' ) );
		$this->assertNotSame( '', dotalix_home( 'cta.text' ) );
		$this->assertSame(
			array(
				array(
					'value' => '42',
					'label' => '',
				),
			),
			dotalix_home( 'impact.kpis' )
		);
	}

	public function test_scalar_values_are_sanitized_by_type(): void {
		$this->assertSame( 'Bonjour', dotalix_site_home_sanitize_value( array( 'type' => 'text' ), "<b>Bonjour</b>\n" ) );
		$this->assertSame( "a\nb", dotalix_site_home_sanitize_value( array( 'type' => 'lines' ), "a\nb<script>" ) );
		$this->assertSame( '<p>ok</p>', dotalix_site_home_sanitize_value( array( 'type' => 'html' ), '<p>ok</p><script></script>' ) );
		$this->assertSame( '', dotalix_site_home_sanitize_value( array( 'type' => 'url' ), 'javascript:alert(1)' ) );
		$this->assertSame( '#demo', dotalix_site_home_sanitize_value( array( 'type' => 'url' ), ' #demo ' ) );
		$this->assertSame( '', dotalix_site_home_sanitize_value( array( 'type' => 'text' ), array( 'x' ) ) );
	}

	public function test_image_values_accept_attachment_ids_and_theme_assets_only(): void {
		$image = array( 'type' => 'image' );

		$this->assertSame( 12, dotalix_site_home_sanitize_value( $image, '12' ) );
		$this->assertSame( 'images/hero-dashboard.webp', dotalix_site_home_sanitize_value( $image, 'images/hero-dashboard.webp' ) );
		$this->assertSame( '', dotalix_site_home_sanitize_value( $image, 'images/../../wp-config.php' ) );
		$this->assertSame( '', dotalix_site_home_sanitize_value( $image, 'https://evil.example/x.png' ) );
	}

	public function test_select_values_fall_back_to_the_default(): void {
		$select = array(
			'type'    => 'select',
			'options' => array(
				'teal' => 'Turquoise',
				'blue' => 'Bleu',
			),
			'default' => 'teal',
		);

		$this->assertSame( 'blue', dotalix_site_home_sanitize_value( $select, 'blue' ) );
		$this->assertSame( 'teal', dotalix_site_home_sanitize_value( $select, 'red' ) );
	}

	public function test_whole_option_is_sanitized_against_the_schema(): void {
		$clean = dotalix_site_home_sanitize(
			array(
				'cta'     => array(
					'title'       => '<em>Prêt ?</em>',
					'primary_url' => 'javascript:void(0)',
				),
				'impact'  => array(
					'kpis' => array(
						array(
							'value' => '<b>5</b>',
							'label' => 'min',
							'extra' => 'dropped',
						),
						'not-a-row',
					),
				),
				'unknown' => array( 'x' => 'y' ),
			)
		);

		$this->assertArrayNotHasKey( 'unknown', $clean );
		$this->assertSame( 'Prêt ?', $clean['cta']['title'] );
		$this->assertSame( '', $clean['cta']['primary_url'] );
		$this->assertSame(
			array(
				array(
					'value' => '5',
					'label' => 'min',
				),
			),
			$clean['impact']['kpis']
		);
		$this->assertArrayHasKey( 'site', $clean );
	}

	public function test_lines_helper_drops_blank_lines(): void {
		$this->assertSame( array( 'Un', 'Deux' ), dotalix_lines( "  Un \r\n\n Deux\n" ) );
	}
}
