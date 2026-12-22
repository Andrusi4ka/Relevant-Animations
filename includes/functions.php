<?php
/**
 * Small helpers for the plugin's files: asset versions, enqueueing the
 * plugin's own scripts and styles, and its views.
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version string for a plugin asset: the plugin version plus the file's
 * modification time, so browsers fetch it again whenever it changes.
 *
 * @param string $path Path relative to the plugin folder.
 * @return string
 */
function relevant_animations_asset_version( $path ) {
	$time = @filemtime( RELEVANT_ANIMATIONS_DIR . $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- a missing file just keeps the plain version.
	return $time ? RELEVANT_ANIMATIONS_VERSION . '.' . $time : RELEVANT_ANIMATIONS_VERSION;
}

/**
 * Enqueue assets/css/{name}.css as "relevant-animations-{name}".
 *
 * @param string $name File name without ".css".
 * @return string The handle.
 */
function relevant_animations_enqueue_style( $name ) {
	$handle = 'relevant-animations-' . $name;
	$path   = 'assets/css/' . $name . '.css';
	wp_enqueue_style( $handle, RELEVANT_ANIMATIONS_URL . $path, array(), relevant_animations_asset_version( $path ) );
	return $handle;
}

/**
 * Enqueue assets/js/{name}.js as "relevant-animations-{name}", in the footer.
 *
 * @param string   $name File name without ".js".
 * @param string[] $deps Handles it needs first.
 * @return string The handle.
 */
function relevant_animations_enqueue_script( $name, $deps = array() ) {
	$handle = 'relevant-animations-' . $name;
	$path   = 'assets/js/' . $name . '.js';
	wp_enqueue_script( $handle, RELEVANT_ANIMATIONS_URL . $path, $deps, relevant_animations_asset_version( $path ), true );
	return $handle;
}

/**
 * Print views/{name}.php with the given variables. Only the plugin's own
 * views: the name is a fixed word from the code, never from a request.
 *
 * @param string $name View name.
 * @param array  $args Variables for the view.
 */
function relevant_animations_view( $name, $args = array() ) {
	$file = RELEVANT_ANIMATIONS_DIR . 'views/' . $name . '.php';
	if ( ! preg_match( '/^[a-z0-9-]+$/', $name ) || ! is_readable( $file ) ) {
		return;
	}
	( function ( $file, $args ) {
		extract( $args, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- the plugin's own variables.
		include $file;
	} )( $file, $args );
}
