<?php
/**
 * The plugin's one accent color, #2271b1, whatever the user's admin color
 * scheme: set where its pages and windows are, and used by its own styles.
 */

class Test_Relevant_Animations_Colors extends Relevant_Animations_TestCase {

	private function css( $name ) {
		return (string) file_get_contents( RELEVANT_ANIMATIONS_DIR . 'assets/css/' . $name . '.css' );
	}

	public function test_the_pages_and_the_window_set_the_accent_for_wordpress_too() {
		foreach ( array( 'admin', 'whats-new' ) as $name ) {
			$css = $this->css( $name );
			$this->assertStringContainsString( '--rlan-accent: #2271b1;', $css, $name );
			$this->assertStringContainsString( '--wp-admin-theme-color: var(--rlan-accent);', $css, $name );
			$this->assertStringContainsString( '--wp-admin-theme-color-darker-10: var(--rlan-accent-darker);', $css, $name );
		}
		$this->assertStringContainsString( ".rlan-edit,\n.wrap.rlan-settings {", $this->css( 'admin' ) );
	}

	public function test_no_style_takes_the_color_of_the_scheme() {
		foreach ( array( 'admin', 'editor', 'whats-new' ) as $name ) {
			$this->assertStringNotContainsString( 'var(--wp-admin-theme-color,', $this->css( $name ), $name );
		}
		// The accent written once, where it is set.
		$this->assertSame( 0, substr_count( $this->css( 'editor' ), '#2271b1' ) );
		$this->assertSame( 1, substr_count( $this->css( 'admin' ), '#2271b1' ) );
	}

	public function test_the_pages_have_the_classes_the_colors_are_set_on() {
		$this->log_in( 'administrator' );
		$this->assertStringContainsString( '<div class="wrap rlan-edit">', $this->printed( array( 'Relevant_Animations_Rules_Page', 'render' ) ) );
		$this->assertStringContainsString( '<div class="wrap rlan-settings">', (string) file_get_contents( RELEVANT_ANIMATIONS_DIR . 'views/settings-page.php' ) );
	}
}
