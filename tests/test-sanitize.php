<?php
/**
 * Cleaning a rule (Relevant_Animations_Sanitize): every field to its type
 * and limits, and the selector kept clear of what could reach out of the CSS.
 */

class Test_Relevant_Animations_Sanitize extends Relevant_Animations_TestCase {

	public function test_nothing_gives_the_defaults_with_the_boxes_off() {
		$rule = Relevant_Animations_Sanitize::rule( 'not an array' );
		$this->assertSame( array_keys( Relevant_Animations_Schema::defaults() ), array_keys( $rule ) );
		$this->assertSame( '', $rule['selector'] );
		$this->assertFalse( $rule['enabled'] );
		$this->assertSame( 'from-below', $rule['animation'] );
		$this->assertSame( array(), $rule['devices'] );
	}

	/**
	 * @dataProvider good_selectors
	 *
	 * @param string $selector As typed.
	 */
	public function test_selectors_people_write_are_kept( $selector ) {
		$this->assertSame( $selector, Relevant_Animations_Sanitize::selector( '  ' . $selector . ' ' ) );
	}

	public function good_selectors() {
		return array(
			array( '.hero-title' ),
			array( '#about h2' ),
			array( 'img' ),
			array( '.services > .card + .card ~ p' ),
			array( '[data-id="7"] .wd-entities-title, h1:not(.x)' ),
			array( ".card:nth-child(2n+1) a[href^='http']" ),
		);
	}

	/**
	 * @dataProvider bad_selectors
	 *
	 * @param mixed $selector Posted.
	 */
	public function test_what_could_end_the_css_is_not_kept( $selector ) {
		$this->assertSame( '', Relevant_Animations_Sanitize::selector( $selector ) );
	}

	public function bad_selectors() {
		return array(
			array( '</style><script>alert(1)</script>' ),
			array( 'h2{color:red}' ),
			array( 'h2;' ),
			array( '@import url(x)' ),
			array( 'h2\\' ),
			array( "h2\nh3" ),
			array( 'h2,' ),
			array( ',h2' ),
			array( 'h2,,h3' ),
			array( str_repeat( 'a', 501 ) ),
			array( '' ),
			array( array( 'h2' ) ),
			array( 7 ),
		);
	}

	public function test_numbers_are_kept_in_their_limits() {
		$rule = Relevant_Animations_Sanitize::rule(
			array(
				'duration'  => '99999',
				'strength'  => '1',
				'delay'     => '-5',
				'distance'  => '12.6',
				'stagger'   => 'abc',
				'threshold' => array( 3 ),
			)
		);
		$this->assertSame( array( 20000, 0, 13, 100, 10, 5 ), array( $rule['duration'], $rule['delay'], $rule['distance'], $rule['stagger'], $rule['threshold'], $rule['strength'] ) );
	}

	public function test_choices_are_known_ones_only() {
		$rule = Relevant_Animations_Sanitize::rule(
			array(
				'type'      => 'video',
				'animation' => 'explode',
				'easing'    => 'cubic-bezier(1,1,1,1)',
				'trigger'   => 'load',
			)
		);
		$this->assertSame( array( 'block', 'from-below', 'smooth', 'load' ), array( $rule['type'], $rule['animation'], $rule['easing'], $rule['trigger'] ) );
	}

	public function test_boxes_pages_devices_and_title() {
		$rule = Relevant_Animations_Sanitize::rule(
			array(
				'enabled'  => '1',
				'children' => array( '1' ),
				'repeat'   => '',
				'pages'    => array( '5', 5, '-2', 'x', '9', array( 1 ) ),
				'devices'  => array( 'phone', 'tv', 'desktop', array() ),
				'title'    => '<b>Hero</b> ' . str_repeat( 'x', 200 ),
			)
		);
		$this->assertTrue( $rule['enabled'] );
		$this->assertFalse( $rule['children'] );
		$this->assertFalse( $rule['repeat'] );
		$this->assertSame( array( 5, 9 ), $rule['pages'] );
		$this->assertSame( array( 'desktop', 'phone' ), $rule['devices'] );
		$this->assertSame( 100, mb_strlen( $rule['title'] ) );
		$this->assertStringStartsWith( 'Hero x', $rule['title'] );
	}

	public function test_unknown_fields_are_left_out() {
		$rule = Relevant_Animations_Sanitize::rule( array( 'script' => 'alert(1)' ) );
		$this->assertArrayNotHasKey( 'script', $rule );
	}
}
