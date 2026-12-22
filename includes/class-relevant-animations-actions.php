<?php
/**
 * What the Animations editor sends (admin-post.php): all its elements at
 * once, as JSON (its "Update"). With its nonce and for the roles with access
 * only; then back to the editor with a notice from a fixed list.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Actions {

	const SAVE = 'relevant_animations_save';

	// More than this many elements at once is not an editor's: nothing is saved.
	const MAX_RULES = 500;

	public static function init() {
		add_action( 'admin_post_' . self::SAVE, array( __CLASS__, 'save' ) );
	}

	public static function save() {
		check_admin_referer( self::SAVE );
		self::allowed();
		$items = self::posted();
		if ( null === $items ) {
			self::back( 'not-saved' );
		}
		$bad = 0;
		foreach ( $items as $index => $item ) {
			if ( '' === Relevant_Animations_Sanitize::selector( isset( $item[1]['selector'] ) ? $item[1]['selector'] : '' ) ) {
				// Kept, but off (on no device): it would find nothing.
				$items[ $index ][1]['enabled'] = false;
				++$bad;
			}
		}
		Relevant_Animations_Rules::replace( $items );
		self::back( $bad ? 'bad-selector' : 'saved' );
	}

	/**
	 * The elements sent: [ id, fields ] each, in their order.
	 *
	 * @return array[]|null Null when it is not the editor's list.
	 */
	public static function posted() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- the nonce is checked by save(); each rule is cleaned by Relevant_Animations_Rules::replace().
		$json = isset( $_POST['rules'] ) && is_string( $_POST['rules'] ) ? wp_unslash( $_POST['rules'] ) : '';
		$list = json_decode( $json, true );
		if ( ! is_array( $list ) || count( $list ) > self::MAX_RULES ) {
			return null;
		}
		$items = array();
		foreach ( $list as $rule ) {
			if ( is_array( $rule ) ) {
				$items[] = array( isset( $rule['id'] ) && is_string( $rule['id'] ) ? $rule['id'] : '', $rule );
			}
		}
		return $items;
	}

	// Stops here those without access.
	private static function allowed() {
		if ( ! current_user_can( Relevant_Animations_Roles::ACCESS ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to change the animations.', 'relevant-animations' ), 403 );
		}
	}

	/**
	 * Back to the editor.
	 *
	 * @param string $notice A key of Relevant_Animations_Rules_Page::notices().
	 */
	private static function back( $notice ) {
		$args = array(
			'page'        => Relevant_Animations_Menu::SLUG,
			'rlan_notice' => $notice,
		);
		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}
}
