<?php
/**
 * Shortcode
 *
 * Register shortcodes for rendering examples on frontend.
 */

namespace WpBoilerplate\Frontend;

class Shortcode {
	/**
	 * Constructor - register shortcodes.
	 */
	public function __construct() {
		add_shortcode( 'plugin-boilerplate-example', [ $this, 'render_example' ] );
	}

	/**
	 * Render example shortcode.
	 *
	 * [plugin-boilerplate-example id="123" title="Custom Title"]
	 *
	 * @param array $atts Shortcode attributes.
	 *
	 * @return string HTML output.
	 */
	public function render_example( $atts ) {
		$atts = shortcode_atts(
			[
				'id'    => 0,
				'title' => '',
			],
			$atts,
			'plugin-boilerplate-example'
		);

		$id = (int) $atts['id'];

		if ( $id === 0 ) {
			return '<div class="plugin-boilerplate-error">' . __( 'Example ID is required', 'plugin-boilerplate' ) . '</div>';
		}

		return ExampleRenderer::render( $id, $atts );
	}
}
