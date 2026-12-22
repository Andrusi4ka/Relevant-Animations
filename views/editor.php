<?php
/**
 * Animations → Elements: the editor (Relevant_Animations_Rules_Page), laid
 * out as Relevant Slider's. Elements: a tile for each one, and "Add
 * element". Element settings (views/editor-settings.php): the chosen
 * one's fields, in sections, and the preview.
 * Beside them the Save box; "Update" sends all the elements at once.
 *
 * @package Relevant_Animations
 *
 * @var array      $rules  id => rule, as saved.
 * @var array      $rule   A new element's fields, shown until one is chosen.
 * @var array|null $notice [ type, text ] after "Update".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap rlan-edit">
	<h1><?php esc_html_e( 'Animations', 'relevant-animations' ); ?></h1>
	<?php relevant_animations_view( 'notice', array( 'notice' => $notice ) ); ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="rlan-edit__form" data-relevant-animations-unsaved novalidate>
		<input type="hidden" name="action" value="<?php echo esc_attr( Relevant_Animations_Actions::SAVE ); ?>">
		<?php wp_nonce_field( Relevant_Animations_Actions::SAVE ); ?>
		<?php // All the elements, written by editor.js as the form is sent. It checks them (novalidate: a field may be in a closed section). ?>
		<input type="hidden" name="rules" id="rlan-rules-data" value="">
		<div class="rlan-edit__columns">
			<div class="rlan-edit__main">
				<?php relevant_animations_view( 'editor-elements', array( 'count' => count( $rules ) ) ); ?>
				<div class="postbox rlan-box" id="rlan-settings">
					<div class="postbox-header"><h2 class="hndle"><?php esc_html_e( 'Element settings', 'relevant-animations' ); ?></h2></div>
					<div class="inside">
						<p class="rlan-box__empty" id="rlan-settings-empty"><?php esc_html_e( 'Add an element above, or choose one, to set up its animation.', 'relevant-animations' ); ?></p>
						<?php relevant_animations_view( 'editor-settings', array( 'rule' => $rule ) ); ?>
					</div>
				</div>
			</div>
			<div class="rlan-edit__side">
				<?php relevant_animations_view( 'rule-save', array( 'rules' => $rules ) ); ?>
			</div>
		</div>
	</form>
	<?php relevant_animations_view( 'picker-modal' ); ?>
	<?php relevant_animations_view( 'add-modal' ); ?>
</div>
