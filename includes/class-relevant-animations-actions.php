<?php
/**
 * What the Rules pages send (admin-post.php): save a rule, delete one, turn
 * one on or off. Each with its nonce and for the roles with access only;
 * then back to the list (or the rule) with a notice from a fixed list.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Actions {

	const SAVE   = 'relevant_animations_save';
	const DELETE = 'relevant_animations_delete';
	const TURN   = 'relevant_animations_turn';

	public static function init() {
		add_action( 'admin_post_' . self::SAVE, array( __CLASS__, 'save' ) );
		add_action( 'admin_post_' . self::DELETE, array( __CLASS__, 'delete' ) );
		add_action( 'admin_post_' . self::TURN, array( __CLASS__, 'turn' ) );
	}

	/**
	 * The link that deletes a rule or turns it on or off (with its nonce).
	 *
	 * @param string $action self::DELETE or self::TURN.
	 * @param string $id     Rule id.
	 * @return string
	 */
	public static function url( $action, $id ) {
		$url = add_query_arg(
			array(
				'action' => $action,
				'rule'   => $id,
			),
			admin_url( 'admin-post.php' )
		);
		return wp_nonce_url( $url, $action . '_' . $id );
	}

	public static function save() {
		check_admin_referer( self::SAVE );
		self::allowed();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked above.
		$id   = isset( $_POST['rule_id'] ) ? sanitize_key( wp_unslash( $_POST['rule_id'] ) ) : '';
		$raw  = isset( $_POST['rule'] ) && is_array( $_POST['rule'] ) ? wp_unslash( $_POST['rule'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Relevant_Animations_Sanitize::rule().
		$rule = Relevant_Animations_Sanitize::rule( $raw );
		// phpcs:enable
		$notice = 'saved';
		if ( '' === $rule['selector'] ) {
			// Kept, so nothing typed is lost, but off: it would find nothing.
			$rule['enabled'] = false;
			$notice          = 'bad-selector';
		}
		$id = Relevant_Animations_Rules::save( $id, $rule );
		self::back( $notice, $id );
	}

	public static function delete() {
		$id = self::rule_id();
		check_admin_referer( self::DELETE . '_' . $id );
		self::allowed();
		self::back( Relevant_Animations_Rules::delete( $id ) ? 'deleted' : 'missing' );
	}

	public static function turn() {
		$id = self::rule_id();
		check_admin_referer( self::TURN . '_' . $id );
		self::allowed();
		$rule = Relevant_Animations_Rules::get( $id );
		if ( null === $rule ) {
			self::back( 'missing' );
		}
		Relevant_Animations_Rules::switch_to( $id, ! $rule['enabled'] );
		self::back( $rule['enabled'] ? 'off' : 'on' );
	}

	/**
	 * @return string The rule id of the link, or ''.
	 */
	private static function rule_id() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the nonce is checked by the caller with this id.
		$id = isset( $_GET['rule'] ) ? sanitize_key( wp_unslash( $_GET['rule'] ) ) : '';
		return Relevant_Animations_Rules::is_id( $id ) ? $id : '';
	}

	// Stops here those without access.
	private static function allowed() {
		if ( ! current_user_can( Relevant_Animations_Roles::ACCESS ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to change the animations.', 'relevant-animations' ), 403 );
		}
	}

	/**
	 * Back to the list, or to the rule when it has a selector to fix.
	 *
	 * @param string $notice A key of Relevant_Animations_Rules_Page::notices().
	 * @param string $id     The rule saved.
	 */
	private static function back( $notice, $id = '' ) {
		$args = array(
			'page'        => Relevant_Animations_Menu::SLUG,
			'rlan_notice' => $notice,
		);
		if ( 'bad-selector' === $notice ) {
			$args['rule'] = $id;
		}
		wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
		exit;
	}
}
