<?php
/**
 * Section Timing: how long, after what, how it eases, one after another.
 * Not for Parallax (it follows the scroll); the typewriter has only its
 * pace, the time between letters.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The element.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_timed = Relevant_Animations_Fields::when( array(), array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'scroll' ) ) );
$rlan_paced = Relevant_Animations_Fields::when( array(), array( 'animation' => array_merge( Relevant_Animations_Behaviour::of_kind( 'scroll' ), array( 'typewriter' ) ) ) );

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields and when() escape their values.
?>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Speed', 'relevant-animations' ); ?></h3>
	<div class="rlan-row"<?php echo $rlan_paced; ?>>
		<label class="rlan-row__label" for="rlan-duration"><?php esc_html_e( 'Duration', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::number( 'duration', $rule['duration'], 'ms' ); ?>
			<p class="description"<?php echo Relevant_Animations_Fields::when( array( 'animation' => Relevant_Animations_Behaviour::of_kind( 'keep' ) ) ); ?>><?php esc_html_e( 'Ken Burns is slow: 6000–12000 ms look best.', 'relevant-animations' ); ?></p>
		</div>
	</div>
	<div class="rlan-row"<?php echo $rlan_timed; ?>>
		<label class="rlan-row__label" for="rlan-delay"><?php esc_html_e( 'Delay', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field"><?php echo Relevant_Animations_Fields::number( 'delay', $rule['delay'], 'ms' ); ?></div>
	</div>
	<div class="rlan-row"<?php echo $rlan_paced; ?>>
		<label class="rlan-row__label" for="rlan-easing"><?php esc_html_e( 'Easing', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field"><?php echo Relevant_Animations_Fields::select( 'easing', Relevant_Animations_Schema::easings(), $rule['easing'] ); ?></div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'One after another', 'relevant-animations' ); ?></h3>
	<div class="rlan-row"<?php echo $rlan_timed; ?>>
		<label class="rlan-row__label" for="rlan-stagger"><?php esc_html_e( 'Wait between them', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::number( 'stagger', $rule['stagger'], 'ms' ); ?>
			<p class="description"><?php esc_html_e( 'When several elements start together, each next one waits this long. 0: all at once.', 'relevant-animations' ); ?></p>
			<p class="description"<?php echo Relevant_Animations_Fields::when( array( 'type' => array( 'text' ) ), array( 'animation' => array( 'counter', 'underline', 'fade' ) ) ); ?>><?php esc_html_e( 'For text, also the time between its words, letters or lines: 20–50 ms for letters, 80–150 ms for words.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
