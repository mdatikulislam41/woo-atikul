<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://#
 * @since             1.0.0
 * @package           Woo_Atikul
 *
 * @wordpress-plugin
 * Plugin Name:       Woo Templates By Atikul
 * Plugin URI:        https://#
 * Description:       Develop WooCommerce-related template
 * Version:           1.0.0
 * Author:            Atikul Islam
 * Author URI:        https://#/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       woo-atikul
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'WOO_ATIKUL_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-woo-atikul-activator.php
 */
function activate_woo_atikul() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-woo-atikul-activator.php';
	Woo_Atikul_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-woo-atikul-deactivator.php
 */
function deactivate_woo_atikul() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-woo-atikul-deactivator.php';
	Woo_Atikul_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_woo_atikul' );
register_deactivation_hook( __FILE__, 'deactivate_woo_atikul' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-woo-atikul.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_woo_atikul() {

	$plugin = new Woo_Atikul();
	$plugin->run();

}
run_woo_atikul();
