<?php

class Ats_Admin_Route_Config_Provider implements Ats_Config_Interface
{
    /**
     * Get the initial url to make a call to get the vacancies
     *
     * @since    1.0.6
     */
    public const INITIAL_PUBLICATIONS_URL = 'api/v1/ats/vacancies/publications';

    public const JOBBOARD_URL = 'api/v1/ats/job-boards';
    public const STATISTICS_URL = 'api/v1/ats/vacancies/publications/%d/job-boards/%d/stats';

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function get_config(): array
    {
        return [
            'ats/v1' => [
                [
                    'route' => '/settings',
                    'methods' => 'GET',
                    'callback' => [Ats_Setting_Service::class, 'get_settings_for_frontend'],
                ],
                [
                    'route' => '/settings',
                    'methods' => 'POST',
                    'callback' => [Ats_Setting_Service::class, 'update_settings'],
                ],
                [
                    'route' => '/vacancies',
                    'methods' => 'GET',
                    'callback' => [Ats_Custom_Post_Type_Service::get_instance(), 'get_posts_for_rest'],
                ],
                [
                    'route' => '/syncs',
                    'methods' => 'GET',
                    'callback' => [Ats_Cron_Service::get_instance(), 'get_next_cron_job_date'],
                ],
                [
                    'route' => '/syncs',
                    'methods' => 'POST',
                    'callback' => [Ats_Sync_Service::get_instance(), 'sync_all'],
                ],
                [
                    'route' => '/migrations',
                    'methods' => 'POST',
                    'callback' => [Ats_Database_Service::get_instance(), 'run_migrations'],
                ],
                [
                    'route' => '/logo',
                    'methods' => 'GET',
                    'callback' => function(): string
                    {
                        return plugins_url('/assets/logo.webp', __DIR__);
                    },
                ],
                [
                    'route' => '/validate-api-settings',
                    'methods' => 'GET',
                    'callback' => [Ats_Api_Call_Service::get_instance(), 'validate_api_key_and_url'],
                ],
                [
                    'route' => '/statistics/chart',
                    'methods' => 'GET',
                    'callback' => [Ats_Statistics_Service::get_instance(), 'get_chart_data'],
                ],
                [
                    'route' => '/languages',
                    'methods' => 'GET',
                    'callback' => [Ats_Language_Service::get_instance(), 'get_all'],
                ],
                [
                    'route' => '/html-for-shortcode',
                    'methods' => 'GET',
                    'callback' => [Ats_Shortcode_Service::get_instance(), 'get_html_for_shortcode'],
                ],
                [
                    'route' => '/reset-designer-settings',
                    'methods' => 'GET',
                    'callback' => [Ats_Setting_Service::get_instance(), 'reset_designer_settings'],
                ],
                [
                    'route' => '/sync-logs',
                    'methods' => 'GET',
                    'callback' => [Ats_log_service::get_instance(), 'get_sync_logs'],
                ],
                [
                    'route' => '/error-logs',
                    'methods' => 'GET',
                    'callback' => [Ats_log_service::get_instance(), 'get_error_logs'],
                ],
                [
                    'route' => '/log-config',
                    'methods' => 'GET',
                    'callback' => [Ats_log_service::get_instance(), 'get_log_config'],
                ],
                [
                    'route' => '/database-info',
                    'methods' => 'GET',
                    'callback' => [Ats_Database_Service::get_instance(), 'get_database_info'],
                ],
            ]
        ];
    }
}