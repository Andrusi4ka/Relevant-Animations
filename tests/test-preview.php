<?php
/**
 * The rule form's preview (Relevant_Animations_Preview): beside the
 * settings, a device switch, the preview's page in an iframe with the
 * site's animation files, and each device's drawing and screen.
 */

class Test_Relevant_Animations_Preview extends Relevant_Animations_TestCase {

	public function tear_down() {
		$_GET = array();
		parent::tear_down();
	}

	private function form() {
		$this->log_in( 'administrator' );
		$_GET = array();
		return $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) );
	}

	public function test_the_preview_is_beside_the_settings() {
		$html = $this->form();
		$this->assertStringContainsString( '<div class="rlan-settings__cards">', $html );
		$this->assertStringContainsString( '<aside class="rlan-edit__preview">', $html );
		// In the form, after the settings, before the buttons.
		$this->assertLessThan( strpos( $html, '<aside' ), strpos( $html, 'id="rlan-devices"' ) );
		$this->assertLessThan( strpos( $html, 'class="rlan-edit__side"' ), strpos( $html, '<aside' ) );
	}

	public function test_a_button_and_a_drawing_for_each_device() {
		$html = $this->form();
		foreach ( array_keys( Relevant_Animations_Schema::devices() ) as $device ) {
			$this->assertStringContainsString( 'class="rlan-segmented__btn" data-device="' . $device . '"', $html );
			$this->assertStringContainsString( 'assets/images/devices/' . $device . '.svg', $html );
			$this->assertFileExists( RELEVANT_ANIMATIONS_DIR . 'assets/images/devices/' . $device . '.svg' );
			$this->assertArrayHasKey( $device, Relevant_Animations_Preview::SIZES );
			$this->assertArrayHasKey( $device, Relevant_Animations_Preview::DRAWINGS );
		}
		$this->assertStringContainsString( 'data-device="desktop" title="Desktop" aria-pressed="true"', $html );
	}

	public function test_each_screen_has_its_size_and_the_media_query_of_its_device() {
		foreach ( Relevant_Animations_Preview::DRAWINGS as $device => $drawing ) {
			$size   = Relevant_Animations_Preview::SIZES[ $device ];
			$screen = $drawing['screen'];
			$this->assertEqualsWithDelta( $size[0] / $size[1], $screen[2] / $screen[3], 0.01, $device );
		}
		$devices = Relevant_Animations_Schema::devices();
		$this->assertStringContainsString( 'max-width: 767px', $devices['phone'][1] );
		$this->assertLessThanOrEqual( 767, Relevant_Animations_Preview::SIZES['phone'][0] );
		$this->assertGreaterThanOrEqual( 768, Relevant_Animations_Preview::SIZES['tablet'][0] );
		$this->assertLessThanOrEqual( 1024, Relevant_Animations_Preview::SIZES['tablet'][0] );
		$this->assertGreaterThanOrEqual( 1025, Relevant_Animations_Preview::SIZES['desktop'][0] );
	}

	public function test_the_page_in_the_frame_has_the_samples_and_the_animation_files() {
		$page = Relevant_Animations_Preview::frame_document();
		$this->assertStringStartsWith( '<!DOCTYPE html>', ltrim( $page ) );
		foreach ( array( 'assets/css/animate.css', 'assets/css/preview-frame.css', 'assets/js/text.js', 'assets/js/parallax.js', 'assets/js/animate.js' ) as $file ) {
			$this->assertStringContainsString( $file . '?ver=', $page );
		}
		foreach ( array_keys( Relevant_Animations_Schema::types() ) as $type ) {
			$this->assertStringContainsString( 'data-rlan-sample="' . $type . '"', $page );
		}
		// animate.js after the helpers it uses.
		$this->assertLessThan( strpos( $page, 'assets/js/animate.js' ), strpos( $page, 'assets/js/text.js' ) );
	}

	public function test_the_frame_holds_the_page_escaped() {
		$html = $this->form();
		$this->assertMatchesRegularExpression( '/<iframe class="rlan-preview__frame" id="rlan-preview-frame" title="[^"]+" srcdoc="&lt;!DOCTYPE html&gt;/', $html );
		$this->assertStringNotContainsString( '<main class="rlan-frame">', $html );
	}

	public function test_the_preview_knows_the_screens() {
		$data = Relevant_Animations_Preview::data();
		$this->assertSame( Relevant_Animations_Preview::SIZES, $data['sizes'] );
		$this->assertSame( Relevant_Animations_Preview::DRAWINGS, $data['drawings'] );
	}
}
