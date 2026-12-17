<?php
/**
 * Plugin Name: Dotalix — Performance
 * Description: Cache de pages pour les visiteurs anonymes, conversion WebP de la médiathèque et petites optimisations front-end.
 * Version: 1.0.0
 * Text Domain: dotalix
 *
 * @package DotalixPerformance
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/cache-early.php';
require_once __DIR__ . '/includes/cache.php';
require_once __DIR__ . '/includes/images.php';
require_once __DIR__ . '/includes/front.php';
require_once __DIR__ . '/includes/admin.php';

register_activation_hook( __FILE__, 'dotalix_perf_activate' );

add_action( 'plugins_loaded', 'dotalix_perf_cache_serve_request', 0 );
add_action( 'template_redirect', 'dotalix_perf_cache_start', 0 );

// Purge the page cache whenever site content or settings change.
add_action( 'save_post', 'dotalix_perf_cache_flush' );
add_action( 'deleted_post', 'dotalix_perf_cache_flush' );
add_action( 'trashed_post', 'dotalix_perf_cache_flush' );
add_action( 'comment_post', 'dotalix_perf_cache_flush' );
add_action( 'wp_set_comment_status', 'dotalix_perf_cache_flush' );
add_action( 'switch_theme', 'dotalix_perf_cache_flush' );
add_action( 'customize_save_after', 'dotalix_perf_cache_flush' );
add_action( 'update_option_dotalix_home', 'dotalix_perf_cache_flush' );
add_action( 'update_option_dotalix_performance', 'dotalix_perf_cache_flush' );

// Modern image formats for anonymous visitors.
add_action( 'wp_generate_attachment_metadata', 'dotalix_perf_generate_webp_sidecars', 20, 2 );
add_action( 'delete_attachment', 'dotalix_perf_delete_webp_sidecars' );
add_filter( 'wp_get_attachment_image_src', 'dotalix_perf_filter_image_src' );
add_filter( 'wp_calculate_image_srcset', 'dotalix_perf_filter_srcset' );
add_filter( 'the_content', 'dotalix_perf_filter_content_images', 20 );

// Front-end housekeeping.
add_action( 'wp_enqueue_scripts', 'dotalix_perf_dequeue_wp_embed', 100 );

add_action( 'admin_menu', 'dotalix_perf_add_menu' );
add_action( 'admin_init', 'dotalix_perf_register_settings' );
add_action( 'admin_post_dotalix_perf_flush', 'dotalix_perf_handle_flush' );
add_action( 'admin_post_dotalix_perf_webp', 'dotalix_perf_handle_webp' );
add_action( 'update_option_dotalix_performance', 'dotalix_perf_after_settings_update', 10, 2 );
add_action( 'admin_notices', 'dotalix_perf_admin_notices' );
