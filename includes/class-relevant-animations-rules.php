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
		$rules[ $id ]          = Relevant_Animations_Sanitize::rule( $rule );
		$rules[ $id ]['saved'] = time();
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
	 * All the rules at once, as the editor has them (its "Update"), in its
	 * order: a known id keeps its rule's place in the option, any other gets
	 * a new one. Those not in the list are gone. A rule's "saved" time
	 * changes only when the rule did.
	 *
	 * @param array $items [ id, fields ] each, in order.
	 * @return string[] The rules' ids, in the same order.
	 */
	public static function replace( $items ) {
		$before = self::all();
		$rules  = array();
		foreach ( $items as $item ) {
			$id   = self::is_id( $item[0] ) && isset( $before[ $item[0] ] ) && ! isset( $rules[ $item[0] ] ) ? $item[0] : self::new_id( $before + $rules );
			$rule = Relevant_Animations_Sanitize::rule( $item[1] );

			$rule['saved'] = isset( $before[ $id ] ) && self::same( $before[ $id ], $rule ) ? $before[ $id ]['saved'] : time();
			$rules[ $id ]  = $rule;
		}
		self::store( $rules );
		return array_keys( $rules );
	}

	/**
	 * @param array $one   A rule.
	 * @param array $other Another.
	 * @return bool Whether they are the same, whenever they were saved.
	 */
	private static function same( $one, $other ) {
		unset( $one['saved'], $other['saved'] );
		return $one === $other;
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
