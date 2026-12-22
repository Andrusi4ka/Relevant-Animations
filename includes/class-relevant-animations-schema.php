<?php
/**
 * What a rule is made of: its fields' defaults, their limits and the
 * choices of its lists (element types, animations, easings, starts,
 * devices). One place for all of them: the editor, the cleaning and the site
 * read them here.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Schema {

	// Numbers: field => [ min, max ].
	const RANGES = array(
		// Up to 20 s: Ken Burns is slow.
		'duration'  => array( 100, 20000 ),
		'delay'     => array( 0, 5000 ),
		'distance'  => array( 0, 400 ),
		'strength'  => array( 5, 50 ),
		'stagger'   => array( 0, 2000 ),
		'threshold' => array( 0, 50 ),
	);

	// Easing => its CSS value.
	const EASINGS = array(
		'smooth'      => 'cubic-bezier(0.22, 1, 0.36, 1)',
		'ease-out'    => 'ease-out',
		'ease-in-out' => 'ease-in-out',
		'linear'      => 'linear',
		'back'        => 'cubic-bezier(0.34, 1.56, 0.64, 1)',
	);

	/**
	 * A new rule.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'enabled'   => true,
			'title'     => '',
			'selector'  => '',
			'type'      => 'block',
			'animation' => 'from-below',
			'distance'  => 40,
			'strength'  => 15,
			'duration'  => 700,
			'delay'     => 0,
			'easing'    => 'smooth',
			'stagger'   => 100,
			'children'  => false,
			'theme'     => 'skip',
			'trigger'   => 'view',
			'repeat'    => false,
			'threshold' => 10,
			'pages'     => array(),
			'devices'   => array_keys( self::devices() ),
			// When it was last saved (a Unix time, set by Relevant_Animations_Rules::save()), 0 never.
			'saved'     => 0,
		);
	}

	/**
	 * @return array Element type => name.
	 */
	public static function types() {
		return array(
			'block' => __( 'Block', 'relevant-animations' ),
			'image' => __( 'Image', 'relevant-animations' ),
			'text'  => __( 'Text', 'relevant-animations' ),
		);
	}

	/**
	 * The animations of an element type.
	 *
	 * @param string $type Element type.
	 * @return array Animation => name.
	 */
	public static function animations( $type ) {
		$all = array(
			'block' => array(
				'fade'       => __( 'Fade in', 'relevant-animations' ),
				'from-below' => __( 'Rise from below', 'relevant-animations' ),
				'from-above' => __( 'Drop from above', 'relevant-animations' ),
				'from-left'  => __( 'Come from the left', 'relevant-animations' ),
				'from-right' => __( 'Come from the right', 'relevant-animations' ),
				'grow'       => __( 'Grow', 'relevant-animations' ),
				'shrink'     => __( 'Shrink into place', 'relevant-animations' ),
				'flip-down'  => __( 'Flip down', 'relevant-animations' ),
				'flip-side'  => __( 'Flip sideways', 'relevant-animations' ),
				'turn'       => __( 'Turn', 'relevant-animations' ),
			),
			'image' => array(
				'fade'         => __( 'Fade in', 'relevant-animations' ),
				'zoom-in'      => __( 'Zoom in', 'relevant-animations' ),
				'zoom-frame'   => __( 'Zoom out inside its frame', 'relevant-animations' ),
				'reveal-right' => __( 'Curtain to the right', 'relevant-animations' ),
				'reveal-left'  => __( 'Curtain to the left', 'relevant-animations' ),
				'reveal-down'  => __( 'Curtain down', 'relevant-animations' ),
				'reveal-up'    => __( 'Curtain up', 'relevant-animations' ),
				'focus'        => __( 'Come into focus', 'relevant-animations' ),
				'color'        => __( 'Black and white to color', 'relevant-animations' ),
				'ken-burns'    => __( 'Ken Burns (slow zoom)', 'relevant-animations' ),
				'parallax'     => __( 'Parallax', 'relevant-animations' ),
			),
			// The first one is a new text rule's.
			'text'  => array(
				'words'      => __( 'Words one by one', 'relevant-animations' ),
				'letters'    => __( 'Letters one by one', 'relevant-animations' ),
				'lines'      => __( 'Lines rise from under a mask', 'relevant-animations' ),
				'blur'       => __( 'Words come out of blur', 'relevant-animations' ),
				'typewriter' => __( 'Typewriter', 'relevant-animations' ),
				'counter'    => __( 'Count up the numbers', 'relevant-animations' ),
				'underline'  => __( 'Draw an underline', 'relevant-animations' ),
				'fade'       => __( 'Fade in (the whole text)', 'relevant-animations' ),
			),
		);
		return isset( $all[ $type ] ) ? $all[ $type ] : array();
	}

	/**
	 * @return array Easing => name.
	 */
	public static function easings() {
		return array(
			'smooth'      => __( 'Smooth', 'relevant-animations' ),
			'ease-out'    => __( 'Slow at the end', 'relevant-animations' ),
			'ease-in-out' => __( 'Slow at both ends', 'relevant-animations' ),
			'linear'      => __( 'Even', 'relevant-animations' ),
			'back'        => __( 'With a bounce', 'relevant-animations' ),
		);
	}

	/**
	 * What to do with an element the theme animates too (Relevant_Animations_Theme).
	 *
	 * @return array Choice => name.
	 */
	public static function themes() {
		return array(
			'skip'   => __( 'Skip those elements', 'relevant-animations' ),
			'anyway' => __( 'Animate them anyway', 'relevant-animations' ),
		);
	}

	/**
	 * @return array Start => name.
	 */
	public static function triggers() {
		return array(
			'view' => __( 'When it comes into view', 'relevant-animations' ),
			'load' => __( 'As soon as the page opens', 'relevant-animations' ),
		);
	}

	/**
	 * Devices by the window's width (the same as Relevant Slider's: 767 and 1024).
	 *
	 * @return array Device => [ name, CSS media query ].
	 */
	public static function devices() {
		return array(
			'desktop' => array( __( 'Desktop', 'relevant-animations' ), '(min-width: 1025px)' ),
			'tablet'  => array( __( 'Tablet', 'relevant-animations' ), '(min-width: 768px) and (max-width: 1024px)' ),
			'phone'   => array( __( 'Phone', 'relevant-animations' ), '(max-width: 767px)' ),
		);
	}
}
