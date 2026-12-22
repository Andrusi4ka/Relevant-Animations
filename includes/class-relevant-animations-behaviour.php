<?php
/**
 * How each animation behaves, apart from how it looks (assets/css/animate.css):
 *
 * - kind: "enter" — from its start to the element as the theme made it, then
 *   ours is taken off; "keep" — from the element as it is to an end it keeps
 *   (Ken Burns); "scroll" — follows the page's scroll, no start or end in
 *   time (Parallax).
 * - fades: it starts unseen (opacity 0).
 * - uses: the field of the form it needs besides the timing: "distance"
 *   (px), "strength" (%) or ''.
 * - head: the start the CSS in <head> gives the element before the script
 *   comes (Relevant_Animations_Head_Css); '' none. Fixed text from here only.
 * - split: the text is cut into "words", "letters" or "lines" (of words)
 *   that come one after another (assets/js/text.js); '' not cut.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Behaviour {

	// Type => animation => what differs from the usual (see defaults()).
	const ALL = array(
		'block' => array(
			'from-below' => array( 'uses' => 'distance' ),
			'from-above' => array( 'uses' => 'distance' ),
			'from-left'  => array( 'uses' => 'distance' ),
			'from-right' => array( 'uses' => 'distance' ),
		),
		'image' => array(
			'zoom-in'      => array( 'uses' => 'strength' ),
			'zoom-frame'   => array( 'uses' => 'strength' ),
			'reveal-right' => array( 'fades' => false, 'head' => 'clip-path:inset(0 100% 0 0)' ),
			'reveal-left'  => array( 'fades' => false, 'head' => 'clip-path:inset(0 0 0 100%)' ),
			'reveal-down'  => array( 'fades' => false, 'head' => 'clip-path:inset(0 0 100% 0)' ),
			'reveal-up'    => array( 'fades' => false, 'head' => 'clip-path:inset(100% 0 0 0)' ),
			'color'        => array( 'fades' => false, 'head' => 'filter:grayscale(1)' ),
			'ken-burns'    => array( 'fades' => false, 'kind' => 'keep', 'uses' => 'strength', 'head' => '' ),
			'parallax'     => array( 'fades' => false, 'kind' => 'scroll', 'uses' => 'strength', 'head' => '' ),
		),
		// The cut texts are hidden whole until they are cut, then word by word.
		'text'  => array(
			'words'      => array( 'fades' => false, 'head' => 'opacity:0', 'split' => 'words' ),
			'letters'    => array( 'fades' => false, 'head' => 'opacity:0', 'split' => 'letters' ),
			'lines'      => array( 'fades' => false, 'head' => 'opacity:0', 'split' => 'lines' ),
			'blur'       => array( 'fades' => false, 'head' => 'opacity:0', 'split' => 'words' ),
			'typewriter' => array( 'fades' => false, 'head' => 'opacity:0', 'split' => 'letters' ),
			'counter'    => array( 'fades' => false, 'head' => '' ),
			'underline'  => array( 'fades' => false, 'kind' => 'keep', 'head' => '' ),
		),
	);

	/**
	 * @return array An animation's behaviour, unless it says otherwise.
	 */
	public static function defaults() {
		return array(
			'kind'  => 'enter',
			'fades' => true,
			'uses'  => '',
			'head'  => null,
			'split' => '',
		);
	}

	/**
	 * @param string $type      Element type.
	 * @param string $animation Animation.
	 * @return array kind, fades, uses, head ('' when it has no start in <head>), split.
	 */
	public static function of( $type, $animation ) {
		$own   = isset( self::ALL[ $type ][ $animation ] ) ? self::ALL[ $type ][ $animation ] : array();
		$found = array_merge( self::defaults(), $own );
		if ( null === $found['head'] ) {
			$found['head'] = $found['fades'] ? 'opacity:0' : '';
		}
		return $found;
	}

	/**
	 * The animations of all types that need a field, for the form.
	 *
	 * @param string $field "distance" or "strength".
	 * @return string[] Animation keys.
	 */
	public static function using( $field ) {
		return self::where( 'uses', $field );
	}

	/**
	 * The animations of all types of a kind, for the form.
	 *
	 * @param string $kind "enter", "keep" or "scroll".
	 * @return string[] Animation keys.
	 */
	public static function of_kind( $kind ) {
		return self::where( 'kind', $kind );
	}

	/**
	 * @param string $key   Of the behaviour.
	 * @param string $value Its value.
	 * @return string[] The animation keys (of any type) that have it.
	 */
	private static function where( $key, $value ) {
		$found = array();
		foreach ( Relevant_Animations_Schema::types() as $type => $name ) {
			foreach ( array_keys( Relevant_Animations_Schema::animations( $type ) ) as $animation ) {
				$behaviour = self::of( $type, $animation );
				if ( $value === $behaviour[ $key ] ) {
					$found[] = $animation;
				}
			}
		}
		return array_values( array_unique( $found ) );
	}
}
