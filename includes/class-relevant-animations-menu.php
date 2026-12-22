<?php
/**
 * The plugin's menu in the admin: "Animations", its first page "Rules" (the
 * animations of the site: which elements, which animation), for the roles
 * with access. Settings (the roles) is added under it by
 * Relevant_Animations_Roles_Page.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Menu {

	const SLUG = 'relevant-animations';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function menu() {
		add_menu_page(
			__( 'Relevant Animations', 'relevant-animations' ),
			__( 'Animations', 'relevant-animations' ),
			Relevant_Animations_Roles::ACCESS,
			self::SLUG,
			array( __CLASS__, 'render' ),
			self::icon(),
			62
		);
		// The first item under the menu: "Elements", the editor, not the menu's own name again.
		add_submenu_page(
			self::SLUG,
			__( 'Relevant Animations', 'relevant-animations' ),
			__( 'Elements', 'relevant-animations' ),
			Relevant_Animations_Roles::ACCESS,
			self::SLUG,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * The menu icon as a data URI (not a file URL), so WordPress repaints it
	 * in the admin color scheme like the dashicons.
	 *
	 * @return string
	 */
	public static function icon() {
		$svg = (string) file_get_contents( RELEVANT_ANIMATIONS_DIR . 'assets/images/menu-icon.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local plugin file.
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- an image, not code.
	}

	/**
	 * Whether the current admin screen is one of the plugin's pages.
	 *
	 * @return bool
	 */
	public static function is_plugin_screen() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		return $screen && false !== strpos( (string) $screen->id, self::SLUG );
	}

	/**
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( false !== strpos( (string) $hook, self::SLUG ) ) {
			relevant_animations_enqueue_style( 'admin' );
		}
	}

	// Animations → Elements: the editor.
	public static function render() {
		Relevant_Animations_Rules_Page::render();
	}
}
