<?php
/**
 * A rule's form, Animation: which one and how it moves. A row shows only
 * as its data-rlan-show / data-rlan-hide say (Relevant_Animations_Fields::when(),
 * assets/js/rule-edit.js). The animations of every type go with the list,
 * so it changes with the element type.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The rule.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_choices = array();
foreach ( Relevant_Animations_Schema::types() as $rlan_type => $rlan_name ) {
	$rlan_choices[ $rlan_type ] = Relevant_Animations_Schema::animations( $rlan_type );
}
$rlan_timed = Relevant_Animations_Fields::when( array(), array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'scroll' ) ) );
// The typewriter has only its pace: the time between letters.
$rlan_paced = Relevant_Animations_Fields::when( array(), array( 'animation' => array_merge( Relevant_Animations_Behaviour::of_kind( 'scroll' ), array( 'typewriter' ) ) ) );

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields and when() escape their values.
?>
<h2><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></h2>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><label for="rlan-animation"><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></label></th>
		<td data-rlan-animations="<?php echo esc_attr( (string) wp_json_encode( $rlan_choices ) ); ?>"><?php echo Relevant_Animations_Fields::select( 'animation', Relevant_Animations_Schema::animations( $rule['type'] ), $rule['animation'] ); ?></td>
	</tr>
	<tr<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::using( 'distance' ) ) ); ?>>
		<th scope="row"><label for="rlan-distance"><?php esc_html_e( 'Distance', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Fields::number( 'distance', $rule['distance'], 'px' ); ?>
			<p class="description"><?php esc_html_e( 'How far away the element starts.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::using( 'strength' ) ) ); ?>>
		<th scope="row"><label for="rlan-strength"><?php esc_html_e( 'Strength', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Fields::number( 'strength', $rule['strength'], '%' ); ?>
			<p class="description"><?php esc_html_e( 'How much bigger or smaller the image gets; for Parallax, how far it moves.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr<?php echo $rlan_paced; ?>>
		<th scope="row"><label for="rlan-duration"><?php esc_html_e( 'Duration', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Fields::number( 'duration', $rule['duration'], 'ms' ); ?>
			<p class="description"<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'keep' ) ) ); ?>><?php esc_html_e( 'Ken Burns is slow: 6000–12000 ms look best.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr<?php echo $rlan_timed; ?>>
		<th scope="row"><label for="rlan-delay"><?php esc_html_e( 'Delay', 'relevant-animations' ); ?></label></th>
		<td><?php echo Relevant_Animations_Fields::number( 'delay', $rule['delay'], 'ms' ); ?></td>
	</tr>
	<tr<?php echo $rlan_paced; ?>>
		<th scope="row"><label for="rlan-easing"><?php esc_html_e( 'Easing', 'relevant-animations' ); ?></label></th>
		<td><?php echo Relevant_Animations_Fields::select( 'easing', Relevant_Animations_Schema::easings(), $rule['easing'] ); ?></td>
	</tr>
	<tr<?php echo $rlan_timed; ?>>
		<th scope="row"><label for="rlan-stagger"><?php esc_html_e( 'One after another', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Fields::number( 'stagger', $rule['stagger'], 'ms' ); ?>
			<p class="description"><?php esc_html_e( 'When several elements start together, each next one waits this long. 0: all at once.', 'relevant-animations' ); ?></p>
			<p class="description"<?php echo Relevant_Animations_Fields::when( array( 'type' => array( 'text' ) ), array( 'animation' => array( 'counter', 'underline', 'fade' ) ) ); ?>><?php esc_html_e( 'For text, also the time between its words, letters or lines: 20–50 ms for letters, 80–150 ms for words.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
</table>
