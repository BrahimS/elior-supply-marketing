<?php
/**
 * Plugin Name: Dotalix — Backup
 * Description: Sauvegardes versionnées du site (base de données + fichiers wp-content) depuis l'administration.
 * Version: 1.0.0
 * Text Domain: dotalix
 *
 * @package DotalixBackup
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/backup.php';
require_once __DIR__ . '/includes/restore.php';
require_once __DIR__ . '/includes/admin.php';

add_action( 'admin_menu', 'dotalix_backup_add_menu' );
add_action( 'admin_post_dotalix_backup_create', 'dotalix_backup_handle_create' );
add_action( 'admin_post_dotalix_backup_download', 'dotalix_backup_handle_download' );
add_action( 'admin_post_dotalix_backup_delete', 'dotalix_backup_handle_delete' );
add_action( 'admin_post_dotalix_backup_restore', 'dotalix_backup_handle_restore' );
