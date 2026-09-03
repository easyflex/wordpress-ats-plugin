<?php

class Ats_Database_Config_Provider extends Ats_Base_Singleton implements Ats_Config_Interface
{

    private const JOB_BOARDS_TABLE_NAME  = 'ats_jobboards';
    private const STATISTICS_TABLE_NAME  = 'ats_statistics';

    private const LANGUAGES_TABLE_NAME  = 'ats_languages';
    private const SYNC_LOGS_TABLE_NAME  = 'ats_sync_logs';
    private const ERROR_LOGS_TABLE_NAME  = 'ats_error_logs';

    public function get_jobboard_table_name(): string
    {
        return $this->get_full_name_for_table(self::JOB_BOARDS_TABLE_NAME);
    }

    public function get_statistics_table_name(): string
    {
        return $this->get_full_name_for_table(self::STATISTICS_TABLE_NAME);
    }

    public function get_languages_table_name(): string
    {
        return $this->get_full_name_for_table(self::LANGUAGES_TABLE_NAME);
    }

    public function get_sync_logs_table_name(): string
    {
        return $this->get_full_name_for_table(self::SYNC_LOGS_TABLE_NAME);
    }

    public function get_error_logs_table_name(): string
    {
        return $this->get_full_name_for_table(self::ERROR_LOGS_TABLE_NAME);
    }

	public function get_full_name_for_table(string $tableName): string
	{
		global $wpdb;
		return  $wpdb->prefix . $tableName;
	}

    public function get_label_for_table(string $tableName): string
    {
        switch ($tableName) {
            case self::JOB_BOARDS_TABLE_NAME:
                return 'Jobboards';
            case self::STATISTICS_TABLE_NAME:
                return 'Statistieken';
            case self::LANGUAGES_TABLE_NAME:
                return 'Talen';
            case self::SYNC_LOGS_TABLE_NAME:
                return 'Synchronisatie Logs';
            case self::ERROR_LOGS_TABLE_NAME:
                return 'Error Logs';
            default:
                return "Onbekende tabel: {$tableName}";
        }
    }

    /**
     * @return array|mixed[]
     */
    public static function get_config(): array
    {
        return [
            'tables' => [
                self::JOB_BOARDS_TABLE_NAME,
                self::STATISTICS_TABLE_NAME,
                self::LANGUAGES_TABLE_NAME,
                self::SYNC_LOGS_TABLE_NAME,
                self::ERROR_LOGS_TABLE_NAME,
            ]
        ];
    }
}