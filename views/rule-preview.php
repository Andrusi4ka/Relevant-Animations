<?php
/**
 * A rule's form, Preview: a sample of each element type, played by
 * assets/js/preview.js with the form's settings (the samples marked
 * data-rlan-target are what the selector would find).
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<h2><?php esc_html_e( 'Preview', 'relevant-animations' ); ?></h2>
<div class="rlan-preview" id="rlan-preview" data-relevant-animations-ignore>
	<div class="rlan-preview__stage">
		<div class="rlan-preview__sample" data-rlan-sample="text" hidden>
			<h3 class="rlan-preview__heading" data-rlan-target><?php esc_html_e( 'Every word finds its moment', 'relevant-animations' ); ?></h3>
			<p class="rlan-preview__text" data-rlan-target><?php echo wp_kses( __( 'More than <strong>1 250</strong> happy clients since 2015, and 98,5% of them come back.', 'relevant-animations' ), array( 'strong' => array() ) ); ?></p>
		</div>
		<div class="rlan-preview__sample" data-rlan-sample="image" hidden>
			<img class="rlan-preview__image" data-rlan-target src="<?php echo esc_url( RELEVANT_ANIMATIONS_URL . 'assets/images/preview.svg' ); ?>" width="480" height="270" alt="">
		</div>
		<div class="rlan-preview__sample rlan-preview__cards" data-rlan-sample="block" hidden>
			<?php for ( $rlan_card = 0; $rlan_card < 3; $rlan_card++ ) : ?>
				<div class="rlan-preview__card" data-rlan-target><span class="rlan-preview__bar"></span><span class="rlan-preview__bar rlan-preview__bar--short"></span></div>
			<?php endfor; ?>
		</div>
	</div>
	<p class="rlan-preview__actions">
		<button type="button" class="button" id="rlan-preview-play"><?php esc_html_e( 'Play again', 'relevant-animations' ); ?></button>
		<span class="description" id="rlan-preview-scroll" hidden><?php esc_html_e( 'Parallax follows the scroll: scroll this page to see the picture move.', 'relevant-animations' ); ?></span>
		<span class="description" id="rlan-preview-empty" hidden><?php esc_html_e( 'With Children ticked, the sample has nothing inside to animate.', 'relevant-animations' ); ?></span>
	</p>
	<p class="description" id="rlan-preview-calm" hidden><?php esc_html_e( 'Your system asks for less motion: on the site you will see no animation, like other visitors who asked for it. The preview plays it anyway.', 'relevant-animations' ); ?></p>
</div>
