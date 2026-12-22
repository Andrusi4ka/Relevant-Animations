<?php
/**
 * Dashboard notice that opens the "What's new" window.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="notice notice-info is-dismissible rlan-news-notice">
	<p>
		<?php
		/* translators: %s: plugin version. */
		echo esc_html( sprintf( __( 'Relevant Animations has been updated to %s.', 'relevant-animations' ), RELEVANT_ANIMATIONS_VERSION ) );
		?>
		<button type="button" class="button-link rlan-news-open"><?php esc_html_e( 'See what\'s new', 'relevant-animations' ); ?></button>
	</p>
</div>
