<?php

class Ats_Database_Service extends Ats_Base_Singleton
{
    public function run_migrations_and_seeders(): void
    {
        if (defined('ATS_VERSION') && ATS_VERSION !== get_option('ats_version')) {
            update_option('ats_version', ATS_VERSION);
            Ats_Migrator::get_instance()->run();
        }
    }

    public function run_migrations(): void
    {
        $count = Ats_Migrator::get_instance()->run();
        if ($count === 0) {
            wp_send_json_error('Geen migratie gevonden om uit te voeren');
        }

        wp_send_json_success('Aantal uitgevoerde migraties: ' . $count);
    }

    public function get_database_info(): void
    {
        $config         = Ats_Database_Config_Provider::get_config();
        $configProvider = Ats_Database_Config_Provider::get_instance();
        $databaseInfo   = array_map(function (string $table) use ($configProvider) {
            $full_name  = $configProvider->get_full_name_for_table($table);
            return [
                'name'      => $table,
                'full_name' => $full_name,
                'count'     => $this->get_count_for_table($full_name),
                'label'     => $configProvider->get_label_for_table($table),
            ];
        }, $config['tables']);

        wp_send_json_success($databaseInfo);
    }

    public function get_count_for_table(string $table): int
    {
        global $wpdb;
        return $wpdb->get_var("SELECT COUNT(*) FROM $table");
    }
}