<?php
/**
 * The fields of a rule's form, each named rule[<field>] (what
 * Relevant_Animations_Actions::save() reads). Every value escaped here.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Fields {

	/**
	 * @param string $field Field.
	 * @return string Its name in the form.
	 */
	public static function name( $field ) {
		return 'rule[' . $field . ']';
	}

	/**
	 * @param string $field Field.
	 * @return string Its id in the form.
	 */
	public static function id( $field ) {
		return 'rlan-' . $field;
	}

	/**
	 * When a row of the form shows (assets/js/rule-edit.js): while each field
	 * of $show has one of its values, and no field of $hide has one of its.
	 *
	 * @param array $show Field => values.
	 * @param array $hide Field => values.
	 * @return string The attributes, with a space before them; '' for always.
	 */
	public static function when( $show, $hide = array() ) {
		$out = '';
		foreach ( array( 'show' => $show, 'hide' => $hide ) as $name => $fields ) {
			$parts = array();
			foreach ( $fields as $field => $values ) {
				$parts[] = $field . '=' . implode( ' ', $values );
			}
			if ( $parts ) {
				$out .= sprintf( ' data-rlan-%1$s="%2$s"', $name, esc_attr( implode( '|', $parts ) ) );
			}
		}
		return $out;
	}

	/**
	 * A list of choices.
	 *
	 * @param string $field   Field.
	 * @param array  $choices Choice => name.
	 * @param string $value   Chosen.
	 * @return string
	 */
	public static function select( $field, $choices, $value ) {
		$options = '';
		foreach ( $choices as $key => $label ) {
			$options .= sprintf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $label ) );
		}
		return sprintf( '<select id="%1$s" name="%2$s">%3$s</select>', esc_attr( self::id( $field ) ), esc_attr( self::name( $field ) ), $options );
	}

	/**
	 * A whole number within the field's limits (Relevant_Animations_Schema::RANGES).
	 *
	 * @param string $field Field.
	 * @param int    $value Value.
	 * @param string $unit  Shown after it: "ms", "px", "%".
	 * @return string
	 */
	public static function number( $field, $value, $unit ) {
		$range = Relevant_Animations_Schema::RANGES[ $field ];
		return sprintf(
			'<input type="number" class="small-text" id="%1$s" name="%2$s" value="%3$d" min="%4$d" max="%5$d" step="1"> <span class="rlan-unit">%6$s</span>',
			esc_attr( self::id( $field ) ),
			esc_attr( self::name( $field ) ),
			(int) $value,
			(int) $range[0],
			(int) $range[1],
			esc_html( $unit )
		);
	}

	/**
	 * An on / off switch with its label: a box underneath, drawn as a
	 * switch (assets/css/editor.css).
	 *
	 * @param string $field Field.
	 * @param bool   $on    On.
	 * @param string $label Its text.
	 * @return string
	 */
	public static function toggle( $field, $on, $label ) {
		return self::toggle_box( self::id( $field ), self::name( $field ), '1', $on, esc_html( $label ) );
	}

	/**
	 * The devices, a switch each, with the device's icon.
	 *
	 * @param string[] $value On.
	 * @return string
	 */
	public static function devices( $value ) {
		$boxes = '';
		foreach ( Relevant_Animations_Schema::devices() as $key => $device ) {
			$icon   = '<span class="dashicons ' . esc_attr( Relevant_Animations_Preview::ICONS[ $key ] ) . '" aria-hidden="true"></span> ';
			$boxes .= self::toggle_box( '', self::name( 'devices' ) . '[]', $key, in_array( $key, $value, true ), $icon . esc_html( $device[0] ) );
		}
		return '<fieldset class="rlan-devices" id="rlan-devices">' . $boxes . '</fieldset>';
	}

	/**
	 * The element type: a button each, over a hidden field that keeps it
	 * (assets/js/sections.js sets it and says it changed).
	 *
	 * @param string $value The type.
	 * @return string
	 */
	public static function types( $value ) {
		$buttons = '';
		foreach ( Relevant_Animations_Schema::types() as $key => $name ) {
			$buttons .= sprintf(
				'<button type="button" class="rlan-segmented__btn" data-type="%1$s" aria-pressed="%2$s"><span class="dashicons %3$s" aria-hidden="true"></span> %4$s</button>',
				esc_attr( $key ),
				$key === $value ? 'true' : 'false',
				esc_attr( Relevant_Animations_Rules_Page::ICONS[ $key ] ),
				esc_html( $name )
			);
		}
		$hidden = sprintf( '<input type="hidden" id="%1$s" name="%2$s" value="%3$s">', esc_attr( self::id( 'type' ) ), esc_attr( self::name( 'type' ) ), esc_attr( $value ) );
		return $hidden . '<div class="rlan-segmented rlan-types" role="group" aria-label="' . esc_attr__( 'Element type', 'relevant-animations' ) . '">' . $buttons . '</div>';
	}

	/**
	 * @param string $id    The box's id, or '' for none.
	 * @param string $name  Its name.
	 * @param string $value Its value.
	 * @param bool   $on    Ticked.
	 * @param string $label Its label, escaped.
	 * @return string
	 */
	private static function toggle_box( $id, $name, $value, $on, $label ) {
		return sprintf(
			'<label class="rlan-toggle"><input type="checkbox" role="switch"%1$s name="%2$s" value="%3$s"%4$s><span class="rlan-toggle__track" aria-hidden="true"></span><span class="rlan-toggle__label">%5$s</span></label>',
			'' === $id ? '' : ' id="' . esc_attr( $id ) . '"',
			esc_attr( $name ),
			esc_attr( $value ),
			checked( $on, true, false ),
			$label
		);
	}
}
