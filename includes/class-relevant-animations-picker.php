<?php
/**
 * Picking an element by a click: a page of the site in the rule form's
 * window (an iframe), opened with ?rlan_pick=<nonce>. Only for a user who
 * may use the plugin, and only with a good nonce: then the page plays none
 * of the site's rules, has no admin bar, and gets assets/js/picker.js, which
 * lights up what is under the pointer and tells the form (postMessage) the
 * selector of what was clicked. For everybody else nothing changes.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Picker {

	const PARAM = 'rlan_pick';
	const NONCE = 'relevant_animations_pick';

	public static function init() {
		// Late: whatever else changes the rules, the picked page has none.
		add_filter( 'relevant_animations_rules_here', array( __CLASS__, 'no_rules' ), 99 );
		add_filter( 'show_admin_bar', array( __CLASS__, 'admin_bar' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/**
	 * @return bool Whether this page is opened for picking an element.
	 */
	public static function is_picking() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the value is the nonce, checked here.
		if ( is_admin() || ! isset( $_GET[ self::PARAM ] ) || ! current_user_can( Relevant_Animations_Roles::ACCESS ) ) {
			return false;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the value is the nonce, checked here.
		$nonce = sanitize_text_field( wp_unslash( $_GET[ self::PARAM ] ) );
		return false !== wp_verify_nonce( $nonce, self::NONCE );
	}

	/**
	 * @param array $rules The rules of the page.
	 * @return array None while picking: the elements as the theme made them.
	 */
	public static function no_rules( $rules ) {
		return self::is_picking() ? array() : $rules;
	}

	/**
	 * @param bool $show Whether to show the admin bar.
	 * @return bool
	 */
	public static function admin_bar( $show ) {
		return self::is_picking() ? false : $show;
	}

	public static function enqueue() {
		if ( ! self::is_picking() ) {
			return;
		}
		relevant_animations_enqueue_style( 'animate' );
		relevant_animations_enqueue_style( 'picker' );
		$helpers = array_map( 'relevant_animations_enqueue_script', array( 'text', 'parallax' ) );
		$animate = relevant_animations_enqueue_script( 'animate', $helpers );
		$picker  = relevant_animations_enqueue_script( 'picker', array( $animate ) );
		$data    = array(
			'admin' => self::origin( admin_url() ),
			'theme' => Relevant_Animations_Theme::for_script(),
		);
		wp_add_inline_script( $picker, 'window.relevantAnimationsPicking = ' . Relevant_Animations_Preview::json( $data ) . ';', 'before' );
	}

	/**
	 * What the form's window needs: where the site is, how to open a page for
	 * picking, and its words.
	 *
	 * @return array
	 */
	public static function modal_data() {
		return array(
			'site'  => self::origin( home_url() ),
			'base'  => home_url( '/' ),
			'param' => self::PARAM,
			'nonce' => wp_create_nonce( self::NONCE ),
			'texts' => array(
				'home' => __( 'Home page', 'relevant-animations' ),
				'none' => __( 'Nothing on this page has this selector.', 'relevant-animations' ),
				'one'  => __( '1 element on this page.', 'relevant-animations' ),
				/* translators: %d: how many elements the selector finds. */
				'many' => __( '%d elements on this page.', 'relevant-animations' ),
				'bad'  => __( 'This is not a selector the browser understands.', 'relevant-animations' ),
				'hint' => __( 'Click an element on the page.', 'relevant-animations' ),
				/* translators: 1: how many of them, 2: how many elements, 3: Woodmart, WPBakery… */
				'skip' => __( '%1$s of %2$s are animated by %3$s too: with "Skip those elements" the rule leaves them alone.', 'relevant-animations' ),
				/* translators: 1: how many of them, 2: how many elements, 3: Woodmart, WPBakery… */
				'both' => __( '%1$s of %2$s are animated by %3$s too: the rule animates them anyway, and the two animations may clash.', 'relevant-animations' ),
			),
		);
	}

	/**
	 * @param string $url An address.
	 * @return string Its origin: scheme://host[:port], as a browser has it.
	 */
	public static function origin( $url ) {
		$parts = wp_parse_url( $url );
		$port  = isset( $parts['port'] ) ? ':' . $parts['port'] : '';
		return ( isset( $parts['scheme'] ) ? $parts['scheme'] : 'http' ) . '://' . ( isset( $parts['host'] ) ? $parts['host'] : '' ) . $port;
	}
}
