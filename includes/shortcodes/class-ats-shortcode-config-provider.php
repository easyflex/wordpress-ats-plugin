<?php

class Ats_Shortcode_Config_Provider implements Ats_Config_Interface
{

    /**
     * @return array<int, array{name: string, callback:callable}>
     */
    public static function get_config(): array
    {
        return [
            [
                'name'      => 'ats_vacancy_overview',
                'callback' => [Ats_Custom_Post_Type_Service::get_instance(), 'get_ats_post_overview']
            ],
            [
                'name'      => 'ats_application_form',
                'callback' => [Ats_Frontend_Service::get_instance(), 'render_shortcode_application_form']
            ],
            [
                'name'      => 'ats_vacancy_field',
                'callback' => [Ats_Frontend_Service::get_instance(), 'render_vacancy_field']
            ]
        ];
    }
}