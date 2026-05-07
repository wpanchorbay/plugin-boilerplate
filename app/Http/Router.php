<?php
/**
 * Router
 *
 * Register REST API endpoints.
 */

namespace WpBoilerplate\Http;

use WpBoilerplate\Api\ExamplesController;
use WpBoilerplate\Api\SettingsController;
use WpBoilerplate\Api\SystemController;

class Router {
	/**
	 * Base namespace for REST API.
	 *
	 * @var string
	 */
	private $namespace = 'plugin-boilerplate/v1';

	/**
	 * Constructor - register routes on init.
	 */
	public function __construct() {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
	}

	/**
	 * Register all REST API routes.
	 */
	public function register_routes() {
		$request = new Request();

		// Examples endpoints.
		$examples = new ExamplesController( $request );
		register_rest_route(
			$this->namespace,
			'/examples',
			[
				[
					'methods'             => 'GET',
					'callback'            => [ $examples, 'get_examples' ],
					'permission_callback' => [ $examples, 'read_permission_check' ],
				],
				[
					'methods'             => 'POST',
					'callback'            => [ $examples, 'create_example' ],
					'permission_callback' => [ $examples, 'write_permission_check' ],
				],
			]
		);

		register_rest_route(
			$this->namespace,
			'/examples/(?P<id>\d+)',
			[
				[
					'methods'             => 'GET',
					'callback'            => [ $examples, 'get_example' ],
					'permission_callback' => [ $examples, 'read_permission_check' ],
				],
				[
					'methods'             => 'PUT',
					'callback'            => [ $examples, 'update_example' ],
					'permission_callback' => [ $examples, 'write_permission_check' ],
				],
				[
					'methods'             => 'DELETE',
					'callback'            => [ $examples, 'delete_example' ],
					'permission_callback' => [ $examples, 'write_permission_check' ],
				],
			]
		);

		// Settings endpoints.
		$settings = new SettingsController( $request );
		register_rest_route(
			$this->namespace,
			'/settings',
			[
				[
					'methods'             => 'GET',
					'callback'            => [ $settings, 'get_settings' ],
					'permission_callback' => [ $settings, 'read_permission_check' ],
				],
				[
					'methods'             => 'PUT',
					'callback'            => [ $settings, 'update_settings' ],
					'permission_callback' => [ $settings, 'write_permission_check' ],
				],
			]
		);

		// System endpoints.
		$system = new SystemController( $request );
		register_rest_route(
			$this->namespace,
			'/system',
			[
				[
					'methods'             => 'GET',
					'callback'            => [ $system, 'get_system_info' ],
					'permission_callback' => [ $system, 'read_permission_check' ],
				],
			]
		);
	}
}
