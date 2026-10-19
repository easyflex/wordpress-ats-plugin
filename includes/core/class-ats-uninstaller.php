<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://302.nl
 * @since      1.0.0
 *
 * @package    Ats
 * @subpackage Ats/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Ats
 * @subpackage Ats/includes
 * @author     302 <info@302.nl>
 */
class Ats_Uninstaller {

	/**
	 * Fire the logic that is desired when uninstalling
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function execute(): void
    {
        self::delete_options();
        self::delete_posts();
        self::rollback_migrations();
        flush_rewrite_rules();
	}

    private static function delete_options(): void
    {
        $flatSettings = Ats_Setting_Service::get_instance()->get_flat_settings();
        foreach ($flatSettings as $setting) {
            delete_option($setting['name']);
        }

        foreach (Ats_Sync_Monitor_Service::INTERNAL_OPTIONS as $optionName) {
            delete_option($optionName);
        }
    }

    private static function delete_posts(): void
    {
        $posts = get_posts(['post_type' => Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME, 'posts_per_page' => -1]);
        foreach ($posts as $post) {
            wp_delete_post($post->ID, true);
        }
    }

    public static function rollback_migrations(): void
    {
        $migrator = Ats_Migrator::get_instance();
        $migrator->run(null, true);
    }

}
