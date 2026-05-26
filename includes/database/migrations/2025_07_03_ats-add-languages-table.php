<?php

class Ats_Add_Languages_Table extends Ats_Abstract_Migrator
{
    private function get_languages(): string
    {
        return '
            ("NL", "Nederlands", "Nederlands", "nl_NL.utf8"),
            ("EN", "Engels", "English", "en_GB.UTF-8"),
            ("DE", "Duits", "Deutsch", "de_DE.utf8"),
            ("IT", "Italiaans", "Italiano", "it_IT.utf8"),
            ("PL", "Pools", "Polski", "pl_PL.utf8"),
            ("ES", "Spaans", "Español", "es_ES.utf8"),
            ("FR", "Frans", "Français", "fr_FR.utf8"),
            ("RO", "Roemeens", "Românesc", "ro_RO.utf8"),
            ("CZ", "Tsjechisch", "česky", "cs_CZ.utf8"),
            ("PT", "Portugees", "Portugues", "pt_PT.utf8"),
            ("BG", "Bulgaars", "български", "bg_BG.utf8"),
            ("DK", "Deens", "dansk", "da_DK.UTF-8"),
            ("EE", "Ests", "eesti keel", "et_EE.utf8"),
            ("GR", "Grieks", "ελληνικά", "el_GR.utf8"),
            ("GA", "Iers", "Gaeilge", "ga.utf8"),
            ("HR", "Kroatisch", "hrvatski", "hr_HR.utf8"),
            ("LV", "Lets", "latviešu valoda", "lat.utf8"),
            ("LT", "Litouws", "lietuvių kalba", "lt_LT.utf8"),
            ("HU", "Hongaars", "magyar", "hu.utf8"),
            ("MT", "Maltees", "Malti", "mt_MT.utf8"),
            ("SK", "Slowaaks", "slovenčina", "sk_SK.utf8"),
            ("SL", "Sloveens", "slovenščina", "sl_SL.utf8"),
            ("FI", "Fins", "suomi", "fi_FI.utf8"),
            ("SE", "Zweeds", "svenska", "sv_SE.utf8"),
            ("TR", "Turks", "Türkiye Cumhuriyeti", "tr_TR.utf8"),
            ("MA", "Marrokaans", "al maghreb al aqsa", "ar_MA.utf8"),
            ("UA", "Oekraïens", "український", "uk-UA.utf8")
        ';
    }
    public function run(): void
    {
        global $wpdb;
        $tableName = Ats_Database_Config_Provider::get_instance()->get_languages_table_name();

        $sql = "
        CREATE TABLE " . $tableName . " (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        ISO_639_1 VARCHAR(3) NOT NULL,
        name VARCHAR(100) NOT NULL,
        local_name VARCHAR(100) NOT NULL,
        lc_time VARCHAR(50),
        UNIQUE KEY code_unique (ISO_639_1),
        PRIMARY KEY (id)
        ) {$this->get_collation()}
        ";

        $wpdb->query($sql);

        $sql = "
            INSERT IGNORE INTO {$tableName} (ISO_639_1, name, local_name, lc_time)
            VALUES {$this->get_languages()}
        ";

        $wpdb->query($sql);
        dbDelta($sql);
    }

    public function rollback(): void
    {
        global $wpdb;
        $wpdb->query('DROP TABLE ' . Ats_Database_Config_Provider::get_instance()->get_statistics_table_name());
    }
}