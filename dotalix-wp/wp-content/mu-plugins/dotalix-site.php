<?php
/**
 * Plugin Name: Dotalix — Site
 * Description: Contenus éditables (accueil, témoignages, FAQ), réglages et formulaire de démonstration du site Dotalix.
 * Version: 1.2.0
 * Text Domain: dotalix
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/dotalix-site/includes/post-types.php';
require_once __DIR__ . '/dotalix-site/includes/settings.php';
require_once __DIR__ . '/dotalix-site/includes/home-content.php';
require_once __DIR__ . '/dotalix-site/includes/demo-request.php';
require_once __DIR__ . '/dotalix-site/includes/class-dotalix-xmlrpc-disabled-server.php';
require_once __DIR__ . '/dotalix-site/includes/security.php';
require_once __DIR__ . '/dotalix-site/includes/local-mail.php';

add_action( 'init', 'dotalix_site_register_post_types' );
add_action( 'add_meta_boxes', 'dotalix_site_add_meta_boxes' );
add_action( 'save_post_dotalix_temoignage', 'dotalix_site_save_testimonial_meta' );
add_filter( 'manage_dotalix_demo_req_posts_columns', 'dotalix_site_demo_request_columns' );
add_action( 'manage_dotalix_demo_req_posts_custom_column', 'dotalix_site_demo_request_column_content', 10, 2 );
add_filter( 'enter_title_here', 'dotalix_site_title_placeholder', 10, 2 );

add_action( 'admin_init', 'dotalix_site_register_settings' );
add_action( 'admin_menu', 'dotalix_site_add_settings_page' );

add_action( 'init', 'dotalix_site_home_register_setting' );
add_action( 'admin_menu', 'dotalix_site_home_add_menu' );
add_action( 'admin_enqueue_scripts', 'dotalix_site_home_admin_assets' );
add_action( 'admin_post_dotalix_home_reset', 'dotalix_site_home_reset' );
add_filter( 'option_page_capability_dotalix_home', 'dotalix_site_home_capability' );

add_action( 'rest_api_init', 'dotalix_site_register_rest_routes' );
add_filter( 'pre_wp_mail', 'dotalix_site_local_mail', 10, 2 );

add_action( 'init', 'dotalix_site_hide_php_version', 0 );
add_action( 'send_headers', 'dotalix_site_send_security_headers' );
add_filter( 'wp_headers', 'dotalix_site_remove_pingback_header' );
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'wp_xmlrpc_server_class', 'dotalix_site_xmlrpc_server_class' );
add_filter( 'wp_is_application_passwords_available', '__return_false' );
add_filter( 'rest_endpoints', 'dotalix_site_hide_user_endpoints' );
add_filter( 'wp_sitemaps_add_provider', 'dotalix_site_disable_user_sitemap_provider', 10, 2 );
add_action( 'template_redirect', 'dotalix_site_block_author_scan', 1 );
add_filter( 'login_errors', 'dotalix_site_generic_login_error' );
add_filter( 'authenticate', 'dotalix_site_filter_login_attempt', 1, 3 );
add_action( 'wp_login_failed', 'dotalix_site_record_login_failure' );
add_action( 'wp_login', 'dotalix_site_clear_login_failures' );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/dotalix-site/includes/class-dotalix-seed-command.php';
	require_once __DIR__ . '/dotalix-site/includes/class-dotalix-media-command.php';
	WP_CLI::add_command( 'dotalix', 'Dotalix_Seed_Command' );
	WP_CLI::add_command( 'dotalix import-media', 'Dotalix_Media_Command' );
}
