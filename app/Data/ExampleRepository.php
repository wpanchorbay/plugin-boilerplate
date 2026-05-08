<?php
/**
 * ExampleRepository
 *
 * Data access layer for boilerplate_example CPT.
 */

namespace WpBoilerplate\Data;

class ExampleRepository {
	/**
	 * Get all examples.
	 *
	 * @param array $args Query arguments.
	 *
	 * @return array
	 */
	public function get_examples( $args = [] ) {
		$defaults = [
			'post_type'      => 'boilerplate_example',
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		];

		$query = new \WP_Query( wp_parse_args( $args, $defaults ) );

		$examples = [];
		foreach ( $query->posts as $post ) {
			$examples[] = $this->format_example( $post );
		}

		return $examples;
	}

	/**
	 * Get single example by ID.
	 *
	 * @param int $id Post ID.
	 *
	 * @return array|null
	 */
	public function get_example( $id ) {
		$post = get_post( $id );

		if ( ! $post || 'boilerplate_example' !== $post->post_type ) {
			return null;
		}

		return $this->format_example( $post );
	}

	/**
	 * Create or update example.
	 *
	 * @param array $data Example data.
	 *
	 * @return int|null Post ID or null on error.
	 */
	public function save_example( $data ) {
		$post_data = [
			'post_type'   => 'boilerplate_example',
			'post_title'  => sanitize_text_field( $data['title'] ?? '' ),
			'post_status' => 'publish',
		];

		// Update existing post.
		if ( ! empty( $data['id'] ) ) {
			$post_data['ID'] = $data['id'];
		}

		$post_id = wp_insert_post( $post_data );

		if ( is_wp_error( $post_id ) ) {
			return null;
		}

		// Save meta data, including explicit clears on update.
		if ( array_key_exists( 'description', $data ) ) {
			$description = sanitize_textarea_field( (string) $data['description'] );

			if ( '' === $description ) {
				delete_post_meta( $post_id, 'description' );
			} else {
				update_post_meta( $post_id, 'description', $description );
			}
		}

		if ( array_key_exists( 'color', $data ) ) {
			$color = sanitize_hex_color( $data['color'] );

			if ( empty( $color ) ) {
				delete_post_meta( $post_id, 'color' );
			} else {
				update_post_meta( $post_id, 'color', $color );
			}
		}

		if ( array_key_exists( 'status', $data ) ) {
			$status = sanitize_key( (string) $data['status'] );

			if ( '' === $status ) {
				delete_post_meta( $post_id, 'status' );
			} else {
				update_post_meta( $post_id, 'status', $status );
			}
		}

		// Log the action.
		$action = empty( $data['id'] ) ? 'created' : 'updated';
		ActivityLog::log( "Example {$action}: {$post_id}" );

		return $post_id;
	}

	/**
	 * Delete example by ID.
	 *
	 * @param int $id Post ID.
	 *
	 * @return bool
	 */
	public function delete_example( $id ) {
		$result = wp_delete_post( $id, true );

		if ( $result ) {
			ActivityLog::log( "Example deleted: {$id}" );
		}

		return (bool) $result;
	}

	/**
	 * Format example post for API response.
	 *
	 * @param \WP_Post $post Post object.
	 *
	 * @return array
	 */
	private function format_example( $post ) {
		return [
			'id'          => $post->ID,
			'title'       => $post->post_title,
			'description' => get_post_meta( $post->ID, 'description', true ),
			'color'       => get_post_meta( $post->ID, 'color', true ) ?: '#3858e9',
			'status'      => get_post_meta( $post->ID, 'status', true ) ?: 'active',
			'created'     => $post->post_date_gmt,
			'modified'    => $post->post_modified_gmt,
		];
	}

	/**
	 * Get example count.
	 *
	 * @return int
	 */
	public function count_examples() {
		$query = new \WP_Query(
			[
				'post_type'      => 'boilerplate_example',
				'posts_per_page' => 1,
			]
		);

		return (int) $query->found_posts;
	}
}
