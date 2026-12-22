<?php
/**
 * Text animations: which are cut and how, what the head hides, the script
 * they need and the form's hints.
 */

class Test_Relevant_Animations_Text extends Relevant_Animations_TestCase {

	public function tear_down() {
		foreach ( array( 'relevant-animations-animate', 'relevant-animations-text', 'relevant-animations-parallax' ) as $handle ) {
			wp_dequeue_script( $handle );
			wp_deregister_script( $handle );
		}
		wp_dequeue_style( 'relevant-animations-animate' );
		wp_deregister_style( 'relevant-animations-animate' );
		$_GET = array();
		parent::tear_down();
	}

	/**
	 * A clean text rule.
	 *
	 * @param string $animation Its animation.
	 * @return array
	 */
	private function text( $animation ) {
		return Relevant_Animations_Sanitize::rule( array( 'type' => 'text', 'animation' => $animation ) + $this->rule( '.hero h1' ) );
	}

	public function test_a_new_text_rule_starts_with_words() {
		$this->assertSame( 'words', $this->text( 'zoom-in' )['animation'] );
		$this->assertSame( 'counter', $this->text( 'counter' )['animation'] );
	}

	public function test_what_is_cut_and_how() {
		$cuts = array(
			'words'      => 'words',
			'letters'    => 'letters',
			'lines'      => 'lines',
			'blur'       => 'words',
			'typewriter' => 'letters',
			'counter'    => '',
			'underline'  => '',
			'fade'       => '',
		);
		foreach ( $cuts as $animation => $split ) {
			$this->assertSame( $split, Relevant_Animations_Behaviour::of( 'text', $animation )['split'], $animation );
		}
		$this->assertSame( '', Relevant_Animations_Behaviour::of( 'block', 'fade' )['split'] );
		$this->assertSame( 'keep', Relevant_Animations_Behaviour::of( 'text', 'underline' )['kind'] );
	}

	public function test_a_cut_text_is_hidden_until_it_is_cut_and_a_counter_is_not() {
		$this->assertStringEndsWith( '{opacity:0}}', Relevant_Animations_Head_Css::css( array( $this->text( 'letters' ) ) ) );
		$this->assertStringEndsWith( '{opacity:0}}', Relevant_Animations_Head_Css::css( array( $this->text( 'fade' ) ) ) );
		$this->assertSame( '', Relevant_Animations_Head_Css::css( array( $this->text( 'counter' ), $this->text( 'underline' ) ) ) );
	}

	public function test_a_text_rule_brings_its_script_and_tells_it_all() {
		Relevant_Animations_Rules::save( '', array( 'type' => 'text', 'animation' => 'lines', 'easing' => 'back' ) + $this->rule( 'h2' ) );
		$this->go_to( home_url( '/' ) );
		Relevant_Animations_Frontend::enqueue();
		$this->assertTrue( wp_script_is( 'relevant-animations-text', 'enqueued' ) );
		$this->assertFalse( wp_script_is( 'relevant-animations-parallax', 'enqueued' ) );
		$this->assertContains( 'relevant-animations-text', wp_scripts()->registered['relevant-animations-animate']->deps );

		$rules  = Relevant_Animations_Frontend::rules();
		$config = json_decode( Relevant_Animations_Frontend::config_json( $rules ), true )['rules'][0];
		$this->assertSame( array( 'text', 'lines', 'back' ), array( $config['type'], $config['split'], $config['easingName'] ) );
	}

	public function test_no_text_script_without_a_text_rule() {
		Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$this->go_to( home_url( '/' ) );
		Relevant_Animations_Frontend::enqueue();
		$this->assertFalse( wp_script_is( 'relevant-animations-text', 'enqueued' ) );
	}

	public function test_the_form_has_the_text_hints() {
		$this->log_in( 'administrator' );
		$_GET = array();
		$html = $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
		$this->assertStringContainsString( 'class="rlan-add-modal__type" data-type="text"', $html );
		$this->assertStringContainsString( 'data-rlan-show="type=text"', $html );
		$this->assertStringContainsString( 'data-rlan-hide="animation=parallax typewriter"', $html );
	}
}
