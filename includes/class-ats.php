<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://302.nl
 * @since      1.0.0
 *
 * @package    Ats
 * @subpackage Ats/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Ats
 * @subpackage Ats/includes
 * @author     302 <info@302.nl>
 */
class Ats
{

    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      Ats_Loader $loader Maintains and registers all hooks for the plugin.
     */
    protected Ats_Loader $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string $plugin_name The string used to uniquely identify this plugin.
     */
    protected string $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string $version The current version of the plugin.
     */
    protected string $version;

    /**
     * Define the core functionality of the plugin.
     *
     * Set the plugin name and the plugin version that can be used throughout the plugin.
     * Load the dependencies, define the locale, and set the hooks for the admin area and
     * the public-facing side of the site.
     *
     * @since    1.0.0
     */
    public function __construct()
    {
        if (defined('ATS_VERSION')) {
            $this->version = ATS_VERSION;
        } else {
            $this->version = '1.0.0';
        }
        $this->plugin_name = 'ats';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * Include the following files that make up the plugin:
     *
     * - Ats_Loader. Orchestrates the hooks of the plugin.
     * - Ats_i18n. Defines internationalization functionality.
     * - Ats_Admin. Defines all hooks for the admin area.
     * - Ats_Public. Defines all hooks for the public side of the site.
     *
     * Create an instance of the loader which will be used to register the hooks
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies(): void
    {
        $pluginDirectoryPath = plugin_dir_path(dirname(__FILE__));
        /**
         * Interfaces
         */

        require_once $pluginDirectoryPath . 'includes/ats/class-ats-syncable-interface.php';
        require_once $pluginDirectoryPath . 'includes/core/class-ats-config-interface.php';
        require_once $pluginDirectoryPath . 'includes/core/class-ats-entity-interface.php';
        require_once $pluginDirectoryPath . 'includes/core/class-ats-base-entity.php';


        /**
         * The class responsible optimizing instantiation
         * core plugin.
         */
        require_once $pluginDirectoryPath . 'includes/core/class-ats-base-singleton.php';

        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once $pluginDirectoryPath . 'includes/core/class-ats-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once $pluginDirectoryPath . 'includes/core/class-ats-i18n.php';

        /**
         * The class responsible for calling the ATS API
         * of the plugin.
         */
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-api-call-service.php';

        /**
         * The class responsible for handling the vacancies (service layer between the API and the frontend)
         * of the plugin.
         */
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-vacancy-service.php';
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-jobboard-service.php';
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-statistics-service.php';
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-sync-service.php';
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-sync-monitor-service.php';

        /**
         * The class responsible for getting the custom post types
         * of the plugin.
         */
        require_once $pluginDirectoryPath . 'includes/ats/class-ats-custom-post-type-service.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once $pluginDirectoryPath . 'admin/class-ats-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once $pluginDirectoryPath . 'public/class-ats-public.php';

        /**
         * The class responsible for the definition of the ats vacancy sync cron job
         */
        require_once $pluginDirectoryPath . 'includes/crons/class-ats-cron-service.php';
        require_once $pluginDirectoryPath . 'includes/crons/class-ats-cron-config-provider.php';

        /**
         * The classes responsible for providing frontend service
         */
        require_once $pluginDirectoryPath . 'includes/frontend/class-ats-frontend-service.php';
        require_once $pluginDirectoryPath . 'includes/frontend/class-ats-frontend-config-provider.php';

        /**
         * The classes responsible for providing settings
         */
        require_once $pluginDirectoryPath . 'includes/settings/class-ats-setting-config-provider.php';
        require_once $pluginDirectoryPath . 'includes/settings/class-ats-setting-service.php';
        require_once $pluginDirectoryPath . 'includes/settings/class-ats-cryptography-service.php';

        /**
         * The classes responsible for providing fields
         */
        require_once $pluginDirectoryPath . 'includes/fields/class-ats-field-config-provider.php';
        require_once $pluginDirectoryPath . 'includes/fields/class-ats-field-service.php';

        /**
         * The classes responsible for providing routing
         */
        require_once $pluginDirectoryPath . 'includes/routes/class-ats-admin-route-config-provider.php';
        require_once $pluginDirectoryPath . 'includes/routes/class-ats-route-service.php';

        /**
         * The classes responsible for providing shortcodes
         */
        require_once $pluginDirectoryPath . 'includes/shortcodes/class-ats-shortcode-config-provider.php';
        require_once $pluginDirectoryPath . 'includes/shortcodes/class-ats-shortcode-service.php';

        /**
         * The classes responsible for providing hooks
         */
        require_once $pluginDirectoryPath . 'includes/hooks/class-ats-hook-config-provider.php';
        require_once $pluginDirectoryPath . 'includes/hooks/class-ats-hook-service.php';

        /**
         * The classes responsible for handling migration and database transactions
         */
        require_once $pluginDirectoryPath . 'includes/database/class-ats-database-service.php';
        require_once $pluginDirectoryPath . 'includes/database/class-ats-abstract-migrator.php';
        require_once $pluginDirectoryPath . 'includes/database/class-ats-migrator.php';
        require_once $pluginDirectoryPath . 'includes/database/class-ats-database-config-provider.php';

        /**
         * The class responsible for handling search engine optimization
         */

        require_once $pluginDirectoryPath . 'includes/seo/class-ats-seo-service.php';

        /**
         * The class responsible for handling the language logic
         */
        require_once $pluginDirectoryPath . 'includes/languages/class-ats-language-service.php';

        /**
         * The classes responsible for logging
         */
        require_once $pluginDirectoryPath . 'includes/logs/class-ats-log-service.php';
        require_once $pluginDirectoryPath . 'includes/logs/class-ats-log-config-provider.php';
        require_once $pluginDirectoryPath . 'includes/logs/class-ats-sync-log-entity.php';
        require_once $pluginDirectoryPath . 'includes/logs/class-ats-error-log-entity.php';

        /**
         * Helpers
         */
        require_once $pluginDirectoryPath . 'includes/helpers/class-ats-date-helper.php';
        require_once $pluginDirectoryPath . 'includes/helpers/class-ats-phone-helper.php';

        $this->loader = new Ats_Loader();

    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * Uses the Ats_i18n class in order to set the domain and to register the hook
     * with WordPress.
     *
     * @since    1.0.0
     * @access   private
     * @return void
     */
    private function set_locale(): void
    {

        $plugin_i18n = new Ats_i18n();

        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');

    }

    /**
     * Register admin specific hooks
     * For all others hooks see the Ats_Hook_Service
     *
     * @return void
     *@since    1.0.0
     * @access   private
     */
    private function define_admin_hooks(): void
    {
        $plugin_admin = new Ats_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        $this->loader->add_action('admin_menu', $plugin_admin, 'register_admin_menu');
        $this->loader->add_action('admin_init', Ats_Setting_Service::get_instance(), 'register');
        $this->loader->add_action('rest_api_init', Ats_Route_Service::get_instance(), 'register_admin_routes');
        $this->loader->run();
    }

    /**
     * Register public specific hooks
     * For all others hooks see the Ats_Hook_Service
     *
     * @return void
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks(): void
    {
        $plugin_public = new Ats_Public($this->get_plugin_name(), $this->get_version());
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_styles');
        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        Ats_Hook_Service::get_instance()->register();
        Ats_Shortcode_Service::register();
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     * @return void
     */
    public function run(): void
    {
        $this->loader->run();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @return    string    The name of the plugin.
     * @since     1.0.0
     */
    public function get_plugin_name(): string
    {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @return    Ats_Loader    Orchestrates the hooks of the plugin.
     * @since     1.0.0
     */
    public function get_loader(): Ats_Loader
    {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @return    string    The version number of the plugin.
     * @since     1.0.0
     */
    public function get_version(): string
    {
        return $this->version;
    }

}
