<?php

class Ats_Setting_Config_Provider implements Ats_Config_Interface
{
    /**
     * The layout type to display a grid.
     *
     * @since    1.0.0
     * @access   public
     */
    public const GRID = 'grid';

    /**
     * The layout type to display a list.
     *
     * @since    1.0.0
     * @access   public
     */
    public const LIST = 'list';

    public const SETTING_SHOULD_BE_DISPLAYED_SUFFIX = '_should_be_displayed';
    public const SETTING_SHOULD_BE_REQUIRED_SUFFIX = '_should_be_required';

    public const VACANCY_OVERVIEW_TITLE_SETTING_BASE_NAME = 'ats_vacancy_overview_post_title';

    public const VACANCY_OVERVIEW_ID_SETTING_BASE_NAME = 'ats_vacancy_overview_post_id';

    public const VACANCY_OVERVIEW_LINK_SETTING_BASE_NAME = 'ats_vacancy_overview_post_link';

    public const STRUCTURED_DATA_FALLBACK_ADDRESS = 'ats_seo_fallback_address';
    public const STRUCTURED_DATA_USE_FALLBACK_ADDRESS = 'ats_use_seo_fallback_address';
    public const STRUCTURED_DATA_FALLBACK_DESCRIPTION = 'ats_seo_fallback_description';
    public const STRUCTURED_DATA_COMPANY_NAME = 'ats_seo_company_name';


    /**
     * @return array<string, mixed>
     */
    public static function get_config(): array
    {
        return [
            'custom_frontend' => [//settings sections
                [
                    'name' => 'custom_frontend_primary_color',
                    'type' => 'color',
                    'label' => 'Primaire kleur',
                    'default' => null,
                    'disabled' => false,
                ],
                [
                    'name' => 'custom_frontend_layout',
                    'type' => 'select',
                    'label' => 'Layout van overzichtspagina',
                    'default' => self::GRID,
                    'disabled' => false,
                    'options' => [
                        [
                            'label' => 'Raster',
                            'value' => self::GRID,
                        ],
                        [
                            'label' => 'Lijst',
                            'value' => self::LIST,
                        ]
                    ]
                ],
                [
                    'name' => 'custom_frontend_display_filtering',
                    'type' => 'select',
                    'label' => 'Filters en sortering vertonen op overzichtspagina',
                    'default' => '0',
                    'options' => self::get_yes_no_options(),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => 'custom_frontend_display_pagination',
                    'type' => 'select',
                    'label' => 'Paginatie vertonen op overzichtspagina <small class="ats_tooltip" data-title="Let op: het kan nodig zijn om de permalinks te flushen">&#9432;</small>',
                    'default' => '0',
                    'options' => self::get_yes_no_options(),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'boolean',
                    ]
                ],
                [
                    'name' => 'custom_frontend_posts_per_page',
                    'type' => 'number',
                    'label' => 'Aantal vacatures per pagina',
                    'default' => 10,
                    'disabled' => false,
                    'depend_on' => [
                        'name' => 'custom_frontend_display_pagination',
                        'value' => '1',
                    ],
                    'arguments' => [
                        'type' => 'integer'
                    ]
                ],
                [
                    'name' => 'custom_frontend_custom_css',
                    'type' => 'text',
                    'label' => 'Custom CSS',
                    'default' => null,
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_vacancy_word_length_preview',
                    'type' => 'number',
                    'disabled' => false,
                    'label' => 'Aantal woorden die per vacature worden vertoond op de vacature overzicht pagina',
                    'default' => 20,
                    'arguments' => [
                        'type' => 'integer'
                    ]
                ],
                [
                    'name' => 'ats_vacancies_overview_display_fields',
                    'type' => 'multi-select',
                    'label' => 'Informatie die per vacature op de overzichtspagina wordt vertoond',
                    'default' => ['post_title', '_ats_vacancy_description'],
                    'options' => Ats_Setting_Service::get_options_for_display_frontend_field_settings(),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'array',
                    ]
                ],
                [
                    'name' => 'ats_vacancy_detail_display_fields',
                    'depend_on' => [
                        'name' => 'custom_frontend_use_plugin_templates',
                        'value' => '1',
                    ],
                    'type' => 'multi-select',
                    'label' => 'Informatie die per vacature op de detailpagina wordt vertoond',
                    'default' => ['post_title', '_ats_vacancy_description'],
                    'options' => Ats_Setting_Service::get_options_for_display_frontend_field_settings(),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'array',
                    ]
                ],
                [
                    'name' => 'custom_frontend_use_plugin_templates',
                    'label' => 'Pagina detail/ single templates van deze plugin gebruiken',
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],

            ],
            'ats_api' => [
                [
                    'name' => 'ats_api_key',
                    'type' => 'text',
                    'label' => 'API Key <small class="ats_tooltip" data-title="Dit veld is verplicht">*</small>',
                    'default' => null,
                    'disabled' => false,
                    'encrypt' => true,
                ],
                [
                    'name' => 'ats_api_url',
                    'type' => 'text',
                    'label' => 'API URL <small class="ats_tooltip" data-title="Dit veld is verplicht">*</small>',
                    'default' => null,
                    'validate' => 'secureUrl',
                    'disabled' => false,
                    'encrypt' => true,
                    'arguments' => [
                        'type' => 'string',
                        'default' => '',
                    ]
                ],
                [
                    'name' => 'ats_use_multilanguage_support',
                    'label' => 'Meertaligheid overnemen uit ATS',
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => 'ats_api_jobboard',
                    'type' => 'select',
                    'label' => 'Vacature bank <small class="ats_tooltip" data-title="Let op: wanneer u hier niets invult worden alle vacatures gebruikt">&#9432;</small>',
                    'default' => '',
                    'options' => array_merge([self::get_empty_option()], Ats_Jobboard_Service::get_instance()->get_all()),
                    'disabled' => false,
                    'arguments' => [
                        'type' => 'integer'
                    ]
                ],
                [
                    'name' => 'ats_use_url_from_jobboard',
                    'label' => 'Urls toepassen zoals gedefinieerd op het geselecteerde jobboard',
                    'default' => "1",
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'disabled' => false,
                    'depend_on' => [
                        'name' => 'ats_api_jobboard',
                        'value' => '',
                        'comparison' => '!=='
                    ],
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => 'ats_find_vacancy_or_attempt_remote_get',
                    'label' => 'Vacatures ophalen indien niet gevonden <small class="ats_tooltip" data-title="Voor deze optie wordt de url structuur zoals bepaald in de vacature bank in ATS gehanteerd. Wanneer een vacature niet gevonden in de wordpress database wordt er een poging gedaan om deze uit ATS op te halen">&#9432;</small>',
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'disabled' => false,
                    'depend_on' => [
                        'name' => 'ats_use_url_from_jobboard',
                        'value' => '1',
                    ],
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => 'ats_api_send_statistics',
                    'label' => 'Statistieken naar ATS versturen',
                    'disabled' => false,
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'depend_on' => [
                        'name' => 'ats_api_jobboard',
                        'comparison' => '!==',
                        'value' => '',
                    ],
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => 'ats_api_log_syncs',
                    'label' => 'Synchronisatie mutaties en errors loggen',
                    'disabled' => false,
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => 'ats_api_sync_log_retention_days',
                    'label' => 'Retentie periode van synchronisatie mutaties en error logs in dagen',
                    'disabled' => false,
                    'default' => '0',
                    'type' => 'number',
                    'options' => self::get_yes_no_options(),
                    'depend_on' => [
                        'name' => 'ats_api_log_syncs',
                        'value' => '1',
                    ],
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => Ats_Sync_Monitor_Service::ALERT_ENABLED_SETTING,
                    'label' => 'E-mail sturen wanneer de vacatures niet automatisch worden bijgewerkt',
                    'disabled' => false,
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => Ats_Sync_Monitor_Service::ALERT_EMAIL_SETTING,
                    'label' => 'E-mailadres(sen) voor deze melding <small class="ats_tooltip" data-title="Meerdere adressen scheiden met een komma. Leeg = het e-mailadres van de WordPress-beheerder">&#9432;</small>',
                    'disabled' => false,
                    'default' => '',
                    'type' => 'text',
                    'depend_on' => [
                        'name' => Ats_Sync_Monitor_Service::ALERT_ENABLED_SETTING,
                        'value' => '1',
                    ],
                    'arguments' => [
                        'type' => 'string'
                    ]
                ],
                [
                    'name' => Ats_Sync_Monitor_Service::ALERT_THRESHOLD_HOURS_SETTING,
                    'label' => 'Melding sturen na dit aantal uren zonder geslaagde synchronisatie',
                    'disabled' => false,
                    'default' => (string) Ats_Sync_Monitor_Service::DEFAULT_THRESHOLD_HOURS,
                    'type' => 'number',
                    'depend_on' => [
                        'name' => Ats_Sync_Monitor_Service::ALERT_ENABLED_SETTING,
                        'value' => '1',
                    ],
                    'arguments' => [
                        'type' => 'integer'
                    ]
                ],
            ],
            'ats_textual' => self::iterate_and_add_languages([
                [
                    'name' => 'ats_search_term_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Label voor het zoekveld van de filtering van de overzichtsschermen',
                    'default' => 'Zoekterm',
                ],
                [
                    'name' => 'ats_sort_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Label voor het sorteerveld van de filtering van de overzichtsschermen',
                    'default' => 'Sorteren',
                ],
                [
                    'name' => 'ats_read_more_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Tekst voor lees meer link op vacature overzicht pagina',
                    'default' => 'Lees meer',
                ],
                [
                    'name' => 'ats_application_form_title',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Titel voor bij het sollicitatieformulier',
                    'default' => 'Sollicitatieformulier',
                ],
                [
                    'name' => 'ats_application_confirm_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Tekst na solliciteren',
                    'default' => 'Hartelijk bedankt voor uw sollicitatie. We nemen zo spoedig mogelijk contact met u op.'
                ],
                [
                    'name' => 'ats_application_upload_file_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Tekst die in het cv-upload invoer veld wordt vertoond',
                    'default' => 'Selecteer een bestand'
                ],
                [
                    'name' => 'ats_application_file_selected_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Tekst die in het cv-upload invoer veld wordt vertoond wanneer een bestand is geselecteerd.',
                    'default' => 'Bestand geselecteerd'
                ],
                [
                    'name' => 'ats_application_submit_button_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Verstuurknop tekst van het sollicitatieformulier',
                    'default' => 'Versturen'
                ],
                [
                    'name' => 'ats_vacancies_not_found_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Geen vacatures gevonden tekst',
                    'default' => 'Momenteel zijn er geen vacatures beschikbaar'
                ],
                [
                    'name' => 'ats_application_misses_fields_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'De foutmelding die wordt vertoond onder het sollicitatieformulier wanneer (ondanks de frontend validatie) er velden ontbreken in de sollicitatie.',
                    'default' => 'Het volgende veld ontbreekt in uw inzending: '
                ],
                [
                    'name' => 'ats_application_phone_invalid_text',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'De foutmelding die wordt vertoond bij het telefoonnummer wanneer het ingevulde nummer geen geldig internationaal nummer oplevert.',
                    'default' => 'Vul een geldig mobiel nummer in, inclusief landcode, bijvoorbeeld +31612345678'
                ],
                [
                    'name' => 'ats_terms_and_conditions_link',
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'De link naar de algemene voorwaarden.',
                    'default' => null
                ],
            ]),
            'ats_label' => self::get_label_config(),
            // These options are used for determining wether to display a field in the application form (only for optional fields) and what the labels of the fields are
            'ats_application_form_fields' => self::iterate_and_add_languages([
                [
                    'name' => 'ats_application_initials',
                    'type' => 'text',
                    'label' => 'Initialen',
                    'default' => 'Initialen',
                    'required' => false,
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_application_firstname',
                    'type' => 'text',
                    'label' => 'Voornaam',
                    'default' => 'Voornaam',
                    'required' => true,
                    'disabled' => false,
                    'editable' => false,
                ],
                [
                    'name' => 'ats_application_insertion',
                    'type' => 'text',
                    'label' => 'Tussenvoegsel',
                    'default' => 'Tussenvoegsel',
                    'required' => false,
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_application_lastname',
                    'type' => 'text',
                    'label' => 'Achternaam',
                    'default' => 'Achternaam',
                    'required' => true,
                    'disabled' => false,
                    'editable' => false,
                ],
                [
                    'name' => 'ats_application_email',
                    'type' => 'text',
                    'label' => 'E-mail',
                    'default' => 'E-mail',
                    'required' => true,
                    'disabled' => false,
                    'editable' => false,
                ],
                [
                    'name' => 'ats_application_phone',
                    'type' => 'text',
                    'label' => 'Telefoonnummer',
                    'default' => 'Telefoonnummer',
                    'required' => false,
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_application_motivation',
                    'type' => 'text',
                    'label' => 'Motivatie',
                    'default' => 'Motivatie',
                    'required' => false,
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_application_cv',
                    'type' => 'text',
                    'label' => 'CV',
                    'default' => 'CV',
                    'required' => false,
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_application_language_code',
                    'type' => 'select',
                    'label' => 'Voorkeurstaal',
                    'default' => 'Voorkeurstaal',
                    'required' => false,
                    'disabled' => false,
                    'options' => Ats_Language_Service::get_instance()->get_all_active_languages_for_select()
                ],
                [
                    'name' => 'ats_application_terms_and_conditions',
                    'type' => 'checkbox',
                    'label' => 'Ik ga akkoord met de algemene voorwaarden',
                    'default' => 'Ik ga akkoord met de algemene voorwaarden',
                    'required' => false,
                    'disabled' => false,
                ],
            ], self::add_layer_of_options_callback('_label')),

            /**
             * used in designer
             * @see Ats_Frontend_Config_Provider::get_config()
             */
            'designer' => self::iterate_and_add_css_classes([
                [
                    'name' => 'ats_background_color',
                    'css_property' => 'background-color',
                    'label' => 'Achtergrond kleur',
                    'type' => 'color',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_color',
                    'css_property' => 'color',
                    'label' => 'Tekst kleur',
                    'type' => 'color',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_border_radius',
                    'css_property' => 'border-radius',
                    'label' => 'Afronding van hoeken in pixels',
                    'type' => 'number',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_padding',
                    'css_property' => 'padding',
                    'label' => 'Binnenmarge in pixels',
                    'type' => 'number',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_margin',
                    'css_property' => 'margin',
                    'label' => 'Buitenmarge in pixels',
                    'type' => 'number',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_letter_spacing',
                    'css_property' => 'letter-spacing',
                    'label' => 'Ruimte tussen letters in pixels',
                    'type' => 'number',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_font_size',
                    'css_property' => 'font-size',
                    'label' => 'Lettergrootte',
                    'type' => 'number',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_border-color',
                    'css_property' => 'border-color',
                    'label' => 'Rand kleur',
                    'type' => 'color',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_border-width',
                    'css_property' => 'border-width',
                    'label' => 'Rand dikte in pixels',
                    'type' => 'number',
                    'disabled' => false,
                ],
                [
                    'name' => 'ats_font_family',
                    'css_property' => 'font-family',
                    'label' => 'Lettertype',
                    'type' => 'select',
                    'disabled' => false,
                    'options' => Ats_Frontend_Config_Provider::get_font_options()
                ],
                [
                    'name' => 'ats_grid_columns',
                    'css_property' => 'grid-template-columns',
                    'label' => 'Kolomweergave',
                    'type' => 'select',
                    'disabled' => false,
                    'options' => Ats_Frontend_Config_Provider::get_grid_options(),
                    'apply_to' => [
                        '.ats_vacancy_overview',
                        '.ats_filtering',
                        '.ats_vacancy_overview__single--tags'
                    ]
                ],
                [
                    'name' => 'ats_gap',
                    'css_property' => 'gap',
                    'label' => 'Kolom tussenruimte',
                    'type' => 'number',
                    'disabled' => false,
                    'apply_to' => [
                        '.ats_vacancy_overview',
                        '.ats_filtering',
                        '.ats_vacancy_overview__single--tags'
                    ]
                ],
            ], self::iterate_and_add_css_breakpoints_callback()),
            'seo' => [
                [
                    'name' => self::STRUCTURED_DATA_USE_FALLBACK_ADDRESS,
                    'label' => 'Fallback adres voor structured data gebruiken, wanneer er geen adres aan de vacature gekoppeld is',
                    'disabled' => false,
                    'default' => '0',
                    'type' => 'select',
                    'options' => self::get_yes_no_options(),
                    'arguments' => [
                        'type' => 'boolean'
                    ]
                ],
                [
                    'name' => self::STRUCTURED_DATA_FALLBACK_ADDRESS,
                    'label' => 'Fallback adres voor structured data',
                    'type' => 'text',
                    'disabled' => false,
                    'depend_on' => [
                        'name' => self::STRUCTURED_DATA_USE_FALLBACK_ADDRESS,
                        'comparison' => '!==',
                        'value' => '0',
                    ],
                ],
                [
                    'name' => self::STRUCTURED_DATA_FALLBACK_DESCRIPTION,
                    'label' => 'Fallback beschrijving voor structured data',
                    'type' => 'text',
                    'disabled' => false,
                ],
                [
                    'name' => self::STRUCTURED_DATA_COMPANY_NAME,
                    'type' => 'text',
                    'disabled' => false,
                    'label' => 'Bedrijfsnaam zoals gebruikt in de structured data',
                    'default' => 'Onbekend',
                ],
            ],
            /**
             * @see Ats_Frontend_Service::create_vacancy_overview_page
             * When changing order check VacancyOverview.vue first
             */
            'ats_vacancy_overview' => self::iterate_and_add_languages([
                [
                    'name' => self::VACANCY_OVERVIEW_LINK_SETTING_BASE_NAME,
                    'label' => 'Vacature overzichtspagina link',
                    'type' => 'text',
                    'disabled' => true
                ],
                [
                    'name' => self::VACANCY_OVERVIEW_TITLE_SETTING_BASE_NAME,
                    'label' => 'Vacature overzichtspagina',
                    'type' => 'text',
                    'disabled' => false
                ],
            ])
        ];
    }

    /**
     * @return array<int, array<int, array<string, mixed>>>
     */
    private static function get_label_config(): array
    {
        $languages = Ats_Language_Service::get_instance()->get_all(null, true);

        return array_map(function ($field) use ($languages) {
            return array_map(function ($language) use ($field) {
                $name = $field['option'] . (empty($language) ? '' : '_lang_' . $language['ISO_639_1']);

                return [
                    'name' => $name,
                    'label' => $field['label'],
                    'type' => 'text',
                    'wp_field' => $field['wp_field'],
                    'language' => $language,
                    'disabled' => false
                ];
            }, $languages);
        }, Ats_Field_Config_Provider::get_config());
    }

    /**
     * @param array<int, array<string, array<int, array<string, string>>|bool|string>>|array<int, array<string, bool|string|null>> $settings
     * @param callable|null $callback
     *
     * @return array<int, array<string, bool|string|null>>
     */
    private static function iterate_and_add_languages(array $settings, ?callable $callback = null): array
    {
        $languages = Ats_Language_Service::get_instance()->get_all(null, true);

        if (empty($languages)) {
            return $settings;
        }

        $iteratedSettings = array_map(function ($setting) use ($languages) {
            return array_map(function ($language) use ($setting) {
                $setting['original_name'] = $setting['name'];
                $name = $setting['name'] . (empty($language) ? '' : '_lang_' . $language['ISO_639_1']);
                $setting['language'] = $language;
                $setting['name'] = $name;

                return $setting;
            }, $languages);
        }, $settings);

        return empty($callback) ? $iteratedSettings : $callback($iteratedSettings);
    }

    /**
     * Adds a layer of options to the config: whether the field is required, should be visible and what the label is.
     * @param string $sourceSettingSuffix
     * @return callable
     */
    private static function add_layer_of_options_callback(string $sourceSettingSuffix): callable
    {
        return function (array $settings) use ($sourceSettingSuffix): array {
            return array_map(function (array $settingSection) use ($sourceSettingSuffix) {
                $sourceSettingsWithSuffix = array_map(function (array $setting) use ($sourceSettingSuffix) {
                    $setting['original_name'] = array_key_exists('original_name', $setting) ? $setting['original_name'] : $setting['name'];
                    $setting['name'] .= $sourceSettingSuffix;

                    return $setting;
                }, $settingSection);

                $shouldBeDisplayedSettings = array_map(function (array $setting) {
                    $setting['name'] = $setting['name'] . self::SETTING_SHOULD_BE_DISPLAYED_SUFFIX;
                    $setting['label'] = $setting['label'] . ' vertonen';
                    $setting['type'] = 'select';
                    $setting['default'] = '1';
                    $setting['options'] = self::get_yes_no_options();

                    return $setting;
                }, $sourceSettingsWithSuffix);

                $shouldBeRequiredSettings = array_map(function (array $setting) {
                    $setting['default'] = '0';
                    $setting['name'] = $setting['original_name'] . (empty($setting['language']) ? '' : '_lang_' . $setting['language']['ISO_639_1']) . self::SETTING_SHOULD_BE_REQUIRED_SUFFIX;

                    return $setting;
                }, $shouldBeDisplayedSettings);

                return [
                    'display_options' => $shouldBeDisplayedSettings,
                    'required_options' => $shouldBeRequiredSettings,
                    'label_options' => $sourceSettingsWithSuffix,
                ];
            }, $settings);
        };
    }

    /**
     * @param array<int, mixed> $settings
     * @param callable|null $callback
     *
     * @return array<int, mixed>
     */
    private static function iterate_and_add_css_classes(array $settings, ?callable $callback = null): array
    {
        $cssClasses = Ats_Frontend_Config_Provider::get_config()['editable_css_identifiers'];
        $iteratedSettings = array_map(function ($cssClass) use ($settings) {
            $cssClassConfig = array_map(function ($setting) use ($cssClass) {
                if (isset($setting['apply_to']) && !in_array($cssClass['value'], $setting['apply_to'])) {
                    return [];
                }

                $setting['class_info'] = $cssClass;
                $setting['name'] .= '_' . str_replace('.', '', $cssClass['value']);

                return $setting;
            }, $settings);

            return array_filter($cssClassConfig, function (array $setting) {
                return !empty($setting);
            });
        }, $cssClasses);

        return empty($callback) ? $iteratedSettings : $callback($iteratedSettings);
    }

    private static function iterate_and_add_css_breakpoints_callback(): callable
    {
        return function (array $settingSections, ?callable $callback = null): array {
            $breakpoints = Ats_Frontend_Config_Provider::get_config()['css_breakpoints'];
            $iteratedSettings = array_reduce($breakpoints, function ($carry, $breakpoint) use ($settingSections) {
                $key = $breakpoint['label'] . '_' . $breakpoint['value'];
                $carry[$key] = array_map(function ($settingSection) use ($breakpoint) {
                    return array_map(function ($setting) use ($breakpoint) {
                        $setting['breakpoint_info'] = $breakpoint;
                        $setting['name'] .= '_' . strtolower($breakpoint['label']);

                        return $setting;
                    }, $settingSection);
                }, $settingSections);

                return $carry;
            }, []);

            return empty($callback) ? $iteratedSettings : $callback($iteratedSettings);
        };
    }

    /**
     * @return array<int, array<string, int|string>>
     */
    public static function get_yes_no_options(): array
    {
        return [
            [
                'value' => "1",
                'label' => 'Ja'
            ],
            [
                'value' => "0",
                'label' => 'Nee'
            ]
        ];
    }

    /**
     * @return string[]
     */
    private static function get_empty_option(): array
    {
        return [
            'value' => "",
            'label' => 'Maak een keuze'
        ];
    }
}