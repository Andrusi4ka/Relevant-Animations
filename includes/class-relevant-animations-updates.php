<?php
/**
 * Updates from GitHub (Plugin Update Checker): a new release (tag "vX.Y.Z"
 * with the relevant-animations.zip built by .github/workflows/release.yml)
 * shows up under Plugins like any other update. The checker also adds
 * "View details" and "Check for updates" to the plugin's row.
 *
 * The site reads the release's update.json (.github/update-json.php), a plain
 * file: GitHub's API allows 60 requests an hour from one server, too few for
 * many sites with many plugins on it.
 *
 * Not for a git working copy (a ".git" folder in the plugin folder): an
 * update replaces the whole folder and would wipe the work in progress.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Updates {

	const SLUG = 'relevant-animations';

	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'start' ) );
	}

	public static function start() {
		$library = RELEVANT_ANIMATIONS_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
		// Only where WordPress looks for updates: the admin and its cron.
		if ( ( ! is_admin() && ! wp_doing_cron() ) || ! file_exists( $library ) || self::is_working_copy() ) {
			return;
		}
		require_once $library;

		$checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( RELEVANT_ANIMATIONS_REPOSITORY . 'releases/latest/download/update.json', RELEVANT_ANIMATIONS_FILE, self::SLUG );
		// A file takes no questions: nothing about the site (its versions, its language) goes with the request.
		$checker->addQueryArgFilter( '__return_empty_array' );
	}

	/**
	 * @return bool Whether the plugin folder is a git working copy.
	 */
	public static function is_working_copy() {
		/**
		 * Filters whether the plugin folder counts as a git working copy.
		 *
		 * @param bool $working_copy True when the folder holds ".git".
		 */
		return (bool) apply_filters( 'relevant_animations_is_working_copy', file_exists( RELEVANT_ANIMATIONS_DIR . '.git' ) );
	}
}
