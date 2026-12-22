<?php
/**
 * What the Rules pages send (Relevant_Animations_Actions): only with the
 * nonce and access, and back with a notice.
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

	private function post_rule( $rule, $id = '' ) {
		$_POST = array(
			'rule_id'  => $id,
			'rule'     => $rule,
			'_wpnonce' => wp_create_nonce( Relevant_Animations_Actions::SAVE ),
		);
		$_REQUEST = $_POST;
	}

	public function test_a_rule_is_saved_and_the_list_says_so() {
		$this->log_in( 'administrator' );
		$this->post_rule( $this->rule( '.hero h1' ) );
		$to = $this->run_action( array( 'Relevant_Animations_Actions', 'save' ) );
		$this->assertStringContainsString( 'rlan_notice=saved', $to );
		$rules = Relevant_Animations_Rules::all();
		$this->assertCount( 1, $rules );
		$this->assertSame( '.hero h1', reset( $rules )['selector'] );
	}

	public function test_a_bad_selector_is_saved_off_and_shown_again() {
		$this->log_in( 'administrator' );
		$this->post_rule( $this->rule( 'h2{}' ) );
		$to    = $this->run_action( array( 'Relevant_Animations_Actions', 'save' ) );
		$rules = Relevant_Animations_Rules::all();
		$this->assertFalse( reset( $rules )['enabled'] );
		$this->assertStringContainsString( 'rlan_notice=bad-selector', $to );
		$this->assertStringContainsString( 'rule=' . key( $rules ), $to );
	}

	public function test_nothing_without_access() {
		$this->log_in( 'editor' );
		$this->post_rule( $this->rule( 'h2' ) );
		$this->expectException( 'WPDieException' );
		Relevant_Animations_Actions::save();
	}

	public function test_nothing_without_the_nonce() {
		$this->log_in( 'administrator' );
		$this->post_rule( $this->rule( 'h2' ) );
		$_REQUEST['_wpnonce'] = 'wrong';
		$this->expectException( 'WPDieException' );
		Relevant_Animations_Actions::save();
	}

	public function test_a_role_given_access_may_save() {
		update_option( Relevant_Animations_Roles::OPTION, array( 'editor' ) );
		$this->log_in( 'editor' );
		$this->post_rule( $this->rule( 'h2' ) );
		$this->assertStringContainsString( 'rlan_notice=saved', $this->run_action( array( 'Relevant_Animations_Actions', 'save' ) ) );
	}

	public function test_turned_and_deleted_by_their_links() {
		$this->log_in( 'administrator' );
		$id = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );

		$this->follow( Relevant_Animations_Actions::url( Relevant_Animations_Actions::TURN, $id ) );
		$this->assertStringContainsString( 'rlan_notice=off', $this->run_action( array( 'Relevant_Animations_Actions', 'turn' ) ) );
		$this->assertFalse( Relevant_Animations_Rules::get( $id )['enabled'] );

		$this->follow( Relevant_Animations_Actions::url( Relevant_Animations_Actions::DELETE, $id ) );
		$this->assertStringContainsString( 'rlan_notice=deleted', $this->run_action( array( 'Relevant_Animations_Actions', 'delete' ) ) );
		$this->assertNull( Relevant_Animations_Rules::get( $id ) );
	}

	public function test_a_link_of_one_rule_does_not_delete_another() {
		$this->log_in( 'administrator' );
		$one = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$two = Relevant_Animations_Rules::save( '', $this->rule( 'h3' ) );
		$this->follow( Relevant_Animations_Actions::url( Relevant_Animations_Actions::DELETE, $one ) );
		$_GET['rule']     = $two;
		$_REQUEST['rule'] = $two;
		$this->expectException( 'WPDieException' );
		Relevant_Animations_Actions::delete();
	}

	/**
	 * Put a link's query into the request.
	 *
	 * @param string $url A link of Relevant_Animations_Actions::url().
	 */
	private function follow( $url ) {
		wp_parse_str( (string) wp_parse_url( html_entity_decode( $url ), PHP_URL_QUERY ), $query );
		$_GET     = $query;
		$_REQUEST = $query;
	}
}
