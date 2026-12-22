<?php
/**
 * Elements the theme animates too (Relevant_Animations_Theme): the rule's
 * choice is kept, the head's CSS leaves them visible when it skips them,
 * and the script gets what it needs to skip them and to say so.
 */

class Test_Relevant_Animations_Theme extends Relevant_Animations_TestCase {

	public function test_the_choice_is_skip_unless_anyway() {
		$this->assertSame( 'skip', Relevant_Animations_Sanitize::rule( $this->rule( 'h2' ) )['theme'] );
		$this->assertSame( 'anyway', Relevant_Animations_Sanitize::rule( array( 'theme' => 'anyway' ) + $this->rule( 'h2' ) )['theme'] );
		$this->assertSame( 'skip', Relevant_Animations_Sanitize::rule( array( 'theme' => 'nosuch' ) + $this->rule( 'h2' ) )['theme'] );
	}

	public function test_a_rule_saved_before_skips() {
		$id = Relevant_Animations_Rules::save( '', $this->rule( 'h2' ) );
		$stored = get_option( Relevant_Animations_Rules::OPTION );
		unset( $stored[ $id ]['theme'] );
		update_option( Relevant_Animations_Rules::OPTION, $stored );
		$this->assertSame( 'skip', Relevant_Animations_Rules::get( $id )['theme'] );
	}

	public function test_the_head_css_leaves_what_the_theme_animates() {
		$skip   = Relevant_Animations_Sanitize::rule( $this->rule( 'h2' ) );
		$anyway = Relevant_Animations_Sanitize::rule( array( 'theme' => 'anyway' ) + $this->rule( 'h3' ) );
		$css    = Relevant_Animations_Head_Css::css( array( $skip, $anyway ) );
		$this->assertStringContainsString( ':is(h2):not([data-rlan]):not([data-rlan-done]):not([class*="wd-animation"], [class*="wd-animation"] *, .wd-parallax, .wd-parallax *, .wpb_animate_when_almost_visible, .wpb_animate_when_almost_visible *', $css );
		$this->assertStringContainsString( ':is(h3):not([data-rlan]):not([data-rlan-done]){', $css );
	}

	public function test_children_skip_too() {
		$this->assertStringEndsWith( ' > *' . Relevant_Animations_Head_Css::NOT_TAKEN . Relevant_Animations_Theme::not(), Relevant_Animations_Head_Css::target( '.row', true, true ) );
	}

	public function test_the_script_gets_the_choice_the_list_and_who_hears() {
		$rules = array( 'abcdefgh' => Relevant_Animations_Sanitize::rule( $this->rule( 'h2' ) ) );
		$this->log_in( 'subscriber' );
		$config = json_decode( Relevant_Animations_Frontend::config_json( $rules ), true );
		$this->assertSame( 'skip', $config['rules'][0]['theme'] );
		$this->assertSame( Relevant_Animations_Theme::for_script(), $config['theme'] );
		$this->assertFalse( $config['report'] );

		$this->log_in( 'administrator' );
		$this->assertTrue( json_decode( Relevant_Animations_Frontend::config_json( $rules ), true )['report'] );
	}

	public function test_the_list_names_woodmart_and_wpbakery() {
		$names = array_unique( array_values( Relevant_Animations_Theme::ANIMATED ) );
		$this->assertSame( array( 'Woodmart', 'WPBakery' ), array_values( $names ) );
		$this->assertSame( implode( ', ', array_keys( Relevant_Animations_Theme::ANIMATED ) ), Relevant_Animations_Theme::selector() );
	}

	public function test_the_form_has_the_choice() {
		$this->log_in( 'administrator' );
		$_GET = array( 'rule' => 'new' );
		$html = $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
		$_GET = array();
		$this->assertStringContainsString( '<select id="rlan-theme" name="rule[theme]"><option value="skip" selected=\'selected\'>Skip those elements</option>', $html );
	}
}
