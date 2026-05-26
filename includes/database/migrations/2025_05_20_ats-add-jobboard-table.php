<?php

class Ats_Add_Jobboard_Table extends Ats_Abstract_Migrator
{
    public function run(): void
    {
        global $wpdb;

        $sql = "
        CREATE TABLE " . Ats_Database_Config_Provider::get_instance()->get_jobboard_table_name() . " (
            id bigint(20) NOT NULL auto_increment,
            jobboard_id bigint(20) NOT NULL,
            name varchar(255) NOT NULL,
            icon text DEFAULT NULL,
            state tinyint(1) NOT NULL DEFAULT 1,
            external_type varchar(50) NOT NULL,
            is_default_selected tinyint(1) DEFAULT 0,
            public_link json DEFAULT NULL,
            PRIMARY KEY (id)
        ) {$this->get_collation()};
        ";

        dbDelta($sql);
    }

    public function rollback(): void
    {
        global $wpdb;
        $wpdb->query('DROP TABLE ' . Ats_Database_Config_Provider::get_instance()->get_jobboard_table_name());
    }
}