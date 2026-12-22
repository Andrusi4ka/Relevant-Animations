<?php
/**
 * A rule's form, Elements: which elements of the site.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The rule.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<h2><?php esc_html_e( 'Elements', 'relevant-animations' ); ?></h2>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><label for="rlan-selector"><?php esc_html_e( 'Selector', 'relevant-animations' ); ?></label></th>
		<td>
			<input type="text" class="regular-text code" id="rlan-selector" name="<?php echo esc_attr( Relevant_Animations_Fields::name( 'selector' ) ); ?>" value="<?php echo esc_attr( $rule['selector'] ); ?>" maxlength="<?php echo (int) Relevant_Animations_Sanitize::SELECTOR_MAX; ?>" placeholder=".hero-title" required spellcheck="false" autocomplete="off" aria-describedby="rlan-selector-help">
			<button type="button" class="button" id="rlan-pick"><?php esc_html_e( 'Pick on the page', 'relevant-animations' ); ?></button>
			<p class="rlan-field-error" id="rlan-selector-error" role="alert" hidden></p>
			<p class="description" id="rlan-selector-help"><?php esc_html_e( 'A CSS selector: a class (.hero-title), an id (#about), a tag (h2), or a mix (.services .card). Several, separated by commas.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="rlan-type"><?php esc_html_e( 'Element type', 'relevant-animations' ); ?></label></th>
		<td><?php echo Relevant_Animations_Fields::select( 'type', Relevant_Animations_Schema::types(), $rule['type'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the field. ?></td>
	</tr>
	<tr>
		<th scope="row"><?php esc_html_e( 'Children', 'relevant-animations' ); ?></th>
		<td>
			<?php echo Relevant_Animations_Fields::checkbox( 'children', $rule['children'], __( 'Animate what is inside the element, one after another, instead of the element itself', 'relevant-animations' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the field. ?>
			<p class="description"><?php esc_html_e( 'For a row of cards or a list: the selector picks the row, its cards come in one by one.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="rlan-theme"><?php esc_html_e( 'When the theme animates it too', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Fields::select( 'theme', Relevant_Animations_Schema::themes(), $rule['theme'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the field. ?>
			<p class="description"><?php esc_html_e( 'Woodmart and WPBakery have animations of their own. Two at once make an element blink or jump. “Skip those elements” leaves to them the elements they animate, or whose parent they animate. To have this animation instead, set Animation to None in that element’s settings in Woodmart or WPBakery.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><label for="rlan-title"><?php esc_html_e( 'Name', 'relevant-animations' ); ?></label></th>
		<td>
			<input type="text" class="regular-text" id="rlan-title" name="<?php echo esc_attr( Relevant_Animations_Fields::name( 'title' ) ); ?>" value="<?php echo esc_attr( $rule['title'] ); ?>" maxlength="100">
			<p class="description"><?php esc_html_e( 'Optional, for the list of animations only.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
</table>
