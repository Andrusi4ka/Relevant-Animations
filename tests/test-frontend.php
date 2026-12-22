<?php
/**
 * The animations on the site (Relevant_Animations_Frontend and
 * Relevant_Animations_Head_Css): which rules work on a page, and what goes
 * into it.
 */

class Test_Relevant_Animations_Frontend extends Relevant_Animations_TestCase {

	public function tear_down() {
		foreach ( array( 'relevant-animations-animate' ) as $handle ) {
			wp_dequeue_script( $handle );
			wp_deregister_script( $handle );
			wp_dequeue_style( $handle );
			wp_deregister_style( $handle );
		}
		parent::tear_down();
	}

	public function test_only_rules_that_are_on_with_a_selector_and_a_device() {
		$on      = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$off     = Relevant_Animations_Rules::save( '', array( 'enabled' => '' ) + $this->rule( 'h3' ) );
		$nowhere = Relevant_Animations_Rules::save( '', array( 'devices' => array() ) + $this->rule( 'h4' ) );
		$this->go_to( home_url( '/' ) );
		$this->assertSame( array( $on ), array_keys( Relevant_Animations_Frontend::rules() ) );
		$this->assertNotContains( $off, array_keys( Relevant_Animations_Frontend::rules() ) );
		$this->assertNotContains( $nowhere, array_keys( Relevant_Animations_Frontend::rules() ) );
	}

	public function test_rules_of_some_pages_work_on_those_only() {
		$contact = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$about   = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$id      = Relevant_Animations_Rules::save( '', array( 'pages' => array( $contact ) ) + $this->rule( 'h2' ) );

		$this->go_to( get_permalink( $contact ) );
		$this->assertArrayHasKey( $id, Relevant_Animations_Frontend::rules() );
		$this->go_to( get_permalink( $about ) );
		$this->assertSame( array(), Relevant_Animations_Frontend::rules() );
	}

	public function test_nothing_is_loaded_without_rules() {
		$this->go_to( home_url( '/' ) );
		Relevant_Animations_Frontend::enqueue();
		$this->assertFalse( wp_script_is( 'relevant-animations-animate', 'enqueued' ) );
		$this->assertSame( '', $this->printed( array( 'Relevant_Animations_Frontend', 'head_script' ) ) );
	}

	public function test_with_rules_the_script_its_config_and_the_head() {
		Relevant_Animations_Rules::save( '', $this->rule( '.hero h1' ) );
		$this->go_to( home_url( '/' ) );
		Relevant_Animations_Frontend::enqueue();
		$this->assertTrue( wp_script_is( 'relevant-animations-animate', 'enqueued' ) );
		$this->assertTrue( wp_style_is( 'relevant-animations-animate', 'enqueued' ) );
		$before = implode( '', wp_scripts()->get_data( 'relevant-animations-animate', 'before' ) );
		$this->assertStringContainsString( 'window.relevantAnimationsConfig = {"rules":[{', $before );
		$this->assertStringContainsString( '"easing":"cubic-bezier(0.22, 1, 0.36, 1)"', $before );
		$this->assertStringContainsString( 'rlan-js', $this->printed( array( 'Relevant_Animations_Frontend', 'head_script' ) ) );
	}

	public function test_the_config_never_closes_its_script() {
		$rules = array( 'abcdefgh' => array( 'selector' => '[title="</script>"]' ) + Relevant_Animations_Schema::defaults() );
		$json  = Relevant_Animations_Frontend::config_json( $rules );
		$this->assertStringNotContainsString( '<', $json );
		$this->assertSame( '[title="</script>"]', json_decode( $json, true )['rules'][0]['selector'] );
	}

	public function test_the_head_css_hides_the_elements_until_the_script_starts() {
		$rule = $this->rule( '.a, .b' );
		$css  = Relevant_Animations_Head_Css::css( array( Relevant_Animations_Sanitize::rule( $rule ) ) );
		$this->assertSame( '@media (prefers-reduced-motion: no-preference){html.rlan-js:not(.rlan-ready) :is(.a, .b):not([data-rlan]):not([data-rlan-done])' . Relevant_Animations_Theme::not() . '{opacity:0}}', $css );
	}

	public function test_the_head_css_of_children_and_of_some_devices() {
		$rule = Relevant_Animations_Sanitize::rule( array( 'children' => '1', 'devices' => array( 'phone', 'tablet' ) ) + $this->rule( '.row' ) );
		$css  = Relevant_Animations_Head_Css::css( array( $rule ) );
		$this->assertStringContainsString( ':is(.row) > *:not([data-rlan])', $css );
		$this->assertStringContainsString( '@media (prefers-reduced-motion: no-preference) and (min-width: 768px) and (max-width: 1024px), (prefers-reduced-motion: no-preference) and (max-width: 767px){', $css );
	}

	public function test_the_head_css_skips_a_selector_that_is_not_clean() {
		$rules = array( array( 'selector' => '</style>' ) + Relevant_Animations_Schema::defaults() );
		$this->assertSame( '', Relevant_Animations_Head_Css::css( $rules ) );
	}
}
