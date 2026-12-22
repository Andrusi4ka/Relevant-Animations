<?php
/**
 * Section Start: when the animation plays. Not for the animations that
 * follow the scroll (Parallax): they have no start, a note says so.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The element.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_scroll = array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'scroll' ) );

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields and when() escape their values.
?>
<div class="rlan-card"<?php echo Relevant_Animations_Fields::when( $rlan_scroll ); ?>>
	<p class="rlan-card__note"><?php esc_html_e( 'Parallax follows the scroll of the page: it has no start or timing.', 'relevant-animations' ); ?></p>
</div>
<div class="rlan-card"<?php echo Relevant_Animations_Fields::when( array(), $rlan_scroll ); ?>>
	<h3 class="rlan-card__title"><?php esc_html_e( 'Start', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<label class="rlan-row__label" for="rlan-trigger"><?php esc_html_e( 'Starts', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field"><?php echo Relevant_Animations_Fields::select( 'trigger', Relevant_Animations_Schema::triggers(), $rule['trigger'] ); ?></div>
	</div>
	<div class="rlan-row"<?php echo Relevant_Animations_Fields::when( array( 'trigger' => array( 'view' ) ) ); ?>>
		<label class="rlan-row__label" for="rlan-threshold"><?php esc_html_e( 'Start point', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::number( 'threshold', $rule['threshold'], '%' ); ?>
			<p class="description"><?php esc_html_e( 'How far up from the bottom of the window the element has to come before it starts. 0: as soon as it shows.', 'relevant-animations' ); ?></p>
		</div>
	</div>
	<div class="rlan-row"<?php echo Relevant_Animations_Fields::when( array( 'trigger' => array( 'view' ) ) ); ?>>
		<div class="rlan-row__field"><?php echo Relevant_Animations_Fields::toggle( 'repeat', $rule['repeat'], __( 'Every time it comes into view, not only the first time', 'relevant-animations' ) ); ?></div>
	</div>
</div>
