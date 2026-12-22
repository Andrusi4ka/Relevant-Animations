<?php
/**
 * The rule form's live preview: the site's own animation files play the
 * rule as it is in the form, on a sample of its element type
 * (views/rule-preview.php, assets/js/preview.js), and the picker's window
 * (assets/js/picker-modal.js, Relevant_Animations_Picker).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Preview {

	/**
	 * The preview's and the picker's files, on a rule's form.
	 */
	public static function enqueue() {
		relevant_animations_enqueue_style( 'animate' );
		$helpers = array_map( 'relevant_animations_enqueue_script', array( 'text', 'parallax' ) );
		$animate = relevant_animations_enqueue_script( 'animate', $helpers );
		$preview = relevant_animations_enqueue_script( 'preview', array( $animate ) );
		wp_add_inline_script( $preview, 'window.relevantAnimationsPreviewData = ' . self::json( self::data() ) . ';', 'before' );
		$picker = relevant_animations_enqueue_script( 'picker-modal', array( $preview ) );
		wp_add_inline_script( $picker, 'window.relevantAnimationsPickerData = ' . self::json( Relevant_Animations_Picker::modal_data() ) . ';', 'before' );
	}

	/**
	 * What the preview needs to make a rule of the form as the site has it.
	 *
	 * @return array behaviours: type => animation => [ kind, fades, split ]; easings: key => CSS.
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
		);
	}

	/**
	 * @param array $data Data for a script.
	 * @return string JSON safe inside a <script>.
	 */
	public static function json( $data ) {
		return (string) wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
	}
}
