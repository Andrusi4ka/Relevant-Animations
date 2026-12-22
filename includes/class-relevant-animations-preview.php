<?php
/**
 * The rule form's live preview, beside the settings as in Relevant Slider:
 * a page of samples (views/preview-frame.php) in an iframe at a device's
 * screen size, in the device's drawing, scaled down to the column. The
 * site's own animation files play the rule as it is in the form on it
 * (views/rule-preview.php, assets/js/preview.js). Also the picker's window
 * (assets/js/picker-modal.js, Relevant_Animations_Picker).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Preview {

	// The screens, px, as Relevant Slider's: an iMac's, a tablet's, a phone's.
	const SIZES = array(
		'desktop' => array( 1280, 721 ),
		'tablet'  => array( 820, 1101 ),
		'phone'   => array( 390, 844 ),
	);

	/**
	 * The devices drawn around the screen (assets/images/devices/, Relevant
	 * Slider's drawings): each one's size, its screen's box and corner
	 * radius, in the drawing's units. Each screen has SIZES' proportions.
	 */
	const DRAWINGS = array(
		'desktop' => array(
			'width'  => 1000.2,
			'height' => 793.1,
			'screen' => array( 22.89, 23.39, 954.91, 537.91 ),
			'radius' => 0,
		),
		'tablet'  => array(
			'width'  => 1379.63,
			'height' => 1789.88,
			'screen' => array( 78.02, 84.23, 1214.8, 1631.04 ),
			'radius' => 17.15,
		),
		'phone'   => array(
			'width'  => 213.04,
			'height' => 429.61,
			'screen' => array( 12.01, 10.13, 188.99, 409.35 ),
			'radius' => 24.05,
		),
	);

	// The device buttons' icons.
	const ICONS = array(
		'desktop' => 'dashicons-desktop',
		'tablet'  => 'dashicons-tablet',
		'phone'   => 'dashicons-smartphone',
	);

	/**
	 * The preview's and the picker's files, on a rule's form. The animation
	 * files themselves go into the preview's page.
	 */
	public static function enqueue() {
		$preview = relevant_animations_enqueue_script( 'preview' );
		wp_add_inline_script( $preview, 'window.relevantAnimationsPreviewData = ' . self::json( self::data() ) . ';', 'before' );
		$picker = relevant_animations_enqueue_script( 'picker-modal', array( $preview ) );
		wp_add_inline_script( $picker, 'window.relevantAnimationsPickerData = ' . self::json( Relevant_Animations_Picker::modal_data() ) . ';', 'before' );
	}

	/**
	 * What the preview needs to make a rule of the form as the site has it,
	 * and to draw the devices.
	 *
	 * @return array behaviours: type => animation => [ kind, fades, split ]; easings: key => CSS; sizes; drawings.
	 */
	public static function data() {
		$behaviours = array();
		foreach ( array_keys( Relevant_Animations_Schema::types() ) as $type ) {
			foreach ( array_keys( Relevant_Animations_Schema::animations( $type ) ) as $animation ) {
				$behaviour                          = Relevant_Animations_Behaviour::of( $type, $animation );
				$behaviours[ $type ][ $animation ] = array(
					'kind'  => $behaviour['kind'],
					'fades' => $behaviour['fades'],
					'split' => $behaviour['split'],
				);
			}
		}
		return array(
			'behaviours' => $behaviours,
			'easings'    => Relevant_Animations_Schema::EASINGS,
			'sizes'      => self::SIZES,
			'drawings'   => self::DRAWINGS,
		);
	}

	/**
	 * The preview's page, for the iframe's srcdoc: the samples with the
	 * site's animation files. Of the same origin as the form, which plays it.
	 *
	 * @return string
	 */
	public static function frame_document() {
		$styles  = array();
		$scripts = array();
		foreach ( array( 'animate', 'preview-frame' ) as $name ) {
			$styles[] = self::asset_url( 'assets/css/' . $name . '.css' );
		}
		foreach ( array( 'text', 'parallax', 'animate' ) as $name ) {
			$scripts[] = self::asset_url( 'assets/js/' . $name . '.js' );
		}
		ob_start();
		relevant_animations_view(
			'preview-frame',
			array(
				'styles'  => $styles,
				'scripts' => $scripts,
			)
		);
		return (string) ob_get_clean();
	}

	/**
	 * @param string $path A file of the plugin.
	 * @return string Its address, with its version.
	 */
	private static function asset_url( $path ) {
		return add_query_arg( 'ver', relevant_animations_asset_version( $path ), RELEVANT_ANIMATIONS_URL . $path );
	}

	/**
	 * @param array $data Data for a script.
	 * @return string JSON safe inside a <script>.
	 */
	public static function json( $data ) {
		return (string) wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
	}
}
