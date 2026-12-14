<?php
/**
 * Plugin Name: Dotalix — Analytics
 * Description: Mesure d'audience respectueuse de la vie privée (style CNIL) : visiteurs en direct, sessions, durées, pages et localisation.
 * Version: 1.1.1
 * Text Domain: dotalix
 *
 * @package DotalixAnalytics
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/tracking.php';
require_once __DIR__ . '/includes/dashboard.php';

register_activation_hook( __FILE__, 'dotalix_analytics_activate' );
register_deactivation_hook( __FILE__, 'dotalix_analytics_deactivate' );

add_action( 'plugins_loaded', 'dotalix_analytics_maybe_upgrade' );
add_action( 'template_redirect', 'dotalix_analytics_track', 0 );
add_action( 'wp_enqueue_scripts', 'dotalix_analytics_enqueue_tracker' );
add_action( 'rest_api_init', 'dotalix_analytics_register_rest_routes' );
add_action( 'dotalix_analytics_cleanup', 'dotalix_analytics_prune_old_data' );

add_action( 'admin_menu', 'dotalix_analytics_add_menu' );
