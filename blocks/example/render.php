<?php
/**
 * Example Block Render
 *
 * Render callback for the example block.
 */

use WpBoilerplate\Blocks\ExampleBlock;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Render the block.
echo wp_kses_post(
	ExampleBlock::render(
		$attributes,
		$content
	)
);
