<?php
/**
 * Admin
 *
 * Admin interface setup and React app bootstrap.
 */

namespace WpBoilerplate\Admin;

use WpBoilerplate\Core\Constants;
use WpBoilerplate\Data\ActivityLog;

class Admin {
	/**
	 * Constructor - register hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', [ $this, 'register_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
	}

	/**
	 * Register admin menu.
	 */
	public function register_menu() {
		$capability = Constants::get_capability();

		// Main menu.
		add_menu_page(
			__( 'Plugin Boilerplate', 'plugin-boilerplate' ),
			__( 'Plugin Boilerplate', 'plugin-boilerplate' ),
			$capability,
			Constants::get_menu_slug(),
			[ $this, 'render_admin_page' ],
			'dashicons-layout',
			58
		);

		// Submenus.
		add_submenu_page(
			Constants::get_menu_slug(),
			__( 'All Examples', 'plugin-boilerplate' ),
			__( 'All Examples', 'plugin-boilerplate' ),
			$capability,
			Constants::get_menu_slug(),
			[ $this, 'render_admin_page' ]
		);

		add_submenu_page(
			Constants::get_menu_slug(),
			__( 'New Example', 'plugin-boilerplate' ),
			__( 'New Example', 'plugin-boilerplate' ),
			$capability,
			Constants::get_menu_slug() . '#/new',
			[ $this, 'render_admin_page' ]
		);

		add_submenu_page(
			Constants::get_menu_slug(),
			__( 'Settings', 'plugin-boilerplate' ),
			__( 'Settings', 'plugin-boilerplate' ),
			$capability,
			Constants::get_menu_slug() . '#/settings',
			[ $this, 'render_admin_page' ]
		);

		// Log activation.
		ActivityLog::log( 'Admin menu registered' );
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @param string $hook Admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		if ( strpos( $hook, Constants::get_menu_slug() ) === false ) {
			return;
		}

		$script_path = Constants::get_path() . 'assets/js/index.js';
		$style_path  = Constants::get_path() . 'assets/css/admin.css';
		$asset_path  = Constants::get_path() . 'assets/js/index.asset.php';

		$asset_data = file_exists( $asset_path ) ? require $asset_path : [];
		$dependencies = ! empty( $asset_data['dependencies'] ) && is_array( $asset_data['dependencies'] )
			? $asset_data['dependencies']
			: [ 'wp-element', 'wp-components', 'wp-i18n' ];
		$script_ver = ! empty( $asset_data['version'] )
			? (string) $asset_data['version']
			: ( file_exists( $script_path ) ? (string) filemtime( $script_path ) : Constants::get_version() );
		$style_ver  = file_exists( $style_path ) ? (string) filemtime( $style_path ) : Constants::get_version();

		// Enqueue React bundle.
		wp_enqueue_script(
			'plugin-boilerplate-admin',
			Constants::get_url() . 'assets/js/index.js',
			$dependencies,
			$script_ver,
			true
		);

		// Enqueue admin styles.
		wp_enqueue_style(
			'plugin-boilerplate-admin',
			Constants::get_url() . 'assets/css/admin.css',
			[],
			$style_ver
		);

		// Pass data to React app.
		wp_localize_script(
			'plugin-boilerplate-admin',
			'pluginBoilerplate',
			[
				'apiBase'    => get_rest_url( null, 'plugin-boilerplate/v1' ),
				'nonce'      => wp_create_nonce( 'wp_rest' ),
				'version'    => Constants::get_version(),
				'devMode'    => Constants::is_dev_mode(),
				'homeUrl'    => home_url(),
				'adminUrl'   => admin_url(),
				'textDomain' => Constants::get_text_domain(),
			]
		);
	}

	/**
	 * Render admin page (React app container).
	 */
	public function render_admin_page() {
		?>
		<div id="plugin-boilerplate-root" class="wrap"></div>
		<?php
	}
}
