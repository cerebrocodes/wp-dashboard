<?php
/**
 * Plugin Name:     WP Dashboard
 * Plugin URI:      https://www.marcosruben.com/plugins/wp-dashboard
 * Description:     A front-end dashboard that shows site users all the information they need in one place.
 * Version:         0.0.1
 * Author:          Marcos Rubén García
 * Author URI:      https://www.marcosruben.com
 * License:         GPL-2.0+
 * License URI:     https://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:     wp-dashboard
 * Domain Path:     /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Plugin constants.
 */
define( 'WP_DASHBOARD_VERSION', '0.0.1' );
define( 'WP_DASHBOARD_PATH', plugin_dir_path( __FILE__ ) );
define( 'WP_DASHBOARD_URL', plugin_dir_url( __FILE__ ) );

/**
 * Debug level (0 = off, 1 = Errors, 2 = Info, 3 = Trace).
 * Define in wp-config.php to override:
 * define( 'WP_DASHBOARD_DEBUG_LEVEL', 3 );
 */
if ( ! defined( 'WP_DASHBOARD_DEBUG_LEVEL' ) ) {
    define( 'WP_DASHBOARD_DEBUG_LEVEL', 0 );
}

/**
 * Load plugin textdomain.
 */
function wp_dashboard_load_textdomain() {
	load_plugin_textdomain( 'wp-dashboard', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'wp_dashboard_load_textdomain' );

/**
 * Include the main class and register shortcode.
 */
require_once WP_DASHBOARD_PATH . 'includes/class-wp-dashboard.php';
require_once WP_DASHBOARD_PATH . 'includes/class-post-types.php';
WP_Dashboard_Post_Types::register();

add_shortcode( 'wp-dashboard', array( 'WP_Dashboard', 'shortcode_output' ) );