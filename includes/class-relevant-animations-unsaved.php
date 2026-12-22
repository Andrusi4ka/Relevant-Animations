<?php
/**
 * "Leave without saving?" on the plugin's own pages: a form opts in with the
 * data-relevant-animations-unsaved attribute (assets/js/unsaved.js).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Unsaved {

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		if ( Relevant_Animations_Menu::is_plugin_screen() ) {
			relevant_animations_enqueue_script( 'unsaved' );
		}
	}
}
