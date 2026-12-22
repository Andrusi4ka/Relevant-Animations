<?php
/**
 * A rule's form: new (id '') or saved.
 *
 * @package Relevant_Animations
 *
 * @var string     $id     Rule id, '' for a new one.
 * @var array      $rule   The rule.
 * @var array|null $notice [ type, text ] after an action.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_list = admin_url( 'admin.php?page=' . Relevant_Animations_Menu::SLUG );
?>
<div class="wrap rlan-edit">
	<h1><?php echo esc_html( '' === $id ? __( 'Add animation', 'relevant-animations' ) : __( 'Edit animation', 'relevant-animations' ) ); ?></h1>
	<p><a href="<?php echo esc_url( $rlan_list ); ?>">&larr; <?php esc_html_e( 'All animations', 'relevant-animations' ); ?></a></p>
	<?php relevant_animations_view( 'notice', array( 'notice' => $notice ) ); ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="rlan-edit__form" data-relevant-animations-unsaved>
		<input type="hidden" name="action" value="<?php echo esc_attr( Relevant_Animations_Actions::SAVE ); ?>">
		<input type="hidden" name="rule_id" value="<?php echo esc_attr( $id ); ?>">
		<?php wp_nonce_field( Relevant_Animations_Actions::SAVE ); ?>
		<?php
		foreach ( array( 'rule-elements', 'rule-animation', 'rule-preview', 'rule-start', 'rule-where' ) as $rlan_part ) {
			relevant_animations_view( $rlan_part, array( 'rule' => $rule ) );
		}
		?>
		<p class="submit">
			<?php submit_button( __( 'Save animation', 'relevant-animations' ), 'primary', 'submit', false ); ?>
			<a href="<?php echo esc_url( $rlan_list ); ?>" class="button"><?php esc_html_e( 'Cancel', 'relevant-animations' ); ?></a>
			<?php if ( '' !== $id ) : ?>
				<a class="rlan-delete rlan-edit__delete" href="<?php echo esc_url( Relevant_Animations_Actions::url( Relevant_Animations_Actions::DELETE, $id ) ); ?>"><?php esc_html_e( 'Delete', 'relevant-animations' ); ?></a>
			<?php endif; ?>
		</p>
	</form>
	<?php relevant_animations_view( 'picker-modal' ); ?>
</div>
