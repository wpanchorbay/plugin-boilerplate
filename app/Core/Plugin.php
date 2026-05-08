<?php
/**
 * Plugin
 *
 * Main plugin bootstrap class.
 */

namespace WpBoilerplate\Core;

use WpBoilerplate\Admin\Admin;
use WpBoilerplate\Blocks\BlockManager;
use WpBoilerplate\Http\Router;
use WpBoilerplate\Http\Request;
use WpBoilerplate\Data\ActivityLog;

class Plugin {
	/**
	 * Run the plugin.
	 */
	public function run() {
		// Register custom post types.
		add_action( 'init', [ $this, 'register_post_type' ] );

		// Initialize admin interface.
		if ( is_admin() ) {
			new Admin();
		}

		// Initialize blocks.
		add_action( 'init', [ new BlockManager(), 'register_blocks' ] );

		// Initialize REST API.
		new Router();

		// Initialize activity logging.
		add_action( 'plugin_boilerplate_daily_log_prune', [ new ActivityLog(), 'prune' ] );

		// Initialize frontend components.
		if ( ! is_admin() ) {
			new \WpBoilerplate\Frontend\Shortcode();
			new \WpBoilerplate\Frontend\AjaxRenderer();
		}
	}

	/**
	 * Register custom post type: boilerplate_example
	 */
	public static function register_post_type() {
		register_post_type(
			'boilerplate_example',
			[
				'label'               => __( 'Examples', 'plugin-boilerplate' ),
				'description'         => __( 'Plugin boilerplate example items', 'plugin-boilerplate' ),
				'public'              => false,
				'publicly_queryable'  => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => true,
				'supports'            => [ 'title', 'custom-fields' ],
				'rewrite'             => [
					'slug'       => 'boilerplate/example',
					'with_front' => false,
				],
				'rest_base'           => 'examples',
			]
		);
	}
}
