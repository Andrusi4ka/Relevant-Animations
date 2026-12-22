<?php
/**
 * Animations → Rules: the site's animations.
 *
 * @package Relevant_Animations
 *
 * @var array      $rules  id => rule.
 * @var array|null $notice [ type, text ] after an action.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap rlan-rules">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Animations', 'relevant-animations' ); ?></h1>
	<a href="<?php echo esc_url( Relevant_Animations_Rules_Page::edit_url( 'new' ) ); ?>" class="page-title-action"><?php esc_html_e( 'Add animation', 'relevant-animations' ); ?></a>
	<hr class="wp-header-end">
	<?php relevant_animations_view( 'notice', array( 'notice' => $notice ) ); ?>
	<p class="description"><?php esc_html_e( 'A rule picks elements of the site by a selector, class or tag and gives them an animation: one for text, images or blocks.', 'relevant-animations' ); ?></p>
	<?php if ( ! $rules ) : ?>
		<div class="rlan-rules__empty">
			<p><?php esc_html_e( 'No animations yet.', 'relevant-animations' ); ?></p>
			<p><a href="<?php echo esc_url( Relevant_Animations_Rules_Page::edit_url( 'new' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Add the first animation', 'relevant-animations' ); ?></a></p>
		</div>
	<?php else : ?>
		<table class="widefat striped rlan-rules__table">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Elements', 'relevant-animations' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Animation', 'relevant-animations' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Starts', 'relevant-animations' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Where', 'relevant-animations' ); ?></th>
					<th scope="col" class="rlan-rules__state"><?php esc_html_e( 'On', 'relevant-animations' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rules as $rlan_id => $rlan_rule ) : ?>
					<?php relevant_animations_view( 'rules-row', array( 'id' => $rlan_id, 'rule' => $rlan_rule ) ); ?>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
