<?php
/**
 * The site's rules, in one option (read on every page of the site, so
 * autoloaded): id => rule, in the order they were added. Each one cleaned
 * again when read (Relevant_Animations_Sanitize).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Rules {

	const OPTION = 'relevant_animations_rules';

	/**
	 * @return array id => rule.
	 */
	public static function all() {
		$saved = get_option( self::OPTION, array() );
		$rules = array();
		foreach ( is_array( $saved ) ? $saved : array() as $id => $rule ) {
			if ( self::is_id( $id ) ) {
				$rules[ $id ] = Relevant_Animations_Sanitize::rule( $rule );
			}
		}
		return $rules;
	}

	/**
	 * @param string $id Rule id.
	 * @return array|null The rule, or null when there is none.
	 */
	public static function get( $id ) {
		$rules = self::all();
		return isset( $rules[ $id ] ) ? $rules[ $id ] : null;
	}

	/**
	 * Save a rule: a new one when the id is '' or unknown.
	 *
	 * @param string $id   Rule id, or ''.
	 * @param mixed  $rule Its fields.
	 * @return string The rule's id.
	 */
	public static function save( $id, $rule ) {
		$rules = self::all();
		if ( ! isset( $rules[ $id ] ) ) {
			$id = self::new_id( $rules );
		}
		$rules[ $id ] = Relevant_Animations_Sanitize::rule( $rule );
		self::store( $rules );
		return $id;
	}

	/**
	 * @param string $id Rule id.
	 * @return bool Whether there was such a rule.
	 */
	public static function delete( $id ) {
		$rules = self::all();
		if ( ! isset( $rules[ $id ] ) ) {
			return false;
		}
		unset( $rules[ $id ] );
		self::store( $rules );
		return true;
	}

	/**
	 * Turn a rule on or off.
	 *
	 * @param string $id Rule id.
	 * @param bool   $on On.
	 * @return bool Whether there was such a rule.
	 */
	public static function switch_to( $id, $on ) {
		$rule = self::get( $id );
		if ( null === $rule ) {
			return false;
		}
		$rule['enabled'] = (bool) $on;
		self::save( $id, $rule );
		return true;
	}

	/**
	 * @param mixed $id Anything.
	 * @return bool Whether it looks like a rule's id: 8 small letters or digits.
	 */
	public static function is_id( $id ) {
		return is_string( $id ) && 1 === preg_match( '/^[a-z0-9]{8}$/', $id );
	}

	/**
	 * @param array $rules id => rule.
	 * @return string An id none of them has.
	 */
	private static function new_id( $rules ) {
		do {
			$id = strtolower( wp_generate_password( 8, false, false ) );
		} while ( isset( $rules[ $id ] ) || ! self::is_id( $id ) );
		return $id;
	}

	/**
	 * @param array $rules id => rule.
	 */
	private static function store( $rules ) {
		update_option( self::OPTION, $rules, true );
	}
}
