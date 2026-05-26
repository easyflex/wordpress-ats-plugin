<?php

class Ats_Language_Service extends Ats_Base_Singleton
{
	/**
	 * @var array<string, mixed>
	 */
	private static array $languages = [];

	/**
	 * @param WP_REST_Request|null $request
	 * @param bool|null $addEmpty
	 *
	 * @return array<int, mixed>
     */
	public function get_all(?WP_REST_Request $request, ?bool $addEmpty = false, bool $onlyActive = false): array // @phpstan-ignore-line
    {
		global $wpdb;
		$languageTable = Ats_Database_Config_Provider::get_instance()->get_languages_table_name();
        if ($wpdb->get_var( "SHOW TABLES LIKE '{$languageTable}'" ) !== $languageTable) {
            return [];
        }

		$singletonKey = $addEmpty ? 'with-empty' : 'without-empty';
		$singletonKey .= $onlyActive ? '-active' : '-all';

		if ( isset( self::$languages[ $singletonKey ] ) ) {
			return self::$languages[ $singletonKey ];
		}

		if ($onlyActive) {
			$results = (array) $wpdb->get_results( "
				SELECT DISTINCT pm.meta_value AS ISO_639_1, l.local_name AS name
				FROM `{$wpdb->prefix}postmeta` pm
				JOIN {$languageTable} l ON l.ISO_639_1 = pm.meta_value
				WHERE pm.meta_key = '_ats_publication_language_code';
				", ARRAY_A );
		} else {
			$results = (array) $wpdb->get_results( "SELECT * FROM {$languageTable}", ARRAY_A );
		}

		if ( $addEmpty ) {
			array_push( $results, null ); //add empty option for default/no language
		}

		self::$languages[ $singletonKey ] = $results;

		return $results;
	}

	/**
	 * @return array<int, array{value: string, label: string}>
	 */
	public function get_all_active_languages_for_select(): array {
		return array_map( function ( array $result ) {
			return [
				'value' => $result['ISO_639_1'],
				'label' => $result['name'],
			];
		}, $this->get_all( null, false, true ) );
	}

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public function get_all_languages_for_select(): array {
        return array_map( function ( array $result ) {
            return [
                'value' => $result['ISO_639_1'],
                'label' => $result['name'],
            ];
        }, $this->get_all(null) );
    }

	public static function get_language_ISO_for_post( int $postId ): string
    {
		$singletonKey = 'post_' . $postId;
		if ( isset( self::$languages[ $singletonKey ] ) ) {
			return self::$languages[ $singletonKey ];
		}

		$language                         = get_post_meta( $postId, '_ats_publication_language_code', true );
		self::$languages[ $singletonKey ] = strval( $language );

		return $language;
	}

    public function load_plugin_text_domain(): void
    {
        load_plugin_textdomain(
            'ats',
            false,
            dirname(__DIR__, 2) . '/languages'
        );
    }

    public function get_mo_translator_for_language_iso(?string $languageIso = null): ?MO
    {
        if (empty($languageIso)) {
            $languageIso = 'NL';
        }

        $translationFilePath = dirname(__DIR__, 2) . '/languages/ats-' . strtolower($languageIso) . '_' . strtoupper($languageIso). '.mo';
        if (!file_exists($translationFilePath)) {
            $translationFilePath = dirname(__DIR__, 2) . '/languages/ats-nl_NL.mo';
        }

        $moTranslator = new MO();
        $moTranslator->import_from_file($translationFilePath);
        switch_to_locale(strtolower($languageIso) . '_' . strtoupper($languageIso));
        return $moTranslator;
    }

    public function get_native_name_from_iso(string $languageIso): string
    {
        global $wpdb;
        $languageTable = Ats_Database_Config_Provider::get_instance()->get_languages_table_name();

        $query = $wpdb->prepare("
            SELECT local_name 
            FROM {$languageTable} 
            WHERE ISO_639_1 = %s
            LIMIT 1
        ", strtoupper($languageIso));

        return $wpdb->get_var($query) ?? $languageIso;
    }
}