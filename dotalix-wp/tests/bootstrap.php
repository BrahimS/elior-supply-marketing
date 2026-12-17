<?php
/**
 * PHPUnit bootstrap: Brain Monkey, no WordPress runtime.
 *
 * @package DotalixSite
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/settings.php';
require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/demo-request.php';
require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/class-dotalix-xmlrpc-disabled-server.php';
require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/security.php';
require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/local-mail.php';
require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/post-types.php';
require_once dirname( __DIR__ ) . '/wp-content/mu-plugins/dotalix-site/includes/home-content.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-backup/includes/backup.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-backup/includes/restore.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-analytics/includes/tracking.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-analytics/includes/dashboard.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-performance/includes/settings.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-performance/includes/cache-early.php';
require_once dirname( __DIR__ ) . '/wp-content/plugins/dotalix-performance/includes/images.php';
