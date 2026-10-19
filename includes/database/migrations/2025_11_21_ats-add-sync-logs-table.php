<?php

class Ats_Add_Sync_Logs_Table extends Ats_Abstract_Migrator
{
    public function run(): void
    {
        global $wpdb;
        $databaseService = Ats_Database_Config_Provider::get_instance();
        $jobBoardTableName = $databaseService->get_jobboard_table_name();

        // change id to UNSIGNED
        $sql = "ALTER TABLE {$jobBoardTableName} MODIFY COLUMN id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT";

        $wpdb->query($sql);

        $syncLogsTableName = $databaseService->get_sync_logs_table_name();

        $sql = "
            CREATE TABLE " . $syncLogsTableName . " (
                id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                type VARCHAR(100) NOT NULL,
                action VARCHAR(100) NOT NULL,
                description VARCHAR(255) NOT NULL,
                post_id bigint(20) UNSIGNED DEFAULT NULL,
                jobboard_id bigint(20) UNSIGNED DEFAULT NULL,
                statistic_id bigint(20) UNSIGNED DEFAULT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT sync_logs_post_id FOREIGN KEY (post_id) REFERENCES " . $wpdb->prefix . "posts(ID) ON DELETE CASCADE,
                CONSTRAINT sync_logs_jobboard_id FOREIGN KEY (jobboard_id) REFERENCES " . $databaseService->get_jobboard_table_name() . "(id) ON DELETE CASCADE,
                CONSTRAINT sync_logs_statistic_id FOREIGN KEY (statistic_id) REFERENCES " . $databaseService->get_statistics_table_name() . "(id) ON DELETE CASCADE,
                PRIMARY KEY (id)
            ) {$this->get_collation()}
            ";

        dbDelta($sql);
    }

    public function rollback(): void
    {
        global $wpdb;
        $wpdb->query('DROP TABLE ' . Ats_Database_Config_Provider::get_instance()->get_statistics_table_name());
    }
}
