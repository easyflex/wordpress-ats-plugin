<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://302.nl
 * @since      1.0.0
 *
 * @package    Ats
 * @subpackage Ats/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Ats
 * @subpackage Ats/admin
 * @author     302 <info@302.nl>
 */
class Ats_Admin
{
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string $plugin_name The ID of this plugin.
     */
    private string $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string $version The current version of this plugin.
     */
    private string $version;

    /**
     * Initialize the class and set its properties.
     *
     * @param string $plugin_name The name of this plugin.
     * @param string $version The version of this plugin.
     * @since 1.0.0
     */
    public function __construct($plugin_name, $version)
    {
        $this->plugin_name           = $plugin_name;
        $this->version               = $version;
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @return void
     * @since    1.0.0
     */
    public function enqueue_styles(): void
    {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Ats_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Ats_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'dist/app.css', array(), $this->version, 'all');

    }

    /**
     * Register the JavaScript for the admin area.
     *
     * @return void
     * @since    1.0.0
     */
    public function enqueue_scripts(): void
    {

        /**
         * This function is provided for demonstration purposes only.
         *
         * An instance of this class should be passed to the run() function
         * defined in Ats_Loader as all of the hooks are defined
         * in that particular class.
         *
         * The Ats_Loader will then create the relationship
         * between the defined hooks and the functions defined in this
         * class.
         */

        wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'dist/app.iife.js', array('jquery'), $this->version, false);

        wp_localize_script($this->plugin_name, 'WPSettings', [
            'nonce' => wp_create_nonce('wp_rest')
        ]);
    }

    public static function display_plugin_admin_page(): void
    {
        include_once 'partials/ats-admin-display.php';
    }

    public function register_admin_menu(): void
    {
        $icon = require_once('dashboard-icon.php');
        add_menu_page(
            'ATS',
            'ATS',
            'manage_options',
            'ats',
            array(Ats_Admin::class, 'display_plugin_admin_page'),
            $icon,
            10
        );
    }
}
