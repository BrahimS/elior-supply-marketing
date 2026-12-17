<?php
/**
 * Small front-end tweaks that reduce requests for anonymous visitors.
 *
 * @package DotalixPerformance
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove wp-embed.js — no oEmbed is used on the landing site.
 */
function dotalix_perf_dequeue_wp_embed(): void {
	wp_deregister_script( 'wp-embed' );
}
