<?php
/**
 * A rule's form, Start: when the animation plays. Not for the animations
 * that follow the scroll (Parallax): they have no start.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The rule.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields and when() escape their values.
?>

<p class="description rlan-edit__note"<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'scroll' ) ) ); ?>><?php esc_html_e( 'Parallax follows the scroll of the page: it has no start or timing.', 'relevant-animations' ); ?></p>
<div<?php echo Relevant_Animations_Fields::when( array(), array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'scroll' ) ) ); ?>>
<h2><?php esc_html_e( 'Start', 'relevant-animations' ); ?></h2>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><label for="rlan-trigger"><?php esc_html_e( 'Starts', 'relevant-animations' ); ?></label></th>
		<td><?php echo Relevant_Animations_Fields::select( 'trigger', Relevant_Animations_Schema::triggers(), $rule['trigger'] ); ?></td>
	</tr>
	<tr<?php echo Relevant_Animations_Fields::when( array( 'trigger' => array( 'view' ) ) ); ?>>
		<th scope="row"><label for="rlan-threshold"><?php esc_html_e( 'Start point', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Fields::number( 'threshold', $rule['threshold'], '%' ); ?>
			<p class="description"><?php esc_html_e( 'How far up from the bottom of the window the element has to come before it starts. 0: as soon as it shows.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr<?php echo Relevant_Animations_Fields::when( array( 'trigger' => array( 'view' ) ) ); ?>>
		<th scope="row"><?php esc_html_e( 'Repeat', 'relevant-animations' ); ?></th>
		<td><?php echo Relevant_Animations_Fields::checkbox( 'repeat', $rule['repeat'], __( 'Every time it comes into view, not only the first time', 'relevant-animations' ) ); ?></td>
	</tr>
</table>
</div>
