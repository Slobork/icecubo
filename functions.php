<?php
// phpcs:ignore
if (! defined('ABSPATH') ) {
    exit;
}
/**
 * IceCubo
 *
 * @category Theme
 * @package  IceCubo
 * @author   MaxPressy <webmaster@maxpressy.com>
 * @license  GPL v2 or later
 * @link     maxpressy.com
 * 
 * @wordpress-theme
 * Theme Name:         IceCubo
 * Description:        IceCubo is a block-based theme for WordPress.
 * Plugin URI:          https://maxpressy.com/booster-sweeper/asset-cleanup-wordpress-plugin-manager/
 * Description:         Boost the Website speed by sweeping assets your pages do not need!
 * Version:             1.2.7
 * Requires at least:   7.0
 * Requires PHP:        8.0
 *
 * Author URI:          https://maxpressy.com
 * License:             GPL v2 or later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         icecubo
 * Domain Path:         /languages
 */

// Define theme version constant.
define('ICECUBO_VERSION', wp_get_theme()->get('Version'));

/**
 * Include other PHP files with functions and features of the theme.
 */
require_once get_theme_file_path('inc/key.php');
// require_once get_theme_file_path('inc/settings-page.php');
require_once get_theme_file_path('inc/abilities.php');
require_once get_theme_file_path('inc/register-block-patterns.php');
require_once get_theme_file_path('inc/register-block-styles.php');
require_once get_theme_file_path('inc/theme-json-updater.php');

// WooCommerce options.
if (class_exists('WooCommerce')) {
    include_once get_theme_file_path('inc/woocommerce.php');
}
