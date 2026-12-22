<?php
/**
 * Section Animation: which one, then how far the element moves and how much
 * it zooms, for the animations that use them
 * (Relevant_Animations_Behaviour::using()). The animations of every type go
 * with the list, so it changes with the type (rule-edit.js).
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

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields and when() escape their values.
?>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<label class="rlan-row__label screen-reader-text" for="rlan-animation"><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field" data-rlan-animations="<?php echo esc_attr( (string) wp_json_encode( $rlan_choices ) ); ?>"><?php echo Relevant_Animations_Fields::select( 'animation', Relevant_Animations_Schema::animations( $rule['type'] ), $rule['animation'] ); ?></div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Movement', 'relevant-animations' ); ?></h3>
	<div class="rlan-row"<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::using( 'distance' ) ) ); ?>>
		<label class="rlan-row__label" for="rlan-distance"><?php esc_html_e( 'Distance', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::number( 'distance', $rule['distance'], 'px' ); ?>
			<p class="description"><?php esc_html_e( 'How far away the element starts.', 'relevant-animations' ); ?></p>
		</div>
	</div>
	<div class="rlan-row"<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::using( 'strength' ) ) ); ?>>
		<label class="rlan-row__label" for="rlan-strength"><?php esc_html_e( 'Strength', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::number( 'strength', $rule['strength'], '%' ); ?>
			<p class="description"><?php esc_html_e( 'How much bigger or smaller the image gets; for Parallax, how far it moves.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
