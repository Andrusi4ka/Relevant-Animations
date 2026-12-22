<?php
/**
 * Cleaning a rule, posted or saved: each field to its type and limits
 * (Relevant_Animations_Schema), unknown fields left out.
 *
 * The selector goes to the site twice: to querySelectorAll() in the script
 * and into the CSS that hides the elements before they animate. So it keeps
 * none of what could end that CSS or reach out of it: no "<", braces,
 * semicolons, "@", backslashes or line breaks. That leaves every selector
 * people write (classes, ids, tags, attributes, ">", "+", "~", ":not()").
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Sanitize {

	const SELECTOR_MAX = 500;

	/**
	 * A clean rule from anything.
	 *
	 * @param mixed $raw Posted or saved.
	 * @return array
	 */
	public static function rule( $raw ) {
		$raw   = is_array( $raw ) ? $raw : array();
		$rule  = Relevant_Animations_Schema::defaults();
		$clean = array_merge( self::texts( $raw ), self::choices( $raw ), self::numbers( $raw ), self::switches( $raw ) );
		$clean['pages']   = self::pages( isset( $raw['pages'] ) ? $raw['pages'] : array() );
		$clean['devices'] = self::devices( isset( $raw['devices'] ) ? $raw['devices'] : array() );
		$clean['saved']   = isset( $raw['saved'] ) && is_numeric( $raw['saved'] ) ? absint( $raw['saved'] ) : 0;
		// On or off by its devices: one turned off (as before the switch on each
		// device) plays on none; on, while one device is.
		$clean['devices'] = $clean['enabled'] ? $clean['devices'] : array();
		$clean['enabled'] = array() !== $clean['devices'];
		return array_merge( $rule, $clean );
	}

	/**
	 * The selector, or '' when it holds what a selector may not.
	 *
	 * @param mixed $value Posted.
	 * @return string
	 */
	public static function selector( $value ) {
		if ( ! is_string( $value ) ) {
			return '';
		}
		$value = trim( $value );
		if ( '' === $value || strlen( $value ) > self::SELECTOR_MAX || preg_match( '/[<{};@\\\\\x00-\x1f\x7f]/', $value ) ) {
			return '';
		}
		// A comma at the end, or two together, would make the CSS's selector list invalid.
		if ( preg_match( '/(^,|,\s*,|,$)/', $value ) ) {
			return '';
		}
		return $value;
	}

	/**
	 * @param array $raw Posted.
	 * @return array title, selector.
	 */
	private static function texts( $raw ) {
		$title = isset( $raw['title'] ) && is_string( $raw['title'] ) ? sanitize_text_field( $raw['title'] ) : '';
		return array(
			'title'    => mb_substr( $title, 0, 100 ),
			'selector' => self::selector( isset( $raw['selector'] ) ? $raw['selector'] : '' ),
		);
	}

	/**
	 * The fields with a list of choices: anything else is the default.
	 *
	 * @param array $raw Posted.
	 * @return array type, animation, easing, trigger.
	 */
	private static function choices( $raw ) {
		$defaults = Relevant_Animations_Schema::defaults();
		$type     = self::one_of( $raw, 'type', Relevant_Animations_Schema::types(), $defaults['type'] );
		$lists    = array(
			'animation' => Relevant_Animations_Schema::animations( $type ),
			'easing'    => Relevant_Animations_Schema::easings(),
			'trigger'   => Relevant_Animations_Schema::triggers(),
			'theme'     => Relevant_Animations_Schema::themes(),
		);
		$clean    = array( 'type' => $type );
		foreach ( $lists as $field => $choices ) {
			// The type's first animation when the usual one is not of its type.
			$fallback        = isset( $choices[ $defaults[ $field ] ] ) ? $defaults[ $field ] : (string) key( $choices );
			$clean[ $field ] = self::one_of( $raw, $field, $choices, $fallback );
		}
		return $clean;
	}

	/**
	 * @param array  $raw      Posted.
	 * @param string $field    Field.
	 * @param array  $choices  Choice => name.
	 * @param string $fallback When it is none of them.
	 * @return string
	 */
	private static function one_of( $raw, $field, $choices, $fallback ) {
		$value = isset( $raw[ $field ] ) && is_string( $raw[ $field ] ) ? $raw[ $field ] : '';
		return isset( $choices[ $value ] ) ? $value : $fallback;
	}

	/**
	 * Whole numbers within their limits; not a number: the default.
	 *
	 * @param array $raw Posted.
	 * @return array
	 */
	private static function numbers( $raw ) {
		$defaults = Relevant_Animations_Schema::defaults();
		$clean    = array();
		foreach ( Relevant_Animations_Schema::RANGES as $field => $range ) {
			$value           = isset( $raw[ $field ] ) && is_scalar( $raw[ $field ] ) && is_numeric( $raw[ $field ] ) ? (int) round( (float) $raw[ $field ] ) : $defaults[ $field ];
			$clean[ $field ] = max( $range[0], min( $range[1], $value ) );
		}
		return $clean;
	}

	/**
	 * Boxes: on when sent with a value, off when not sent.
	 *
	 * @param array $raw Posted.
	 * @return array enabled, children, repeat.
	 */
	private static function switches( $raw ) {
		$clean = array();
		foreach ( array( 'enabled', 'children', 'repeat' ) as $field ) {
			$clean[ $field ] = ! empty( $raw[ $field ] ) && is_scalar( $raw[ $field ] );
		}
		return $clean;
	}

	/**
	 * @param mixed $value Page IDs.
	 * @return int[] Positive and each once; none: every page.
	 */
	private static function pages( $value ) {
		$ids = array();
		foreach ( (array) $value as $id ) {
			if ( is_scalar( $id ) && (int) $id > 0 ) {
				$ids[] = (int) $id;
			}
		}
		return array_values( array_unique( $ids ) );
	}

	/**
	 * @param mixed $value Device names.
	 * @return string[] Known ones, in their order.
	 */
	private static function devices( $value ) {
		$value = array_filter( (array) $value, 'is_string' );
		return array_values( array_intersect( array_keys( Relevant_Animations_Schema::devices() ), $value ) );
	}
}
