<?php
/**
 * Constants
 *
 * Central configuration constants for the plugin.
 */

namespace WpBoilerplate\Core;

class Constants {
	/**
	 * Get the plugin version.
	 */
	public static function get_version() {
		return PLUGIN_BOILERPLATE_VERSION;
	}

	/**
	 * Get the plugin slug.
	 */
	public static function get_slug() {
		return 'plugin-boilerplate';
	}

	/**
	 * Get the plugin menu slug.
	 */
	public static function get_menu_slug() {
		return 'plugin-boilerplate';
	}

	/**
	 * Get the plugin text domain.
	 */
	public static function get_text_domain() {
		return PLUGIN_BOILERPLATE_TEXT_DOMAIN;
	}

	/**
	 * Get the admin capability with filter support.
	 */
	public static function get_capability() {
		return apply_filters( 'plugin_boilerplate_admin_capability', 'manage_options' );
	}

	/**
	 * Get the plugin URL.
	 */
	public static function get_url() {
		return PLUGIN_BOILERPLATE_URL;
	}

	/**
	 * Get the plugin path.
	 */
	public static function get_path() {
		return PLUGIN_BOILERPLATE_PATH;
	}

	/**
	 * Is development mode enabled?
	 */
	public static function is_dev_mode() {
		return PLUGIN_BOILERPLATE_DEV_MODE;
	}
}
