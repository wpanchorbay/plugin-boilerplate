<?php
/**
 * AjaxRenderer
 *
 * AJAX endpoint for dynamic frontend rendering.
 */

namespace WpBoilerplate\Frontend;

use WpBoilerplate\Data\ExampleRepository;

class AjaxRenderer {
	/**
	 * Constructor - register AJAX actions.
	 */
	public function __construct() {
		add_action( 'wp_ajax_nopriv_plugin_boilerplate_render', [ $this, 'render_ajax' ] );
		add_action( 'wp_ajax_plugin_boilerplate_render', [ $this, 'render_ajax' ] );
	}

	/**
	 * AJAX render example endpoint.
	 */
	public function render_ajax() {
		$example_id = isset( $_POST['example_id'] ) ? (int) $_POST['example_id'] : 0;

		if ( $example_id === 0 ) {
			wp_send_json_error( [ 'message' => __( 'Example ID is required', 'plugin-boilerplate' ) ] );
		}

		$repo    = new ExampleRepository();
		$example = $repo->get_example( $example_id );

		if ( ! $example ) {
			wp_send_json_error( [ 'message' => __( 'Example not found', 'plugin-boilerplate' ) ] );
		}

		$html = ExampleRenderer::render( $example_id );
		wp_send_json_success( [ 'html' => $html, 'example' => $example ] );
	}
}
