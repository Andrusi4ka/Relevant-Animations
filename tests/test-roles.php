<?php
/**
 * Access by role (Relevant_Animations_Roles) and its page, Animations →
 * Settings (Relevant_Animations_Roles_Page).
 */

class Test_Relevant_Animations_Roles extends Relevant_Animations_TestCase {

	public function test_administrators_always_have_access() {
		$this->log_in( 'administrator' );
		$this->assertTrue( current_user_can( Relevant_Animations_Roles::ACCESS ) );
		$this->assertTrue( Relevant_Animations_Roles::is_full( 'administrator' ) );
	}

	public function test_other_roles_only_when_given_it() {
		$this->log_in( 'editor' );
		$this->assertFalse( current_user_can( Relevant_Animations_Roles::ACCESS ) );

		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$this->assertTrue( current_user_can( Relevant_Animations_Roles::ACCESS ) );

		delete_option( Relevant_Animations_Roles::OPTION );
		$this->assertFalse( current_user_can( Relevant_Animations_Roles::ACCESS ) );
	}

	public function test_access_is_never_written_into_the_roles() {
		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$this->assertFalse( get_role( 'editor' )->has_cap( Relevant_Animations_Roles::ACCESS ) );
		$this->assertFalse( get_role( 'administrator' )->has_cap( Relevant_Animations_Roles::ACCESS ) );
	}

	public function test_only_known_roles_that_do_not_manage_the_site_are_kept() {
		$posted = array( 'editor', 'author', 'editor', 'administrator', 'no-such-role', array( 'x' ), '<b>' );
		$this->assertSame( array( 'editor', 'author' ), Relevant_Animations_Roles::sanitize( $posted ) );
		$this->assertSame( array(), Relevant_Animations_Roles::sanitize( 'editor' ) );
	}

	public function test_the_page_is_for_site_managers() {
		$this->log_in( 'editor' );
		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$this->assertSame( '', $this->printed( array( 'Relevant_Animations_Roles_Page', 'render' ) ) );

		$this->log_in( 'administrator' );
		$html = $this->printed( array( 'Relevant_Animations_Roles_Page', 'render' ) );
		$this->assertStringContainsString( 'action="options.php" data-relevant-animations-unsaved', $html );
		$this->assertStringContainsString( "name='option_page' value='relevant_animations_settings'", $html );
		$this->assertMatchesRegularExpression( '#name="relevant_animations_roles\[\]" value="editor"\s+checked#', $html );
		// Administrators: shown on, never sent.
		$this->assertStringContainsString( 'id="rlan-role-administrator" checked disabled', $html );
		$this->assertStringNotContainsString( 'value="administrator"', $html );
	}

	public function test_the_setting_is_saved_through_its_sanitizer() {
		Relevant_Animations_Roles_Page::register();
		update_option( Relevant_Animations_Roles::OPTION, array( 'author', 'administrator', 'nobody' ) );
		$this->assertSame( array( 'author' ), get_option( Relevant_Animations_Roles::OPTION ) );
		// Not in the REST API.
		$this->assertFalse( get_registered_settings()[ Relevant_Animations_Roles::OPTION ]['show_in_rest'] );
	}
}
