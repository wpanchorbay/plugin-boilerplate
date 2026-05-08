<?php
/**
 * SettingsController
 *
 * API controller for plugin settings.
 */

namespace WpBoilerplate\Api;

use WpBoilerplate\Http\ApiController;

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
		$new     = $rest_request->get_json_params();

		if ( ! is_array( $new ) ) {
			return $this->error( __( 'Invalid settings payload', 'plugin-boilerplate' ), 400 );
		}

		// Merge with existing settings.
		$settings = wp_parse_args( $this->sanitize_settings( $new ), $current );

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

	/**
	 * Sanitize settings payload against the supported schema.
	 *
	 * @param array $settings Raw settings payload.
	 *
	 * @return array
	 */
	private function sanitize_settings( array $settings ) {
		$sanitized = [];

		if ( array_key_exists( 'enabled', $settings ) ) {
			$sanitized['enabled'] = rest_sanitize_boolean( $settings['enabled'] );
		}

		if ( array_key_exists( 'primary_color', $settings ) ) {
			$sanitized['primary_color'] = sanitize_hex_color( $settings['primary_color'] ) ?: '#3858e9';
		}

		if ( array_key_exists( 'show_table', $settings ) ) {
			$sanitized['show_table'] = rest_sanitize_boolean( $settings['show_table'] );
		}

		if ( array_key_exists( 'items_per_page', $settings ) ) {
			$sanitized['items_per_page'] = max( 1, min( 100, (int) $settings['items_per_page'] ) );
		}

		if ( array_key_exists( 'auto_sync', $settings ) ) {
			$sanitized['auto_sync'] = rest_sanitize_boolean( $settings['auto_sync'] );
		}

		return $sanitized;
	}
}
