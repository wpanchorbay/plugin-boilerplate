<?php
/**
 * ExampleBlock
 *
 * Render callback for example block.
 */

namespace WpBoilerplate\Blocks;

use WpBoilerplate\Frontend\ExampleRenderer;

class ExampleBlock {
	/**
	 * Render block on frontend/editor.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $content    Inner HTML.
	 *
	 * @return string HTML output.
	 */
	public static function render( $attributes, $content ) {
		$example_id = (int) ( $attributes['exampleId'] ?? 0 );

		if ( $example_id === 0 ) {
			return '<div class="plugin-boilerplate-error">' . __( 'Select an example to display', 'plugin-boilerplate' ) . '</div>';
		}

		return ExampleRenderer::render( $example_id );
	}
}
