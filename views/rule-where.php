<?php
/**
 * Section Where: the pages and the devices it plays on.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The element.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields escape their values.
?>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Pages', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<label class="rlan-row__label screen-reader-text" for="rlan-pages"><?php esc_html_e( 'Pages', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Pages_Field::render( $rule['pages'] ); ?>
			<p class="description"><?php esc_html_e( 'All of the site: every page, post and archive. Or only the pages ticked.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Devices', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::devices( $rule['devices'] ); ?>
			<p class="rlan-field-error" id="rlan-devices-error" role="alert" hidden></p>
			<p class="description"><?php esc_html_e( 'By the width of the window: phones up to 767 px, tablets up to 1024 px.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
