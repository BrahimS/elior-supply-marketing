<?php
/**
 * Plugin settings stored in a single `dotalix_performance` option.
 *
 * @package DotalixPerformance
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default setting values.
 *
 * @return array{cache_enabled:int,cache_ttl:int,early_cache:int,webp_enabled:int,webp_quality:int}
 */
function dotalix_perf_defaults(): array {
	return array(
		'cache_enabled' => 1,
		'cache_ttl'     => 21600, // 6 h — content edits flush the cache anyway.
		'early_cache'   => 0,
		'webp_enabled'  => 1,
		'webp_quality'  => 82,
	);
}

/**
 * Settings merged over defaults.
 *
 * @return array{cache_enabled:int,cache_ttl:int,early_cache:int,webp_enabled:int,webp_quality:int}
 */
function dotalix_perf_settings(): array {
	$saved = get_option( 'dotalix_performance', array() );
	return array_merge( dotalix_perf_defaults(), is_array( $saved ) ? $saved : array() );
}

/**
 * Sanitize the submitted settings array.
 *
 * @param mixed $input Raw POSTed option.
 * @return array
 */
function dotalix_perf_sanitize_settings( $input ): array {
	$input = is_array( $input ) ? $input : array();
	return array(
		'cache_enabled' => ! empty( $input['cache_enabled'] ) ? 1 : 0,
		'cache_ttl'     => max( 300, min( 86400, absint( $input['cache_ttl'] ?? 21600 ) ) ),
		'early_cache'   => ! empty( $input['early_cache'] ) ? 1 : 0,
		'webp_enabled'  => ! empty( $input['webp_enabled'] ) ? 1 : 0,
		'webp_quality'  => max( 50, min( 95, absint( $input['webp_quality'] ?? 82 ) ) ),
	);
}
