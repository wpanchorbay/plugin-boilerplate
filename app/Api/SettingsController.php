<?php
/**
 * SettingsController
 *
 * API controller for plugin settings.
 */

namespace WpBoilerplate\Api;

use WpBoilerplate\Http\ApiController;
use WpBoilerplate\Core\Constants;

class SettingsController extends ApiController {
	/**
	 * GET /settings - Get all settings.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_settings( $rest_request ) {
		$settings = get_option( 'plugin_boilerplate_settings', $this->get_default_settings() );
		return $this->success( $settings );
	}

	/**
	 * PUT /settings - Update settings.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function update_settings( $rest_request ) {
		if ( ! $this->check_admin_capability() ) {
			return $this->error( __( 'Insufficient permissions', 'plugin-boilerplate' ), 403 );
		}

		$current = get_option( 'plugin_boilerplate_settings', $this->get_default_settings() );
		$new      = $rest_request->get_json_params();

		// Merge with existing settings.
		$settings = wp_parse_args( $new, $current );

		// Update option.
		update_option( 'plugin_boilerplate_settings', $settings );

		return $this->success( $settings );
	}

	/**
	 * Get default plugin settings.
	 *
	 * @return array
	 */
	private function get_default_settings() {
		return [
			'enabled'         => true,
			'primary_color'   => '#3858e9',
			'show_table'      => true,
			'items_per_page'  => 10,
			'auto_sync'       => false,
		];
	}
}
