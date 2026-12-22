<?php
/**
 * The window "Add element" opens (assets/js/editor.js): a card for each
 * element type, with what its animations do. Outside the form: nothing
 * here is sent, the card chosen only adds a tile.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_about = array(
	'text'  => __( 'Headings and paragraphs: word by word, letter by letter, typed out, counted up…', 'relevant-animations' ),
	'image' => __( 'Pictures: zoom, a curtain, coming into focus, Ken Burns, parallax…', 'relevant-animations' ),
	'block' => __( 'Cards, sections, any box: rise, slide in, grow, flip…', 'relevant-animations' ),
);
?>
<dialog class="rlan-add-modal" id="rlan-add-modal" aria-labelledby="rlan-add-modal-title">
	<div class="rlan-add-modal__box">
		<div class="rlan-add-modal__head">
			<h2 class="rlan-add-modal__title" id="rlan-add-modal-title"><?php esc_html_e( 'Add element', 'relevant-animations' ); ?></h2>
			<button type="button" class="rlan-add-modal__close" id="rlan-add-modal-close" aria-label="<?php esc_attr_e( 'Close', 'relevant-animations' ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			</button>
		</div>
		<p class="rlan-add-modal__intro"><?php esc_html_e( 'What will it animate?', 'relevant-animations' ); ?></p>
		<div class="rlan-add-modal__types" role="group" aria-label="<?php esc_attr_e( 'Element type', 'relevant-animations' ); ?>">
			<?php foreach ( Relevant_Animations_Schema::types() as $rlan_type => $rlan_name ) : ?>
				<button type="button" class="rlan-add-modal__type" data-type="<?php echo esc_attr( $rlan_type ); ?>">
					<span class="rlan-add-modal__icon"><span class="dashicons <?php echo esc_attr( Relevant_Animations_Rules_Page::ICONS[ $rlan_type ] ); ?>" aria-hidden="true"></span></span>
					<span class="rlan-add-modal__name"><?php echo esc_html( $rlan_name ); ?></span>
					<span class="rlan-add-modal__about"><?php echo esc_html( isset( $rlan_about[ $rlan_type ] ) ? $rlan_about[ $rlan_type ] : '' ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</dialog>
