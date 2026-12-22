<?php
/**
 * The plugin's menu (Relevant_Animations_Menu): Animations → Rules for the
 * roles with access, Settings for site managers only.
 */

class Test_Relevant_Animations_Menu extends Relevant_Animations_TestCase {

	public function tear_down() {
		global $menu, $submenu, $_wp_submenu_nopriv, $_registered_pages;
		$menu               = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$submenu            = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$_wp_submenu_nopriv = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$_registered_pages  = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		set_current_screen( 'front' );
		parent::tear_down();
	}

	/**
	 * The menu as WordPress builds it for the current user.
	 *
	 * @return array Slugs of the items under Animations.
	 */
	private function items() {
		global $submenu;
		set_current_screen( 'dashboard' );
		Relevant_Animations_Menu::menu();
		Relevant_Animations_Roles_Page::menu();
		return wp_list_pluck( isset( $submenu[ Relevant_Animations_Menu::SLUG ] ) ? $submenu[ Relevant_Animations_Menu::SLUG ] : array(), 2 );
	}

	public function test_administrators_see_rules_and_settings() {
		$this->log_in( 'administrator' );
		$this->assertSame( array( Relevant_Animations_Menu::SLUG, Relevant_Animations_Roles_Page::PAGE ), array_values( $this->items() ) );
	}

	public function test_a_role_with_access_sees_rules_only() {
		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$this->log_in( 'editor' );
		$this->assertSame( array( Relevant_Animations_Menu::SLUG ), array_values( $this->items() ) );
	}

	public function test_the_rules_page_is_for_the_roles_with_access() {
		$this->log_in( 'editor' );
		$this->assertSame( '', $this->printed( array( 'Relevant_Animations_Menu', 'render' ) ) );

		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$html = $this->printed( array( 'Relevant_Animations_Menu', 'render' ) );
		$this->assertStringContainsString( 'rlan-rules__empty', $html );
	}

	public function test_the_menu_icon_is_an_svg() {
		$icon = Relevant_Animations_Menu::icon();
		$this->assertStringStartsWith( 'data:image/svg+xml;base64,', $icon );
		$svg = base64_decode( substr( $icon, strlen( 'data:image/svg+xml;base64,' ) ), true );
		$this->assertStringStartsWith( '<svg', $svg );
		// Repainted by WordPress in the admin colors: no styles or classes of its own.
		$this->assertStringNotContainsString( '<style', $svg );
		$this->assertStringNotContainsString( 'class=', $svg );
	}
}
