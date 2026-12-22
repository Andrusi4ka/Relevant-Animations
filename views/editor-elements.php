<?php
/**
 * The editor's Elements box (as Relevant Slider's Slides): the tiles, drawn
 * by assets/js/editor.js, and "Add element" with its three types. With no
 * element yet, a word on what one is and a bigger "Add element".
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
		<ul class="rlan-tiles" id="rlan-tiles" aria-label="<?php esc_attr_e( 'Elements', 'relevant-animations' ); ?>"></ul>
		<div class="rlan-add">
			<button type="button" class="button button-primary rlan-add__toggle" id="rlan-add" aria-expanded="false" aria-controls="rlan-add-menu">
				<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
				<?php esc_html_e( 'Add element', 'relevant-animations' ); ?>
			</button>
			<div class="rlan-add__menu" id="rlan-add-menu" role="group" aria-label="<?php esc_attr_e( 'Element type', 'relevant-animations' ); ?>" hidden>
				<?php foreach ( Relevant_Animations_Schema::types() as $rlan_type => $rlan_name ) : ?>
					<button type="button" class="button rlan-add__type" data-type="<?php echo esc_attr( $rlan_type ); ?>">
						<span class="dashicons <?php echo esc_attr( Relevant_Animations_Rules_Page::ICONS[ $rlan_type ] ); ?>" aria-hidden="true"></span>
						<?php echo esc_html( $rlan_name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
