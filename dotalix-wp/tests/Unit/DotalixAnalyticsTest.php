<?php
/**
 * Unit tests for the dotalix-analytics plugin pure functions.
 *
 * @package DotalixSite
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

final class DotalixAnalyticsTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\when( '__' )->returnArg( 1 );
	}

	protected function tearDown(): void {
		Monkey\tearDown();
		parent::tearDown();
	}

	public function test_ipv4_is_truncated_to_the_24_prefix(): void {
		$this->assertSame( '203.0.113.0', dotalix_analytics_anonymize_ip( '203.0.113.87' ) );
		$this->assertSame( '192.168.1.0', dotalix_analytics_anonymize_ip( '192.168.1.254' ) );
	}

	public function test_ipv6_interface_identifier_is_zeroed(): void {
		$anon = dotalix_analytics_anonymize_ip( '2001:db8:abcd:1234:5678:90ab:cdef:0001' );
		$this->assertTrue( (bool) filter_var( $anon, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) );
		$this->assertStringStartsWith( '2001:db8:abcd', $anon );
		$this->assertStringEndsWith( '::', $anon );
	}

	public function test_invalid_ip_anonymizes_to_empty_string(): void {
		$this->assertSame( '', dotalix_analytics_anonymize_ip( 'not-an-ip' ) );
		$this->assertSame( '', dotalix_analytics_anonymize_ip( '' ) );
	}

	public function test_private_and_reserved_ranges_are_local(): void {
		$this->assertTrue( dotalix_analytics_is_local_ip( '127.0.0.1' ) );
		$this->assertTrue( dotalix_analytics_is_local_ip( '192.168.1.5' ) );
		$this->assertTrue( dotalix_analytics_is_local_ip( '10.0.0.8' ) );
		$this->assertTrue( dotalix_analytics_is_local_ip( '::1' ) );
		$this->assertTrue( dotalix_analytics_is_local_ip( '' ) );
		$this->assertFalse( dotalix_analytics_is_local_ip( '8.8.8.8' ) );
	}

	public function test_bots_are_detected_and_browsers_are_not(): void {
		$this->assertTrue( dotalix_analytics_is_bot( 'Mozilla/5.0 (compatible; Googlebot/2.1)' ) );
		$this->assertTrue( dotalix_analytics_is_bot( 'curl/8.1.2' ) );
		$this->assertTrue( dotalix_analytics_is_bot( 'HeadlessChrome/120.0' ) );
		$this->assertTrue( dotalix_analytics_is_bot( '' ) );
		$this->assertFalse( dotalix_analytics_is_bot( 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36' ) );
	}

	public function test_device_classification(): void {
		$this->assertSame( 'mobile', dotalix_analytics_device_type( 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X)' ) );
		$this->assertSame( 'tablette', dotalix_analytics_device_type( 'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X)' ) );
		$this->assertSame( 'ordinateur', dotalix_analytics_device_type( 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)' ) );
	}

	public function test_browser_and_os_names(): void {
		$chrome = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
		$this->assertSame( 'Chrome', dotalix_analytics_browser_name( $chrome ) );
		$this->assertSame( 'macOS', dotalix_analytics_os_name( $chrome ) );
		$this->assertSame( 'Firefox', dotalix_analytics_browser_name( 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0' ) );
		$this->assertSame( 'Windows', dotalix_analytics_os_name( 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)' ) );
		$this->assertSame( 'iOS', dotalix_analytics_os_name( 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X)' ) );
	}

	public function test_duration_formatting(): void {
		$this->assertSame( '0 s', dotalix_analytics_format_duration( 0 ) );
		$this->assertSame( '45 s', dotalix_analytics_format_duration( 45 ) );
		$this->assertSame( '2 min 05 s', dotalix_analytics_format_duration( 125 ) );
		$this->assertSame( '1 h 02 min', dotalix_analytics_format_duration( 3720 ) );
	}

	public function test_public_remote_addr_is_used_directly_and_forwarded_header_ignored(): void {
		// A public REMOTE_ADDR wins; X-Forwarded-For is spoofable and ignored.
		$this->assertSame( '8.8.8.8', dotalix_analytics_extract_public_ip( '8.8.8.8', '1.2.3.4' ) );
	}

	public function test_forwarded_header_is_used_behind_a_private_proxy(): void {
		$this->assertSame( '203.0.113.9', dotalix_analytics_extract_public_ip( '10.0.0.2', '203.0.113.9, 10.0.0.2' ) );
		$this->assertSame( '203.0.113.9', dotalix_analytics_extract_public_ip( '127.0.0.1', ' 203.0.113.9 , 172.16.0.1' ) );
	}

	public function test_first_public_ip_in_chain_wins(): void {
		$this->assertSame( '8.8.4.4', dotalix_analytics_extract_public_ip( '10.0.0.1', '192.168.1.1, 8.8.4.4, 10.0.0.1' ) );
	}

	public function test_private_only_chain_falls_back_to_remote_addr(): void {
		$this->assertSame( '127.0.0.1', dotalix_analytics_extract_public_ip( '127.0.0.1', '192.168.1.5' ) );
		$this->assertSame( '127.0.0.1', dotalix_analytics_extract_public_ip( '127.0.0.1', '' ) );
	}

	public function test_invalid_input_yields_empty_string(): void {
		$this->assertSame( '', dotalix_analytics_extract_public_ip( '', '' ) );
		$this->assertSame( '', dotalix_analytics_extract_public_ip( 'garbage', '8.8.8.8' ) );
	}

	public function test_projection_places_reference_cities_correctly(): void {
		// Paris (48.86, 2.35): slightly right of center, upper quarter.
		$pos = dotalix_analytics_project( 48.8566, 2.3522 );
		$this->assertEqualsWithDelta( 50.65, $pos['x'], 0.2 );
		$this->assertEqualsWithDelta( 22.86, $pos['y'], 0.2 );

		// Null island (0, 0) is dead center.
		$pos = dotalix_analytics_project( 0.0, 0.0 );
		$this->assertEqualsWithDelta( 50.0, $pos['x'], 0.01 );
		$this->assertEqualsWithDelta( 50.0, $pos['y'], 0.01 );

		// Extremes map to the edges.
		$this->assertEqualsWithDelta( 0.0, dotalix_analytics_project( 0.0, -180.0 )['x'], 0.01 );
		$this->assertEqualsWithDelta( 100.0, dotalix_analytics_project( 0.0, 180.0 )['x'], 0.01 );
		$this->assertEqualsWithDelta( 0.0, dotalix_analytics_project( 90.0, 0.0 )['y'], 0.01 );
		$this->assertEqualsWithDelta( 100.0, dotalix_analytics_project( -90.0, 0.0 )['y'], 0.01 );
	}

	public function test_session_hash_is_stable_within_a_day_and_rotates_daily(): void {
		$ip = '203.0.113.0';
		$ua = 'SomeBrowser/1.0';

		$day1 = dotalix_analytics_session_hash( $ip, $ua, '2026-12-14' );
		$this->assertSame( $day1, dotalix_analytics_session_hash( $ip, $ua, '2026-12-14' ) );
		$this->assertNotSame( $day1, dotalix_analytics_session_hash( $ip, $ua, '2026-12-15' ) );
		$this->assertNotSame( $day1, dotalix_analytics_session_hash( '198.51.100.0', $ua, '2026-12-14' ) );
		$this->assertNotSame( $day1, dotalix_analytics_session_hash( $ip, 'OtherBrowser/2.0', '2026-12-14' ) );
		$this->assertSame( 64, strlen( $day1 ) );
	}
}
