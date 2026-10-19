<?php

class Ats_Frontend_Service extends Ats_Base_Singleton
{
    public function get_custom_css(): void
    {
        $customCss = get_option('custom_frontend_custom_css');

        if (empty($customCss)) {
            return;
        }

        $this->add_css_inline($customCss, '_custom');
    }

    private function add_css_inline(string $customCss, string $handleSuffix): void
    {
        add_action('wp_enqueue_scripts', function () use ($customCss, $handleSuffix) {
            $handle = 'ats' . $handleSuffix;
            wp_register_style($handle, false);
            wp_enqueue_style($handle);
            wp_add_inline_style($handle, $customCss);
        });
    }

    public function render_css_from_settings(): void
    {
        $designerSettings = $this->get_designer_css();
        $css = ':root { ' . $this->get_css_variables_from_settings() . '; }' . $designerSettings;

        $this->add_css_inline($css, '_settings');
    }

    public function get_css_variables_from_settings(): string
    {
        $primaryColor       = Ats_Setting_Service::get_instance()->get_primary_color();
        $primaryColorCss    = '';
        $primaryColorCssRgb = '';

        if ( ! empty($primaryColor)) {
            $primaryColorCss = '--ats-primary-color: ' . $primaryColor . ';';
            list($r, $g, $b) = sscanf(ltrim($primaryColor, '#'), "%02x%02x%02x");
            $primaryColorCssRgb = '--ats-primary-color-rgb: ' . $r . ',' . $g . ',' . $b . ';';
        }

        return $primaryColorCss . $primaryColorCssRgb;
    }

    public function show_not_found(): void
    {
        $option = get_option('ats_vacancies_not_found_text', 'Momenteel zijn er geen vacatures beschikbaar');
        echo '<p>' . $option . '</p>';
    }

    public function render_application_form(int $wpPostId): void
    {
        set_query_var('ats_vacancy_id', $wpPostId);
        include dirname(__DIR__, 2) . '/public/templates/components/application-form.php';
    }

    /**
     * @param array<string, int>|null $parameters
     */
    public function render_shortcode_application_form(?array $parameters = []): ?string
    {
        ob_start();
        $arguments   = shortcode_atts(['post_id' => null], $parameters, 'ats_application_form');
        $this->set_query_variables_for_application_form((int) $arguments['post_id']);
        $this->render_application_form((int) $arguments['post_id']);
        return ob_get_clean();
    }

    /**
     * @param array<string, string>|null $parameters
     *
     * @return string|null
     */
    public function render_vacancy_field(?array $parameters = []): ?string
    {
        if (!is_singular(Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME)) {
            return null;
        }

        $arguments = shortcode_atts(['wp_field' => ''], $parameters, 'ats_vacancy_field');
        if (empty($arguments['wp_field'])) {
            return null;
        }

        $vacancy = get_post(get_the_ID());
        $value = property_exists($vacancy, $arguments['wp_field']) ? $vacancy->{$arguments['wp_field']} : null;
        $fieldService = Ats_Field_Service::get_instance();
        if ($fieldService->is_meta_input_field($arguments['wp_field'])) {
            $value = (string) get_post_meta(get_the_ID(), $arguments['wp_field'], true);
        }

        $fieldConfig = $fieldService->get_field_config_by_value($arguments['wp_field']);
        $languageIso = Ats_Language_Service::get_language_ISO_for_post(get_the_ID());
        $moTranslator = Ats_Language_Service::get_instance()->get_mo_translator_for_language_iso($languageIso);
        return $fieldService->get_field_value($value, $fieldConfig, $moTranslator);
    }

    public function render_filters_and_sorting(?string $languageIso = null): void
    {
        $displayFiltering = get_option('custom_frontend_display_filtering');
        if ( ! $displayFiltering) {
            return;
        }

        $fieldConfig = Ats_Field_Service::get_instance()->get_fields_for_sorting_and_filtering($languageIso);
        $sortText    = Ats_Field_Service::get_label_for_field(Ats_Setting_Service::get_instance()->find('ats_sort_text'), true, $languageIso);

        ob_start();
        set_query_var('ats_vacancies_overview_display_fields', $fieldConfig);
        set_query_var('ats_sort_text', $sortText);
        include dirname(__DIR__, 2) . '/public/templates/components/filtering.php';
        echo ob_get_clean();
    }

    /**
     * @return void
     */
    public function render_pagination(): void
    {
        $displayPagination = get_query_var('ats_pagination_query');

        if ( ! $displayPagination) {
            return;
        }

        $this->set_pagination_query_arguments();

        ob_start();
        include dirname(__DIR__, 2) . '/public/templates/components/pagination.php';
        echo ob_get_clean();
    }

    /**
     * This function sets the arguments later given to paginate_links() in the pagination template
     * @return void
     */
    private function set_pagination_query_arguments(): void
    {
        $paginationQuery  = get_query_var('ats_pagination_query');
        $getParameter     = filter_input(INPUT_GET, 'paged');

        $arguments = [
            'total'     => $paginationQuery->max_num_pages,
            'paged'     => esc_sql(empty($getParameter) ? get_query_var('paged', 1) : $getParameter),
            'prev_text' => '&lsaquo;',
            'next_text' => '&rsaquo;',
        ];

        set_query_var('ats_pagination_query_arguments', $arguments);
    }

    /**
     * @return void
     */
    public function set_read_more_button(?string $languageIso = null): void
    {
        $label = Ats_Field_Service::get_label_for_field(Ats_Setting_Service::get_instance()->find('ats_read_more_text'), true, $languageIso);
        set_query_var('ats_read_more', function () use ($label) {
            echo $label;
        });
    }

    /**
     * @param string $content
     *
     * @return string|null
     */
    public function ats_load_single_template(string $content): ?string
    {
        if ( ! is_singular(Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME)) {
            return $content;
        }

        $custom_template = dirname(__DIR__, 2) . '/public/templates/single-ats_vacancies.php';
        $postId          = get_the_ID();
        $wpPost          = get_post($postId);
        $languageIso     = Ats_Language_Service::get_language_ISO_for_post($postId);
        $moTranslator    = Ats_Language_Service::get_instance()->get_mo_translator_for_language_iso($languageIso);

        $setFields       = get_option('ats_vacancy_detail_display_fields', ['post_title', '_ats_vacancy_description']);
        $availableFields = Ats_Custom_Post_Type_Service::get_instance()->get_available_fields_lazy_load_metas($wpPost, $setFields, $moTranslator, $languageIso);

        if (empty($availableFields)) {
            $this->show_not_found();
            return null;
        }

        set_query_var('ats_vacancy', $availableFields);
        $this->set_query_variables_for_application_form($wpPost->ID);
        $this->render_css_from_settings();
        $this->get_custom_css();

        if (file_exists($custom_template)) {
            ob_start();
            include($custom_template);
            $template_content = ob_get_clean();
            $content          = $template_content;
        }

        return $content;
    }

    private function set_query_variables_for_application_form(?int $wpPostId = null): void
    {
        $languageIso = null;
        if (get_option('ats_use_multilanguage_support') === '1' && !empty($wpPostId)) {
            $languageIso = Ats_Language_Service::get_language_ISO_for_post($wpPostId);
        }

        set_query_var('ats_application_fields', Ats_Setting_Service::get_instance()->get_fields_for_application_form($languageIso));
        set_query_var('ats_application_texts', Ats_Setting_Service::get_instance()->get_text_for_application_form($languageIso));
        set_query_var('ats_application_translations', $this->get_translations_for_application_form($languageIso));
    }

    /**
     * Fixed (not admin-configurable) strings in the application form, translated to the vacancy language via the .mo files.
     *
     * @param string|null $languageIso
     *
     * @return array<string, string>
     */
    private function get_translations_for_application_form(?string $languageIso): array
    {
        $moTranslator = Ats_Language_Service::get_instance()->get_mo_translator_for_language_iso($languageIso);
        $keys         = ['country_code', 'search_country'];

        $translations = array_combine($keys, array_map(function (string $key) use ($moTranslator) {
            return empty($moTranslator) ? $key : $moTranslator->translate($key);
        }, $keys));

        // BCP 47 tag for Intl.DisplayNames in the browser: vacancy language when set, site locale otherwise.
        $translations['locale'] = empty($languageIso) ? str_replace('_', '-', get_locale()) : strtolower($languageIso);

        return $translations;
    }

    public function find_vacancy_or_attempt_remote_get(WP_Query $content): WP_Query
    {
        if (empty($content->query['name'])) {
            return $content;
        }

        if (is_singular(Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME)) {
            return $content;
        }

        $slug = Ats_Jobboard_Service::get_instance()->determine_slug();
        if ( ! in_array($slug, $this->get_current_url_segments())) {
            return $content;
        }

        if ( ! Ats_Jobboard_Service::get_instance()->setting_is_active('ats_find_vacancy_or_attempt_remote_get')) {
            return $content;
        }

        Ats_Api_Call_Service::get_instance()->get_ats_publication_by_url($content->query['name']);

        return $content;
    }

    /**
     * @return array<string>
     */
    public function get_current_url_segments(): array
    {
        global $wp;
        $path = $wp->request;

        return explode('/', trim($path, '/'));
    }

    public function get_designer_css(): string
    {
        $withValue = array_map(function(array $settingScope) {
                return array_map(function ($setting) {
                    return [
                        'identifier'      => $setting['class_info']['value'],
                        'css_property'    => $setting['css_property'],
                        'breakpoint_info' => $setting['breakpoint_info'],
                        'type'            => $setting['type'],
                        'value'           => get_option($setting['name'], null)
                    ];
                }, $settingScope);
        }, array_merge(...array_values(Ats_Setting_Config_Provider::get_config()['designer'])));

        $filteredSettings = array_merge(...array_filter(array_map(function ($settingScope) {
            return array_filter($settingScope, function ($setting) {
                return !empty($setting['value']);
            });
        }, $withValue), function($setting) {
            return !empty($setting);
        }));

        $cssString = '';

        foreach ($filteredSettings as $setting) {
            $singleCssString = $setting['identifier'] . '{' . $setting['css_property'] . ':' . $setting['value'] . ($setting['type'] === 'number' ? 'px' : '') . ' !important}';

            if (empty($setting['breakpoint_info']['value'])) {
                $cssString .= $singleCssString;
                continue;
            }

            $cssString .= '@media screen and (max-width: ' . $setting['breakpoint_info']['value'] . 'px) {' . $singleCssString . '}';
        }

        return $cssString;
    }

    /**
     * @param array{disabled: boolean, label: non-empty-string, language?: array<string, string>, name:non-empty-string, original_name:non-empty-string, type: non-empty-string, value: string} $setting
     *
     * @return string|null
     */
    public static function create_vacancy_overview_page(array $setting): ?string
    {
        $pageAttributes = [
           'title'       => $setting['value'], // difference between wp_query and wp_insert_post ;(
           'post_title'  => $setting['value'],
           'post_status' => 'publish',
           'post_type'   => 'page'
        ];

        $query = new WP_Query($pageAttributes);
        if ($query->have_posts()) {
            $pageAttributes['ID'] = $query->post->ID;
            $page = wp_update_post($pageAttributes, true);
        } else {
            $pageAttributes['post_content'] = array_key_exists('language', $setting) && empty($setting['language']) ? '[ats_vacancy_overview]' : '[ats_vacancy_overview language=' . $setting['language']['ISO_639_1'] . ']';
            $page = wp_insert_post($pageAttributes, true);
        }

        if (is_wp_error($page)) {
            return 'Er is iets misgegaan tijdens het aanmaken van de pagina ' . $setting['value'];
        }

        update_option($setting['name'], $setting['value']);
        if ($query->have_posts()) {
            return null;
        }

        $linkOptionName = str_replace(
            Ats_Setting_Config_Provider::VACANCY_OVERVIEW_TITLE_SETTING_BASE_NAME,
            Ats_Setting_Config_Provider::VACANCY_OVERVIEW_LINK_SETTING_BASE_NAME,
            $setting['name']
        );

        update_option($linkOptionName, get_permalink($page));
        return null;
    }

    public function set_pagination_query_for_homepage(WP_Query $query): void
    {
        if (is_admin()) {
            return;
        }

        if (array_key_exists('paged', $query->query) && !empty($query->query['paged'])) {
            $query->set('paged', $query->query['paged']);
            return;
        }

        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $query->set('paged', $paged);
    }
}