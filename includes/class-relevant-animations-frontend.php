<?php
/**
 * The animations on the site's pages: only where at least one rule works
 * (on, with a selector and a device, for this page). Then its script and
 * style, the rules for the script, and two small pieces in <head>: a class
 * on <html> (the script is coming) and the CSS that keeps the elements
 * hidden until it comes (Relevant_Animations_Head_Css).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Frontend {

	// Without the script for this long, <html> loses the class and the elements show.
	const FAILSAFE_MS = 4000;

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		// Before the styles (8): the class is there before the hiding CSS.
		add_action( 'wp_head', array( __CLASS__, 'head_script' ), 1 );
	}

	/**
	 * The rules that work on the current page.
	 *
	 * @return array id => rule.
	 */
	public static function rules() {
		if ( is_admin() || is_feed() || is_embed() ) {
			return array();
		}
		$here = array();
		foreach ( Relevant_Animations_Rules::all() as $id => $rule ) {
			if ( self::works_here( $rule ) ) {
				$here[ $id ] = $rule;
			}
		}
		/**
		 * Filters the rules that work on the current page.
		 *
		 * @param array $here id => rule.
		 */
		return (array) apply_filters( 'relevant_animations_rules_here', $here );
	}

	/**
	 * @param array $rule A rule.
	 * @return bool Whether it works on the current page.
	 */
	public static function works_here( $rule ) {
		if ( ! $rule['enabled'] || '' === $rule['selector'] || ! $rule['devices'] ) {
			return false;
		}
		return ! $rule['pages'] || is_page( $rule['pages'] );
	}

	public static function enqueue() {
		$rules = self::rules();
		if ( ! $rules ) {
			return;
		}
		$style = relevant_animations_enqueue_style( 'animate' );
		wp_add_inline_style( $style, Relevant_Animations_Head_Css::css( $rules ) );
		$script = relevant_animations_enqueue_script( 'animate', self::helpers( $rules ) );
		wp_add_inline_script( $script, 'window.relevantAnimationsConfig = ' . self::config_json( $rules ) . ';', 'before' );
	}

	/**
	 * The helpers the page's rules need, enqueued: parallax.js for a rule
	 * that follows the scroll, text.js for a text rule.
	 *
	 * @param array $rules id => rule.
	 * @return string[] Their handles, for animate.js to come after.
	 */
	public static function helpers( $rules ) {
		$need = array();
		foreach ( $rules as $rule ) {
			if ( 'scroll' === Relevant_Animations_Behaviour::of( $rule['type'], $rule['animation'] )['kind'] ) {
				$need['parallax'] = true;
			}
			if ( 'text' === $rule['type'] ) {
				$need['text'] = true;
			}
		}
		return array_map( 'relevant_animations_enqueue_script', array_keys( $need ) );
	}

	public static function head_script() {
		if ( ! self::rules() ) {
			return;
		}
		$code = sprintf(
			'document.documentElement.classList.add("rlan-js");setTimeout(function(){if(!window.relevantAnimationsStarted){document.documentElement.classList.remove("rlan-js");}},%d);',
			self::FAILSAFE_MS
		);
		wp_print_inline_script_tag( $code, array( 'id' => 'relevant-animations-head' ) );
	}

	/**
	 * What the script needs of the rules, as JSON for a <script>.
	 *
	 * @param array $rules id => rule.
	 * @return string
	 */
	public static function config_json( $rules ) {
		$list = array();
		foreach ( $rules as $id => $rule ) {
			$list[] = self::for_script( $id, $rule );
		}
		$config = array(
			'rules'  => $list,
			// What the theme animates itself (Relevant_Animations_Theme).
			'theme'  => Relevant_Animations_Theme::for_script(),
			// Who may change the rules hears in the console what was skipped.
			'report' => current_user_can( Relevant_Animations_Roles::ACCESS ),
		);
		return (string) wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
	}

	/**
	 * @param string $id   Rule id.
	 * @param array  $rule The rule.
	 * @return array The rule for the script: easing as CSS, devices as media queries.
	 */
	private static function for_script( $id, $rule ) {
		$devices = Relevant_Animations_Schema::devices();
		$queries = array();
		foreach ( $rule['devices'] as $device ) {
			$queries[] = $devices[ $device ][1];
		}
		$behaviour = Relevant_Animations_Behaviour::of( $rule['type'], $rule['animation'] );
		return array(
			'id'        => $id,
			'selector'  => $rule['selector'],
			'type'      => $rule['type'],
			'animation' => $rule['animation'],
			'kind'      => $behaviour['kind'],
			'split'     => $behaviour['split'],
			'fades'     => $behaviour['fades'],
			'distance'  => $rule['distance'],
			'strength'  => $rule['strength'],
			'duration'  => $rule['duration'],
			'delay'     => $rule['delay'],
			'easing'    => Relevant_Animations_Schema::EASINGS[ $rule['easing'] ],
			// For the counter, which eases in the script.
			'easingName' => $rule['easing'],
			'stagger'   => $rule['stagger'],
			'children'  => $rule['children'],
			'theme'     => $rule['theme'],
			'trigger'   => $rule['trigger'],
			'repeat'    => $rule['repeat'],
			'threshold' => $rule['threshold'],
			'devices'   => $queries,
		);
	}
}
