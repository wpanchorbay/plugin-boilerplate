<?php
/**
 * Uninstall Plugin Boilerplate
 *
 * Removes all plugin data, CPTs, logs, and scheduled events on uninstall.
 */

// Prevent direct access.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Delete all boilerplate_example posts.
$examples = $wpdb->get_results(
	"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'boilerplate_example' AND post_status != 'trash'"
);

if ( ! empty( $examples ) ) {
	foreach ( $examples as $example ) {
		wp_delete_post( $example->ID, true );
	}
}

// Delete plugin options.
delete_option( 'plugin_boilerplate_settings' );
delete_option( 'plugin_boilerplate_activity_logs' );

// Unschedule cron jobs.
$timestamp = wp_next_scheduled( 'plugin_boilerplate_daily_log_prune' );
if ( $timestamp ) {
	wp_unschedule_event( $timestamp, 'plugin_boilerplate_daily_log_prune' );
}
