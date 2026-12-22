<?php
/**
 * The Animation card over the sections: the element type and its
 * animation, which the other fields depend on. The animations of every
 * type go with the list, so it changes with the type (rule-edit.js).
 *
 * @package Relevant_Animations
 *
 * @var array $rule The element.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_choices = array();
foreach ( Relevant_Animations_Schema::types() as $rlan_type => $rlan_name ) {
	$rlan_choices[ $rlan_type ] = Relevant_Animations_Schema::animations( $rlan_type );
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields escape their values.
?>
<div class="rlan-card rlan-card--main">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></h3>
	<div class="rlan-main">
		<div class="rlan-row">
			<span class="rlan-row__label" id="rlan-type-label"><?php esc_html_e( 'Element type', 'relevant-animations' ); ?></span>
			<div class="rlan-row__field"><?php echo Relevant_Animations_Fields::types( $rule['type'] ); ?></div>
		</div>
		<div class="rlan-row">
			<label class="rlan-row__label" for="rlan-animation"><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></label>
			<div class="rlan-row__field" data-rlan-animations="<?php echo esc_attr( (string) wp_json_encode( $rlan_choices ) ); ?>"><?php echo Relevant_Animations_Fields::select( 'animation', Relevant_Animations_Schema::animations( $rule['type'] ), $rule['animation'] ); ?></div>
		</div>
	</div>
</div>
