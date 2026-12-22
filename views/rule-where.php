<?php
/**
 * Section Where: the pages it plays on (its devices: section Element).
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
