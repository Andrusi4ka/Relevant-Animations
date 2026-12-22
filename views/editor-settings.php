<?php
/**
 * The editor's Element settings (as Relevant Slider's): the menu of
 * sections (Relevant_Animations_Rules_Page::sections()) and the cards of
 * the one open (assets/js/sections.js), the preview beside them. One set of fields, filled with the element chosen (editor.js).
 *
 * @package Relevant_Animations
 *
 * @var array $rule A new element's fields, shown until one is chosen.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rlan_sections = Relevant_Animations_Rules_Page::sections();
?>
<div class="rlan-settings" id="rlan-settings-body" hidden>
	<?php echo Relevant_Animations_Fields::type( $rule['type'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the field. ?>
	<div class="rlan-settings__layout">
		<nav class="rlan-sections" aria-label="<?php esc_attr_e( 'Settings sections', 'relevant-animations' ); ?>">
			<?php foreach ( $rlan_sections as $rlan_key => $rlan_section ) : ?>
				<button type="button" class="rlan-sections__item" data-section="<?php echo esc_attr( $rlan_key ); ?>" aria-controls="rlan-section-<?php echo esc_attr( $rlan_key ); ?>" aria-pressed="false">
					<span class="dashicons <?php echo esc_attr( $rlan_section[1] ); ?>" aria-hidden="true"></span>
					<span class="rlan-sections__name"><?php echo esc_html( $rlan_section[0] ); ?></span>
					<span class="rlan-sections__problem" aria-hidden="true"></span>
				</button>
			<?php endforeach; ?>
		</nav>
		<div class="rlan-settings__cards">
			<?php foreach ( $rlan_sections as $rlan_key => $rlan_section ) : ?>
				<section class="rlan-section" id="rlan-section-<?php echo esc_attr( $rlan_key ); ?>" data-section="<?php echo esc_attr( $rlan_key ); ?>" aria-label="<?php echo esc_attr( $rlan_section[0] ); ?>" hidden>
					<?php relevant_animations_view( 'rule-' . $rlan_key, array( 'rule' => $rule ) ); ?>
				</section>
			<?php endforeach; ?>
		</div>
		<aside class="rlan-edit__preview"><?php relevant_animations_view( 'rule-preview' ); ?></aside>
	</div>
</div>
