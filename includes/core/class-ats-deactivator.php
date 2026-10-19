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
class Ats_Deactivator {

	/**
	 * Fire the logic that is desired when deactivating
	 *
	 * Stop the cron job
	 *
	 * @since    1.0.0
	 */
	public static function execute(): void
    {
        $cronHooks     = Ats_Cron_Config_Provider::get_config();
        $cronHookNames = array_column($cronHooks, 'name');

        foreach($cronHookNames as $cronHookName) {
            Ats_Cron_Service::get_instance()->unregister($cronHookName);
        }
    }

}
