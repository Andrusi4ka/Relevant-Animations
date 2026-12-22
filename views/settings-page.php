<?php
/**
 * Animations → Settings: the roles with access.
 *
 * @package Relevant_Animations
 *
 * @var array    $roles   wp_roles()->roles.
 * @var string[] $allowed Roles with access.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap rlan-settings">
	<h1><?php esc_html_e( 'Relevant Animations settings', 'relevant-animations' ); ?></h1>
	<?php settings_errors(); ?>
	<form method="post" action="options.php" data-relevant-animations-unsaved>
		<?php settings_fields( Relevant_Animations_Roles_Page::GROUP ); ?>
		<h2><?php esc_html_e( 'Access', 'relevant-animations' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Roles that may add and change the animations. Administrators always have access, and only they open this page.', 'relevant-animations' ); ?></p>
		<table class="widefat striped rlan-settings__roles">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Role', 'relevant-animations' ); ?></th>
					<th scope="col" class="rlan-settings__check"><?php esc_html_e( 'Access', 'relevant-animations' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $roles as $rlan_role => $rlan_data ) : ?>
					<?php
					$rlan_full = Relevant_Animations_Roles::is_full( $rlan_role );
					$rlan_id   = 'rlan-role-' . $rlan_role;
					?>
					<tr>
						<th scope="row">
							<label for="<?php echo esc_attr( $rlan_id ); ?>"><?php echo esc_html( translate_user_role( $rlan_data['name'] ) ); ?></label>
							<?php if ( $rlan_full ) : ?>
								<span class="rlan-settings__always"><?php esc_html_e( 'always', 'relevant-animations' ); ?></span>
							<?php endif; ?>
						</th>
						<td class="rlan-settings__check">
							<?php if ( $rlan_full ) : ?>
								<input type="checkbox" id="<?php echo esc_attr( $rlan_id ); ?>" checked disabled>
							<?php else : ?>
								<input type="checkbox" id="<?php echo esc_attr( $rlan_id ); ?>" name="<?php echo esc_attr( Relevant_Animations_Roles::OPTION ); ?>[]" value="<?php echo esc_attr( $rlan_role ); ?>" <?php checked( in_array( $rlan_role, $allowed, true ) ); ?>>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php submit_button( __( 'Save Changes', 'relevant-animations' ) ); ?>
	</form>
</div>
