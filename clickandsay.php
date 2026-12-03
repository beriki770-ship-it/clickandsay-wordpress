<?php
/**
 * Plugin Name:       ClickAndSay
 * Plugin URI:        https://clickandsay.com/
 * Description:       Adds the ClickAndSay feedback widget to your site. Clients click on any spot of a page and say what should change.
 * Version:           1.0.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Wild Digital Moments
 * Author URI:        https://wilddigitalmoments.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       clickandsay
 * Domain Path:       /languages
 *
 * @package ClickAndSay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CLICKANDSAY_VERSION', '1.0.1' );
define( 'CLICKANDSAY_FILE', __FILE__ );
define( 'CLICKANDSAY_URL', plugin_dir_url( __FILE__ ) );
define( 'CLICKANDSAY_BASE', 'https://clickandsay.com/' );

require_once __DIR__ . '/includes/class-clickandsay-settings.php';
require_once __DIR__ . '/includes/class-clickandsay-frontend.php';
require_once __DIR__ . '/includes/class-clickandsay-admin.php';

ClickAndSay_Frontend::init();
if ( is_admin() ) {
	ClickAndSay_Admin::init();
}
