<?php

class Ats_Cron_Service extends Ats_Base_Singleton
{
    /**
     * @param string $cronHookName
     * @param bool $callUserFunc
     * @return Ats_Sync_Log_Entity[]
     * @throws WP_Exception
     */
    public function execute(string $cronHookName = Ats_Cron_Config_Provider::VACANCY_CRON_HOOK_NAME, bool $callUserFunc = true): array
    {
        $cronConfig = $this->find($cronHookName);

        $result = [];
        if (!empty($cronConfig['depend_on']) && !Ats_Setting_Service::get_instance()->has_depend_on_value_set($cronConfig['depend_on'])) {
            return $result;
        }

        if ($callUserFunc) {
            $result = call_user_func($cronConfig['callback']);
        }

        $this->new($cronConfig);

        return $result;
    }

    /**
     * @param array<string, string|array<string, mixed>>|null $cronConfigs
     * @return void
     */
    public function new(?array $cronConfigs = null): void
    {
        $date = new DateTime('now', new DateTimeZone(wp_timezone_string()));
        $date->modify('+ 15 minutes');

        wp_clear_scheduled_hook($cronConfigs['name'], []);
        $resultSchedule = wp_schedule_event($date->getTimestamp(), $cronConfigs['recurrence'], $cronConfigs['name'], [], true); // throw error on fail
        if (is_wp_error($resultSchedule)) {
            Ats_log_service::get_instance()->log_wp_error($resultSchedule);
        }
    }

    /**
     * @return array<array<string, mixed>>|null
     */
    public function get_next_cron_job_date(): ?array
    {
        $allCronJobs  = _get_cron_array();
        $AtsCronJobNames = array_column(Ats_Cron_Config_Provider::get_config(), 'name');

        $atsCronJobs = array_filter($allCronJobs, function ($cronJob) use ($AtsCronJobNames) {
            foreach ($AtsCronJobNames as $hookName) {
                if (isset($cronJob[$hookName])) {
                    return true;
                }
            }
            return false;
        });

        if (empty($atsCronJobs)) {
            return null;
        }

        $timestamp = array_key_first($atsCronJobs);
        return array_map(function ($cronJob) use ($timestamp) {
            return [
                'date'  => Ats_Date_Helper::get_instance()->time_stamp_to_date_time_with_wp_time_zone($timestamp),
                'name'  => array_key_first($cronJob),
                'label' => $this->find(array_key_first($cronJob))['label']
            ];
        }, $atsCronJobs);
    }

    /**
     * @param string $cronName
     * @param string $keyName
     * @return array<string, string|int|array<string, mixed>>
     */
    public function find(string $cronName, string $keyName = 'name'): array
    {
        $cronConfig = Ats_Cron_Config_Provider::get_config();
        $config = array_filter($cronConfig, function ($config) use ($cronName, $keyName) {
            return $config[$keyName] === $cronName;
        });

        if (empty($config)) {
            return reset($cronConfig);
        }

        return reset($config);
    }

    public function unregister(string $cronHookName): void
    {
        $timestamp = wp_next_scheduled($cronHookName);
        if ($timestamp) {
            $result = wp_unschedule_event($timestamp, $cronHookName, [], true);
            Ats_log_service::get_instance()->log_and_abort_if_error($result, Ats_Log_Config_Provider::LOG_ACTION_DELETE);
        }
    }

    public function execute_vacancy_cron(): void
    {
        $this->execute(Ats_Cron_Config_Provider::VACANCY_CRON_HOOK_NAME);
    }

    public function execute_jobboard_cron(): void
    {
        $this->execute(Ats_Cron_Config_Provider::JOBBOARD_CRON_HOOK_NAME);
    }

    public function force_spawn_cron(): void
    {
        $crons = _get_cron_array();
        if (empty($crons)) {
            return;
        }

        $gmt_time = time();

        foreach ($crons as $timestamp => $cronHooks) {
            if ($timestamp > $gmt_time) {
                break;
            }
            foreach ($cronHooks as $hook => $keys) {
                if (strpos($hook, 'ats_') !== 0) {
                    continue;
                }

                foreach ($keys as $value) {
                    $schedule = $value['schedule'];
                    do_action_ref_array($hook, $value['args']);

                    if (!$schedule) {
                        continue;
                    }

                    $interval = (int)$this->find($hook)['interval'];
                    if (wp_next_scheduled($hook, $value['args'])) {
                        continue;
                    }

                    $resultSchedule = wp_schedule_event(time() + $interval, $schedule, $hook, $value['args'], true);
                    if (!is_wp_error($resultSchedule)) {
                        continue;
                    }

                    Ats_log_service::get_instance()->log_wp_error($resultSchedule, Ats_Log_Config_Provider::LOG_ACTION_CREATE);
                }
            }
        }
    }

    public function ajax_trigger_cron(): void
    {
        check_ajax_referer('ats_auto_trigger_cron', 'nonce');

        $this->force_spawn_cron();

        wp_send_json_success(array('message' => 'Cron triggered'));
    }
}
