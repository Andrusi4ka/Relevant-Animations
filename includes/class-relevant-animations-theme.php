<?php
/**
 * The theme's and the page builder's own animations: an element that one of
 * them animates (or whose parent it animates) would get two animations at
 * once, and blink or jump. By the rule's "When the theme animates it too":
 * skip such elements (the head's CSS does not hide them, animate.js leaves
 * them alone) or animate them anyway. The one list of what gives them away;
 * another theme or builder is one more line here.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Theme {

	// Selector => whose animation it is.
	const ANIMATED = array(
		// Woodmart: wd-animation-slide-from-bottom… (later wd-animation-ready, wd-animated).
		'[class*="wd-animation"]'          => 'Woodmart',
		'.wd-parallax'                     => 'Woodmart',
		// WPBakery: its "CSS Animation" (later wpb_start_animation), its row parallax.
		'.wpb_animate_when_almost_visible' => 'WPBakery',
		'.vc_parallax'                     => 'WPBakery',
		'[data-vc-parallax]'               => 'WPBakery',
	);

	/**
	 * @return string The elements they animate, as one selector list.
	 */
	public static function selector() {
		return implode( ', ', array_keys( self::ANIMATED ) );
	}

	/**
	 * For the head's CSS: neither an element they animate nor one inside it.
	 *
	 * @return string
	 */
	public static function not() {
		$parts = array();
		foreach ( array_keys( self::ANIMATED ) as $selector ) {
			$parts[] = $selector;
			$parts[] = $selector . ' *';
		}
		return ':not(' . implode( ', ', $parts ) . ')';
	}

	/**
	 * For the scripts: each selector with its name.
	 *
	 * @return array[] [ selector, name ].
	 */
	public static function for_script() {
		$list = array();
		foreach ( self::ANIMATED as $selector => $name ) {
			$list[] = array( $selector, $name );
		}
		return $list;
	}
}
