<?php

class Ats_Jobboard_Service extends Ats_Base_Singleton implements Ats_Syncable_Interface
{
    /**
     * @return Ats_Sync_Log_Entity[]
     */
    public function sync(): array
    {
        $jobBoards = Ats_Api_Call_Service::get_instance()->get_jobboards();
        $this->update_jobboard_option($jobBoards);
        $logResult = $this->save_all($jobBoards);
        Ats_Cron_Service::get_instance()->execute(Ats_Cron_Config_Provider::JOBBOARD_CRON_HOOK_NAME, false);

        return $logResult;
    }

    /**
     * @param stdClass[] $jobBoards
     * @return Ats_Sync_Log_Entity[]
     */
    public function save_all(array $jobBoards): array
    {
        if (empty($jobBoards)) {
            return [];
        }

        $logEntities = [];
        foreach ($this->map_data($jobBoards) as $data) {
            $logEntities[] = $this->save($data);
        }

        return $logEntities;
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return Ats_Sync_Log_Entity|null
     */
    public function save($data): ?Ats_Sync_Log_Entity
    {
        global $wpdb;
        $tableName = Ats_Database_Config_Provider::get_instance()->get_jobboard_table_name();

        $exists = $this->find_by_jobboard_id((int) $data['jobboard_id']);

        $method = $exists ? 'update' : 'insert';
        $wpdb->{$method}($tableName, $data, $method === 'update' ? ['jobboard_id' => $data['jobboard_id']] : null);
        $jobBoardPrimaryKey = $exists ? $exists->id : $wpdb->insert_id;
        $atsLogEntity = (new Ats_Sync_Log_Entity)->set_type(Ats_Log_Config_Provider::LOG_TYPE_JOB_BOARD);
//        TODO added request for ATS to also send created_at and updated_at for jobboards, when this is implemented. add check here, only update on change
        if ($exists) {
            return $atsLogEntity
                ->set_action(Ats_Log_Config_Provider::LOG_ACTION_UPDATE)
                ->set_jobboard_id($jobBoardPrimaryKey)
                ->set_description("Jobboard met naam {$data['name']} en ATS-id {$data['jobboard_id']} is bijgewerkt");
        }

        return $atsLogEntity
            ->set_action(Ats_Log_Config_Provider::LOG_ACTION_CREATE)
            ->set_jobboard_id($jobBoardPrimaryKey)
            ->set_description("Jobboard met naam {$data['name']} is toegevoegd");
    }

    /**
     * @param array<stdClass> $jobBoards
     *
     * @return array<array<string, mixed>>
     */
    private function map_data(array $jobBoards): array
    {
        return array_map(function ($jobBoard) {
            return [
                'jobboard_id'         => $jobBoard->id,
                'name'                => $jobBoard->name,
                'icon'                => $jobBoard->icon,
                'state'               => $jobBoard->state,
                'external_type'       => $jobBoard->external_type,
                'is_default_selected' => $jobBoard->is_default_selected,
                'public_link'         => json_encode($jobBoard->public_link),
            ];
        }, $jobBoards);
    }

    /**
     * @return array<array{label: mixed, value: mixed}>
     */
    public function get_all(): array
    {
        global $wpdb;
        $table     = Ats_Database_Config_Provider::get_instance()->get_jobboard_table_name();
        if ($wpdb->get_var( "SHOW TABLES LIKE '{$table}'" ) !== $table) {
            return [];
        }

        $jobBoards = $wpdb->get_results("SELECT * FROM {$table}");

        return array_map(function ($jobBoard) {
            return [
                'label' => $jobBoard->name,
                'value' => $jobBoard->jobboard_id,
            ];
        }, $jobBoards);
    }

    /**
     * @param array<stdClass> $jobBoards
     *
     * @return void
     */
    private function update_jobboard_option(array $jobBoards): void
    {
        if (empty($jobBoards)) {
            return;
        }

        if (!$this->setting_is_active('ats_use_url_from_jobboard')) {
            return;
        }

        $jobBoardsFiltered = null;
        $activeJobBoard    = $this->get_active_jobboard();
        if (!empty($activeJobBoard)) {
            $jobBoardsFiltered = array_filter($jobBoards, function ($jobBoard) use ($activeJobBoard) {
                return (int) $jobBoard->id === (int) $activeJobBoard->jobboard_id;
            });

            $jobBoardsFiltered = reset($jobBoardsFiltered);
        }

        if (empty($jobBoardsFiltered)) {
            update_option('ats_api_jobboard', '');
        }
    }

    public function get_active_jobboard(): ?stdClass
    {
        $setOption      = get_option('ats_api_jobboard');
        $activeJobBoard = null;
        if ( ! empty($setOption)) {
            $activeJobBoard = $this->find_by_jobboard_id($setOption);
        }

        if (empty($activeJobBoard)) {
            return null;
        }

        return $activeJobBoard;
    }

    /**
     * jobboard id is the id as used as primary key in ATS
     * @param int $id
     * @return stdClass|null
     */
    public function find_by_jobboard_id(int $id): ?stdClass
    {
        global $wpdb;

        $table = Ats_Database_Config_Provider::get_instance()->get_jobboard_table_name();

        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM $table WHERE jobboard_id = %d",
                $id
            )
        );
    }

    public function determine_slug(): ?string
    {
        if (!$this->setting_is_active('ats_use_url_from_jobboard')) {
            return Ats_Frontend_Config_Provider::DEFAULT_URL_SLUG;
        }
        $activeJobBoard = $this->get_active_jobboard();

        if (empty($activeJobBoard)) {
            return  Ats_Frontend_Config_Provider::DEFAULT_URL_SLUG;
        }

        $linkSettings = json_decode($activeJobBoard->public_link, true);

        return empty($linkSettings['path']) ? null : ltrim($linkSettings['path'], '/');
    }

    public function setting_is_active(string $settingName): bool
    {
        $setting = Ats_Setting_Service::get_instance()->find($settingName);

        if (empty(get_option($setting['name']))) {
            return false;
        }

        return ! array_key_exists('depend_on', $setting) || Ats_Setting_Service::get_instance()->has_depend_on_value_set($setting['depend_on']);
    }
}
