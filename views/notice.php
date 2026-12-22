<?php
/**
 * The notice after an action (Relevant_Animations_Rules_Page::notices()).
 *
 * @package Relevant_Animations
 *
 * @var array|null $notice [ type, text ].
 */

if ( ! defined( 'ABSPATH' ) || ! $notice ) {
	return;
}
?>
<div class="notice notice-<?php echo esc_attr( $notice[0] ); ?> is-dismissible"><p><?php echo esc_html( $notice[1] ); ?></p></div>
