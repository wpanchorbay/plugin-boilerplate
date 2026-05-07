<?php
/**
 * ExampleRenderer
 *
 * Server-side rendering for example items (for shortcodes/frontend).
 */

namespace WpBoilerplate\Frontend;

use WpBoilerplate\Data\ExampleRepository;

class ExampleRenderer {
	/**
	 * Render example item.
	 *
	 * @param int   $example_id Example post ID.
	 * @param array $args       Rendering options.
	 *
	 * @return string HTML output.
	 */
	public static function render( $example_id, $args = [] ) {
		$repo    = new ExampleRepository();
		$example = $repo->get_example( $example_id );

		if ( ! $example ) {
			return '<div class="plugin-boilerplate-error">' . __( 'Example not found', 'plugin-boilerplate' ) . '</div>';
		}

		$title = esc_html( $args['title'] ?? $example['title'] );
		$color = esc_attr( $example['color'] );
		$desc  = wp_kses_post( $example['description'] );

		ob_start();
		?>
		<div class="plugin-boilerplate-example" style="border-left: 4px solid <?php echo $color; ?>;">
			<div class="plugin-boilerplate-example-header">
				<h3><?php echo $title; ?></h3>
				<span class="plugin-boilerplate-badge" style="background-color: <?php echo $color; ?>;">
					<?php echo esc_html( $example['status'] ); ?>
				</span>
			</div>
			<?php if ( $desc ) : ?>
				<div class="plugin-boilerplate-example-body">
					<?php echo $desc; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Render all examples in a list.
	 *
	 * @param array $args Query arguments.
	 *
	 * @return string HTML output.
	 */
	public static function render_list( $args = [] ) {
		$repo     = new ExampleRepository();
		$examples = $repo->get_examples( $args );

		if ( empty( $examples ) ) {
			return '<div class="plugin-boilerplate-empty">' . __( 'No examples found', 'plugin-boilerplate' ) . '</div>';
		}

		ob_start();
		?>
		<div class="plugin-boilerplate-examples-list">
			<?php foreach ( $examples as $example ) : ?>
				<div class="plugin-boilerplate-example-item">
					<?php echo self::render( $example['id'] ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
