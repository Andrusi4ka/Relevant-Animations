<?php
/**
 * A rule's form, Where: pages, devices, on or off.
 *
 * @package Relevant_Animations
 *
 * @var array $rule The rule.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the fields escape their values.
?>
<h2><?php esc_html_e( 'Where', 'relevant-animations' ); ?></h2>
<table class="form-table" role="presentation">
	<tr>
		<th scope="row"><label for="rlan-pages"><?php esc_html_e( 'Pages', 'relevant-animations' ); ?></label></th>
		<td>
			<?php echo Relevant_Animations_Pages_Field::render( $rule['pages'] ); ?>
			<p class="description"><?php esc_html_e( 'All of the site: every page, post and archive. Or only the pages ticked.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><?php esc_html_e( 'Devices', 'relevant-animations' ); ?></th>
		<td>
			<?php echo Relevant_Animations_Fields::devices( $rule['devices'] ); ?>
			<p class="rlan-field-error" id="rlan-devices-error" role="alert" hidden></p>
			<p class="description"><?php esc_html_e( 'By the width of the window: phones up to 767 px, tablets up to 1024 px.', 'relevant-animations' ); ?></p>
		</td>
	</tr>
	<tr>
		<th scope="row"><?php esc_html_e( 'On', 'relevant-animations' ); ?></th>
		<td><?php echo Relevant_Animations_Fields::checkbox( 'enabled', $rule['enabled'], __( 'The animation plays on the site', 'relevant-animations' ) ); ?></td>
	</tr>
</table>
