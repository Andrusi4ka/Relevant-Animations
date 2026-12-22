<?php
/**
 * The editor's Save box in the side column (views/rule-save.php): how many
 * elements and how many on, when they were last saved, and Update.
 */

class Test_Relevant_Animations_Save_Box extends Relevant_Animations_TestCase {

	private function box() {
		$this->log_in( 'administrator' );
		$html  = $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
		$start = strpos( $html, '<div class="postbox rlan-save"' );
		$this->assertNotFalse( $start );
		return substr( $html, $start );
	}

	public function test_no_elements_yet() {
		$box = $this->box();
		$this->assertStringContainsString( '<strong id="rlan-save-count">0 elements, 0 on</strong>', $box );
		$this->assertStringNotContainsString( 'Saved:', $box );
		$this->assertStringContainsString( 'value="Update"', $box );
	}

	public function test_the_count_and_the_last_time_saved() {
		Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		Relevant_Animations_Rules::save( '', array( 'enabled' => false ) + $this->rule( 'h3' ) );
		$box = $this->box();
		$this->assertStringContainsString( '2 elements, 1 on', $box );
		Relevant_Animations_Rules::replace( array( array( '', $this->rule( 'h2' ) ) ) );
		$this->assertStringContainsString( '<strong id="rlan-save-count">1 element, 1 on</strong>', $this->box() );
		$this->assertStringContainsString( 'Saved:', $box );
	}

	public function test_the_settings_have_no_switch_and_no_button_of_their_own() {
		$this->log_in( 'administrator' );
		$html = $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
		$this->assertStringNotContainsString( 'name="rule[enabled]"', $html );
		$this->assertStringNotContainsString( 'class="submit"', $html );
		$this->assertSame( 1, substr_count( $html, 'type="submit"' ) );
	}

	public function test_the_script_has_both_forms_of_the_count() {
		$this->assertSame( array( '%1$d element, %2$d on', '%1$d elements, %2$d on' ), Relevant_Animations_Rules_Page::editor_data()['texts']['count'] );
	}

	public function test_saving_sets_the_time() {
		$id = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$this->assertEqualsWithDelta( time(), Relevant_Animations_Rules::get( $id )['saved'], 5 );
		// Not from the form: whatever it sends, the time of the save.
		Relevant_Animations_Rules::save( $id, array( 'saved' => 5 ) + $this->rule( 'h2' ) );
		$this->assertGreaterThan( 5, Relevant_Animations_Rules::get( $id )['saved'] );
		$this->assertSame( 0, Relevant_Animations_Sanitize::rule( array( 'saved' => 'x' ) )['saved'] );
	}
}
