<?php

/**
 * Make api calls to ATS
 *
 * @since      1.0.6
 * @package    Ats
 * @subpackage Ats/includes
 * @author     302 <info@302.nl>
 */

class Ats_Api_Call_Service extends Ats_Base_Singleton {
    /**
     * @return stdClass[]
     */
    public function get_jobboards(): array
    {
        $response = wp_remote_get(
            Ats_Route_Service::get_instance()->get_jobboards_url(),
            $this->get_remote_arguments()
        );

        $parsedResponse = $this->parse_response($response);
        $jobBoards      = $parsedResponse->body->data;
        $apiJobboards   = array_filter($jobBoards, function ($jobBoard) {
            return $jobBoard->external_type === 'api';
        });

        return $apiJobboards;
    }

    /**
     * @param string|null $pageUrl
     *
     * @return array<int, object>
     */
    public function get_paginated_publications(?string $pageUrl = null): array
    {
        if (empty($pageUrl)) {
            $pageUrl = Ats_Route_Service::get_instance()->get_initial_publications_url();
        }

        $response       = wp_remote_get($pageUrl, $this->get_remote_arguments());
        $parsedResponse = $this->parse_response($response);

        if (!empty($parsedResponse->headers['retry-after'])) {
            sleep(intval($parsedResponse->headers['retry-after']) + 1);

            return $this->get_paginated_publications($pageUrl);
        }

        $publications = $parsedResponse->body->data;

        if (empty($parsedResponse->body->next_page_url)) {
            return empty($publications) ? [] : $publications;
        }

        return array_merge($publications, $this->get_paginated_publications($parsedResponse->body->next_page_url));
    }

    /**
     * @param array<mixed>|WP_Error $response
     *
     * @return object
     */
    private function parse_response($response): object
    {
        $this->has_error($response);
        $reponseJson = json_decode(wp_remote_retrieve_body($response));
        $headers     = wp_remote_retrieve_headers($response);

        return (object) ['body' => $reponseJson, 'headers' => $headers];
    }

    /**
     * @param array<mixed>|WP_Error $response
     *
     * @return bool
     */
    private function has_error($response): bool {
        if (is_wp_error($response)) {
            error_log('API call failed: ' . $response->get_error_message());
            Ats_log_service::get_instance()->log_wp_error($response);
            wp_send_json_error('Er is iets misgegaan');
        }

        return false;
    }

    /**
     * @param string|null $contentType
     * @param int|null $limit
     *
     * @return array{headers: array{Authorization: non-falsy-string, Content-Type: string|null, Accept: 'application/json'}, body: array{limit: int|null, job_board_id: int, slug: string}}
     */
    private function get_remote_arguments(?string $contentType = 'application/json', ?int $limit = 100, string $urlPath = ''): array
    {
        return [
                'headers' => [
                    'Authorization' => 'Bearer ' . Ats_Setting_Service::get_instance()->get_api_key(),
                    'Content-Type'  => $contentType,
                    'Accept'        => 'application/json'
                ],
                'body'    => [
                    'limit'        => $limit,
                    'job_board_id' => (int) get_option('ats_api_jobboard', null),
                    'slug'         => $urlPath
                ]
            ];
    }

    /**
     * @return void
     */
    public function process_post_ajax_cv(): void {
        $cv = $_FILES['cv'];

        if (empty($cv)) {
            wp_send_json_error('Er is iets misgegaan bij het uploaden van uw CV. Probeer het opnieuw of neem contact op.');
        }

        $arguments = $this->get_cv_multipart_remote_arguments($cv);
        $response  = wp_remote_post(Ats_Route_Service::get_instance()->get_cv_upload_url(), $arguments);

        $this->return_response($response);
    }

    /**
     * @return void
     */
    public function process_post_ajax_application(): void
    {
        $arguments         = $this->get_remote_arguments();
        $postData          = $this->get_application_data_from_post();
        $arguments['body'] = json_encode($postData);
        $post              = Ats_Custom_Post_Type_Service::get_instance()->get_post_from_request();
        $this->required_fields_are_present_in_body($post ? $post->ID : null, $postData);
        $response = wp_remote_post(Ats_Route_Service::get_instance()->get_application_url($post), $arguments);

        $this->return_response($response);
    }

    /**
     * Abort and send json error if required fields are not present
     *
     * @param int|null $postId
     * @param string[] $postData
     *
     * @return void
     */
    private function required_fields_are_present_in_body(?int $postId, array $postData): void
    {
        $language = null;
        if (get_option('ats_use_multilanguage_support', '0') === '1' && !empty($postId)) {
            $language = Ats_Language_Service::get_language_ISO_for_post($postId);
        }

        $settingService             = Ats_Setting_Service::get_instance();
        $requiredFieldsFromSettings = $settingService->get_required_application_field_names($language);

        $errors = [];
        foreach ($requiredFieldsFromSettings as $field) {
            if (in_array($field, array_keys($postData)) && ! empty($postData[$field])) {
                continue;
            }

            $languageInfix = empty($language) ? '' : '_lang_' . $language;
            if (get_option("ats_application_{$field}{$languageInfix}_label_should_be_displayed", '1') !== '1') {
                continue;
            }

            $errorSetting         = $settingService->find('ats_application_misses_fields_text');
            $fieldSettingName     = 'ats_application_' . $field . (empty($language) ? '' : '_lang_' . $language) . '_label';
            $baseFieldSettingName = 'ats_application_' . $field . '_label';
            $fieldSetting         = $settingService->find($baseFieldSettingName);
            $translatedField      = get_option($fieldSettingName, $fieldSetting['default']);
            $errors[]             = get_option($errorSetting['name'], $errorSetting['default']) . $translatedField;
        }

        if (!count($errors)) {
            return;
        }

        wp_send_json_error([
            'errors' => $errors
        ]);
    }

    /**
     * @param array<string, mixed>|WP_Error $response
     *
     * @return void
     */
    private function return_response($response): void
    {
        if (is_wp_error($response)) {
            error_log('API call failed: ' . $response->get_error_message());
            wp_send_json_error($response->get_error_message());
        }

        $responseBody = wp_remote_retrieve_body($response);

        if (wp_remote_retrieve_response_code($response) === 422) {
            wp_send_json_error($responseBody);
        }

        $responseBody = json_decode($responseBody);
        if (is_string($responseBody)) { // for example the id of the uploaded CV
            wp_send_json_success($responseBody);
        }

        $redirectUrl = $responseBody->data->redirect_url ?? null;

        wp_send_json_success(['redirect_url' => $redirectUrl]);
    }

    /**
     * @return array<string, string>
     */
    private function get_application_data_from_post(): array {
        return [
            'initials'             => filter_input(INPUT_POST, 'initials'),
            'firstname'            => filter_input(INPUT_POST, 'firstname'),
            'insertion'            => filter_input(INPUT_POST, 'insertion'),
            'lastname'             => filter_input(INPUT_POST, 'lastname'),
            'email'                => filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL),
            'phone'                => filter_input(INPUT_POST, 'phone'),
            'motivation'           => filter_input(INPUT_POST, 'motivation'),
            'cv'                   => filter_input(INPUT_POST, 'cv'),
            'terms_and_conditions' => filter_input(INPUT_POST, 'terms_and_conditions'),
            'language_code'        => filter_input(INPUT_POST, 'language_code'),
        ];
    }

    /**
     * @param array<string, mixed> $cv
     *
     * @return array{headers: array{Authorization: string, Content-Type: string, Accept: string}, body: string}
     */
    private function get_cv_multipart_remote_arguments(array $cv): array
    {
        $boundary  = wp_generate_password(24);
        $arguments = $this->get_remote_arguments('multipart/form-data; boundary=' . $boundary);

        $body              = '--' . $boundary . "\r\n";
        $body              .= 'Content-Disposition: form-data; name="file"; filename="' . sanitize_file_name($cv['name']) . '"' . "\r\n";
        $body              .= 'Content-Type: ' . $cv['type'] . '' . "\r\n\r\n";
        $body              .= file_get_contents($cv['tmp_name']) . "\r\n";
        $body              .= '--' . $boundary . '--';
        $arguments['body'] = $body;

        return $arguments;
    }

    /**
     * @return bool
     */
    public function validate_api_key_and_url(): bool
    {
        $pageUrl = Ats_Route_Service::get_instance()->get_initial_publications_url();
        $apiKey  = Ats_Setting_Service::get_instance()->get_api_key();

        if (empty($pageUrl) || empty($apiKey)) {
            return false;
        }

        $response     = wp_remote_get($pageUrl, $this->get_remote_arguments('application/json', 1));
        $responseCode = wp_remote_retrieve_response_code($response);

        return $responseCode === 200;
    }

    public function get_ats_publication_by_url(string $urlPath): void
    {
        $response = wp_remote_get(
            Ats_Route_Service::get_instance()->get_initial_publications_url(),
            $this->get_remote_arguments(null, null, $urlPath)
        );

        $parsedResponse = $this->parse_response($response);

        if (empty($parsedResponse->body) || empty($parsedResponse->body->data)) {
            return;
        }

        Ats_Vacancy_Service::get_instance()->save(reset($parsedResponse->body->data));
    }

    public function send_statistic(stdClass $statistic, stdClass $jobBoard): Ats_Sync_Log_Entity {
        $postArguments = $this->get_remote_arguments();
        $publicationId = $statistic->publication_id;
        unset($statistic->meta_value);
        $postArguments['body'] = json_encode($statistic);

        $response = wp_remote_post(
            Ats_Route_Service::get_instance()->get_statistics_url($publicationId, $jobBoard->jobboard_id),
            $postArguments
        );

        $atsLogEntity = (new Ats_Sync_Log_Entity())
            ->set_type(Ats_Log_Config_Provider::LOG_TYPE_STATISTIC)
            ->set_action(Ats_Log_Config_Provider::LOG_ACTION_SEND)
            ->set_statistic_id($statistic->id);

        if ($this->has_error($response)) {
            return $atsLogEntity->set_description("Statistieken voor ATS publicatie met ID {$statistic->publication_id} kon niet verzonden worden");
        }

        return $atsLogEntity->set_description("Statistieken voor ATS publicatie met ID {$statistic->publication_id} is verzonden naar ATS");
    }
}
