<?php
/**
 * Plugin Name: Plugin Boilerplate
 * Plugin URI: https://example.com/plugin-boilerplate
 * Description: A professional WordPress plugin boilerplate with React admin UI, Gutenberg blocks, REST API, and modern build pipeline.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: plugin-boilerplate
 * Domain Path: /languages
 * Requires at least: 6.8
 * Requires PHP: 7.4
 * Requires Plugins:
 */

namespace WpBoilerplate;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants.
define( 'PLUGIN_BOILERPLATE_VERSION', '1.0.0' );
define( 'PLUGIN_BOILERPLATE_TEXT_DOMAIN', 'plugin-boilerplate' );
define( 'PLUGIN_BOILERPLATE_URL', plugin_dir_url( __FILE__ ) );
define( 'PLUGIN_BOILERPLATE_PATH', plugin_dir_path( __FILE__ ) );
define( 'PLUGIN_BOILERPLATE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Bootstrap autoloading early so activation hooks can resolve classes.
$plugin_boilerplate_composer_autoload = PLUGIN_BOILERPLATE_PATH . 'vendor/autoload.php';
if ( file_exists( $plugin_boilerplate_composer_autoload ) ) {
	require_once $plugin_boilerplate_composer_autoload;
} else {
	\spl_autoload_register(
		static function ( $class ) {
			$prefix = __NAMESPACE__ . '\\';
			if ( strpos( $class, $prefix ) !== 0 ) {
				return;
			}

			$relative = substr( $class, strlen( $prefix ) );
			$relative = str_replace( '\\', '/', $relative );
			$file     = PLUGIN_BOILERPLATE_PATH . 'app/' . $relative . '.php';

			if ( file_exists( $file ) ) {
				require_once $file;
			}
		},
		true,
		true
	);
}

// Load environment variables (development only).
if ( file_exists( PLUGIN_BOILERPLATE_PATH . '.env' ) ) {
	if ( class_exists( 'Dotenv\Dotenv' ) ) {
		$dotenv = \Dotenv\Dotenv::createImmutable( PLUGIN_BOILERPLATE_PATH );
		$dotenv->safeLoad();
	}
}

// Set development mode.
define(
	'PLUGIN_BOILERPLATE_DEV_MODE',
	filter_var( getenv( 'PLUGIN_BOILERPLATE_DEV_MODE' ) ?: false, FILTER_VALIDATE_BOOLEAN )
);

/**
 * Activation hook: Register CPT, schedule cron jobs.
 */
function plugin_boilerplate_activate() {
	// Register the custom post type.
	Core\Plugin::register_post_type();

	// Schedule daily log pruning.
	if ( ! wp_next_scheduled( 'plugin_boilerplate_daily_log_prune' ) ) {
		wp_schedule_event( time(), 'daily', 'plugin_boilerplate_daily_log_prune' );
	}

	// Flush rewrite rules.
	flush_rewrite_rules();
}

/**
 * Deactivation hook: Clean up scheduled events.
 */
function plugin_boilerplate_deactivate() {
	// Unschedule cron jobs.
	$timestamp = wp_next_scheduled( 'plugin_boilerplate_daily_log_prune' );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, 'plugin_boilerplate_daily_log_prune' );
	}

	// Flush rewrite rules.
	flush_rewrite_rules();
}

/**
 * Initialize plugin on plugins_loaded.
 */
function plugin_boilerplate_init() {
	// Load textdomain for translations.
	load_plugin_textdomain(
		PLUGIN_BOILERPLATE_TEXT_DOMAIN,
		false,
		dirname( PLUGIN_BOILERPLATE_PLUGIN_BASENAME ) . '/languages'
	);

	// Initialize the main plugin class.
	$plugin = new Core\Plugin();
	$plugin->run();
}

// Register hooks.
register_activation_hook( __FILE__, __NAMESPACE__ . '\plugin_boilerplate_activate' );
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\plugin_boilerplate_deactivate' );
add_action( 'plugins_loaded', __NAMESPACE__ . '\plugin_boilerplate_init' );
