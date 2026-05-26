<?php

class Ats_Field_Service extends Ats_Base_Singleton
{
    /**
     * @var array<string, array{value: mixed, is_fallback: bool}>
     */
    private static array $labelForfields = [];

    /**
     * @param string $value
     * @return array<string, mixed>|null
     */
    public function get_field_config_by_value(string $value, string $key = 'wp_field'): ?array
    {
        $filtered = array_filter(Ats_Field_Config_Provider::get_config(),
            function ($field) use ($value, $key) {
                return $field[$key] === $value;
            });

        if (empty($filtered)) {
            return null;
        }

        return reset($filtered);
    }


    /**
     * @param string $rawValue
     * @param array<string, mixed> $fieldConfig
     * @return string
     */
    public function get_field_value(string $rawValue, array $fieldConfig, MO $moTranslator): string
    {
        if ($fieldConfig['type'] === 'date') {
            return wp_date('d-m-Y', strtotime($rawValue));
        }

        if (array_key_exists('render_callback', $fieldConfig) && $fieldConfig['render_callback']) {
            return $fieldConfig['render_callback']($rawValue);
        }

        return $moTranslator->translate($rawValue);
    }

    /**
     * @param string $fieldName
     * @return bool
     */
    public function is_meta_input_field(string $fieldName): bool
    {
        return strpos($fieldName, '_') === 0;
    }

    /**
     * @return list<array<string, mixed>>|null
     */
    public function get_fields_for_sorting_and_filtering(?string $languageIso = null): ?array
    {
        $setFields = get_option('ats_vacancies_overview_display_fields');

        if (empty($setFields)) {
            return null;
        }

        $setFieldsConfig = array_filter(Ats_Field_Config_Provider::get_config($languageIso),
            function ($field) use ($setFields) {
                return in_array($field['wp_field'], $setFields);
            });

        if (empty($setFieldsConfig)) {
            return null;
        }

        $metaFields = $this->get_meta_fields($setFieldsConfig, $languageIso);
        $primaryFields = $this->get_primary_search_fields($setFieldsConfig, $languageIso);

        return array_merge($primaryFields, $metaFields);
    }

    /**
     * @param array<int, array<string, string|null>> $fields
     * @return list<array<string, mixed>>
     */
    private function get_primary_search_fields(array $fields, ?string $languageIso = null): array
    {
        $primaryFields = array_filter($fields, function ($field) {
            return !$this->is_meta_input_field($field['wp_field']);
        });

        if (empty($primaryFields)) {
            return [];
        }

        $searchFields = array_filter($primaryFields, function ($field) {
            return $field['type'] === 'text';
        });

        $preparedSearchFields = [];
        if (!empty($searchFields)) {
            $preparedSearchFields = [[
                'name' => Ats_Frontend_Config_Provider::PRIMARY_SEARCH_KEY,
                'label' => Ats_Field_Service::get_label_for_field(Ats_Setting_Service::get_instance()->find('ats_search_term_text'), true, $languageIso),
                'type' => 'text',
                'value' => filter_input(INPUT_GET, Ats_Frontend_Config_Provider::PRIMARY_SEARCH_KEY) ?? ''
            ]];
        }

        $otherPrimaryFields = array_filter($primaryFields, function ($field) {
            return $field['type'] !== 'text';
        });

        if (empty($otherPrimaryFields)) {
            return $preparedSearchFields;
        }

        $otherPrimaryFields = $this->map_field_for_filtering_and_sorting($otherPrimaryFields, $languageIso);

        return array_merge($preparedSearchFields, $otherPrimaryFields);
    }

    /**
     * @param array<int, array<string, string|null>> $fields
     * @return array<int, array<string, bool|string>>
     */
    private function get_meta_fields(array $fields, ?string $languageIso = null): array
    {
        $metaFields = array_filter($fields,
            function ($field) {
                return $this->is_meta_input_field($field['wp_field']);
            });

        if (empty($metaFields)) {
            return [];
        }

        return $this->map_field_for_filtering_and_sorting($metaFields, $languageIso);
    }

    /**
     * @param array<int, array<string, string>> $fields
     * @return array<int, array<string, bool|string>>
     */
    private function map_field_for_filtering_and_sorting(array $fields, ?string $languageIso = null): array
    {
        return array_map(function ($field) use ($languageIso) {
            $field['label'] = $this->get_label_for_field($field, true, $languageIso);
            $field['value'] = filter_input(INPUT_GET, $field['wp_field']) ?? '';
            $field['name'] = $field['wp_field'];
            return $field;
        }, $fields);
    }

    /**
     * @param array<string, string|int|null> $field
     * @param bool $preventEmpty
     * @return string
     */
    public static function get_label_for_field(array $field, bool $preventEmpty = false, ?string $language = null): ?string
    {
        $optionKey = array_key_exists('option', $field) ? 'option' : 'name';
        $labelKey = array_key_exists('default', $field) && !empty($field['default']) ? 'default' : 'label';
        $labelOptionName = $field[$optionKey];

        if (get_option('ats_use_multilanguage_support', false) === '1') {
            $languageIso = empty($language) ? Ats_Language_Service::get_language_ISO_for_post(get_the_ID()) : $language;
            $labelOptionName = empty($languageIso) ? $field[$optionKey] : $field[$optionKey] . '_lang_' . $languageIso;
        }

        if (array_key_exists($labelOptionName, self::$labelForfields)) {
            $shouldBeDisplayed = (self::$labelForfields[$labelOptionName]['is_fallback'] && $preventEmpty) || !self::$labelForfields[$labelOptionName]['is_fallback'];
            if ($shouldBeDisplayed) {
                return self::$labelForfields[$labelOptionName]['value'];
            }
        }

        $label = get_option($labelOptionName, null);
        if (empty($label) && $preventEmpty && !empty($field[$labelKey])) {
            return $field[$labelKey];
        }

        self::$labelForfields[$labelOptionName] = [
            'value' => empty($label) ? $field[$labelKey] : $label,
            'is_fallback' => empty($label) ? true : false,
        ];

        return $label;
    }
}