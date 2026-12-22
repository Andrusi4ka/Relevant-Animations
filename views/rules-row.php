<?php
/**
 * One rule in the list of rules.
 *
 * @package Relevant_Animations
 *
 * @var string $id   Rule id.
 * @var array  $rule The rule.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_animations = Relevant_Animations_Schema::animations( $rule['type'] );
$rlan_triggers   = Relevant_Animations_Schema::triggers();
$rlan_types      = Relevant_Animations_Schema::types();
$rlan_edit       = Relevant_Animations_Rules_Page::edit_url( $id );
?>
<tr class="<?php echo $rule['enabled'] ? 'is-on' : 'is-off'; ?>">
	<td>
		<strong><a class="row-title" href="<?php echo esc_url( $rlan_edit ); ?>"><?php echo esc_html( '' !== $rule['title'] ? $rule['title'] : $rlan_types[ $rule['type'] ] ); ?></a></strong>
		<?php if ( '' !== $rule['selector'] ) : ?>
			<code class="rlan-rules__selector"><?php echo esc_html( $rule['selector'] ); ?></code>
		<?php else : ?>
			<span class="rlan-rules__warn"><?php esc_html_e( 'No selector', 'relevant-animations' ); ?></span>
		<?php endif; ?>
		<div class="row-actions">
			<span class="edit"><a href="<?php echo esc_url( $rlan_edit ); ?>"><?php esc_html_e( 'Edit', 'relevant-animations' ); ?></a> | </span>
			<span class="trash"><a class="rlan-delete" href="<?php echo esc_url( Relevant_Animations_Actions::url( Relevant_Animations_Actions::DELETE, $id ) ); ?>"><?php esc_html_e( 'Delete', 'relevant-animations' ); ?></a></span>
		</div>
	</td>
	<td><?php echo esc_html( $rlan_animations[ $rule['animation'] ] ); ?></td>
	<td><?php echo esc_html( $rlan_triggers[ $rule['trigger'] ] ); ?></td>
	<td><?php echo esc_html( Relevant_Animations_Pages_Field::summary( $rule['pages'] ) ); ?></td>
	<td class="rlan-rules__state">
		<a class="rlan-switch" role="switch" aria-checked="<?php echo $rule['enabled'] ? 'true' : 'false'; ?>" href="<?php echo esc_url( Relevant_Animations_Actions::url( Relevant_Animations_Actions::TURN, $id ) ); ?>">
			<span class="screen-reader-text"><?php echo esc_html( $rule['enabled'] ? __( 'On: turn it off', 'relevant-animations' ) : __( 'Off: turn it on', 'relevant-animations' ) ); ?></span>
		</a>
	</td>
</tr>
