<?php
/**
 * uninstall.php: everything the plugin stored goes, other plugins' options
 * and the roles stay, nothing is left in the global scope.
 */

class Test_Relevant_Animations_Uninstall extends Relevant_Animations_TestCase {

	public function test_uninstall_removes_everything_and_leaves_nothing_global() {
		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		update_option( Relevant_Animations_Whats_New::OPTION_VERSION, '1.0.0' );
		update_option( Relevant_Animations_Whats_New::OPTION_FROM, '0.9.0' );
		update_option( 'relevant_animations_rules', array( array( 'selector' => 'h2' ) ) );
		set_transient( 'relevant_animations_test', 1, HOUR_IN_SECONDS );
		update_site_option( 'external_updates-relevant-animations', 'x' );
		update_option( 'relevant_animations_other_plugin', 'kept?' );
		update_option( 'wp_swiper_version', '3.13.1' );
		update_user_meta( self::factory()->user->create(), Relevant_Animations_Whats_New::META_SEEN, '1.0.0' );
		$before = array_keys( $GLOBALS );

		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'relevant-animations/relevant-animations.php' );
		}
		include RELEVANT_ANIMATIONS_DIR . 'uninstall.php';

		foreach ( array( Relevant_Animations_Roles::OPTION, Relevant_Animations_Whats_New::OPTION_VERSION, Relevant_Animations_Whats_New::OPTION_FROM, 'relevant_animations_rules', 'relevant_animations_other_plugin' ) as $option ) {
			$this->assertFalse( get_option( $option ), $option );
		}
		$this->assertFalse( get_transient( 'relevant_animations_test' ) );
		$this->assertFalse( get_site_option( 'external_updates-relevant-animations' ) );
		$this->assertSame( array(), get_users( array( 'meta_key' => Relevant_Animations_Whats_New::META_SEEN ) ) );
		// Not ours.
		$this->assertSame( '3.13.1', get_option( 'wp_swiper_version' ) );
		// The roles were never changed.
		$this->assertFalse( get_role( 'editor' )->has_cap( Relevant_Animations_Roles::ACCESS ) );
		$this->assertSame( array(), array_diff( array_keys( $GLOBALS ), $before ) );
	}
}
