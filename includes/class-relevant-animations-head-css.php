<?php
/**
 * The CSS in <head> that keeps the rules' elements at their start (hidden,
 * behind the curtain, in grey: Relevant_Animations_Behaviour) from the first
 * paint until the script takes them over, so they never show and then jump
 * back to their start.
 *
 * Only while <html> has "rlan-js" (the script is coming) and not yet
 * "rlan-ready" (it has started: an element added to the page later just
 * shows). Only for the rule's devices, and never for visitors who asked
 * their system for less motion. The selector goes in :is(), which skips a
 * selector the browser cannot read instead of dropping the whole rule; it
 * was cleaned of all that could end the CSS (Relevant_Animations_Sanitize).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Head_Css {

	const NOT_TAKEN = ':not([data-rlan]):not([data-rlan-done])';

	/**
	 * @param array $rules id => rule (those that work on the page).
	 * @return string
	 */
	public static function css( $rules ) {
		$css = '';
		foreach ( $rules as $rule ) {
			$selector = Relevant_Animations_Sanitize::selector( $rule['selector'] );
			// Its start: unseen, the curtain closed, in grey… or none (Parallax, Ken Burns).
			$start = Relevant_Animations_Behaviour::of( $rule['type'], $rule['animation'] )['head'];
			if ( '' === $selector || '' === $start ) {
				continue;
			}
			$css .= '@media ' . self::media( $rule['devices'] ) . '{' . self::target( $selector, $rule['children'], 'skip' === $rule['theme'] ) . '{' . $start . '}}';
		}
		return $css;
	}

	/**
	 * @param string $selector The rule's selector.
	 * @param bool   $children Its children rather than the elements.
	 * @param bool   $skip     Not those the theme animates (they show as the theme has them).
	 * @return string
	 */
	public static function target( $selector, $children, $skip = false ) {
		$target = 'html.rlan-js:not(.rlan-ready) :is(' . $selector . ')' . ( $children ? ' > *' : '' ) . self::NOT_TAKEN;
		return $skip ? $target . Relevant_Animations_Theme::not() : $target;
	}

	/**
	 * The media query: motion allowed, on one of the devices.
	 *
	 * @param string[] $devices The rule's devices.
	 * @return string
	 */
	public static function media( $devices ) {
		$motion = '(prefers-reduced-motion: no-preference)';
		$known  = Relevant_Animations_Schema::devices();
		if ( count( array_intersect( array_keys( $known ), $devices ) ) === count( $known ) ) {
			return $motion;
		}
		$queries = array();
		foreach ( $devices as $device ) {
			if ( isset( $known[ $device ] ) ) {
				$queries[] = $motion . ' and ' . $known[ $device ][1];
			}
		}
		return implode( ', ', $queries );
	}
}
