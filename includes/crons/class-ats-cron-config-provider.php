<?php

class Ats_Cron_Config_Provider implements Ats_Config_Interface
{

    public const JOBBOARD_CRON_HOOK_NAME = 'ats_jobboard_cron_hook';

    public const STATISTICS_CRON_HOOK_NAME = 'ats_statistics_cron_hook';
    public const VACANCY_CRON_HOOK_NAME = 'ats_vacancy_cron_hook';

    public const CLEANUP_SYNC_LOGS_HOOK_NAME = 'ats_cleanup_sync_logs_hook';

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function get_config(): array
    {
        return [
            [
                'name' => self::VACANCY_CRON_HOOK_NAME,
                'label' => 'Vacatures',
                'callback' => [Ats_Vacancy_Service::get_instance(), 'sync'],
                'depend_on' => [
                    'callable' =>  [Ats_Api_Call_Service::get_instance(), 'validate_api_key_and_url']
                ],
                'recurrence' => 'hourly',
                'interval' => 900,
            ],
            [
                'name' => self::JOBBOARD_CRON_HOOK_NAME,
                'label' => 'Jobboards',
                'callback' => [Ats_Jobboard_Service::get_instance(), 'sync'],
                'recurrence' => 'hourly',
                'interval' => 900,
                'depend_on' => [
                    'callable' => [Ats_Api_Call_Service::get_instance(), 'validate_api_key_and_url']
                ],
            ],
            [
                'name' => self::STATISTICS_CRON_HOOK_NAME,
                'label' => 'Statistieken',
                'callback' => [Ats_Statistics_Service::get_instance(), 'sync'],
                'recurrence' => 'daily',
                'depend_on' => [
                    'name'  => 'ats_api_send_statistics',
                    'value' => '1',
                ],
                'interval' => 86400,
            ],
            [
                'name' => self::CLEANUP_SYNC_LOGS_HOOK_NAME,
                'label' => 'Sync logs opschonen',
                'callback' => [Ats_log_service::get_instance(), 'cleanup_logs'],
                'recurrence' => 'daily',
                'interval' => 86400,
                'depend_on' => [
                    'name'  => 'ats_api_log_syncs',
                    'value' => '1',
                ],
            ],
        ];
    }
}