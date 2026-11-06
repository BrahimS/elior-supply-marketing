<?php
/**
 * Plugin Name: Dotalix — Site
 * Description: Contenus éditables (témoignages, FAQ), réglages et formulaire de démonstration du site Dotalix.
 * Version: 1.0.0
 * Text Domain: dotalix
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/dotalix-site/includes/post-types.php';
require_once __DIR__ . '/dotalix-site/includes/settings.php';
require_once __DIR__ . '/dotalix-site/includes/demo-request.php';
require_once __DIR__ . '/dotalix-site/includes/local-mail.php';

add_action( 'init', 'dotalix_site_register_post_types' );
add_action( 'add_meta_boxes', 'dotalix_site_add_meta_boxes' );
add_action( 'save_post_dotalix_temoignage', 'dotalix_site_save_testimonial_meta' );
add_filter( 'enter_title_here', 'dotalix_site_title_placeholder', 10, 2 );

add_action( 'admin_init', 'dotalix_site_register_settings' );
add_action( 'admin_menu', 'dotalix_site_add_settings_page' );

add_action( 'rest_api_init', 'dotalix_site_register_rest_routes' );
add_filter( 'pre_wp_mail', 'dotalix_site_local_mail', 10, 2 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/dotalix-site/includes/class-dotalix-seed-command.php';
	WP_CLI::add_command( 'dotalix', 'Dotalix_Seed_Command' );
}
