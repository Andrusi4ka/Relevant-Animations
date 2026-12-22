<?php
/**
 * "What's new" window.
 *
 * @package Relevant_Animations
 *
 * @var array $entries version => items.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="rlan-news" role="dialog" aria-modal="true" aria-labelledby="rlan-news-title" hidden>
	<div class="rlan-news__backdrop"></div>
	<div class="rlan-news__box">
		<div class="rlan-news__head">
			<h2 class="rlan-news__title" id="rlan-news-title">
				<?php
				/* translators: %s: plugin version. */
				echo esc_html( sprintf( __( 'What\'s new in Relevant Animations %s', 'relevant-animations' ), RELEVANT_ANIMATIONS_VERSION ) );
				?>
			</h2>
			<button type="button" class="rlan-news__close" aria-label="<?php esc_attr_e( 'Close', 'relevant-animations' ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
			</button>
		</div>
		<div class="rlan-news__body">
			<?php foreach ( $entries as $rlan_version => $rlan_items ) : ?>
				<?php if ( count( $entries ) > 1 ) : ?>
					<h3 class="rlan-news__version"><?php echo esc_html( $rlan_version ); ?></h3>
				<?php endif; ?>
				<ul class="rlan-news__list">
					<?php foreach ( $rlan_items as $rlan_item ) : ?>
						<li><?php echo esc_html( $rlan_item ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
		<div class="rlan-news__foot">
			<a href="<?php echo esc_url( RELEVANT_ANIMATIONS_REPOSITORY . 'releases' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'All releases', 'relevant-animations' ); ?></a>
			<button type="button" class="button button-primary rlan-news__done"><?php esc_html_e( 'Got it', 'relevant-animations' ); ?></button>
		</div>
	</div>
</div>
