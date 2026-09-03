<?php

class Ats_Sync_Service extends Ats_Base_Singleton
{
    /**
     * @return array<int, array<string, mixed>>
     * @throws WP_Exception
     */
    public function sync_all(): array
    {
        $settingService = Ats_Setting_Service::get_instance();
        $result = [];
        foreach (Ats_Cron_Config_Provider::get_config() as $cron) {
            if (isset($cron['depend_on']) && !$settingService->has_depend_on_value_set($cron['depend_on'])) {
                continue;
            }

            $cronResult = call_user_func($cron['callback']);
            if (empty($cronResult)) {
                continue;
            }

            $cronResult = is_array($cronResult) ? $cronResult : [$cronResult];
            if ($cronResult[0] instanceof Ats_Sync_Log_Entity) {
                Ats_log_service::get_instance()->save_log_entities_to_database($cronResult);
                foreach ($cronResult as $logEntity) {
                    $result[] = $logEntity->to_array();
                }
                continue;
            }

            Ats_log_service::get_instance()->log_wp_error(new WP_Error('sync_error', 'Er is iets misgegaan bij het synchroniseren van ' . $cron['name'] . '. Gereturneerde waarde is geen instantie van  Ats_Log_Entity'));
            wp_send_json_error('Er is iets misgegaan, zie debugger voor meer informatie');
        }

        $this->flush_rewrite_rules_on_change($result);
        return $result;
    }

    /**
     * @param Ats_Sync_Log_Entity[] $result
     * @return void
     */
    private function flush_rewrite_rules_on_change(array $result): void
    {
        if (empty($result)) {
            return;
        }

        flush_rewrite_rules();
    }
}