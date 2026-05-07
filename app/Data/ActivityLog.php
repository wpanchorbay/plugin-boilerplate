<?php
/**
 * ActivityLog
 *
 * Plugin activity logging with automatic pruning.
 */

namespace WpBoilerplate\Data;

class ActivityLog {
	/**
	 * Log option key.
	 *
	 * @var string
	 */
	private static $log_key = 'plugin_boilerplate_activity_logs';

	/**
	 * Log an activity message.
	 *
	 * @param string $message Log message.
	 * @param string $level   Log level (info, warning, error).
	 */
	public static function log( $message, $level = 'info' ) {
		$logs = get_option( self::$log_key, [] );

		if ( ! is_array( $logs ) ) {
			$logs = [];
		}

		// Add new log entry.
		$logs[] = [
			'timestamp' => current_time( 'mysql', true ),
			'level'     => sanitize_key( $level ),
			'message'   => $message,
		];

		// Limit to last 1000 entries.
		if ( count( $logs ) > 1000 ) {
			$logs = array_slice( $logs, -1000 );
		}

		update_option( self::$log_key, $logs );
	}

	/**
	 * Get all activity logs.
	 *
	 * @param int $limit Number of logs to retrieve.
	 *
	 * @return array
	 */
	public static function get_logs( $limit = 100 ) {
		$logs = get_option( self::$log_key, [] );

		if ( ! is_array( $logs ) ) {
			return [];
		}

		// Return most recent logs first.
		return array_slice( array_reverse( $logs ), 0, $limit );
	}

	/**
	 * Clear all activity logs.
	 */
	public static function clear() {
		delete_option( self::$log_key );
	}

	/**
	 * Prune old logs (cron job, keep last 30 days).
	 */
	public function prune() {
		$logs      = get_option( self::$log_key, [] );
		$threshold = strtotime( '-30 days', current_time( 'timestamp', true ) );

		if ( ! is_array( $logs ) ) {
			return;
		}

		$filtered_logs = array_filter(
			$logs,
			function ( $log ) use ( $threshold ) {
				$log_time = strtotime( $log['timestamp'] );
				return $log_time > $threshold;
			}
		);

		update_option( self::$log_key, array_values( $filtered_logs ) );
	}
}
