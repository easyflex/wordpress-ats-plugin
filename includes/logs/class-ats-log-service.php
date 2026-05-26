<?php

class Ats_log_service extends Ats_Base_Singleton
{
    public bool $is_enabled = false;

    /**
     * @var array<string, mixed> $log_config
     */
    public array $log_config = [];

    public function __construct()
    {
        $logConfig = Ats_Log_Config_Provider::get_config();
        $this->log_config = $logConfig;
        $this->is_enabled = array_key_exists('is_enabled', $logConfig) && $logConfig['is_enabled'];
    }

    /**
     * @param Ats_Sync_Log_Entity[] $logEntities
     */
    public function save_log_entities_to_database(array $logEntities): void
    {
        if (!$this->is_enabled) {
            return;
        }

        foreach ($logEntities as $logEntity) {
            Ats_log_service::get_instance()->save_log_entity_to_database($logEntity);
        }
    }

    public function cleanup_logs(): ?Ats_Sync_Log_Entity
    {
        if (!$this->is_enabled) {
            return null;
        }

        global $wpdb;

        $syncLogsTableName  = Ats_Database_Config_Provider::get_instance()->get_sync_logs_table_name();
        $errorLogsTableName = Ats_Database_Config_Provider::get_instance()->get_error_logs_table_name();
        $finalRetentionDate = Ats_Date_Helper::get_instance()->time_stamp_to_date_time_with_wp_time_zone(strtotime("-{$this->log_config['retention_days']} days"), 'Y-m-d H:i:s');

        foreach ([$syncLogsTableName, $errorLogsTableName] as $tableName) {
            $query              = $wpdb->prepare(
                "DELETE FROM $tableName WHERE created_at < %s",
                $finalRetentionDate
            );

            $queryResult = $wpdb->query($query);
            if ($queryResult === false) {
                $this->log_wp_error(
                    new WP_Error('database_error', 'Het was niet mogelijk om de sync logs te verwijderen in de database.'),
                    Ats_Log_Config_Provider::LOG_ACTION_DELETE
                );
            }
        }

        return (new Ats_Sync_Log_Entity())
            ->set_type(Ats_Log_Config_Provider::LOG_TYPE_LOG)
            ->set_action(Ats_Log_Config_Provider::LOG_ACTION_DELETE)
            ->set_description("Logs verwijderd tot {$finalRetentionDate}");
    }

    /**
     * @param WP_REST_Request<array<string,mixed>> $request
     * @return array<int, array<string, mixed>>
     */
    public function get_sync_logs(WP_REST_Request $request): array
    {
        $queryParameters = $request->get_query_params();
        $filters = array_key_exists('filters', $queryParameters) ? $queryParameters['filters'] : null;
        return Ats_Sync_Log_Entity::get_all($filters);
    }

    /**
     * @param WP_REST_Request<array<string,mixed>> $request
     * @return array<int, array<string, mixed>>
     */
    public function get_error_logs(WP_REST_Request $request): array
    {
        $queryParameters = $request->get_query_params();
        $filters = array_key_exists('filters', $queryParameters) ? $queryParameters['filters'] : null;
        return Ats_Error_Log_Entity::get_all($filters);
    }

    /**
     * @return array<string, mixed>
     */
    public function get_log_config(): array
    {
        return Ats_Log_Config_Provider::get_config();
    }

    /**
     * @param mixed $error
     * @param string $action
     * @param string $type
     * @return void
     */
    public function log_and_abort_if_error(
        $error,
        string $action = Ats_Log_Config_Provider::LOG_ACTION_RETRIEVE,
        string $type = Ats_Log_Config_Provider::LOG_TYPE_ERROR
    ): void
    {
        $is_wp_error = is_wp_error($error);
        if ($is_wp_error) {
            $this->log_wp_error($error, $action, $type);
        }

        if ($is_wp_error && wp_doing_ajax()) {
            wp_send_json_error('Er is iets misgegaan, zie debugger voor meer informatie');
        }
    }

    public function log_wp_error(
        WP_Error $error,
        string $action = Ats_Log_Config_Provider::LOG_ACTION_RETRIEVE,
        string $type = Ats_Log_Config_Provider::LOG_TYPE_ERROR
    ): void
    {
        $stack_trace = (new \Exception())->getTraceAsString();
        $entity = (new Ats_Error_Log_Entity())
            ->set_action($action)
            ->set_type($type)
            ->set_description("WP_Error ontvangen. error_code: {$error->get_error_code()}, message: {$error->get_error_message()} errors: " . json_encode($error->get_all_error_data()) . "<br>Stack trace:<br>{$stack_trace}");
        $this->save_log_entity_to_database($entity);
    }

    public function save_log_entity_to_database(
        Ats_Base_Entity $entity
    ): void
    {
        if (!$this->is_enabled) {
            return;
        }

        $entity->save();
    }
}