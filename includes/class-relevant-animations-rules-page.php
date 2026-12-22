<?php
/**
 * Animations → Elements: the editor, as Relevant Slider's. Its elements (the
 * rules) as tiles, the chosen one's settings and preview below them, the
 * Save box beside; all of them saved at once (Relevant_Animations_Actions).
 * assets/js/editor.js keeps the elements in the page while they are changed.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Rules_Page {

	// The element types' icons (dashicons).
	const ICONS = array(
		'text'  => 'dashicons-editor-textcolor',
		'image' => 'dashicons-format-image',
		'block' => 'dashicons-screenoptions',
	);

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function render() {
		if ( ! current_user_can( Relevant_Animations_Roles::ACCESS ) ) {
			return;
		}
		relevant_animations_view(
			'editor',
			array(
				'rules'      => Relevant_Animations_Rules::all(),
				'notice' => self::notice(),
				// The settings' fields show a new element's values until one is chosen.
				'rule'   => Relevant_Animations_Schema::defaults(),
			)
		);
	}

	/**
	 * @return array The notices after "Update": key => [ type, text ].
	 */
	public static function notices() {
		return array(
			'saved'        => array( 'success', __( 'The animations were saved.', 'relevant-animations' ) ),
			'bad-selector' => array( 'error', __( 'An element has a selector the site cannot use, so it was saved turned off. Fix its selector and update again.', 'relevant-animations' ) ),
			'not-saved'    => array( 'error', __( 'Nothing was saved: the editor sent no elements. Please try again.', 'relevant-animations' ) ),
		);
	}

	/**
	 * @return array|null The notice of the link: [ type, text ], or null.
	 */
	private static function notice() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a key of a fixed list.
		$key     = isset( $_GET['rlan_notice'] ) ? sanitize_key( wp_unslash( $_GET['rlan_notice'] ) ) : '';
		$notices = self::notices();
		return isset( $notices[ $key ] ) ? $notices[ $key ] : null;
	}

	/**
	 * The sections of an element's settings, in the menu's order; each is
	 * the view rule-<section>.php.
	 *
	 * @return array section => [ title, dashicon ].
	 */
	public static function sections() {
		return array(
			'element'   => array( __( 'Element', 'relevant-animations' ), 'dashicons-editor-code' ),
			'animation' => array( __( 'Animation', 'relevant-animations' ), 'dashicons-art' ),
			'timing'    => array( __( 'Timing', 'relevant-animations' ), 'dashicons-clock' ),
			'start'     => array( __( 'Start', 'relevant-animations' ), 'dashicons-controls-play' ),
			'where'     => array( __( 'Where', 'relevant-animations' ), 'dashicons-admin-site-alt3' ),
		);
	}

	/**
	 * What the editor's script needs: the elements, a new one's fields, the
	 * names to show on the tiles, and its words.
	 *
	 * @return array
	 */
	public static function editor_data() {
		$rules = array();
		foreach ( Relevant_Animations_Rules::all() as $id => $rule ) {
			$rules[] = array( 'id' => $id ) + $rule;
		}
		$animations = array();
		foreach ( array_keys( Relevant_Animations_Schema::types() ) as $type ) {
			$animations[ $type ] = Relevant_Animations_Schema::animations( $type );
		}
		$devices = array();
		foreach ( Relevant_Animations_Schema::devices() as $key => $device ) {
			$devices[ $key ] = $device[0];
		}
		return array(
			'rules'       => $rules,
			'defaults'    => Relevant_Animations_Schema::defaults(),
			'types'       => Relevant_Animations_Schema::types(),
			'icons'       => self::ICONS,
			'animations'  => $animations,
			'devices'     => $devices,
			'deviceIcons' => Relevant_Animations_Preview::ICONS,
			'texts'       => self::texts(),
		);
	}

	/**
	 * @return array The editor's words.
	 */
	private static function texts() {
		return array(
			'noSelector' => __( 'No selector yet', 'relevant-animations' ),
			'remove'     => __( 'Delete this element? It is gone once you update.', 'relevant-animations' ),
			/* translators: %s: the element's name or selector. */
			'turn'       => __( 'On or off: %s', 'relevant-animations' ),
			/* translators: %s: the element's name or selector. */
			'delete'     => __( 'Delete: %s', 'relevant-animations' ),
			/* translators: %s: the element's name or selector. */
			'duplicate'  => __( 'Duplicate: %s', 'relevant-animations' ),
			/* translators: %s: the element's name or selector. */
			'move'       => __( 'Move: %s. Drag it, or press the arrow keys.', 'relevant-animations' ),
			/* translators: %s: the name or selector of the element copied. */
			'copy'       => __( '%s copy', 'relevant-animations' ),
			// One element, and more (the editor has no other plural forms).
			'count'      => array( self::count( 1 ), self::count( 2 ) ),
		);
	}

	/**
	 * @param int $count How many elements.
	 * @return string "%1$d elements, %2$d on", in the form for that many.
	 */
	public static function count( $count ) {
		/* translators: 1: how many elements, 2: how many of them are on. */
		return _n( '%1$d element, %2$d on', '%1$d elements, %2$d on', $count, 'relevant-animations' );
	}

	/**
	 * The editor's scripts.
	 *
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( 'toplevel_page_' . Relevant_Animations_Menu::SLUG !== $hook ) {
			return;
		}
		$pages = relevant_animations_enqueue_script( 'pages-field' );
		$form  = relevant_animations_enqueue_script( 'rule-edit' );
		wp_localize_script(
			$form,
			'relevantAnimationsEdit',
			array(
				'badSelector' => __( 'This is not a selector the browser understands.', 'relevant-animations' ),
				'notAllowed'  => __( 'A selector may not have < { } ; @ or \\ in it.', 'relevant-animations' ),
				'noSelector'  => __( 'Type the selector of the elements to animate, or pick one on the page.', 'relevant-animations' ),
				'noDevice'    => __( 'Tick at least one device, or the animation plays nowhere.', 'relevant-animations' ),
			)
		);
		relevant_animations_enqueue_style( 'editor' );
		Relevant_Animations_Preview::enqueue();
		$sections = relevant_animations_enqueue_script( 'sections', array( $form ) );
		$drag     = relevant_animations_enqueue_script( 'tiles-drag' );
		$editor   = relevant_animations_enqueue_script( 'editor', array( $pages, $form, $sections, $drag, 'relevant-animations-preview' ) );
		wp_add_inline_script( $editor, 'window.relevantAnimationsEditor = ' . Relevant_Animations_Preview::json( self::editor_data() ) . ';', 'before' );
	}
}
