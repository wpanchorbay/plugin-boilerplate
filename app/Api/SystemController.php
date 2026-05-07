<?php
/**
 * SystemController
 *
 * API controller for system information and health checks.
 */

namespace WpBoilerplate\Api;

use WpBoilerplate\Http\ApiController;
use WpBoilerplate\Core\Constants;
use WpBoilerplate\Data\ExampleRepository;

class SystemController extends ApiController {
	/**
	 * GET /system - Get system information.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_system_info( $rest_request ) {
		$repo = new ExampleRepository();

		$info = [
			'plugin'     => [
				'name'    => 'Plugin Boilerplate',
				'version' => Constants::get_version(),
				'slug'    => Constants::get_slug(),
				'dev_mode' => Constants::is_dev_mode(),
			],
			'wordpress'  => [
				'version'  => get_bloginfo( 'version' ),
				'site_url' => get_site_url(),
				'admin_url' => get_admin_url(),
			],
			'php'        => [
				'version' => phpversion(),
				'memory_limit' => ini_get( 'memory_limit' ),
			],
			'database'   => [
				'examples_count' => $repo->count_examples(),
			],
		];

		return $this->success( $info );
	}
}
