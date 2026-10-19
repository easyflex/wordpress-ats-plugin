<?php

class Ats_Vacancy_Service extends Ats_Base_Singleton implements Ats_Syncable_Interface
{
    /**
     * Fires the synchronisation en returns the new/ edited vacancies
     * @return Ats_Sync_Log_Entity[]
     */
    public function sync(): array
    {
        $publications = Ats_Api_Call_Service::get_instance()->get_paginated_publications();
        $logEntities  = [];
        for ($x = 0; $x < count($publications); $x++) {
            $logEntity = $this->save($publications[$x]);
            if (empty($logEntity)) {
                continue;
            }
            $logEntities[] = $logEntity;
        }

        Ats_Sync_Monitor_Service::get_instance()->register_successful_sync();
        Ats_Cron_Service::get_instance()->execute(Ats_Cron_Config_Provider::VACANCY_CRON_HOOK_NAME, false);

        return array_merge(
            $logEntities,
            $this->delete_deleted_vacancies(empty($publications) ? [] : $publications)
        );
    }

    /**
     * @param array<int, object> $vacancies
     * @return Ats_Sync_Log_Entity[]
     */
    private function delete_deleted_vacancies(array $vacancies): array
    {
        $ids = array_column($vacancies, 'id');

        $arguments = [
            'post_type'      => Ats_Custom_Post_Type_Service::get_instance()::CUSTOM_POST_TYPE_NAME,
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => '_ats_publication_id',
                    'value'   => $ids,
                    'compare' => 'NOT IN',
                ],
            ],
        ];

        $query = new WP_Query($arguments);

        if (!$query->have_posts()) {
            return [];
        }

        $logEntities = [];
        foreach ($query->posts as $post) {
            delete_metadata('post', $post->ID, '', '', true);
            wp_delete_post($post->ID, true);
            $logEntities[] = (new Ats_Sync_Log_Entity())
                ->set_action(Ats_Log_Config_Provider::LOG_ACTION_DELETE)
                ->set_type(Ats_Log_Config_Provider::LOG_TYPE_PUBLICATIONS)
                ->set_description("Publicatie met titel: {$post->post_title} en ID: {$post->ID} is verwijderd");
        }

        return $logEntities;
    }

    /**
     * @param object $data
     * @return Ats_Sync_Log_Entity|null
     */
    public function save($data): ?Ats_Sync_Log_Entity
    {
        $postData     = $this->get_post_data($data);
        $wpPost       = Ats_Custom_Post_Type_Service::get_instance()->check_if_publication_already_exists($data);
        $atsLogEntity = (new Ats_Sync_Log_Entity())->set_type(Ats_Log_Config_Provider::LOG_TYPE_PUBLICATIONS);

        if (empty($wpPost)) {
            $result = wp_insert_post($postData, true);
            Ats_log_service::get_instance()->log_and_abort_if_error($result, Ats_Log_Config_Provider::LOG_ACTION_UPDATE);
            return $atsLogEntity
               ->set_action(Ats_Log_Config_Provider::LOG_ACTION_CREATE)
               ->set_description("Publicatie met titel: {$postData['post_title']} en ATS-ID: {$postData['meta_input']['_ats_vacancy_id']} is toegevoegd");
        }

        if ((filter_input(INPUT_GET, 'only_sync_on_change', FILTER_VALIDATE_BOOLEAN) ?? true) && strtotime($wpPost->post_modified_gmt) >= strtotime($data->updated_at)) {
            return null;
        }

        $postData['ID'] = $wpPost->ID;
        $result = wp_update_post($postData, true);
        Ats_log_service::get_instance()->log_and_abort_if_error($result, Ats_Log_Config_Provider::LOG_ACTION_UPDATE);

        return $atsLogEntity
            ->set_action(Ats_Log_Config_Provider::LOG_ACTION_UPDATE)
            ->set_post_id($wpPost->ID)
            ->set_description("Publicatie met titel: {$postData['post_title']} en ATS-ID: {$postData['meta_input']['_ats_vacancy_id']} is geupdate");
    }

    /**
     * @param object $publication
     * @return array<string, mixed>
     */
    private function get_post_data(object $publication): array
    {
        $postData = [
            'post_type'    => Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME,
            'post_status'  => 'publish',
            'meta_input'   => [],
            'post_content' => ''
        ];

        return $this->get_dynamic_post_data($publication, $postData);
    }

    /**
     * Process according to the fields we have configured in Ats_Field_Config_Provider
     *
     * @param object $publication
     * @param array{post_type: string, post_status: string, meta_input: array{}} $postData
     * @return array<string, mixed>
     */
    private function get_dynamic_post_data(object $publication, array $postData): array
    {
        foreach (Ats_Field_Config_Provider::get_config() as $field) {
            if (empty($field['ats_field'])) {
                continue;
            }

            $postDataValue = $this->get_nested_value_from_publication($publication, $field['ats_field']);

            if (empty($postDataValue)) {
                continue;
            }

            if (Ats_Field_Service::get_instance()->is_meta_input_field($field['wp_field'])) {
                $postData['meta_input'][$field['wp_field']] = $postDataValue;
                continue;
            }

            $postData[$field['wp_field']] = $postDataValue;
        }


        return $postData;
    }

    /**
     * @param object $object
     * @param string $path
     * @return string|null
     */
    public function get_nested_value_from_publication(object $object, string $path): ?string
    {
        $keys  = explode('.', $path);
        $value = $object;

        foreach ($keys as $key) {

            if (!isset($value->{$key})) {
                return null;
            }

            $value = $value->{$key};
        }

        return $value;
    }

    /**
     * @return array|mixed[]
     */
    public function get_all(): array
    {
        return [];
    }

    /**
     * @param int $id
     * @return stdClass|null
     */
    public function find_by_jobboard_id(int $id): ?stdClass
    {
        return null;
    }
}