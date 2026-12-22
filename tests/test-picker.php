<?php
/**
 * Picking an element by a click (Relevant_Animations_Picker): only for a
 * user with access and a good nonce; then the page has no rules, no admin
 * bar, and the picker's script. Nothing changes for anybody else.
 */

class Test_Relevant_Animations_Picker extends Relevant_Animations_TestCase {

	const HANDLES = array( 'animate', 'text', 'parallax', 'picker', 'picker-modal', 'preview' );

	public function tear_down() {
		$_GET = array();
		foreach ( self::HANDLES as $name ) {
			wp_dequeue_script( 'relevant-animations-' . $name );
			wp_deregister_script( 'relevant-animations-' . $name );
			wp_dequeue_style( 'relevant-animations-' . $name );
			wp_deregister_style( 'relevant-animations-' . $name );
		}
		wp_dequeue_style( 'relevant-animations-picker' );
		parent::tear_down();
	}

	private function open( $nonce ) {
		$this->go_to( add_query_arg( Relevant_Animations_Picker::PARAM, $nonce, home_url( '/' ) ) );
		$_GET[ Relevant_Animations_Picker::PARAM ] = $nonce;
	}

	public function test_only_a_user_with_access_and_a_good_nonce_picks() {
		$this->go_to( home_url( '/' ) );
		$this->assertFalse( Relevant_Animations_Picker::is_picking() );

		$this->log_in( 'administrator' );
		$this->open( 'wrong' );
		$this->assertFalse( Relevant_Animations_Picker::is_picking() );
		$this->open( wp_create_nonce( Relevant_Animations_Picker::NONCE ) );
		$this->assertTrue( Relevant_Animations_Picker::is_picking() );

		// Another user's nonce, or no access: no picking.
		$nonce = wp_create_nonce( Relevant_Animations_Picker::NONCE );
		$this->log_in( 'editor' );
		$this->open( $nonce );
		$this->assertFalse( Relevant_Animations_Picker::is_picking() );
		$this->open( wp_create_nonce( Relevant_Animations_Picker::NONCE ) );
		$this->assertFalse( Relevant_Animations_Picker::is_picking() );
	}

	public function test_a_picked_page_has_no_rules_and_no_admin_bar() {
		Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$this->log_in( 'administrator' );
		$this->go_to( home_url( '/' ) );
		$this->assertCount( 1, Relevant_Animations_Frontend::rules() );
		$this->assertTrue( Relevant_Animations_Picker::admin_bar( true ) );

		$this->open( wp_create_nonce( Relevant_Animations_Picker::NONCE ) );
		$this->assertSame( array(), Relevant_Animations_Frontend::rules() );
		$this->assertFalse( Relevant_Animations_Picker::admin_bar( true ) );
	}

	public function test_the_picker_script_only_while_picking() {
		$this->log_in( 'administrator' );
		$this->go_to( home_url( '/' ) );
		Relevant_Animations_Picker::enqueue();
		$this->assertFalse( wp_script_is( 'relevant-animations-picker' ) );

		$this->open( wp_create_nonce( Relevant_Animations_Picker::NONCE ) );
		Relevant_Animations_Picker::enqueue();
		$this->assertTrue( wp_script_is( 'relevant-animations-picker' ) );
		$this->assertTrue( wp_script_is( 'relevant-animations-animate' ) );
		$this->assertTrue( wp_style_is( 'relevant-animations-picker' ) );
		$before = implode( '', wp_scripts()->get_data( 'relevant-animations-picker', 'before' ) );
		$this->assertStringContainsString( '"admin":"' . str_replace( '/', '\\/', Relevant_Animations_Picker::origin( admin_url() ) ) . '"', $before );
	}

	public function test_the_origin_of_an_address() {
		$this->assertSame( 'https://example.org', Relevant_Animations_Picker::origin( 'https://example.org/wp-admin/' ) );
		$this->assertSame( 'http://localhost:8080', Relevant_Animations_Picker::origin( 'http://localhost:8080/site/' ) );
	}

	public function test_the_window_gets_a_nonce_that_picks() {
		$this->log_in( 'administrator' );
		$data = Relevant_Animations_Picker::modal_data();
		$this->assertSame( Relevant_Animations_Picker::PARAM, $data['param'] );
		$this->assertNotFalse( wp_verify_nonce( $data['nonce'], Relevant_Animations_Picker::NONCE ) );
		$this->assertSame( Relevant_Animations_Picker::origin( home_url() ), $data['site'] );
	}

	public function test_the_form_has_the_preview_and_the_picker() {
		$this->log_in( 'administrator' );
		$_GET = array();
		$html = $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
		$this->assertStringContainsString( 'id="rlan-preview"', $html );
		$this->assertStringContainsString( 'assets/images/preview.svg', $html );
		$this->assertStringContainsString( 'id="rlan-pick"', $html );
		$this->assertStringContainsString( '<dialog class="rlan-picker"', $html );
		// The window is not a part of the form: nothing of it is saved.
		$this->assertGreaterThan( strpos( $html, '</form>' ), strpos( $html, '<dialog' ) );
	}

	public function test_the_form_loads_the_preview_with_every_behaviour() {
		$this->log_in( 'administrator' );
		$_GET = array();
		Relevant_Animations_Rules_Page::enqueue( 'toplevel_page_' . Relevant_Animations_Menu::SLUG );
		foreach ( self::HANDLES as $name ) {
			$this->assertSame( in_array( $name, array( 'preview', 'picker-modal' ), true ), wp_script_is( 'relevant-animations-' . $name ), $name );
		}
		$data = Relevant_Animations_Preview::data();
		foreach ( Relevant_Animations_Schema::types() as $type => $label ) {
			$this->assertSame( array_keys( Relevant_Animations_Schema::animations( $type ) ), array_keys( $data['behaviours'][ $type ] ) );
		}
		$this->assertSame( 'scroll', $data['behaviours']['image']['parallax']['kind'] );
		$this->assertSame( 'letters', $data['behaviours']['text']['typewriter']['split'] );
		$this->assertSame( Relevant_Animations_Schema::EASINGS, $data['easings'] );
	}
}
