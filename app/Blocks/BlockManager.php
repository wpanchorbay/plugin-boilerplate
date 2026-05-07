<?php
/**
 * BlockManager
 *
 * Gutenberg block registration and management.
 */

namespace WpBoilerplate\Blocks;

use WpBoilerplate\Core\Constants;

class BlockManager {
	/**
	 * Register all blocks.
	 */
	public function register_blocks() {
		register_block_type( Constants::get_path() . 'blocks/example' );
	}
}
