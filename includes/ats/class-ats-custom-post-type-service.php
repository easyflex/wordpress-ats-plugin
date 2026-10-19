<?php

class Ats_Custom_Post_Type_Service extends Ats_Base_Singleton
{
    public const CUSTOM_POST_TYPE_NAME = 'ats_vacancies';

    private const QUERY_ATTRIBUTES = [
        'post_type'   => self::CUSTOM_POST_TYPE_NAME,
        'post_status' => 'publish',
    ];

    /**
     * @param array<string, mixed> $parameters
     * @param string|null $path
     */
    public function get_ats_post_overview(array $parameters, ?string $path = null): ?string
    {
        ob_start();
        $arguments = shortcode_atts(['language' => null], $parameters, 'ats_vacancy_overview');

        if (!$this->prepare_render_template($arguments['language'])) {
            return ob_get_clean();
        }

        $this->render_template($path);
        Ats_Frontend_Service::get_instance()->render_pagination();
        wp_reset_postdata();

        return ob_get_clean();
    }

    /**
     * @param bool|null $paginated
     *
     * @return array<int, WP_Post>
     */
    public function get_posts(?bool $paginated = true, ?string $language = null): array
    {
        $queryAttributes = $this->get_overview_query_attributes($paginated, $language);
        $query           = new WP_Query($queryAttributes);

        if ($paginated) {
            $this->set_pagination_query_var($query, $queryAttributes);
        }

        return $query->posts;
    }

    /**
     * Used to give the vacancies to the public templates
     * @return array<int, array<string, mixed>>
     */
    public function get_posts_for_public_templates(string $reduceToOption, ?string $language = null): array
    {
        $setFields = get_option($reduceToOption, ['post_title', '_ats_vacancy_description']);

        if (empty($setFields)) {
            return [];
        }

        $vacancies = $this->get_posts(true, $language);

        if (empty($vacancies)) {
            return [];
        }

        return $this->get_available_fields_collection($vacancies, $setFields, $language);
    }

    /**
     * Used to give the vacancies to the vue frontend
     *
     * @param WP_REST_Request $request
     * @param bool|null $withPostMeta
     *
     * @return array<int, WP_Post>
     */
    public function get_posts_for_rest(WP_REST_Request $request, ?bool $withPostMeta = true): array // @phpstan-ignore-line
    {
        $posts = $this->get_posts(false);
        if ( ! $withPostMeta) {
            return $posts;
        }

        return array_map(function ($post) {
            $languageCode                         = get_post_meta($post->ID, '_ats_publication_language_code', true);
            $post->_ats_publication_language_code = empty($languageCode) ? null : $languageCode; // @phpstan-ignore-line

            return $post;
        }, $posts);
    }

    /**
     * @param WP_Query $query
     * @param array<string, string|bool|int|array<string, string|int>> $queryAttributes
     *
     * @return void
     */
    private function set_pagination_query_var(WP_Query $query, array $queryAttributes): void
    {
        if ((int) $queryAttributes['posts_per_page'] === -1) { //show all
            return;
        }

        $needsPagination = (int) $queryAttributes['posts_per_page'] < $query->found_posts;

        set_query_var('ats_pagination_query', $needsPagination ? $query : null);
    }

    /**
     * @return array<string, string|bool|int|array<string, string|int>>
     */
    private function get_overview_query_attributes(bool $paginated = true, ?string $language = null): array
    {
        $paginatedOption     = get_option('custom_frontend_display_pagination');
        $search              = $this->get_search($language);
        $paginationAttriutes = ['posts_per_page' => - 1, 'paged' => false]; // all

        if ($paginated && $paginatedOption) {
            $postsPerPage        = get_option('custom_frontend_posts_per_page');
            $paged               = is_admin() ? filter_input(INPUT_GET, 'paged') : esc_sql(get_query_var('paged', 1));
            $paginationAttriutes = [
                'paged'          => $paged,
                'posts_per_page' => $postsPerPage
            ];
        }

        return array_merge(self::QUERY_ATTRIBUTES, $paginationAttriutes, $search);
    }

    /**
     * @return array<string, mixed>
     */
    public function get_search(?string $language = null): array
    {
        $getValues = array_filter($_GET, function ($value) {
            return ! empty($value);
        });

        if (empty($getValues) && empty($language)) {
            return [];
        }

        if ( ! empty($language)) {
            $getValues['_ats_publication_language_code'] = $language;
        }

        $metaFieldConfigs = array_filter(Ats_Field_Config_Provider::get_config(), function ($field) use ($getValues) {
            return in_array($field['wp_field'], array_keys($getValues));
        });

        $metaQueries = [];
        if ( ! empty($metaFieldConfigs)) {
            $metaQueries = [
                'meta_query' => array_map(function ($fieldConfig) use ($getValues) {
                    return [
                        'key'     => $fieldConfig['wp_field'],
                        'value'   => esc_sql($getValues[$fieldConfig['wp_field']]),
                        'compare' => $fieldConfig['search_operator'],
                    ];
                }, $metaFieldConfigs)
            ];
        }

        $search = [];
        if ( ! empty($getValues[Ats_Frontend_Config_Provider::PRIMARY_SEARCH_KEY])) {
            $search = ['s' => esc_sql($getValues[Ats_Frontend_Config_Provider::PRIMARY_SEARCH_KEY])];
        }

        $orderValues = [];
        if ( ! empty($getValues[Ats_Frontend_Config_Provider::SORT_KEY])) {
            $isMeta      = Ats_Field_Service::get_instance()->is_meta_input_field($getValues[Ats_Frontend_Config_Provider::SORT_KEY]);
            $orderBy     = ['orderby' => $isMeta ? 'meta_value' : esc_sql($getValues[Ats_Frontend_Config_Provider::SORT_KEY])];
            $order       = ['order' => 'ASC'];
            $metaKey     = ['meta_key' => $isMeta ? esc_sql($getValues[Ats_Frontend_Config_Provider::SORT_KEY]) : null];
            $orderValues = array_merge($orderBy, $metaKey, $order);
        }

        return array_merge($search, $orderValues, $metaQueries);
    }

    /**
     * @return bool
     */
    public function prepare_render_template(?string $languageIso = null): bool
    {
        $vacancies       = $this->get_posts_for_public_templates('ats_vacancies_overview_display_fields', $languageIso);
        $frontendService = Ats_Frontend_Service::get_instance();

        if (empty($vacancies) && empty($_GET)) {
            $frontendService->show_not_found();
            return false;
        }

        set_query_var('ats_vacancies', $vacancies);

        $frontendService->render_css_from_settings();
        $frontendService->get_custom_css();
        do_action('wp_enqueue_scripts');
        $frontendService->render_filters_and_sorting($languageIso);
        $frontendService->set_read_more_button($languageIso);

        return true;
    }

    /**
     * @param string|null $path
     *
     * @return void
     */
    public function render_template(?string $path = null): void
    {
        $option = get_option('custom_frontend_layout', Ats_Setting_Config_Provider::GRID);

        switch (true) {
            case ! empty($path):
                $custom_template = dirname(__DIR__, 2) . $path;
                break;
            case $option === Ats_Setting_Config_Provider::GRID:
                $custom_template = dirname(__DIR__, 2) . '/public/templates/overview-grid-ats_vacancies.php';
                break;
            case $option === Ats_Setting_Config_Provider::LIST:
                $custom_template = dirname(__DIR__, 2) . '/public/templates/overview-list-ats_vacancies.php';
                break;
        }

        if (empty($custom_template) || ! file_exists($custom_template)) {
            return;
        }

        ob_start();
        include($custom_template);
        $template_content = ob_get_clean();
        echo $template_content;
    }

    /**
     * @param object $postData
     * @param string $fieldToRender
     *
     * @return string|null
     */
    public function get_field_with_label_and_prefix(object $postData, string $fieldToRender, MO $moTranslator, ?string $language = null): ?string
    {
        $fieldService = Ats_Field_Service::get_instance();
        $fieldConfig  = $fieldService->get_field_config_by_value($fieldToRender);

        if (empty($fieldConfig) || empty($postData->{$fieldToRender})) {
            return null;
        }

        $fieldValue = (empty($fieldConfig['value_prefix']) ? '' : $fieldConfig['value_prefix']) . $fieldService->get_field_value($postData->{$fieldToRender}, $fieldConfig, $moTranslator);
        $fieldLabel = $fieldService->get_label_for_field($fieldConfig, false, $language);

        if (empty($fieldLabel)) {
            return '<span>' . $fieldValue . '</span>';
        }

        return '<span>' . $fieldLabel . ': </span><span>' . $fieldValue . '</span>';
    }

    /**
     * @param object $wp_post
     * @param string $option
     *
     * @return string|null
     */
    public function get_available_field_lazy_load_metas(object $wp_post, string $option, MO $moTranslator, ?string $language = null): ?string
    {
        if (Ats_Field_Service::get_instance()->is_meta_input_field($option)) {
            $wp_post->{$option} = get_post_meta($wp_post->ID, $option, true);
        }

        $renderedField = $this->get_field_with_label_and_prefix($wp_post, $option, $moTranslator, $language);

        if (empty($renderedField)) {
            return null;
        }

        return $renderedField;
    }

    /**
     * @param WP_Post $wpPost
     * @param array<string> $setFields
     *
     * @return array<string, string>
     */
    public function get_available_fields_lazy_load_metas(WP_Post $wpPost, array $setFields, MO $moTranslator, ?string $language = null): array
    {
        $renderedFields = [];
        foreach ($setFields as $setField) {
            $renderedFields[$setField] = $this->get_available_field_lazy_load_metas($wpPost, $setField, $moTranslator, $language);
        }

        return $renderedFields;
    }

    /**
     * @param array<WP_Post> $wpPosts
     * @param array<string> $setFields
     *
     * @return array<int, array<string, mixed>>
     */
    private function get_available_fields_collection(array $wpPosts, array $setFields, ?string $languageIso = null): array
    {
        $moTranslator    = Ats_Language_Service::get_instance()->get_mo_translator_for_language_iso($languageIso);
        $fieldsColletion = [];

        foreach ($wpPosts as $wpPost) {
            $fieldsColletion[$wpPost->ID]            = $this->get_available_fields_lazy_load_metas($wpPost, $setFields, $moTranslator, $languageIso);
            $fieldsColletion[$wpPost->ID]['wp_post'] = $wpPost;
            $fieldsColletion[$wpPost->ID]['link']    = $this->determine_post_link($wpPost);
        }

        return $fieldsColletion;
    }

    public function get_ats_publication_id(WP_Post $vacancy): int
    {
        return (int) get_post_meta($vacancy->ID, '_ats_publication_id', true);
    }

    public function get_post_from_request(): ?WP_Post
    {
        $id = filter_input(INPUT_POST, 'post-id', FILTER_SANITIZE_NUMBER_INT);

        $post = get_post((int) $id);
        if ($post->post_type === Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME) {
            return $post;
        }

        return null;
    }

    public function register(): void
    {
        $slug = Ats_Jobboard_Service::get_instance()->determine_slug();

        $this->unregister();
        register_post_type(self::CUSTOM_POST_TYPE_NAME,
            [
                'public'      => true,
                'has_archive' => false,
                'show_ui'     => false,
                'rewrite'     => ['slug' => $slug],
                'labels'      => [
                    'name'          => __('Ats Vacancies'),
                    'singular_name' => __('Ats Vacatures'),
                ],
            ]);

        flush_rewrite_rules();
    }

    public function unregister(): void
    {
        unregister_post_type(self::CUSTOM_POST_TYPE_NAME);
    }

    public function determine_post_link(WP_Post $post): string
    {
        if ( ! Ats_Jobboard_Service::get_instance()->setting_is_active('ats_use_url_from_jobboard') || empty($post->_ats_vacancy_public_link_path)) {
            return get_permalink($post);
        }

        return get_site_url() . '/' . Ats_Jobboard_Service::get_instance()->determine_slug() . '/' . $post->_ats_vacancy_public_link_path;
    }

    /**
     * @param object $publication
     *
     * @return WP_Post|null
     */
    public function check_if_publication_already_exists(object $publication): ?WP_Post
    {
        $existing_post = get_posts([
            'post_type'      => Ats_Custom_Post_Type_Service::get_instance()::CUSTOM_POST_TYPE_NAME,
            'meta_key'       => '_ats_publication_id',
            'meta_value'     => $publication->id,
            'posts_per_page' => 1,
        ]);

        if (!empty($existing_post)) {
            return $existing_post[0];
        }

        return null;
    }
}