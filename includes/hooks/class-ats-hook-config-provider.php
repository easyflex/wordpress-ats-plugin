<?php

class Ats_Hook_Config_Provider implements Ats_Config_Interface
{
    /**
     * @return array{actions: array<int, array{name: string, component: mixed, callback: string}>, filters: array<int, array{name: string, component: mixed, callback: string}>}
     */
    public static function get_config(): array
    {
        return [
            'actions' => [
                [
                    'name'      => 'update_option_ats_api_key',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute'
                ],
                [
                    'name'      => 'update_option_ats_api_url',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute'
                ],
                [
                    'name'      => 'update_option_ats_api_jobboard',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute'
                ],
                [
                    'name'      => 'add_option_ats_api_url',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute'
                ],
                [
                    'name'      => 'add_option_ats_api_key',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute'
                ],
                [
                    'name'      => 'add_option_ats_api_jobboard',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute'
                ],
                [
                    'name'      => 'wp_ajax_nopriv_ats_process_cv',
                    'component' => Ats_Api_Call_Service::get_instance(),
                    'callback'  => 'process_post_ajax_cv',
                ],
                [
                    'name'      => 'wp_ajax_nopriv_ats_process_application',
                    'component' => Ats_Api_Call_Service::get_instance(),
                    'callback'  => 'process_post_ajax_application',
                ],
                [
                    'name'      => 'wp_ajax_ats_process_cv',
                    'component' => Ats_Api_Call_Service::get_instance(),
                    'callback'  => 'process_post_ajax_cv',
                ],
                [
                    'name'      => 'wp_ajax_ats_process_application',
                    'component' => Ats_Api_Call_Service::get_instance(),
                    'callback'  => 'process_post_ajax_application',
                ],
                [
                    'name'      => 'wp_ajax_ats_auto_trigger_cron',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'ajax_trigger_cron',
                ],
                [
                    'name'      => 'wp_ajax_nopriv_ats_auto_trigger_cron',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'ajax_trigger_cron',
                ],
                [
                    'name'      => Ats_Cron_Config_Provider::VACANCY_CRON_HOOK_NAME,
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute_vacancy_cron',
                ],
                [
                    'name'      => Ats_Cron_Config_Provider::JOBBOARD_CRON_HOOK_NAME,
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'execute_jobboard_cron',
                ],
                [
                    'name'      => 'init',
                    'component' => Ats_Cron_Service::get_instance(),
                    'callback'  => 'force_spawn_cron',
                    'priority'  => 999,
                ],
                [
                    'name'      => 'init',
                    'component' => Ats_Sync_Monitor_Service::get_instance(),
                    'callback'  => 'check_and_notify',
                    'depend_on' => [
                        'name'  => Ats_Sync_Monitor_Service::ALERT_ENABLED_SETTING,
                        'value' => '1',
                    ],
                ],
                [
                    'name'      => 'admin_init',
                    'component' => Ats_Setting_Service::get_instance(),
                    'callback'  => 'register',
                ],
                [
                    'name'      => 'rest_api_init',
                    'component' => Ats_Route_Service::class,
                    'callback'  => 'register_admin_routes',
                ],
                [
                    'name'      => 'init',
                    'component' => Ats_Custom_Post_Type_Service::get_instance(),
                    'callback'  => 'register',
                ],
                [
                    'name'      => 'init',
                    'component' => Ats_Database_Service::get_instance(),
                    'callback'  => 'run_migrations_and_seeders',
                ],
                [
                    'name'      => 'init',
                    'component' => Ats_Route_Service::get_instance(),
                    'callback'  => 'add_rewrite_rules_for_jobboard_defined_url_structure',
                ],
                [
                    'name'      => 'wp_ajax_nopriv_ats_process_application',
                    'component' => Ats_Statistics_Service::get_instance(),
                    'callback'  => 'process_application',
                ],
                [
                    'name'      => 'wp_ajax_ats_process_application',
                    'component' => Ats_Statistics_Service::get_instance(),
                    'callback'  => 'process_application',
                ],
                [
                    'name'      => 'pre_get_posts',
                    'component' => Ats_Frontend_Service::get_instance(),
                    'callback'  => 'set_pagination_query_for_homepage',
                ],
                [
                    'name'      => 'plugins_loaded',
                    'component' => Ats_Language_Service::get_instance(),
                    'callback'  => 'load_plugin_text_domain',
                ],
            ],
            'filters' => [
                [
                    'name'      => 'pre_get_posts',
                    'component' => Ats_Frontend_Service::get_instance(),
                    'callback'  => 'find_vacancy_or_attempt_remote_get',
                    'priority'  => 10,
                    'depend_on' => [
                        [
                            'name' => 'ats_find_vacancy_or_attempt_remote_get',
                            'value' => "1",
                        ],
                        [
                            'name' => 'ats_api_jobboard',
                            'comparison' => '!==',
                            'value' => '',
                        ]
                    ]
                ],
                [
                    'name'      => 'the_content',
                    'component' => Ats_Frontend_Service::get_instance(),
                    'callback'  => 'ats_load_single_template',
                    'priority'  => 7,
                    'depend_on' => [
                        'name' => 'custom_frontend_use_plugin_templates',
                        'value' => "1",
                    ]
                ],
                [
                    'name'      => 'template_redirect',
                    'component' => Ats_Statistics_Service::get_instance(),
                    'callback'  => 'process_view',
                    'priority'  => 10,
                    'depend_on' => [
                        'name' => 'ats_api_send_statistics',
                        'value' => "1",
                    ]
                ],
            ]
        ];
    }
}
