<?php
/**
 * Request
 *
 * HTTP request wrapper with sanitization.
 */

namespace WpBoilerplate\Http;

class Request {
	/**
	 * Store parsed request body.
	 *
	 * @var array
	 */
	private $body = [];

	/**
	 * Constructor.
	 */
	public function __construct() {
		$input = file_get_contents( 'php://input' );
		if ( ! empty( $input ) ) {
			$decoded = json_decode( $input, true );
			if ( is_array( $decoded ) ) {
				$this->body = $decoded;
			}
		}
	}

	/**
	 * Get request parameter (sanitized).
	 *
	 * @param string $key     Parameter key.
	 * @param mixed  $default Default value if not found.
	 *
	 * @return mixed
	 */
	public function get( $key, $default = null ) {
		if ( ! isset( $this->body[ $key ] ) ) {
			return $default;
		}

		$value = $this->body[ $key ];

		// Sanitize string values.
		if ( is_string( $value ) ) {
			return sanitize_text_field( $value );
		}

		// Recursively sanitize arrays.
		if ( is_array( $value ) ) {
			return $this->sanitize_array( $value );
		}

		return $value;
	}

	/**
	 * Get raw (unsanitized) data.
	 *
	 * @param string $key     Parameter key.
	 * @param mixed  $default Default value if not found.
	 *
	 * @return mixed
	 */
	public function get_raw( $key, $default = null ) {
		return $this->body[ $key ] ?? $default;
	}

	/**
	 * Sanitize an array recursively.
	 *
	 * @param array $array Array to sanitize.
	 *
	 * @return array
	 */
	private function sanitize_array( $array ) {
		$sanitized = [];
		foreach ( $array as $key => $value ) {
			if ( is_string( $value ) ) {
				$sanitized[ $key ] = sanitize_text_field( $value );
			} elseif ( is_array( $value ) ) {
				$sanitized[ $key ] = $this->sanitize_array( $value );
			} else {
				$sanitized[ $key ] = $value;
			}
		}
		return $sanitized;
	}

	/**
	 * Get all request body.
	 *
	 * @return array
	 */
	public function get_body() {
		return $this->body;
	}
}
