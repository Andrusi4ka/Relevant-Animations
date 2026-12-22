<?php
/**
 * The preview's page (Relevant_Animations_Preview::frame_document()), in an
 * iframe at a device's screen size: a sample of each element type, the
 * site's animation files. assets/js/preview.js shows the type's sample and
 * plays the rule on what is marked data-rlan-target (what the selector
 * would find).
 *
 * @package Relevant_Animations
 *
 * @var string[] $styles  The stylesheets' addresses.
 * @var string[] $scripts The scripts' addresses.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// phpcs:disable WordPress.WP.EnqueuedResources -- a page of its own in the iframe, not an admin page.
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php foreach ( $styles as $rlan_style ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( $rlan_style ); ?>">
<?php endforeach; ?>
</head>
<body>
<main class="rlan-frame">
	<div class="rlan-frame__sample" data-rlan-sample="text" hidden>
		<h1 class="rlan-frame__heading" data-rlan-target><?php esc_html_e( 'Every word finds its moment', 'relevant-animations' ); ?></h1>
		<p class="rlan-frame__text" data-rlan-target><?php echo wp_kses( __( 'More than <strong>1 250</strong> happy clients since 2015, and 98,5% of them come back.', 'relevant-animations' ), array( 'strong' => array() ) ); ?></p>
	</div>
	<div class="rlan-frame__sample" data-rlan-sample="image" hidden>
		<img class="rlan-frame__image" data-rlan-target src="<?php echo esc_url( RELEVANT_ANIMATIONS_URL . 'assets/images/preview.svg' ); ?>" width="480" height="270" alt="">
	</div>
	<div class="rlan-frame__sample rlan-frame__cards" data-rlan-sample="block" hidden>
		<?php for ( $rlan_card = 0; $rlan_card < 3; $rlan_card++ ) : ?>
			<div class="rlan-frame__card" data-rlan-target><span class="rlan-frame__bar"></span><span class="rlan-frame__bar rlan-frame__bar--short"></span><span class="rlan-frame__bar rlan-frame__bar--line"></span></div>
		<?php endfor; ?>
	</div>
</main>
<?php foreach ( $scripts as $rlan_script ) : ?>
<script src="<?php echo esc_url( $rlan_script ); ?>"></script>
<?php endforeach; ?>
</body>
</html>
