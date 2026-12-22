<?php
/**
 * Helpers shared by the tests: users of a role, the HTML of an admin page.
 */

abstract class Relevant_Animations_TestCase extends WP_UnitTestCase {

	public function set_up() {
		parent::set_up();
		// The roles with access as the database has them now (an earlier test's
		// tear-down may have read them before its changes were rolled back).
		Relevant_Animations_Roles::forget();
		// Never a real request (the update checker, the beacon's centre): last,
		// after a test's own answer.
		add_filter(
			'pre_http_request',
			function ( $response ) {
				return false === $response ? new WP_Error( 'test', 'No requests in the tests.' ) : $response;
			},
			PHP_INT_MAX
		);
	}

	public function tear_down() {
		Relevant_Animations_Roles::forget();
		parent::tear_down();
	}

	/**
	 * Log in a new user of a role.
	 *
	 * @param string $role Role name.
	 * @return int User ID.
	 */
	protected function log_in( $role ) {
		$id = self::factory()->user->create( array( 'role' => $role ) );
		wp_set_current_user( $id );
		return $id;
	}

	/**
	 * A rule as the form sends it: on, for every device.
	 *
	 * @param string $selector Its selector.
	 * @return array
	 */
	protected function rule( $selector ) {
		return array(
			'enabled'  => '1',
			'selector' => $selector,
			'devices'  => array_keys( Relevant_Animations_Schema::devices() ),
		);
	}

	/**
	 * What a callback prints.
	 *
	 * @param callable $callback Prints a page or a part of it.
	 * @return string
	 */
	protected function printed( $callback ) {
		ob_start();
		call_user_func( $callback );
		return (string) ob_get_clean();
	}
}
