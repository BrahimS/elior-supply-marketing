<?php
/**
 * Unit tests for the dotalix-performance plugin pure functions.
 *
 * @package DotalixSite
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

final class DotalixPerformanceTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\when( '__' )->returnArg( 1 );
		Functions\when( 'absint' )->alias( 'absint_stub' );
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	public function test_settings_defaults(): void {
		$defaults = dotalix_perf_defaults();
		$this->assertSame( 1, $defaults['cache_enabled'] );
		$this->assertSame( 1, $defaults['webp_enabled'] );
		$this->assertSame( 0, $defaults['early_cache'] );
		$this->assertGreaterThanOrEqual( 300, $defaults['cache_ttl'] );
	}

	public function test_sanitize_settings_clamps_values(): void {
		$clean = dotalix_perf_sanitize_settings(
			array(
				'cache_enabled' => '1',
				'cache_ttl'     => '10',
				'webp_quality'  => '999',
			)
		);
		$this->assertSame( 1, $clean['cache_enabled'] );
		$this->assertSame( 300, $clean['cache_ttl'] );
		$this->assertSame( 95, $clean['webp_quality'] );
		$this->assertSame( 0, $clean['early_cache'] );
	}

	public function test_sanitize_settings_handles_garbage(): void {
		$clean = dotalix_perf_sanitize_settings( 'not-an-array' );
		$this->assertSame( 0, $clean['cache_enabled'] );
		$this->assertSame( 0, $clean['webp_enabled'] );
		$this->assertSame( 21600, $clean['cache_ttl'] );
		$this->assertSame( 82, $clean['webp_quality'] );
	}

	public function test_early_eligible_rejects_non_get(): void {
		$this->assertFalse( dotalix_perf_early_eligible( 'POST', '/', array() ) );
		$this->assertTrue( dotalix_perf_early_eligible( 'GET', '/', array() ) );
		$this->assertTrue( dotalix_perf_early_eligible( 'HEAD', '/', array() ) );
	}

	public function test_early_eligible_rejects_admin_and_api_paths(): void {
		$this->assertFalse( dotalix_perf_early_eligible( 'GET', '/wp-admin/edit.php', array() ) );
		$this->assertFalse( dotalix_perf_early_eligible( 'GET', '/dotalix/wp-login.php', array() ) );
		$this->assertFalse( dotalix_perf_early_eligible( 'GET', '/wp-json/dotalix/v1/x', array() ) );
		$this->assertFalse( dotalix_perf_early_eligible( 'GET', '/?rest_route=/wp/v2/posts', array() ) );
		$this->assertFalse( dotalix_perf_early_eligible( 'GET', '/wp-sitemap.xml', array() ) );
		$this->assertTrue( dotalix_perf_early_eligible( 'GET', '/mentions-legales/', array() ) );
	}

	public function test_early_eligible_rejects_auth_cookies(): void {
		$this->assertFalse(
			dotalix_perf_early_eligible( 'GET', '/', array( 'wordpress_logged_in_abc' => 'x' ) )
		);
		$this->assertFalse(
			dotalix_perf_early_eligible( 'GET', '/', array( 'comment_author_email_x' => 'a@b.c' ) )
		);
		$this->assertTrue(
			dotalix_perf_early_eligible( 'GET', '/', array( 'something_else' => 'ok' ) )
		);
	}

	public function test_early_key_ignores_tracking_params(): void {
		$clean     = dotalix_perf_early_key( 'dotalix.fr', '/page/' );
		$with_utm  = dotalix_perf_early_key( 'dotalix.fr', '/page/?utm_source=x&fbclid=y' );
		$with_real = dotalix_perf_early_key( 'dotalix.fr', '/page/?lang=fr' );

		$this->assertSame( $clean, $with_utm );
		$this->assertNotSame( $clean, $with_real );
		$this->assertStringStartsWith( 'page-', $clean );
		$this->assertStringEndsWith( '.html', $clean );
	}

	public function test_srcset_filter_keeps_keys_and_urls(): void {
		$dir = sys_get_temp_dir() . '/dx-uploads-' . uniqid();
		mkdir( $dir . '/2026/12', 0777, true );
		file_put_contents( $dir . '/2026/12/a.jpg', 'img' );
		file_put_contents( $dir . '/2026/12/a.jpg.webp', 'img' ); // sidecar exists.
		file_put_contents( $dir . '/2026/12/b.jpg', 'img' );       // no sidecar.

		Functions\when( 'is_admin' )->justReturn( false );
		Functions\when( 'get_option' )->justReturn( array( 'webp_enabled' => 1 ) );
		Functions\when( 'wp_get_upload_dir' )->justReturn(
			array(
				'baseurl' => 'https://x.test/wp-content/uploads',
				'basedir' => $dir,
			)
		);

		// wp_calculate_image_srcset() keys sources by descriptor VALUE, not URL.
		$sources = array(
			300  => array(
				'url'        => 'https://x.test/wp-content/uploads/2026/12/a.jpg',
				'descriptor' => 'w',
				'value'      => 300,
			),
			768  => array(
				'url'        => 'https://x.test/wp-content/uploads/2026/12/b.jpg',
				'descriptor' => 'w',
				'value'      => 768,
			),
			1600 => array(
				'url'        => 'https://other.cdn/img.jpg',
				'descriptor' => 'w',
				'value'      => 1600,
			),
		);

		$out = dotalix_perf_filter_srcset( $sources );

		$this->assertSame( array( 300, 768, 1600 ), array_keys( $out ) );
		$this->assertSame( 'https://x.test/wp-content/uploads/2026/12/a.jpg.webp', $out[300]['url'] );
		$this->assertSame( 'https://x.test/wp-content/uploads/2026/12/b.jpg', $out[768]['url'] );
		$this->assertSame( 'https://other.cdn/img.jpg', $out[1600]['url'] );
	}

	public function test_image_src_filter_swaps_only_existing_sidecars(): void {
		$dir = sys_get_temp_dir() . '/dx-uploads-' . uniqid();
		mkdir( $dir . '/2026/12', 0777, true );
		file_put_contents( $dir . '/2026/12/a.jpg', 'img' );
		file_put_contents( $dir . '/2026/12/a.jpg.webp', 'img' );

		Functions\when( 'is_admin' )->justReturn( false );
		Functions\when( 'get_option' )->justReturn( array( 'webp_enabled' => 1 ) );
		Functions\when( 'wp_get_upload_dir' )->justReturn(
			array(
				'baseurl' => 'https://x.test/wp-content/uploads',
				'basedir' => $dir,
			)
		);

		$image = dotalix_perf_filter_image_src(
			array( 'https://x.test/wp-content/uploads/2026/12/a.jpg', 800, 600, false )
		);
		$this->assertSame( 'https://x.test/wp-content/uploads/2026/12/a.jpg.webp', $image[0] );
		$this->assertSame( 800, $image[1] );
	}

	public function test_early_key_separates_host_and_path(): void {
		$this->assertNotSame(
			dotalix_perf_early_key( 'a.fr', '/' ),
			dotalix_perf_early_key( 'b.fr', '/' )
		);
		$this->assertNotSame(
			dotalix_perf_early_key( 'a.fr', '/x' ),
			dotalix_perf_early_key( 'a.fr', '/y' )
		);
	}
}

/**
 * absint() stand-in for the sanitized settings tests.
 *
 * @param mixed $value Value to cast.
 */
function absint_stub( $value ): int {
	return abs( (int) $value );
}
