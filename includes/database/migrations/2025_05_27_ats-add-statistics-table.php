<?php

class Ats_Add_Statistics_Table extends Ats_Abstract_Migrator
{
    public function run(): void
    {
        global $wpdb;
        $sql = "
        CREATE TABLE " . Ats_Database_Config_Provider::get_instance()->get_statistics_table_name() . " (
            id bigint(20) UNSIGNED NOT NULL auto_increment,
            post_id bigint(20) UNSIGNED NOT NULL,
            type ENUM('application', 'view') NOT NULL,
            date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            CONSTRAINT jobboard_post_id FOREIGN KEY (post_id) REFERENCES " . $wpdb->prefix . "posts(ID) ON DELETE CASCADE
        ) {$this->get_collation()};
        ";

        dbDelta($sql);
    }

    public function rollback(): void
    {
        global $wpdb;
        $wpdb->query('DROP TABLE ' . Ats_Database_Config_Provider::get_instance()->get_statistics_table_name());
    }
}