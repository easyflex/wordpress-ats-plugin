<?php

class Ats_Field_Config_Provider implements Ats_Config_Interface {
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function get_config(?string $languageIso = null): array
    {
        return [
            [
                'label'           => 'Post titel',
                'wp_field'        => 'post_title',
                'ats_field'       => 'name',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field_post_title',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Post naam',
                'wp_field'        => 'post_name',
                'ats_field'       => 'name',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field_post_name',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'ATS publicatie ID',
                'wp_field'        => '_ats_publication_id',
                'ats_field'       => 'id',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_publication_id',
                'search_operator' => '='
            ],
            [
                'label'           => 'ATS vacature ID',
                'wp_field'        => '_ats_vacancy_id',
                'ats_field'       => 'vacancy.id',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_id',
                'search_operator' => '='
            ],
            [
                'label'           => 'Beschrijving',
                'wp_field'        => 'post_content',
                'ats_field'       => 'description',
                'type'            => 'text',
                'default'         => '',
                'option'          => 'ats_label_for_field_post_content',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Post date',
                'wp_field'        => 'post_date',
                'ats_field'       => null,
                'type'            => 'date',
                'default'         => null,
                'option'          => 'ats_label_for_field_post_date',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Maximum salaris',
                'value_prefix'    => '€ ',
                'wp_field'        => '_ats_vacancy_salary_max',
                'ats_field'       => 'salary.max',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_salary_max',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Miniumum salaris',
                'value_prefix'    => '€ ',
                'wp_field'        => '_ats_vacancy_salary_min',
                'ats_field'       => 'salary.min',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_salary_min',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Salaris termijn (week of maand)',
                'wp_field'        => '_ats_vacancy_salary_type',
                'option'          => 'ats_label_for_field__ats_vacancy_salary_type',
                'ats_field'       => 'salary.type_code',
                'type'            => 'select',
                'options'         => [
                    [
                        'label' => 'Week',
                        'value' => 'week'
                    ],
                    [
                        'label' => 'Month',
                        'value' => 'month'
                    ]
                ],
                'default'         => null,
                'search_operator' => '='
            ],
            [
                'label'           => 'Maximum salaris (vacature)',
                'value_prefix'    => '€ ',
                'wp_field'        => '_ats_publication_vacancy_salary_max',
                'ats_field'       => 'vacancy.salary.max',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_salary_max',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Miniumum salaris (vacature)',
                'value_prefix'    => '€ ',
                'wp_field'        => '_ats_publicationvacancy_salary_min',
                'ats_field'       => 'vacancy.salary.min',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_salary_min',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Salaris termijn (week of maand) (vacature)',
                'wp_field'        => '_ats_publication_vacancy_salary_type',
                'option'          => 'ats_label_for_field__ats_vacancy_salary_type',
                'ats_field'       => 'vacancy.salary.type_code',
                'type'            => 'select',
                'options'         => [

                    [
                        'label' => 'Week',
                        'value' => 'week'
                    ],
                    [
                        'label' => 'Month',
                        'value' => 'month'
                    ]
                ],
                'default'         => null,
                'search_operator' => '='
            ],
            [
                'label'           => 'Vacature start',
                'wp_field'        => '_ats_vacancy_start',
                'ats_field'       => 'start',
                'type'            => 'date',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_start',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Vacature eind',
                'wp_field'        => '_ats_vacancy_end',
                'ats_field'       => 'end',
                'type'            => 'date',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_end',
                'search_operator' => '<='
            ],
            [
                'label'           => 'Vacature deadline',
                'wp_field'        => '_ats_vacancy_deadline',
                'ats_field'       => 'vacancy.deadline',
                'type'            => 'date',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_deadline',
                'search_operator' => '<='
            ],
            [
                'label'           => 'Plaats',
                'wp_field'        => '_ats_vacancy_city',
                'ats_field'       => 'address.city',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_city',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Straatnaam',
                'wp_field'        => '_ats_vacancy_street',
                'ats_field'       => 'address.street',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_street',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Huisnummer',
                'wp_field'        => '_ats_vacancy_house_number',
                'ats_field'       => 'address.house_number',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_house_number',
                'search_operator' => '='
            ],
            [
                'label'           => 'Huisnummer toevoeging',
                'wp_field'        => '_ats_vacancy_house_number_addition',
                'ats_field'       => 'address.house_number_addition',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_house_number_addition',
                'search_operator' => '='
            ],
            [
                'label'           => 'Postcode',
                'wp_field'        => '_ats_vacancy_postal',
                'ats_field'       => 'address.postal',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_postal',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Plaats (vacature)',
                'wp_field'        => '_ats_publication_vacancy_city',
                'ats_field'       => 'vacancy.address.city',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_city',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Straatnaam (vacature)',
                'wp_field'        => '_ats_publication_vacancy_street',
                'ats_field'       => 'vacancy.address.street',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_street',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Huisnummer (vacature)',
                'wp_field'        => '_ats_publication_vacancy_house_number',
                'ats_field'       => 'vacancy.address.house_number',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_house_number',
                'search_operator' => '='
            ],
            [
                'label'           => 'Huisnummer toevoeging (vacature)',
                'wp_field'        => '_ats_publication_vacancy_house_number_addition',
                'ats_field'       => 'vacancy.address.house_number_addition',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_house_number_addition',
                'search_operator' => '='
            ],
            [
                'label'           => 'Postcode (vacature)',
                'wp_field'        => '_ats_publication_vacancy_postal',
                'ats_field'       => 'address.postal',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_postal',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Url pad',
                'wp_field'        => '_ats_vacancy_public_link_path',
                'ats_field'       => 'public_link.slug',
                'type'            => 'text',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_public_link_path',
                'search_operator' => 'LIKE'
            ],
            [
                'label'           => 'Taal',
                'wp_field'        => '_ats_publication_language_code',
                'ats_field'       => 'language.code',
                'type'            => 'select',
                'options'         => Ats_Language_Service::get_instance()->get_all_active_languages_for_select(),
                'render_callback' => [Ats_Language_Service::get_instance(), 'get_native_name_from_iso'],
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_publication_language_code',
                'search_operator' => '='
            ],
            [
                'label'           => 'Minimum aantal uren per week',
                'wp_field'        => '_ats_vacancy_hours_a_week_min',
                'ats_field'       => 'vacancy.hours_a_week.min',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_min_hours_a_week',
                'search_operator' => '>='
            ],
            [
                'label'           => 'Maximum aantal uren per week',
                'wp_field'        => '_ats_vacancy_hours_a_week_max',
                'ats_field'       => 'vacancy.hours_a_week.max',
                'type'            => 'number',
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_max_hours_a_week',
                'search_operator' => '<='
            ],
            [
                'label'           => 'Dienstverband type',
                'wp_field'        => '_ats_vacancy_employment_code',
                'ats_field'       => 'vacancy.employment_code',
                'type'            => 'select',
                'options'         => Ats_Setting_Service::get_instance()->get_all_employment_codes_for_options($languageIso),
                'default'         => null,
                'option'          => 'ats_label_for_field__ats_vacancy_employment_code',
                'search_operator' => '='
            ],
        ];
    }
}
