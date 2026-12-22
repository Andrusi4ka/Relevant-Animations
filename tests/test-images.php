<?php
/**
 * Image animations: their behaviour (Relevant_Animations_Behaviour), the
 * start the head's CSS gives them, Parallax's script and the form.
 */

class Test_Relevant_Animations_Images extends Relevant_Animations_TestCase {

	public function tear_down() {
		foreach ( array( 'relevant-animations-animate', 'relevant-animations-parallax' ) as $handle ) {
			wp_dequeue_script( $handle );
			wp_deregister_script( $handle );
		}
		wp_dequeue_style( 'relevant-animations-animate' );
		wp_deregister_style( 'relevant-animations-animate' );
		$_GET = array();
		parent::tear_down();
	}

	/**
	 * A clean image rule.
	 *
	 * @param string $animation Its animation.
	 * @return array
	 */
	private function image( $animation ) {
		return Relevant_Animations_Sanitize::rule( array( 'type' => 'image', 'animation' => $animation ) + $this->rule( '.gallery img' ) );
	}

	public function test_every_animation_has_a_known_behaviour() {
		foreach ( Relevant_Animations_Schema::types() as $type => $name ) {
			foreach ( array_keys( Relevant_Animations_Schema::animations( $type ) ) as $animation ) {
				$behaviour = Relevant_Animations_Behaviour::of( $type, $animation );
				$this->assertContains( $behaviour['kind'], array( 'enter', 'keep', 'scroll' ), $animation );
				$this->assertContains( $behaviour['uses'], array( '', 'distance', 'strength' ), $animation );
				$this->assertIsString( $behaviour['head'], $animation );
				$this->assertContains( $behaviour['split'], array( '', 'words', 'letters', 'lines' ), $animation );
			}
		}
		// No behaviour for an animation that is not in the lists.
		foreach ( Relevant_Animations_Behaviour::ALL as $type => $animations ) {
			$this->assertSame( array(), array_diff( array_keys( $animations ), array_keys( Relevant_Animations_Schema::animations( $type ) ) ), $type );
		}
	}

	public function test_an_image_rule_gets_an_image_animation() {
		$this->assertSame( 'fade', $this->image( 'from-below' )['animation'] );
		$this->assertSame( 'parallax', $this->image( 'parallax' )['animation'] );
		// A block can not have an image's animation.
		$block = Relevant_Animations_Sanitize::rule( array( 'animation' => 'parallax' ) + $this->rule( 'h2' ) );
		$this->assertSame( 'from-below', $block['animation'] );
	}

	public function test_the_head_css_gives_each_its_start() {
		$starts = array(
			'fade'         => 'opacity:0',
			'zoom-frame'   => 'opacity:0',
			'reveal-right' => 'clip-path:inset(0 100% 0 0)',
			'reveal-up'    => 'clip-path:inset(100% 0 0 0)',
			'color'        => 'filter:grayscale(1)',
		);
		foreach ( $starts as $animation => $start ) {
			$css = Relevant_Animations_Head_Css::css( array( $this->image( $animation ) ) );
			$this->assertStringEndsWith( '{' . $start . '}}', $css, $animation );
		}
		// Seen as they are until they move: nothing to hide.
		$this->assertSame( '', Relevant_Animations_Head_Css::css( array( $this->image( 'ken-burns' ), $this->image( 'parallax' ) ) ) );
	}

	public function test_parallax_loads_its_script_only_where_it_is() {
		Relevant_Animations_Rules::save( '', array( 'type' => 'image', 'animation' => 'fade' ) + $this->rule( 'img' ) );
		$this->go_to( home_url( '/' ) );
		Relevant_Animations_Frontend::enqueue();
		$this->assertFalse( wp_script_is( 'relevant-animations-parallax', 'enqueued' ) );

		// The next page: the script registered afresh.
		wp_dequeue_script( 'relevant-animations-animate' );
		wp_deregister_script( 'relevant-animations-animate' );
		Relevant_Animations_Rules::save( '', array( 'type' => 'image', 'animation' => 'parallax', 'strength' => '30' ) + $this->rule( '.banner img' ) );
		Relevant_Animations_Frontend::enqueue();
		$this->assertTrue( wp_script_is( 'relevant-animations-parallax', 'enqueued' ) );
		$this->assertContains( 'relevant-animations-parallax', wp_scripts()->registered['relevant-animations-animate']->deps );
	}

	public function test_the_script_is_told_how_each_behaves() {
		$config = json_decode( Relevant_Animations_Frontend::config_json( array( 'abcdefgh' => $this->image( 'ken-burns' ) ) ), true );
		$rule   = $config['rules'][0];
		$this->assertSame( array( 'keep', false, 15 ), array( $rule['kind'], $rule['fades'], $rule['strength'] ) );
	}

	public function test_the_form_has_both_lists_and_its_conditions() {
		$this->log_in( 'administrator' );
		$_GET = array();
		$html = $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
		$this->assertStringContainsString( 'class="rlan-add-modal__type" data-type="image"', $html );
		$this->assertMatchesRegularExpression( '/data-rlan-animations="[^"]*&quot;parallax&quot;/', $html );
		$this->assertStringContainsString( 'data-rlan-show="animation=zoom-in zoom-frame ken-burns parallax"', $html );
		$this->assertStringContainsString( 'data-rlan-hide="animation=parallax"', $html );
		$this->assertStringContainsString( 'data-rlan-show="trigger=view"', $html );
	}

	public function test_when_escapes_its_values() {
		$this->assertSame( '', Relevant_Animations_Fields::when( array() ) );
		$this->assertSame( ' data-rlan-show="a=&quot;x|b=y z"', Relevant_Animations_Fields::when( array( 'a' => array( '"x' ), 'b' => array( 'y', 'z' ) ) ) );
	}
}
