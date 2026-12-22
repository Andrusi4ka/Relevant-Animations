<?php
/**
 * Animations → Settings: the roles with access to the plugin. Site managers
 * only; saved by WordPress's options.php (its nonce and capability).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Roles_Page {

	const PAGE  = 'relevant-animations-settings';
	const GROUP = 'relevant_animations_settings';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		register_setting(
			self::GROUP,
			Relevant_Animations_Roles::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'Relevant_Animations_Roles', 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);
	}

	public static function menu() {
		add_submenu_page(
			Relevant_Animations_Menu::SLUG,
			__( 'Relevant Animations settings', 'relevant-animations' ),
			__( 'Settings', 'relevant-animations' ),
			Relevant_Animations_Roles::MANAGE,
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	public static function render() {
		if ( ! current_user_can( Relevant_Animations_Roles::MANAGE ) ) {
			return;
		}
		relevant_animations_view(
			'settings-page',
			array(
				'roles'   => wp_roles()->roles,
				'allowed' => Relevant_Animations_Roles::allowed(),
			)
		);
	}
}
