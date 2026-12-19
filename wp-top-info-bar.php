<?php
/**
 * Plugin Name:       WP Top Bar
 * Plugin URI:        https://github.com/Andrusi4ka/WP-Top-Info-Bar
 * Description:       Adds a configurable information bar at the very top of the site.
 * Version:           4.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Relevant AS
 * Author URI:        https://relevant.no/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-top-info-bar
 * Domain Path:       /languages
 * Update URI:        https://github.com/Andrusi4ka/WP-Top-Info-Bar
 */

// "Update URI": updates come from this plugin's GitHub releases
// (wp_top_info_bar_updates()), never from a wordpress.org plugin of the same folder name.

if (! defined('ABSPATH')) {
	exit;
}

define('WP_TOP_INFO_BAR_VERSION', '4.1.0');
define('WP_TOP_INFO_BAR_REPOSITORY', 'https://github.com/Andrusi4ka/WP-Top-Info-Bar/');
define('WP_TOP_INFO_BAR_FILE', __FILE__);
define('WP_TOP_INFO_BAR_PATH', plugin_dir_path(__FILE__));
define('WP_TOP_INFO_BAR_URL', plugin_dir_url(__FILE__));

require_once WP_TOP_INFO_BAR_PATH . 'beacon/load.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar-settings.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar-sanitizer.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar-palette.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar-admin.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar-frontend.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar-preview.php';
require_once WP_TOP_INFO_BAR_PATH . 'includes/class-wp-top-info-bar.php';

// Reports to Relevant (beacon/README.md): never on the site's own pages.
Relevant_Beacon_Loader::plugin('wp-top-info-bar', __FILE__, 'WP Top Bar', 'manage_options', 'Andrusi4ka/WP-Top-Info-Bar');

/**
 * Whether this copy is a git working copy (a ".git" folder in it): an update replaces the whole folder and would
 * wipe the work in progress, so such a copy is never offered updates.
 *
 * @return bool
 */
function wp_top_info_bar_is_working_copy() {
	return (bool) apply_filters('wp_top_info_bar_is_working_copy', file_exists(WP_TOP_INFO_BAR_PATH . '.git'));
}

/**
 * Updates from the GitHub releases, shown under Plugins like any other update. Not for a git working copy.
 * The site reads the release's update.json (.github/update-json.php), a plain file: GitHub's API allows 60 requests
 * an hour from one server, too few for many sites with many plugins on it ("HTTP status code: 403").
 */
function wp_top_info_bar_updates() {
	$library = WP_TOP_INFO_BAR_PATH . 'vendor/plugin-update-checker/plugin-update-checker.php';
	// Only where WordPress looks for updates: the admin and its cron.
	if ((! is_admin() && ! wp_doing_cron()) || ! file_exists($library) || wp_top_info_bar_is_working_copy()) {
		return;
	}
	require_once $library;

	$checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(WP_TOP_INFO_BAR_REPOSITORY . 'releases/latest/download/update.json', WP_TOP_INFO_BAR_FILE, 'wp-top-info-bar');
	// A file takes no questions: nothing about the site (its versions, its language) goes with the request.
	$checker->addQueryArgFilter('__return_empty_array');
}
add_action('plugins_loaded', 'wp_top_info_bar_updates');

/**
 * Translations from the plugin's languages folder (wp-top-info-bar-{locale}.mo).
 */
function wp_top_info_bar_load_textdomain() {
	load_plugin_textdomain('wp-top-info-bar', false, dirname(plugin_basename(WP_TOP_INFO_BAR_FILE)) . '/languages');
}
add_action('init', 'wp_top_info_bar_load_textdomain');

register_activation_hook(__FILE__, array('WP_Top_Info_Bar', 'activate'));

WP_Top_Info_Bar::instance();
WP_Top_Info_Bar_Preview::init();
