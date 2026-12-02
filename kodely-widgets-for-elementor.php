<?php
/**
 * Plugin Name:       Kodely Widgets for Elementor
 * Plugin URI:        https://wordpress.org/plugins/kodely-widgets-for-elementor/
 * Description:       Extra Elementor widgets for teams, services, galleries, testimonials, features, and accordions.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            KodeSolution
 * Author URI:        https://kodesolution.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kodely-widgets-for-elementor
 * Domain Path:       /languages
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KODELY_WIDGETS_VERSION', '1.0.0' );
define( 'KODELY_WIDGETS_FILE', __FILE__ );
define( 'KODELY_WIDGETS_ABS_PATH', plugin_dir_path( __FILE__ ) );
define( 'KODELY_WIDGETS_URI', plugin_dir_url( __FILE__ ) );
define( 'KODELY_WIDGETS_ASSETS_URI', KODELY_WIDGETS_URI . 'assets' );

/**
 * Show an admin notice when Elementor is not active.
 */
function kodely_widgets_missing_elementor_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-warning"><p>';
	echo esc_html__( 'Kodely Widgets for Elementor requires Elementor to be installed and active.', 'kodely-widgets-for-elementor' );
	echo '</p></div>';
}

/**
 * Bootstrap after Elementor is available.
 */
function kodely_widgets_init() {
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/compat.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/security.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/template-loader.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/helpers.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/controls.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/blog-compat.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/class-icons.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/class-plugin.php';

	Kodely_Widgets_Icons::init();
	Kodely_Widgets_Plugin::instance();
}
if ( did_action( 'elementor/loaded' ) ) {
	kodely_widgets_init();
} else {
	add_action( 'elementor/loaded', 'kodely_widgets_init' );
}

/**
 * Always load the widgets manager (needed for Elementor registration).
 * Admin UI pages load only in wp-admin.
 */
function kodely_widgets_admin_init() {
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/security.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/widgets-manager/class-widgets-manager.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/skins-manager/class-skins-manager.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/admin/class-base-colors.php';
	kodely_widgets_widgets_manager();
	kodely_widgets_skins_manager();
	// Front + admin: publish --theme-color1…4 from saved options.
	Kodely_Widgets_Base_Colors::init();

	if ( ! is_admin() ) {
		return;
	}

	require_once KODELY_WIDGETS_ABS_PATH . 'includes/admin/class-admin.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/class-layout-converter.php';
	require_once KODELY_WIDGETS_ABS_PATH . 'includes/admin/class-converter-page.php';

	Kodely_Widgets_Admin::instance();
	Kodely_Widgets_Converter_Page::init();
}
add_action( 'plugins_loaded', 'kodely_widgets_admin_init' );

/**
 * Notice only when Elementor never loaded.
 */
function kodely_widgets_maybe_missing_elementor_notice() {
	if ( did_action( 'elementor/loaded' ) ) {
		return;
	}
	kodely_widgets_missing_elementor_notice();
}
add_action( 'admin_notices', 'kodely_widgets_maybe_missing_elementor_notice' );
