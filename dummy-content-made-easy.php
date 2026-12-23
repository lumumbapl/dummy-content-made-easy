<?php
/**
 * Plugin Name:       Dummy Content Made Easy
 * Plugin URI:        https://wordpress.org/plugins/dummy-content-made-easy/
 * Description:       Generate dummy users, posts, pages, comments and WooCommerce products for testing, then remove all of it safely.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Patrick Lumumba
 * Author URI:        https://lumumbas-blog.co.ke
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       dummy-content-made-easy
 *
 * Inspired by and based on the feature set of WP Dummy Content Generator by
 * Deepak Anand (GPL-2.0+). The code in this plugin is a rewrite.
 *
 * @package dummy-content-made-easy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DCME_VERSION', '1.0.0' );
define( 'DCME_DIR', plugin_dir_path( __FILE__ ) );
define( 'DCME_URL', plugin_dir_url( __FILE__ ) );

require_once DCME_DIR . 'includes/class-dcme-data.php';
require_once DCME_DIR . 'includes/class-dcme-admin.php';

add_action( 'plugins_loaded', array( 'DCME_Admin', 'init' ) );

if ( is_admin() ) {
	require_once DCME_DIR . 'includes/class-dcme-text.php';
	require_once DCME_DIR . 'includes/class-dcme-generator.php';
	require_once DCME_DIR . 'includes/class-dcme-cleaner.php';
	require_once DCME_DIR . 'includes/class-dcme-ajax.php';
	add_action( 'plugins_loaded', array( 'DCME_Ajax', 'init' ) );
}

add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);
