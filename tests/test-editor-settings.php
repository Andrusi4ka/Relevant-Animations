<?php
/**
 * An element's settings in the editor (views/editor-settings.php): the menu
 * of sections and their cards, the switches.
 */

class Test_Relevant_Animations_Editor_Settings extends Relevant_Animations_TestCase {

	private function page() {
		$this->log_in( 'administrator' );
		return $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
	}

	public function test_a_menu_item_and_a_section_for_each() {
		$html = $this->page();
		foreach ( array_keys( Relevant_Animations_Rules_Page::sections() ) as $key ) {
			$this->assertSame( 1, substr_count( $html, 'class="rlan-sections__item" data-section="' . $key . '"' ) );
			$this->assertStringContainsString( '<section class="rlan-section" id="rlan-section-' . $key . '"', $html );
		}
		$this->assertSame( array( 'element', 'animation', 'timing', 'start', 'where' ), array_keys( Relevant_Animations_Rules_Page::sections() ) );
	}

	public function test_every_field_is_there_once() {
		$html   = $this->page();
		$fields = array( 'selector', 'title', 'type', 'animation', 'children', 'theme', 'distance', 'strength', 'duration', 'delay', 'easing', 'stagger', 'trigger', 'threshold', 'repeat', 'devices', 'pages' );
		foreach ( $fields as $field ) {
			$this->assertSame( 1, substr_count( $html, 'id="rlan-' . $field . '"' ), $field );
		}
	}

	public function test_no_card_over_the_sections() {
		$html = $this->page();
		$this->assertStringNotContainsString( 'rlan-card--main', $html );
		// The menu comes first in the settings.
		$this->assertLessThan( strpos( $html, 'id="rlan-type"' ), strpos( $html, 'class="rlan-sections"' ) );
		$this->assertStringContainsString( '<input type="hidden" id="rlan-type" name="rule[type]" value="' . Relevant_Animations_Schema::defaults()['type'] . '">', $html );
	}
	public function test_each_field_in_its_section() {
		$html = $this->page();
		$in   = array(
			array( 'element', 'type' ),
			array( 'element', 'selector' ),
			array( 'animation', 'animation' ),
			array( 'animation', 'distance' ),
			array( 'timing', 'stagger' ),
			array( 'start', 'trigger' ),
			array( 'where', 'devices' ),
		);
		foreach ( $in as list( $section, $field ) ) {
			$start = strpos( $html, 'id="rlan-section-' . $section . '"' );
			$end   = strpos( $html, '</section>', $start );
			$at    = strpos( $html, 'id="rlan-' . $field . '"' );
			$this->assertTrue( $at > $start && $at < $end, $field );
		}
	}

	public function test_a_switch_is_a_box_underneath() {
		$this->assertSame(
			'<label class="rlan-toggle"><input type="checkbox" role="switch" id="rlan-repeat" name="rule[repeat]" value="1" checked=\'checked\'><span class="rlan-toggle__track" aria-hidden="true"></span><span class="rlan-toggle__label">Again &amp; again</span></label>',
			Relevant_Animations_Fields::toggle( 'repeat', true, 'Again & again' )
		);
		$devices = Relevant_Animations_Fields::devices( array( 'phone' ) );
		$this->assertSame( 3, substr_count( $devices, 'role="switch"' ) );
		$this->assertStringContainsString( 'name="rule[devices][]" value="phone" checked', $devices );
		$this->assertStringContainsString( 'dashicons-smartphone', $devices );
	}

	public function test_the_type_buttons() {
		$html = Relevant_Animations_Fields::types( 'image' );
		$this->assertStringContainsString( 'data-type="image" aria-pressed="true"', $html );
		$this->assertStringContainsString( 'data-type="text" aria-pressed="false"', $html );
		$this->assertStringContainsString( 'value="image"', $html );
	}
}
