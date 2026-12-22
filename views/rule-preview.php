<?php
/**
 * A rule's form, the preview column (as in Relevant Slider): its bar (the
 * device, Play again), notes, and the preview's page in an iframe at the
 * device's screen size inside the device's drawing (assets/js/preview.js).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_devices = Relevant_Animations_Schema::devices();
?>
<div class="rlan-preview" id="rlan-preview" data-relevant-animations-ignore>
	<div class="rlan-preview__bar">
		<span class="rlan-preview__title"><?php esc_html_e( 'Preview', 'relevant-animations' ); ?></span>
		<div class="rlan-segmented" role="group" aria-label="<?php esc_attr_e( 'Device', 'relevant-animations' ); ?>">
			<?php foreach ( Relevant_Animations_Preview::ICONS as $rlan_device => $rlan_icon ) : ?>
				<button type="button" class="rlan-segmented__btn" data-device="<?php echo esc_attr( $rlan_device ); ?>" title="<?php echo esc_attr( $rlan_devices[ $rlan_device ][0] ); ?>" aria-pressed="<?php echo 'desktop' === $rlan_device ? 'true' : 'false'; ?>">
					<span class="dashicons <?php echo esc_attr( $rlan_icon ); ?>" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php echo esc_html( $rlan_devices[ $rlan_device ][0] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button rlan-preview__play" id="rlan-preview-play">
			<span class="dashicons dashicons-controls-repeat" aria-hidden="true"></span>
			<?php esc_html_e( 'Play again', 'relevant-animations' ); ?>
		</button>
	</div>
	<p class="description rlan-preview__note" id="rlan-preview-off" hidden><?php esc_html_e( 'This animation does not play on this device: it is off for it in Element → Plays on.', 'relevant-animations' ); ?></p>
	<p class="description rlan-preview__note" id="rlan-preview-scroll" hidden><?php esc_html_e( 'Parallax follows the scroll: scroll inside the screen to see the picture move.', 'relevant-animations' ); ?></p>
	<p class="description rlan-preview__note" id="rlan-preview-empty" hidden><?php esc_html_e( 'With Children ticked, the sample has nothing inside to animate.', 'relevant-animations' ); ?></p>
	<p class="description rlan-preview__note" id="rlan-preview-calm" hidden><?php esc_html_e( 'Your system asks for less motion: on the site you will see no animation, like other visitors who asked for it. The preview plays it anyway.', 'relevant-animations' ); ?></p>
	<div class="rlan-preview__stage" id="rlan-preview-stage">
		<iframe class="rlan-preview__frame" id="rlan-preview-frame" title="<?php esc_attr_e( 'Animation preview', 'relevant-animations' ); ?>" srcdoc="<?php echo esc_attr( Relevant_Animations_Preview::frame_document() ); ?>"></iframe>
		<?php foreach ( array_keys( Relevant_Animations_Preview::DRAWINGS ) as $rlan_device ) : ?>
			<img class="rlan-preview__device" data-device="<?php echo esc_attr( $rlan_device ); ?>" src="<?php echo esc_url( RELEVANT_ANIMATIONS_URL . 'assets/images/devices/' . $rlan_device . '.svg' ); ?>" alt="" hidden>
		<?php endforeach; ?>
	</div>
</div>
