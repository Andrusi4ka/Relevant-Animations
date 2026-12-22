<?php
/**
 * The window for picking an element by a click: a page of the site in an
 * iframe (Relevant_Animations_Picker), driven by assets/js/picker-modal.js.
 * Outside the rule's form: nothing here is saved, only "Use this" puts the
 * selector into the form.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<dialog class="rlan-picker" id="rlan-picker" aria-labelledby="rlan-picker-title">
	<div class="rlan-picker__head">
		<h2 class="rlan-picker__title" id="rlan-picker-title"><?php esc_html_e( 'Pick an element', 'relevant-animations' ); ?></h2>
		<label class="rlan-picker__page">
			<span><?php esc_html_e( 'Page', 'relevant-animations' ); ?></span>
			<select id="rlan-picker-page"></select>
		</label>
		<button type="button" class="button-link rlan-picker__close" id="rlan-picker-close" aria-label="<?php esc_attr_e( 'Close', 'relevant-animations' ); ?>">&times;</button>
	</div>
	<iframe class="rlan-picker__frame" id="rlan-picker-frame" title="<?php esc_attr_e( 'A page of the site', 'relevant-animations' ); ?>"></iframe>
	<div class="rlan-picker__foot">
		<input type="text" class="regular-text code rlan-picker__selector" id="rlan-picker-selector" spellcheck="false" autocomplete="off" aria-label="<?php esc_attr_e( 'Selector', 'relevant-animations' ); ?>">
		<fieldset class="rlan-picker__mode">
			<legend class="screen-reader-text"><?php esc_html_e( 'Which elements', 'relevant-animations' ); ?></legend>
			<label><input type="radio" name="rlan-picker-mode" value="all" checked> <?php esc_html_e( 'All like it', 'relevant-animations' ); ?></label>
			<label><input type="radio" name="rlan-picker-mode" value="one"> <?php esc_html_e( 'Only this one', 'relevant-animations' ); ?></label>
		</fieldset>
		<span class="rlan-picker__count" id="rlan-picker-count" aria-live="polite"></span>
		<span class="rlan-picker__buttons">
			<button type="button" class="button" id="rlan-picker-try" disabled><?php esc_html_e( 'Try here', 'relevant-animations' ); ?></button>
			<button type="button" class="button button-primary" id="rlan-picker-use" disabled><?php esc_html_e( 'Use this', 'relevant-animations' ); ?></button>
		</span>
		<p class="rlan-picker__theme" id="rlan-picker-theme" role="status" hidden></p>
	</div>
</dialog>
