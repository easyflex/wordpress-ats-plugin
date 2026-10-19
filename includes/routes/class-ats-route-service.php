<?php

class Ats_Route_Service extends Ats_Base_Singleton
{

    public static function register_admin_routes(): void
    {
        foreach (Ats_Admin_Route_Config_Provider::get_config() as $version => $routes) {
            foreach ($routes as $route) {
                register_rest_route($version, $route['route'], array(
                    'methods' => $route['methods'],
                    'callback' => $route['callback'],
                    'permission_callback' => function () {
                        return current_user_can('manage_options');
                    },
                ));
            }
        }
    }

    public function get_initial_publications_url(): ?string
    {
        if (empty($this->get_api_url())) {
            return null;
        }
        return $this->get_api_url() . Ats_Admin_Route_Config_Provider::INITIAL_PUBLICATIONS_URL;
    }

    public function get_jobboards_url(): string
    {
        return $this->get_api_url() . Ats_Admin_Route_Config_Provider::JOBBOARD_URL;
    }

    public function get_statistics_url(int $publicationId, int $jobBoardId): string
    {
        return $this->get_api_url() . sprintf(Ats_Admin_Route_Config_Provider::STATISTICS_URL, $publicationId, $jobBoardId);
    }

    /**
     * @return string
     */
    public function get_api_url(): ?string
    {
        return Ats_Cryptography_Service::get_instance()->decrypt_value(get_option('ats_api_url'));
    }

    /**
     * @param WP_Post|null $vacancy
     * @return string
     */
    public function get_application_url(?WP_Post $vacancy): string
    {
        if (empty($vacancy)) {
            return $this->get_api_url() . 'api/v1/ats/applications/apply-unsolicited';
        }

        $atsId = Ats_Custom_Post_Type_Service::get_instance()->get_ats_publication_id($vacancy);

        return $this->get_api_url() . 'api/v1/ats/vacancies/publications/' . $atsId . '/apply';
    }

    /**
     * @return string
     */
    public function get_cv_upload_url(): string
    {
        return $this->get_api_url() . 'api/v1/ats/files/upload';
    }

    /**
     * @return string
     */
    public static function get_post_process_url(): string
    {
        return admin_url('admin-ajax.php');
    }


    public function add_rewrite_rules_for_jobboard_defined_url_structure(): void
    {
        if (!Ats_Jobboard_Service::get_instance()->setting_is_active('ats_use_url_from_jobboard')) {
            return;
        }

        $postTypeName = Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME;
        $slug         = Ats_Jobboard_Service::get_instance()->determine_slug();

        foreach(Ats_Custom_Post_Type_Service::get_instance()->get_posts(false) as $post) {
            if (empty($post->_ats_vacancy_public_link_path)) {
                continue;
            }

            add_rewrite_rule(
                '^' . $slug . '/' . $post->_ats_vacancy_public_link_path . '/?$',
                'index.php?post_type=' . $postTypeName . '&p=' . $post->ID,
                'top'
            );
        }

        flush_rewrite_rules();
    }
}
