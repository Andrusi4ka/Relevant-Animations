<?php
/**
 * What the editor sends (Relevant_Animations_Actions): all its elements as
 * JSON, only with the nonce and access, and back with a notice.
 */

class Test_Relevant_Animations_Actions extends Relevant_Animations_TestCase {

	public function set_up() {
		parent::set_up();
		// The redirect at the end: caught instead of leaving.
		add_filter(
			'wp_redirect',
			function ( $location ) {
				throw new Exception( 'redirect:' . $location );
			}
		);
	}

	public function tear_down() {
		$_POST    = array();
		$_GET     = array();
		$_REQUEST = array();
		parent::tear_down();
	}

	/**
	 * Run an action; the redirect it ends with.
	 *
	 * @param callable $action Of Relevant_Animations_Actions.
	 * @return string
	 */
	private function run_action( $action ) {
		try {
			call_user_func( $action );
		} catch ( Exception $redirect ) {
			return $redirect->getMessage();
		}
		$this->fail( 'No redirect.' );
	}

	/**
	 * Send the editor's list.
	 *
	 * @param mixed $rules The elements (each with its id, or none), or a raw string.
	 */
	private function post_rules( $rules ) {
		$_POST = array(
			'rules'    => wp_slash( is_string( $rules ) ? $rules : wp_json_encode( $rules ) ),
			'_wpnonce' => wp_create_nonce( Relevant_Animations_Actions::SAVE ),
		);
		$_REQUEST = $_POST;
	}

	private function save() {
		return $this->run_action( array( 'Relevant_Animations_Actions', 'save' ) );
	}

	public function test_all_the_elements_are_saved_in_their_order() {
		$this->log_in( 'administrator' );
		$old  = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$gone = Relevant_Animations_Rules::save( '', $this->rule( 'h3' ) );
		$this->post_rules(
			array(
				array( 'id' => '' ) + $this->rule( '.hero h1' ),
				array( 'id' => $old, 'title' => 'It\'s "mine"' ) + $this->rule( 'h2' ),
			)
		);
		$to = $this->save();
		$this->assertStringContainsString( 'page=relevant-animations', $to );
		$this->assertStringContainsString( 'rlan_notice=saved', $to );
		$rules = Relevant_Animations_Rules::all();
		$this->assertCount( 2, $rules );
		$this->assertSame( '.hero h1', reset( $rules )['selector'] );
		$this->assertSame( 'It\'s "mine"', $rules[ $old ]['title'] );
		$this->assertArrayNotHasKey( $gone, $rules );
	}

	public function test_a_bad_selector_is_saved_off() {
		$this->log_in( 'administrator' );
		$this->post_rules( array( $this->rule( 'h2{}' ), $this->rule( 'h3' ) ) );
		$this->assertStringContainsString( 'rlan_notice=bad-selector', $this->save() );
		$rules = array_values( Relevant_Animations_Rules::all() );
		$this->assertFalse( $rules[0]['enabled'] );
		$this->assertTrue( $rules[1]['enabled'] );
	}

	public function test_no_list_saves_nothing() {
		$this->log_in( 'administrator' );
		$id = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		foreach ( array( '', 'not json', '"text"' ) as $sent ) {
			$this->post_rules( $sent );
			$this->assertStringContainsString( 'rlan_notice=not-saved', $this->save() );
		}
		$this->post_rules( array_fill( 0, Relevant_Animations_Actions::MAX_RULES + 1, $this->rule( 'h2' ) ) );
		$this->assertStringContainsString( 'rlan_notice=not-saved', $this->save() );
		$this->assertSame( array( $id ), array_keys( Relevant_Animations_Rules::all() ) );
	}

	public function test_an_empty_list_deletes_them_all() {
		$this->log_in( 'administrator' );
		Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$this->post_rules( '[]' );
		$this->assertStringContainsString( 'rlan_notice=saved', $this->save() );
		$this->assertSame( array(), Relevant_Animations_Rules::all() );
	}

	public function test_nothing_without_access() {
		$this->log_in( 'editor' );
		$this->post_rules( array( $this->rule( 'h2' ) ) );
		$this->expectException( 'WPDieException' );
		Relevant_Animations_Actions::save();
	}

	public function test_nothing_without_the_nonce() {
		$this->log_in( 'administrator' );
		$this->post_rules( array( $this->rule( 'h2' ) ) );
		$_REQUEST['_wpnonce'] = 'wrong';
		$this->expectException( 'WPDieException' );
		Relevant_Animations_Actions::save();
	}

	public function test_a_role_given_access_may_save() {
		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$this->log_in( 'editor' );
		$this->post_rules( array( $this->rule( 'h2' ) ) );
		$this->assertStringContainsString( 'rlan_notice=saved', $this->save() );
	}
}
