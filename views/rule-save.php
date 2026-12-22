<?php
/**
 * The editor's side column, its Save box (as WordPress's Publish box in
 * Relevant Slider): how many elements and how many are on (assets/js/
 * editor.js keeps it as they change), when they were last saved, Update.
 *
 * @package Relevant_Animations
 *
 * @var array $rules id => rule, as saved.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_on    = count( array_filter( wp_list_pluck( $rules, 'enabled' ) ) );
$rlan_last  = $rules ? max( wp_list_pluck( $rules, 'saved' ) ) : 0;
$rlan_saved = $rlan_last ? wp_date( get_option( 'date_format' ) . ', ' . get_option( 'time_format' ), $rlan_last ) : '';
?>
<div class="postbox rlan-save" id="rlan-save">
	<div class="postbox-header">
		<h2 class="hndle"><?php esc_html_e( 'Save', 'relevant-animations' ); ?></h2>
		<div class="handle-actions">
			<button type="button" class="handlediv" aria-expanded="true" aria-controls="rlan-save-inside">
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle panel: Save', 'relevant-animations' ); ?></span>
				<span class="toggle-indicator" aria-hidden="true"></span>
			</button>
		</div>
	</div>
	<div class="inside" id="rlan-save-inside">
		<div class="rlan-save__rows">
			<div class="rlan-save__row">
				<span class="dashicons dashicons-admin-generic" aria-hidden="true"></span>
				<strong id="rlan-save-count"><?php echo esc_html( sprintf( Relevant_Animations_Rules_Page::count( count( $rules ) ), count( $rules ), $rlan_on ) ); ?></strong>
			</div>
			<?php if ( $rlan_saved ) : ?>
				<div class="rlan-save__row">
					<span class="dashicons dashicons-calendar-alt" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Saved:', 'relevant-animations' ); ?> <strong><?php echo esc_html( $rlan_saved ); ?></strong></span>
				</div>
			<?php endif; ?>
		</div>
		<div class="rlan-save__actions">
			<?php submit_button( __( 'Update', 'relevant-animations' ), 'primary large', 'submit', false ); ?>
		</div>
	</div>
</div>
