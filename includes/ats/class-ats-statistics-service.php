<?php

class Ats_Statistics_Service extends Ats_Base_Singleton implements Ats_Syncable_Interface
{
    private const TYPE_VIEW = 'view';
    private const TYPE_APPLICATION = 'application';

    /**
     * Send the views and applications to ATS
     * @return Ats_Sync_Log_Entity[]
     */
    public function sync(): array
    {
        $jobBoardId = Ats_Jobboard_Service::get_instance()->get_active_jobboard();
        $logEntities = [];
        foreach ($this->iterate_statistics() as $statistic) {
            $logEntities[] = Ats_Api_Call_Service::get_instance()->send_statistic($statistic, $jobBoardId);
        }

        Ats_Cron_Service::get_instance()->execute(Ats_Cron_Config_Provider::STATISTICS_CRON_HOOK_NAME, false);

        return $logEntities;
    }

    /**
     * @return array<array{label: mixed, value: mixed}>
     */
    public function get_all(): array
    {
        return [];
    }

    /**
     * @return array<string, string>
     */
    public function get_chart_data(): array
    {
        global $wpdb;
        $table = Ats_Database_Config_Provider::get_instance()->get_statistics_table_name();

        if ($wpdb->get_var( "SHOW TABLES LIKE '{$table}'" ) !== $table) {
            return [];
        }

        $timeUnit   = filter_input(INPUT_GET, 'timeUnit');
        $timeAmount = (int)filter_input(INPUT_GET, 'timeAmount', FILTER_SANITIZE_NUMBER_INT);
        $grouped    = filter_input(INPUT_GET, 'grouped');

        switch ($timeUnit) {
            case 'dagen':
                $groupByQuery  = 'GROUP BY DATE(t.date)';
                $intervalUnit  = 'DAY';
                $dateIndicator = 'DATE(t.date)';
                break;
            case 'weken':
                $groupByQuery  = 'GROUP BY YEAR(t.date),WEEK(t.date, 1)';
                $intervalUnit  = 'WEEK';
                $dateIndicator = "CONCAT('week ', WEEK(t.date, 1), ' - ', YEAR(t.date))";
                break;
            case 'maanden':
                $groupByQuery  = 'GROUP BY YEAR(t.date),MONTH(t.date)';
                $intervalUnit  = 'MONTH';
                $dateIndicator = "CONCAT(MONTHNAME(t.date), ' ', YEAR(t.date))";
                break;
            default:
                wp_die('Supplied timeamount is not valid');
        }

        $selectPostData = '';
        if (!boolval($grouped)) {
            $groupByQuery .= ',t.post_id';
            $selectPostData = ',t.post_id, p.post_title';
        }

        $sql = $wpdb->prepare("
                SELECT 
                    SUM(CASE WHEN t.type = '" . self::TYPE_VIEW . "' THEN 1 ELSE 0 END) AS " . self::TYPE_VIEW . "s,
                    SUM(CASE WHEN t.type = '" . self::TYPE_APPLICATION . "' THEN 1 ELSE 0 END) AS " . self::TYPE_APPLICATION . "s,
                    {$dateIndicator} as dateIndicator
                    {$selectPostData}
                FROM {$table} t
                LEFT JOIN {$wpdb->postmeta} pm ON pm.post_id = t.post_id AND pm.meta_key = '_ats_publication_id' 
                LEFT JOIN {$wpdb->posts} p ON p.id = t.post_id
                WHERE t.date >= DATE_SUB(CURDATE(), INTERVAL %d {$intervalUnit})
                {$groupByQuery}
                ORDER BY t.date
        ", $timeAmount);

        $result = $wpdb->get_results($sql);

        return $result;
    }

    private function iterate_statistics(): Generator
    {
        global $wpdb;
        $table = Ats_Database_Config_Provider::get_instance()->get_statistics_table_name();

        yield from (array) $wpdb->get_results("
            SELECT
                id as id,
                SUM(CASE WHEN t.type = '" . self::TYPE_VIEW . "' THEN 1 ELSE 0 END) AS " . self::TYPE_VIEW . "s,
                SUM(CASE WHEN t.type = '" . self::TYPE_APPLICATION . "' THEN 1 ELSE 0 END) AS " . self::TYPE_APPLICATION . "s,
                pm.meta_value AS publication_id
            FROM {$table} t
            INNER JOIN {$wpdb->postmeta} pm ON pm.post_id = t.post_id AND pm.meta_key = '_ats_publication_id'
            GROUP BY t.post_id,pm.meta_value
            ORDER BY t.post_id
        ");
    }

    public function find_by_jobboard_id(int $id): ?stdClass
    {
        return null;
    }

    public function process_view(): void
    {
        if (!is_singular(Ats_Custom_Post_Type_Service::CUSTOM_POST_TYPE_NAME)) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return;
        }

        if (in_array($_SERVER['HTTP_USER_AGENT'], self::known_bots())) {
            return;
        }

        $postId = get_the_ID();

        if (isset($_COOKIE['viewed_' . $postId])) {
            return;
        }

        setcookie('viewed_' . $postId, '1', time() + 3600, '/');
        $this->save(['post_id'=> $postId, 'type' => self::TYPE_VIEW]);
    }

    public function process_application(): void
    {
        $postId = (int)filter_input(INPUT_POST, 'post-id');

        if (empty($postId)) {
            return;
        }

        $this->save(['post_id'=> $postId, 'type' => self::TYPE_APPLICATION]);
    }

    /**
     * @return string[]
     */
    public static function known_bots(): array
    {
        return [
            'bot', 'crawl', 'slurp', 'spider', 'mediapartners', 'google', 'bing', 'yahoo', 'baidu', 'yandex', 'duckduckbot', 'facebot', 'facebookexternalhit', 'ia_archiver'
        ];
    }

    /**
     * @param array{post_id: int, type: string} $data
     * @return Ats_Sync_Log_Entity
     */

    public function save($data): Ats_Sync_Log_Entity
    {
        global $wpdb;
        $wpdb->insert(Ats_Database_Config_Provider::get_instance()->get_statistics_table_name(), $data);
        return (new Ats_Sync_Log_Entity())
            ->set_action(Ats_Log_Config_Provider::LOG_ACTION_CREATE)
            ->set_type(Ats_Log_Config_Provider::LOG_TYPE_STATISTIC)
            ->set_statistic_id($wpdb->insert_id)
            ->set_description("Statistiek met type {$data['type']} en ID {$data['post_id']} is toegevoegd");
    }
}