<?php
/**
 * The site's rules (Relevant_Animations_Rules): saved, read, turned and
 * deleted in one option, each cleaned.
 */

class Test_Relevant_Animations_Rules extends Relevant_Animations_TestCase {

	public function test_a_new_rule_gets_an_id_and_keeps_its_order() {
		$first  = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$second = Relevant_Animations_Rules::save( 'unknown1', $this->rule( 'h3' ) );
		$this->assertTrue( Relevant_Animations_Rules::is_id( $first ) );
		$this->assertNotSame( 'unknown1', $second );
		$this->assertSame( array( $first, $second ), array_keys( Relevant_Animations_Rules::all() ) );
		$this->assertSame( 'h3', Relevant_Animations_Rules::get( $second )['selector'] );
	}

	public function test_saving_again_changes_that_rule_only() {
		$first  = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$second = Relevant_Animations_Rules::save( '', $this->rule( 'h3' ) );
		Relevant_Animations_Rules::save( $first, $this->rule( '.title' ) );
		$this->assertSame( '.title', Relevant_Animations_Rules::get( $first )['selector'] );
		$this->assertSame( 'h3', Relevant_Animations_Rules::get( $second )['selector'] );
	}

	public function test_replaced_in_order_keeping_ids_and_times() {
		$one = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$two = Relevant_Animations_Rules::save( '', $this->rule( 'h3' ) );
		$this->set_saved( $one, 5 );
		$this->set_saved( $two, 5 );
		$ids = Relevant_Animations_Rules::replace(
			array(
				array( $two, array( 'enabled' => false ) + $this->rule( 'h3' ) ),
				array( $one, $this->rule( 'h2' ) ),
				array( $one, $this->rule( 'h4' ) ),
				array( 'nosuch00', $this->rule( 'h5' ) ),
			)
		);
		$this->assertCount( 4, $ids );
		$this->assertSame( array( $two, $one ), array_slice( $ids, 0, 2 ) );
		// The same id twice, or an unknown one: a new id.
		$this->assertNotContains( 'nosuch00', $ids );
		$this->assertSame( $ids, array_keys( Relevant_Animations_Rules::all() ) );
		$this->assertSame( 'h4', Relevant_Animations_Rules::get( $ids[2] )['selector'] );
		// Unchanged: its time kept. Changed: now.
		$this->assertSame( 5, Relevant_Animations_Rules::get( $one )['saved'] );
		$this->assertFalse( Relevant_Animations_Rules::get( $two )['enabled'] );
		$this->assertGreaterThan( 5, Relevant_Animations_Rules::get( $two )['saved'] );
		// Not in the list: deleted.
		Relevant_Animations_Rules::replace( array( array( $one, $this->rule( 'h2' ) ) ) );
		$this->assertSame( array( $one ), array_keys( Relevant_Animations_Rules::all() ) );
	}

	private function set_saved( $id, $time ) {
		$stored = get_option( Relevant_Animations_Rules::OPTION );
		$stored[ $id ]['saved'] = $time;
		update_option( Relevant_Animations_Rules::OPTION, $stored );
	}

	public function test_deleted() {
		$id = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$this->assertTrue( Relevant_Animations_Rules::delete( $id ) );
		$this->assertNull( Relevant_Animations_Rules::get( $id ) );
		$this->assertFalse( Relevant_Animations_Rules::delete( $id ) );
	}

	public function test_what_is_saved_by_hand_is_cleaned_when_read() {
		update_option(
			Relevant_Animations_Rules::OPTION,
			array(
				'goodid01'  => array( 'selector' => 'h2{}', 'duration' => 1 ),
				'../../bad' => array( 'selector' => 'h2' ),
			)
		);
		$rules = Relevant_Animations_Rules::all();
		$this->assertSame( array( 'goodid01' ), array_keys( $rules ) );
		$this->assertSame( '', $rules['goodid01']['selector'] );
		$this->assertSame( 100, $rules['goodid01']['duration'] );
	}

	public function test_the_option_is_autoloaded() {
		Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		global $wpdb;
		$autoload = $wpdb->get_var( $wpdb->prepare( "SELECT autoload FROM {$wpdb->options} WHERE option_name = %s", Relevant_Animations_Rules::OPTION ) );
		$this->assertContains( $autoload, array( 'yes', 'on' ) );
	}
}
