<?php
/**
 * PHPUnit bootstrap: the WordPress test suite (wp-phpunit, installed by
 * Composer) with this plugin loaded as a must-use plugin.
 */

$relevant_animations_root = dirname( __DIR__ );
$relevant_animations_deps = $relevant_animations_root . '/tests/vendor';

if ( ! file_exists( $relevant_animations_deps . '/autoload.php' ) ) {
	fwrite( STDERR, "Run `composer install` first (see tests/README.md).\n" );
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $relevant_animations_deps . '/yoast/phpunit-polyfills' );
putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' );

$relevant_animations_tests_dir = $relevant_animations_deps . '/wp-phpunit/wp-phpunit';
require_once $relevant_animations_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	function () use ( $relevant_animations_root ) {
		require $relevant_animations_root . '/relevant-animations.php';
	}
);

require $relevant_animations_tests_dir . '/includes/bootstrap.php';
require __DIR__ . '/class-relevant-animations-testcase.php';
