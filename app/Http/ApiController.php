<?php
/**
 * ApiController
 *
 * Base class for API controllers with response methods.
 */

namespace WpBoilerplate\Http;

class ApiController {
	/**
	 * Request object.
	 *
	 * @var Request
	 */
	protected $request;

	/**
	 * Constructor.
	 *
	 * @param Request $request Request object.
	 */
	public function __construct( Request $request ) {
		$this->request = $request;
	}

	/**
	 * Send success response.
	 *
	 * @param mixed $data    Response data.
	 * @param int   $status  HTTP status code.
	 *
	 * @return \WP_REST_Response
	 */
	protected function success( $data = null, $status = 200 ) {
		return new \WP_REST_Response(
			[
				'success' => true,
				'data'    => $data,
			],
			$status
		);
	}

	/**
	 * Send error response.
	 *
	 * @param string $message Error message.
	 * @param int    $status  HTTP status code.
	 * @param mixed  $data    Additional data.
	 *
	 * @return \WP_REST_Response
	 */
	protected function error( $message, $status = 400, $data = null ) {
		return new \WP_REST_Response(
			[
				'success' => false,
				'message' => $message,
				'data'    => $data,
			],
			$status
		);
	}

	/**
	 * Check if user has admin capability.
	 *
	 * @return bool
	 */
	protected function check_admin_capability() {
		$capability = \WpBoilerplate\Core\Constants::get_capability();
		return current_user_can( $capability );
	}

	/**
	 * Permission callback for reading (default: edit_posts).
	 *
	 * @return bool
	 */
	public function read_permission_check() {
		return current_user_can( 'edit_posts' );
	}

	/**
	 * Permission callback for writing (default: manage_options).
	 *
	 * @return bool
	 */
	public function write_permission_check() {
		return $this->check_admin_capability();
	}
}
