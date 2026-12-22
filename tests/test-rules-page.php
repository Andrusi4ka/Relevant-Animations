<?php
/**
 * Animations → Rules (Relevant_Animations_Rules_Page): the list, a rule's
 * form, and that both escape what they show.
 */

class Test_Relevant_Animations_Rules_Page extends Relevant_Animations_TestCase {

	public function tear_down() {
		$_GET = array();
		parent::tear_down();
	}

	private function page( $query = array() ) {
		$_GET = $query;
		return $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
	}

	public function test_the_list_shows_the_rules() {
		$this->log_in( 'administrator' );
		$this->assertStringContainsString( 'rlan-rules__empty', $this->page() );

		$id   = Relevant_Animations_Rules::save( '', array( 'title' => 'Hero' ) + $this->rule( '.hero > h1' ) );
		$html = $this->page( array( 'rlan_notice' => 'saved' ) );
		$this->assertStringContainsString( '<code class="rlan-rules__selector">.hero &gt; h1</code>', $html );
		$this->assertStringContainsString( 'Hero', $html );
		$this->assertStringContainsString( 'Rise from below', $html );
		$this->assertStringContainsString( 'All of the site', $html );
		$this->assertStringContainsString( 'The animation was saved.', $html );
		$this->assertStringContainsString( 'action=relevant_animations_delete&#038;rule=' . $id, $html );
		$this->assertStringContainsString( 'aria-checked="true"', $html );
	}

	public function test_a_notice_is_only_one_of_the_list() {
		$this->log_in( 'administrator' );
		$html = $this->page( array( 'rlan_notice' => '<script>' ) );
		$this->assertStringNotContainsString( 'notice-', $html );
	}

	public function test_the_form_of_a_new_and_of_a_saved_rule() {
		$this->log_in( 'administrator' );
		$html = $this->page( array( 'rule' => 'new' ) );
		$this->assertStringContainsString( 'Add animation', $html );
		$this->assertStringContainsString( 'name="rule_id" value=""', $html );
		$this->assertStringContainsString( 'data-relevant-animations-unsaved', $html );
		$this->assertStringContainsString( 'name="_wpnonce"', $html );

		$id   = Relevant_Animations_Rules::save( '', array( 'title' => '"><b>x</b>' ) + $this->rule( '[data-x="1"]' ) );
		$html = $this->page( array( 'rule' => $id ) );
		$this->assertStringContainsString( 'Edit animation', $html );
		$this->assertStringContainsString( 'value="[data-x=&quot;1&quot;]"', $html );
		$this->assertStringNotContainsString( '<b>x</b>', $html );
		$this->assertStringContainsString( 'name="rule[devices][]" value="phone" checked', $html );
	}

	public function test_an_unknown_rule_gives_the_list() {
		$this->log_in( 'administrator' );
		$this->assertNull( Relevant_Animations_Rules_Page::editing() );
		$this->assertStringContainsString( 'rlan-rules', $this->page( array( 'rule' => 'nosuch00' ) ) );
	}

	public function test_the_pages_in_a_few_words() {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Contact' ) );
		$this->assertSame( 'All of the site', Relevant_Animations_Pages_Field::summary( array() ) );
		$this->assertSame( 'Contact', Relevant_Animations_Pages_Field::summary( array( $page ) ) );
		$this->assertSame( '2 pages', Relevant_Animations_Pages_Field::summary( array( $page, $page + 1 ) ) );
	}
}
