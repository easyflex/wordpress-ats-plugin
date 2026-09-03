<?php

/**
 * Fired during plugin activation
 *
 * @link       https://302.nl
 * @since      1.0.0
 *
 * @package    Ats
 * @subpackage Ats/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Ats
 * @subpackage Ats/includes
 * @author     302 <info@302.nl>
 */
class Ats_Activator
{
    /**
     * @since    1.0.0
     */
    public static function execute(): void
    {
        Ats_Setting_Service::get_instance()->register();
        Ats_Migrator::get_instance()->setup();

        $cronConfigs = Ats_Cron_Config_Provider::get_config();
        foreach ($cronConfigs as $cronConfig) {
            if (!empty($cronConfig['depend_on']) && !Ats_Setting_Service::get_instance()->has_depend_on_value_set($cronConfig['depend_on'])) {
                continue;
            }

            if (!wp_next_scheduled($cronConfig['name'])) {
                Ats_Cron_Service::get_instance()->new($cronConfig);
            }
        }
    }
}
