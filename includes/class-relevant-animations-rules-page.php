<?php
/**
 * Animations → Rules: the list of rules, and a rule's form
 * (?page=relevant-animations&rule=<id>, or rule=new). Saved and changed by
 * Relevant_Animations_Actions.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Rules_Page {

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function render() {
		if ( ! current_user_can( Relevant_Animations_Roles::ACCESS ) ) {
			return;
		}
		$editing = self::editing();
		if ( null !== $editing ) {
			relevant_animations_view( 'rule-edit', $editing + array( 'notice' => self::notice() ) );
			return;
		}
		relevant_animations_view(
			'rules-page',
			array(
				'rules'  => Relevant_Animations_Rules::all(),
				'notice' => self::notice(),
			)
		);
	}

	/**
	 * The rule asked for: a new one, or a saved one.
	 *
	 * @return array|null [ 'id' => string ('' new), 'rule' => array ], or null for the list.
	 */
	public static function editing() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only which rule to show.
		$asked = isset( $_GET['rule'] ) ? sanitize_key( wp_unslash( $_GET['rule'] ) ) : '';
		if ( 'new' === $asked ) {
			return array(
				'id'   => '',
				'rule' => Relevant_Animations_Schema::defaults(),
			);
		}
		$rule = Relevant_Animations_Rules::is_id( $asked ) ? Relevant_Animations_Rules::get( $asked ) : null;
		return null === $rule ? null : array(
			'id'   => $asked,
			'rule' => $rule,
		);
	}

	/**
	 * @return array The notices after an action: key => [ type, text ].
	 */
	public static function notices() {
		return array(
			'saved'        => array( 'success', __( 'The animation was saved.', 'relevant-animations' ) ),
			'bad-selector' => array( 'error', __( 'The selector is not one the site can use, so the animation was saved turned off. Fix the selector and save it again.', 'relevant-animations' ) ),
			'deleted'      => array( 'success', __( 'The animation was deleted.', 'relevant-animations' ) ),
			'on'           => array( 'success', __( 'The animation was turned on.', 'relevant-animations' ) ),
			'off'          => array( 'success', __( 'The animation was turned off.', 'relevant-animations' ) ),
			'missing'      => array( 'error', __( 'There is no such animation any more.', 'relevant-animations' ) ),
		);
	}

	/**
	 * @return array|null The notice of the link: [ type, text ], or null.
	 */
	private static function notice() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a key of a fixed list.
		$key     = isset( $_GET['rlan_notice'] ) ? sanitize_key( wp_unslash( $_GET['rlan_notice'] ) ) : '';
		$notices = self::notices();
		return isset( $notices[ $key ] ) ? $notices[ $key ] : null;
	}

	/**
	 * The link to a rule's form.
	 *
	 * @param string $id Rule id, or 'new'.
	 * @return string
	 */
	public static function edit_url( $id ) {
		return add_query_arg(
			array(
				'page' => Relevant_Animations_Menu::SLUG,
				'rule' => $id,
			),
			admin_url( 'admin.php' )
		);
	}

	/**
	 * The scripts of the list (asks before deleting) and of the form.
	 *
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( 'toplevel_page_' . Relevant_Animations_Menu::SLUG !== $hook ) {
			return;
		}
		// Both have a Delete link.
		$handle = relevant_animations_enqueue_script( 'rules-list' );
		wp_localize_script( $handle, 'relevantAnimationsList', array( 'confirm' => __( 'Delete this animation?', 'relevant-animations' ) ) );
		if ( null === self::editing() ) {
			return;
		}
		relevant_animations_enqueue_script( 'pages-field' );
		Relevant_Animations_Preview::enqueue();
		$handle = relevant_animations_enqueue_script( 'rule-edit' );
		wp_localize_script(
			$handle,
			'relevantAnimationsEdit',
			array(
				'badSelector' => __( 'This is not a selector the browser understands.', 'relevant-animations' ),
				'notAllowed'  => __( 'A selector may not have < { } ; @ or \\ in it.', 'relevant-animations' ),
				'noDevice'    => __( 'Tick at least one device, or the animation plays nowhere.', 'relevant-animations' ),
			)
		);
	}
}
