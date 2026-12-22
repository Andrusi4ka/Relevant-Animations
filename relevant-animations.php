<?php
/**
 * Plugin Name:       Relevant Animations
 * Description:       Animations for any element of the site: pick it by a selector, class or tag, choose an animation for text, images or blocks, set it up, and it plays as the page scrolls.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Relevant AS
 * Author URI:        https://relevant.no/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       relevant-animations
 * Domain Path:       /languages
 * Update URI:        https://github.com/Andrusi4ka/Relevant-Animations
 *
 * @package Relevant_Animations
 */

// No "Plugin URI" on purpose: the Plugins list then shows
// "Version | By Relevant AS | View details | Check for updates".
// "Update URI": updates come from this plugin's GitHub releases, never from
// a plugin of the same folder name on wordpress.org.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RELEVANT_ANIMATIONS_VERSION', '1.0.0' );
define( 'RELEVANT_ANIMATIONS_REPOSITORY', 'https://github.com/Andrusi4ka/Relevant-Animations/' );
define( 'RELEVANT_ANIMATIONS_FILE', __FILE__ );
define( 'RELEVANT_ANIMATIONS_DIR', plugin_dir_path( __FILE__ ) );
define( 'RELEVANT_ANIMATIONS_URL', plugin_dir_url( __FILE__ ) );

require_once RELEVANT_ANIMATIONS_DIR . 'beacon/load.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/functions.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-roles.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-menu.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-roles-page.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-unsaved.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-changelog.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-whats-new.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-updates.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-schema.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-behaviour.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-sanitize.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-rules.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-actions.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-fields.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-pages-field.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-rules-page.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-frontend.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-theme.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-head-css.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-preview.php';
require_once RELEVANT_ANIMATIONS_DIR . 'includes/class-relevant-animations-picker.php';

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'relevant-animations', false, dirname( plugin_basename( RELEVANT_ANIMATIONS_FILE ) ) . '/languages' );
	}
);

Relevant_Animations_Roles::init();
Relevant_Animations_Menu::init();
Relevant_Animations_Roles_Page::init();
Relevant_Animations_Unsaved::init();
Relevant_Animations_Whats_New::init();
Relevant_Animations_Updates::init();
Relevant_Animations_Actions::init();
Relevant_Animations_Rules_Page::init();
Relevant_Animations_Frontend::init();
Relevant_Animations_Picker::init();

// Reports to Relevant (beacon/README.md): never on the site's own pages.
Relevant_Beacon_Loader::plugin( 'relevant-animations', __FILE__, 'Relevant Animations', Relevant_Animations_Roles::ACCESS, 'Andrusi4ka/Relevant-Animations' );
