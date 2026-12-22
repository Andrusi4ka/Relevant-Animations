<?php
/**
 * Section Element: its name, the devices it plays on (none: off), which
 * elements of the site, what of them animates, and what to do where the theme animates
 * them too. Its type is chosen as it is added (views/add-modal.php).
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
<div class="rlan-card rlan-card--name">
	<div class="rlan-row">
		<label class="rlan-row__label" for="rlan-title"><?php esc_html_e( 'Name', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<input type="text" id="rlan-title" name="<?php echo esc_attr( Relevant_Animations_Fields::name( 'title' ) ); ?>" value="<?php echo esc_attr( $rule['title'] ); ?>" maxlength="100">
			<p class="description"><?php esc_html_e( 'Optional, for its tile only.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Plays on', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::devices( $rule['devices'] ); ?>
			<p class="description"><?php esc_html_e( 'Turn it on or off for each device, by the width of the window: phones up to 767 px, tablets up to 1024 px. Off on all three: it does not play.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Which elements', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<label class="rlan-row__label" for="rlan-selector"><?php esc_html_e( 'Selector', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<div class="rlan-selector">
				<input type="text" class="code" id="rlan-selector" name="<?php echo esc_attr( Relevant_Animations_Fields::name( 'selector' ) ); ?>" value="<?php echo esc_attr( $rule['selector'] ); ?>" maxlength="<?php echo (int) Relevant_Animations_Sanitize::SELECTOR_MAX; ?>" placeholder=".hero-title" spellcheck="false" autocomplete="off" aria-describedby="rlan-selector-help">
				<button type="button" class="button" id="rlan-pick"><?php esc_html_e( 'Pick on the page', 'relevant-animations' ); ?></button>
			</div>
			<p class="rlan-field-error" id="rlan-selector-error" role="alert" hidden></p>
			<p class="description" id="rlan-selector-help"><?php esc_html_e( 'A CSS selector: a class (.hero-title), an id (#about), a tag (h2), or a mix (.services .card). Several, separated by commas.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Inside the element', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::toggle( 'children', $rule['children'], __( 'Animate what is inside the element, one after another, instead of the element itself', 'relevant-animations' ) ); ?>
			<p class="description"><?php esc_html_e( 'For a row of cards or a list: the selector picks the row, its cards come in one by one.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
<div class="rlan-card">
	<h3 class="rlan-card__title"><?php esc_html_e( 'Theme animations', 'relevant-animations' ); ?></h3>
	<div class="rlan-row">
		<label class="rlan-row__label" for="rlan-theme"><?php esc_html_e( 'When the theme animates it too', 'relevant-animations' ); ?></label>
		<div class="rlan-row__field">
			<?php echo Relevant_Animations_Fields::select( 'theme', Relevant_Animations_Schema::themes(), $rule['theme'] ); ?>
			<p class="description"><?php esc_html_e( 'Woodmart and WPBakery have animations of their own. Two at once make an element blink or jump. “Skip those elements” leaves to them the elements they animate, or whose parent they animate. To have this animation instead, set Animation to None in that element’s settings in Woodmart or WPBakery.', 'relevant-animations' ); ?></p>
		</div>
	</div>
</div>
