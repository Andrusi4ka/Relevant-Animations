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
	 * A box with its label.
	 *
	 * @param string $field Field.
	 * @param bool   $on    Ticked.
	 * @param string $label Its text.
	 * @return string
	 */
	public static function checkbox( $field, $on, $label ) {
		return sprintf(
			'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>',
			esc_attr( self::id( $field ) ),
			esc_attr( self::name( $field ) ),
			checked( $on, true, false ),
			esc_html( $label )
		);
	}

	/**
	 * The devices, a box each.
	 *
	 * @param string[] $value Ticked.
	 * @return string
	 */
	public static function devices( $value ) {
		$boxes = '';
		foreach ( Relevant_Animations_Schema::devices() as $key => $device ) {
			$boxes .= sprintf(
				'<label class="rlan-device"><input type="checkbox" name="%1$s[]" value="%2$s"%3$s> %4$s</label>',
				esc_attr( self::name( 'devices' ) ),
				esc_attr( $key ),
				checked( in_array( $key, $value, true ), true, false ),
				esc_html( $device[0] )
			);
		}
		return '<fieldset class="rlan-devices" id="rlan-devices">' . $boxes . '</fieldset>';
	}
}
