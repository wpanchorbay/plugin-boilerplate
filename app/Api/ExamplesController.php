<?php
/**
 * ExamplesController
 *
 * API controller for examples CRUD operations.
 */

namespace WpBoilerplate\Api;

use WpBoilerplate\Http\ApiController;
use WpBoilerplate\Data\ExampleRepository;

class ExamplesController extends ApiController {
	/**
	 * Example repository instance.
	 *
	 * @var ExampleRepository
	 */
	private $repository;

	/**
	 * Constructor.
	 *
	 * @param \WpBoilerplate\Http\Request $request Request object.
	 */
	public function __construct( $request ) {
		parent::__construct( $request );
		$this->repository = new ExampleRepository();
	}

	/**
	 * GET /examples - Get all examples.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_examples( $rest_request ) {
		$examples = $this->repository->get_examples();
		return $this->success( $examples );
	}

	/**
	 * GET /examples/:id - Get single example.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function get_example( $rest_request ) {
		$id      = (int) $rest_request->get_param( 'id' );
		$example = $this->repository->get_example( $id );

		if ( ! $example ) {
			return $this->error( __( 'Example not found', 'plugin-boilerplate' ), 404 );
		}

		return $this->success( $example );
	}

	/**
	 * POST /examples - Create example.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function create_example( $rest_request ) {
		if ( ! $this->check_admin_capability() ) {
			return $this->error( __( 'Insufficient permissions', 'plugin-boilerplate' ), 403 );
		}

		$title = sanitize_text_field( $rest_request->get_param( 'title' ) );

		if ( empty( $title ) ) {
			return $this->error( __( 'Title is required', 'plugin-boilerplate' ), 400 );
		}

		$post_id = $this->repository->save_example(
			[
				'title'       => $title,
				'description' => $rest_request->get_param( 'description' ),
				'color'       => $rest_request->get_param( 'color' ),
				'status'      => $rest_request->get_param( 'status' ),
			]
		);

		if ( ! $post_id ) {
			return $this->error( __( 'Failed to create example', 'plugin-boilerplate' ), 500 );
		}

		$example = $this->repository->get_example( $post_id );
		return $this->success( $example, 201 );
	}

	/**
	 * PUT /examples/:id - Update example.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function update_example( $rest_request ) {
		if ( ! $this->check_admin_capability() ) {
			return $this->error( __( 'Insufficient permissions', 'plugin-boilerplate' ), 403 );
		}

		$id = (int) $rest_request->get_param( 'id' );

		if ( ! $this->repository->get_example( $id ) ) {
			return $this->error( __( 'Example not found', 'plugin-boilerplate' ), 404 );
		}

		$post_id = $this->repository->save_example(
			[
				'id'          => $id,
				'title'       => $rest_request->get_param( 'title' ),
				'description' => $rest_request->get_param( 'description' ),
				'color'       => $rest_request->get_param( 'color' ),
				'status'      => $rest_request->get_param( 'status' ),
			]
		);

		if ( ! $post_id ) {
			return $this->error( __( 'Failed to update example', 'plugin-boilerplate' ), 500 );
		}

		$example = $this->repository->get_example( $post_id );
		return $this->success( $example );
	}

	/**
	 * DELETE /examples/:id - Delete example.
	 *
	 * @param \WP_REST_Request $rest_request REST request object.
	 *
	 * @return \WP_REST_Response
	 */
	public function delete_example( $rest_request ) {
		if ( ! $this->check_admin_capability() ) {
			return $this->error( __( 'Insufficient permissions', 'plugin-boilerplate' ), 403 );
		}

		$id = (int) $rest_request->get_param( 'id' );

		if ( ! $this->repository->get_example( $id ) ) {
			return $this->error( __( 'Example not found', 'plugin-boilerplate' ), 404 );
		}

		$deleted = $this->repository->delete_example( $id );

		if ( ! $deleted ) {
			return $this->error( __( 'Failed to delete example', 'plugin-boilerplate' ), 500 );
		}

		return $this->success( [ 'deleted' => true ] );
	}
}
