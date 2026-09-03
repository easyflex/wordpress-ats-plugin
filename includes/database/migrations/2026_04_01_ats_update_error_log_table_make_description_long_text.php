<?php

class Ats_Update_Error_Log_Table_Make_Description_Long_Text extends Ats_Abstract_Migrator
{
    public function run(): void
    {
        global $wpdb;
        $errorLogsTableName = Ats_Database_Config_Provider::get_instance()->get_error_logs_table_name();

        $wpdb->query("ALTER TABLE {$errorLogsTableName} MODIFY COLUMN description LONGTEXT NOT NULL");
    }

    public function rollback(): void
    {
        global $wpdb;
        $errorLogsTableName = Ats_Database_Config_Provider::get_instance()->get_error_logs_table_name();

        $wpdb->query("ALTER TABLE {$errorLogsTableName} MODIFY COLUMN description VARCHAR(255) NOT NULL");
    }
}
