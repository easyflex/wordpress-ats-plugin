<?php

class Ats_Add_Created_At_Updated_At_To_Jobboards extends Ats_Abstract_Migrator
{
    public function run(): void
    {
        global $wpdb;
        $databaseService = Ats_Database_Config_Provider::get_instance();
        $jobBoardTableName = $databaseService->get_jobboard_table_name();

        $sql = "ALTER TABLE {$jobBoardTableName} 
            ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP";

        dbDelta($sql);
    }

    public function rollback(): void
    {
        global $wpdb;
        $databaseService = Ats_Database_Config_Provider::get_instance();
        $jobBoardTableName = $databaseService->get_jobboard_table_name();

        $wpdb->query("
            ALTER TABLE {$jobBoardTableName} 
            DROP COLUMN created_at, 
            DROP COLUMN updated_at
        ");
    }
}
