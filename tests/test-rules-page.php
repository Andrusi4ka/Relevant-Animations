<?php
/**
 * Animations → Elements (Relevant_Animations_Rules_Page): the editor's page,
 * the elements handed to its script, and that both escape what they show.
 */

class Test_Relevant_Animations_Rules_Page extends Relevant_Animations_TestCase {

	public function tear_down() {
		$_GET = array();
		parent::tear_down();
	}

	private function page( $query = array() ) {
		$this->log_in( 'administrator' );
		$_GET = $query;
		return $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
	}

	public function test_the_editor_has_its_boxes_and_one_form() {
		$html = $this->page( array( 'rlan_notice' => 'saved' ) );
		$this->assertStringContainsString( 'The animations were saved.', $html );
		$this->assertStringContainsString( 'id="rlan-tiles"', $html );
		$this->assertStringContainsString( 'id="rlan-rules-data"', $html );
		$this->assertStringContainsString( 'value="' . Relevant_Animations_Actions::SAVE . '"', $html );
		$this->assertStringContainsString( 'name="_wpnonce"', $html );
		$this->assertStringContainsString( 'data-relevant-animations-unsaved', $html );
		$this->assertSame( 1, substr_count( $html, '<form' ) );
		foreach ( array( 'text', 'image', 'block' ) as $type ) {
			$this->assertStringContainsString( 'class="rlan-add-modal__type" data-type="' . $type . '"', $html );
		}
		// The settings: one set, hidden until an element is chosen.
		$this->assertSame( 1, substr_count( $html, 'id="rlan-selector"' ) );
		$this->assertStringContainsString( 'id="rlan-settings-body" hidden', $html );
	}

	public function test_no_elements_yet_says_what_they_are() {
		$html = $this->page();
		$this->assertStringContainsString( 'class="postbox rlan-box is-empty" id="rlan-elements"', $html );
		$this->assertStringContainsString( '<div class="rlan-tiles__empty" id="rlan-tiles-empty">', $html );
		Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$html = $this->page();
		$this->assertStringContainsString( 'class="postbox rlan-box" id="rlan-elements"', $html );
		$this->assertStringContainsString( 'id="rlan-tiles-empty" hidden>', $html );
	}

	public function test_the_tiles_words() {
		$texts = Relevant_Animations_Rules_Page::editor_data()['texts'];
		foreach ( array( 'turn', 'delete', 'duplicate', 'move', 'copy' ) as $key ) {
			$this->assertStringContainsString( '%s', $texts[ $key ], $key );
		}
	}

	public function test_add_element_is_a_block_before_the_tiles() {
		$html = $this->page();
		$grid = strpos( $html, '<div class="rlan-grid">' );
		$add  = strpos( $html, '<div class="rlan-add">' );
		$this->assertNotFalse( $grid );
		$this->assertTrue( $grid < $add && $add < strpos( $html, 'id="rlan-tiles"' ) );
		$this->assertStringContainsString( 'dashicons-plus-alt2 rlan-add__plus', $html );
		$this->assertStringContainsString( 'id="rlan-add" aria-haspopup="dialog" aria-controls="rlan-add-modal"', $html );
		// Its own block: no WordPress button.
		$this->assertStringNotContainsString( 'button-primary rlan-add__toggle', $html );
	}

	public function test_the_window_to_add_an_element() {
		$html  = $this->page();
		$start = strpos( $html, '<dialog class="rlan-add-modal" id="rlan-add-modal" aria-labelledby="rlan-add-modal-title">' );
		$this->assertNotFalse( $start );
		// Outside the form, inside the page (its colors).
		$this->assertGreaterThan( strpos( $html, '</form>' ), $start );
		$modal = substr( $html, $start, strpos( $html, '</dialog>', $start ) - $start );
		$this->assertSame( count( Relevant_Animations_Schema::types() ), substr_count( $modal, 'class="rlan-add-modal__type"' ) );
		$this->assertSame( count( Relevant_Animations_Schema::types() ), substr_count( $modal, '<span class="rlan-add-modal__about">' ) );
		$this->assertStringNotContainsString( '<span class="rlan-add-modal__about"></span>', $modal );
		$this->assertStringContainsString( 'id="rlan-add-modal-close" aria-label="Close"', $modal );
	}

	public function test_a_notice_is_only_one_of_the_list() {
		$html = $this->page( array( 'rlan_notice' => '<script>' ) );
		$this->assertStringNotContainsString( 'notice-', $html );
	}

	public function test_the_script_gets_the_elements_in_order() {
		$one  = Relevant_Animations_Rules::save( '', array( 'title' => 'Hero' ) + $this->rule( '.hero > h1' ) );
		$two  = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$data = Relevant_Animations_Rules_Page::editor_data();
		$this->assertSame( array( $one, $two ), wp_list_pluck( $data['rules'], 'id' ) );
		$this->assertSame( 'Hero', $data['rules'][0]['title'] );
		$this->assertSame( Relevant_Animations_Schema::defaults(), $data['defaults'] );
		$this->assertSame( Relevant_Animations_Schema::animations( 'image' ), $data['animations']['image'] );
		$this->assertSame( array( 'desktop', 'tablet', 'phone' ), array_keys( $data['deviceIcons'] ) );
		foreach ( array_keys( Relevant_Animations_Schema::types() ) as $type ) {
			$this->assertArrayHasKey( $type, $data['icons'] );
		}
	}

	public function test_what_the_script_gets_cannot_close_its_tag() {
		$id   = Relevant_Animations_Rules::save( '', array( 'title' => 'It\'s "x" & </script>' ) + $this->rule( '[data-x="1"]' ) );
		$json = Relevant_Animations_Preview::json( Relevant_Animations_Rules_Page::editor_data() );
		$this->assertStringNotContainsString( '</script>', $json );
		$this->assertStringNotContainsString( '"x"', $json );
		$this->assertSame( Relevant_Animations_Rules::get( $id ), array_slice( json_decode( $json, true )['rules'][0], 1 ) );
		$this->assertSame( '[data-x="1"]', json_decode( $json, true )['rules'][0]['selector'] );
	}

	public function test_the_pages_in_a_few_words() {
		$page = self::factory()->post->create( array( 'post_type' => 'page', 'post_title' => 'Contact' ) );
		$this->assertSame( 'All of the site', Relevant_Animations_Pages_Field::summary( array() ) );
		$this->assertSame( 'Contact', Relevant_Animations_Pages_Field::summary( array( $page ) ) );
		$this->assertSame( '2 pages', Relevant_Animations_Pages_Field::summary( array( $page, $page + 1 ) ) );
	}
}
