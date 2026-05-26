<?php

class Ats_Add_Error_Log_Table extends Ats_Abstract_Migrator
{
    public function run(): void
    {
        global $wpdb;
        $databaseService = Ats_Database_Config_Provider::get_instance();
        $errorLogsTableName = $databaseService->get_error_logs_table_name();
        $sql = "
            CREATE TABLE " . $errorLogsTableName . " (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                type VARCHAR(100) NOT NULL,
                action VARCHAR(100) NOT NULL,
                description VARCHAR(255) NOT NULL,
                post_id bigint(20) UNSIGNED DEFAULT NULL,
                jobboard_id bigint(20) UNSIGNED DEFAULT NULL,
                statistic_id bigint(20) UNSIGNED DEFAULT NULL,
                sync_log_id bigint(20) UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT error_logs_post_id FOREIGN KEY (post_id) REFERENCES " . $wpdb->prefix . "posts(ID) ON DELETE CASCADE,
                CONSTRAINT error_logs_jobboard_id FOREIGN KEY (jobboard_id) REFERENCES " . $databaseService->get_jobboard_table_name() . "(id) ON DELETE CASCADE,
                CONSTRAINT error_logs_statistic_id FOREIGN KEY (statistic_id) REFERENCES " . $databaseService->get_statistics_table_name() . "(id) ON DELETE CASCADE,
                CONSTRAINT error_logs_sync_log_id FOREIGN KEY (statistic_id) REFERENCES " . $databaseService->get_sync_logs_table_name() . "(id) ON DELETE CASCADE,
                PRIMARY KEY (id)
            ) {$this->get_collation()}
            ";

        dbDelta($sql);
    }

    public function rollback(): void
    {
        global $wpdb;
        $wpdb->query('DROP TABLE ' . Ats_Database_Config_Provider::get_instance()->get_error_logs_table_name());
    }
}
