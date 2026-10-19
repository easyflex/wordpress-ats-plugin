<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://302.nl
 * @since             0.0.1
 * @package           Ats
 *
 * @wordpress-plugin
 * Plugin Name:       ATS
 * Plugin URI:        https://302.nl
 * Description:       Deze plugin stelt u in staat om met één handomdraai uw vacatures van ATS op uw wordpress website te vertonen.
 * Version:           1.0.30
 * Author:            302
 * Author URI:        https://302.nl/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ats
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

require_once plugin_dir_path(__FILE__) . 'plugins/plugin-update-checker-5.5/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v5p5\Vcs\PluginUpdateChecker;
use YahnisElsts\PluginUpdateChecker\v5p5\Vcs\GitHubApi;

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'ATS_VERSION', '1.0.30' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-ats-activator.php
 * @return void
 */
function activate_ats(): void
{
	require_once plugin_dir_path(__FILE__) . 'includes/core/class-ats-activator.php';
	Ats_Activator::execute();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-ats-deactivator.php
 * @return void
 */
function deactivate_ats(): void
{
	require_once plugin_dir_path(__FILE__) . 'includes/core/class-ats-deactivator.php';
	Ats_Deactivator::execute();
}

function uninstall_ats(): void
{
    require_once plugin_dir_path(__FILE__) . 'includes/core/class-ats-uninstaller.php';
    Ats_Uninstaller::execute();
}

register_activation_hook( __FILE__, 'activate_ats' );
register_deactivation_hook( __FILE__, 'deactivate_ats' );
register_uninstall_hook( __FILE__, 'uninstall_ats' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-ats.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 * @return void
 */
function run_ats(): void
{

	$plugin = new Ats();
	$plugin->run();

    new PluginUpdateChecker(
        new GitHubApi('https://github.com/easyflex/wordpress-ats-plugin/'),
        __FILE__,
        'wordpress-ats-plugin'
    );
}

run_ats();