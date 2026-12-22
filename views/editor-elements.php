<?php
/**
 * The editor's Elements box (as Relevant Slider's Slides): the tiles, drawn
 * by assets/js/editor.js, after "Add element" (a block the size of a
 * tile; its window to choose the type: views/add-modal.php). With no element yet, a word on what
 * one is above them.
 *
 * @package Relevant_Animations
 *
 * @var int $count How many elements there are.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed words only, besides what is escaped.
?>
<div class="postbox rlan-box<?php echo $count ? '' : ' is-empty'; ?>" id="rlan-elements">
	<div class="postbox-header"><h2 class="hndle"><?php esc_html_e( 'Elements', 'relevant-animations' ); ?></h2></div>
	<div class="inside">
		<p class="description"><?php esc_html_e( 'Each element is a part of the site, picked by a selector, with its animation. Choose one to set it up below. When two find the same part of the site, the first one animates it.', 'relevant-animations' ); ?></p>
		<div class="rlan-tiles__empty" id="rlan-tiles-empty"<?php echo $count ? ' hidden' : ''; ?>>
			<span class="dashicons dashicons-images-alt2" aria-hidden="true"></span>
			<p><strong><?php esc_html_e( 'No elements yet', 'relevant-animations' ); ?></strong></p>
			<p><?php esc_html_e( 'Add a text, an image or a block, give it the selector of what to animate on the site, and choose its animation.', 'relevant-animations' ); ?></p>
		</div>
		<div class="rlan-grid">
			<?php // "Add element": first, a block the size of a tile; it opens views/add-modal.php. ?>
			<div class="rlan-add">
				<button type="button" class="rlan-add__toggle" id="rlan-add" aria-haspopup="dialog" aria-controls="rlan-add-modal">
					<span class="dashicons dashicons-plus-alt2 rlan-add__plus" aria-hidden="true"></span>
					<span class="rlan-add__label"><?php esc_html_e( 'Add element', 'relevant-animations' ); ?></span>
				</button>
			</div>
			<ul class="rlan-tiles" id="rlan-tiles" aria-label="<?php esc_attr_e( 'Elements', 'relevant-animations' ); ?>"></ul>
		</div>
	</div>
</div>
