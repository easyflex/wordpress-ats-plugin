<?php

class Ats_Setting_Service extends Ats_Base_Singleton
{
    /**
     * @return string
     */
    public function get_api_key(): ?string
    {
        return Ats_Cryptography_Service::get_instance()->decrypt_value(get_option('ats_api_key'));
    }

    /**
     * @return array<array<string, string>>
     */
    public static function get_options_for_display_frontend_field_settings(): array
    {
        return array_map(function ($field) {
            return [
                'value' => $field['wp_field'],
                'label' => Ats_Field_Service::get_label_for_field($field, true),
            ];
        }, Ats_Field_Config_Provider::get_config());
    }

    /**
     * @return array<string, array<array<string, mixed>>>
     */
    public static function get_settings_for_frontend(): array
    {
        $config = Ats_Setting_Config_Provider::get_config();

        return self::get_value_for_editable_settings_recursively($config);
    }

    /**
     * @param array<int|string, mixed> $settings
     *
     * @return array<int|string, mixed>
     */
    private static function get_value_for_editable_settings_recursively(array $settings): array
    {
        return array_map(function ($item) {
            if (is_array($item) && array_key_exists('name', $item)) {
                $item['value'] = get_option($item['name'], $item['default']);

                if (array_key_exists('encrypt', $item) && $item['encrypt'] === true) {
                    $item['value'] = Ats_Cryptography_Service::get_instance()->decrypt_value($item['value']);
                }

                return $item;
            }

            if (is_array($item)) {
                return self::get_value_for_editable_settings_recursively($item);
            }

            wp_send_json_error('settings not properly configured');
        }, $settings);
    }

    /**
     * @param WP_REST_Request<array{}> $request
     */
    public static function update_settings(WP_REST_Request $request): void
    {
        $errors = [];
        foreach ($request->get_json_params() as $setting) {
            if (array_key_exists('original_name', $setting) && $setting['original_name'] === Ats_Setting_Config_Provider::VACANCY_OVERVIEW_TITLE_SETTING_BASE_NAME) {
                $errors[] = Ats_Frontend_Service::create_vacancy_overview_page($setting);
                continue;
            }

            if (array_key_exists('encrypt', $setting) && $setting['encrypt'] === true) {
                $setting['value'] = Ats_Cryptography_Service::get_instance()->encrypt_value(strval($setting['value']));
            }

            update_option($setting['name'], $setting['value']);
        }

        $filteredErrors = array_values(array_filter($errors));

        if (empty($filteredErrors)) {
            wp_send_json_success();
        }

        wp_send_json_error($filteredErrors);
    }

    /**
     * @return void
     */
    public function register(): void
    {
        $flatSettings = $this->get_flat_settings();
        foreach ($flatSettings as $field) {
            register_setting(
                'ats-settings-group',
                $field['name'],
                isset($field['arguments']) ? $field['arguments'] : []
            );
        }
    }

    public function get_primary_color(): ?string
    {
        $option = get_option('custom_frontend_primary_color');

        if ($option === '#000000') // Default browser value of color select
        {
            return null;
        }

        return $option;
    }

    /**
     * @param array<string, mixed> $configDependOn
     * @param string[] $checkedSettings
     *
     * @return bool
     * @throws WP_Exception
     */
    public function has_depend_on_value_set(array $configDependOn, array $checkedSettings = []): bool
    {
        foreach ($configDependOn as $dependOn) {

            if (empty($dependOn['name'])) {
                continue;
            }

            return $this->has_depend_on_value_set($dependOn, $checkedSettings);
        }

        if (!empty($configDependOn['callable']) && empty($configDependOn['name'])) {
            return $configDependOn['callable']();
        }

        if (in_array($configDependOn['name'], $checkedSettings)) {
            throw new WP_Exception('Setting dependencies are not properly configured and result in a loop by setting ' . $configDependOn['name']);
        }

        $checkedSettings[] = $configDependOn['name'];
        if (empty($configDependOn['comparison'])) {
            $valueSet = get_option($configDependOn['name']) === $configDependOn['value'];
        } else {
            $valueSet = $this->compare(get_option($configDependOn['name']), $configDependOn['value'], $configDependOn['comparison']);
        }

        if (!$valueSet) {
            return false;
        }

        $nestedDependentSetting = $this->find($configDependOn['name']);
        if (empty($nestedDependentSetting['depend_on'])) {
            return $valueSet;
        }

        return $this->has_depend_on_value_set($nestedDependentSetting, $checkedSettings);

    }

    /**
     * @param string|int|null $a
     * @param string|int|null $b
     * @param string $operator
     *
     * @return bool
     */
    public function compare($a, $b, string $operator): bool
    {
        switch ($operator) {
            case '===':
                return $a === $b;
            case '!==':
                return $a !== $b;
            case '>':
                return $a > $b;
            case '<':
                return $a < $b;
            case '>=':
                return $a >= $b;
            case '<=':
                return $a <= $b;
            default:
                return false;
        }
    }

    /**
     * @return array<int, array<string,int|string|null>>
     */
    public function get_flat_settings(): array
    {
        $preppedSettings = array_merge(...array_values(Ats_Setting_Config_Provider::get_config()));

        return $this->recursively_get_flat_settings($preppedSettings);
    }

    /**
     * @param array<int, mixed> $settings
     *
     * @return array<int, array<string,int|string|null>>
     */
    private function recursively_get_flat_settings(array $settings): array
    {
        $flatSettings = [];

        foreach ($settings as $setting) {
            if (array_key_exists('name', $setting)) {
                $flatSettings[] = $setting;
            } else {
                $flatSettings = array_merge(
                    $flatSettings,
                    $this->recursively_get_flat_settings($setting)
                );
            }
        }

        return $flatSettings;
    }


    /**
     * @return array<string, mixed>
     */
    public function find(string $value, string $key = 'name'): array
    {
        $settings = $this->get_flat_settings();
        $config = array_filter($settings, function ($config) use ($value, $key) {
            return $config[$key] === $value;
        });

        if (empty($config)) {
            return [];
        }


        return reset($config);
    }

    /**
     * @param array<string, int|string|array<string, string|int>> $setting
     * @param string|null $languageIso
     *
     * @return bool
     */
    private function matches_language(array $setting, ?string $languageIso = null): bool
    {
        return empty($languageIso) ? empty($setting['language']) : !empty($setting['language']) && $setting['language']['ISO_639_1'] === $languageIso;
    }

    /**
     * @param string|null $languageIso
     *
     * @return array<string, int|string>
     */
    public function get_text_for_application_form(?string $languageIso = null): array
    {
        return $this->reduce_and_set_value(array_filter(array_merge(...Ats_Setting_Config_Provider::get_config()['ats_textual']), function (array $setting) use ($languageIso) {
            return str_contains($setting['name'], 'application') && $this->matches_language($setting, $languageIso);
        }));
    }

    /**
     * @param array<int, array<string, int|string>> $settings
     *
     * @return array<string, int|string>
     */
    private function reduce_and_set_value(array $settings): array
    {
        return array_reduce($settings, function ($carry, $setting) {
            $key = $setting['original_name'] . (str_contains($setting['name'], Ats_Setting_Config_Provider::SETTING_SHOULD_BE_REQUIRED_SUFFIX) ? Ats_Setting_Config_Provider::SETTING_SHOULD_BE_REQUIRED_SUFFIX : '');
            $carry[$key] = get_option($setting['name'], $setting['default']);

            return $carry;
        }, []);
    }

    /**
     * @param string|null $languageIso
     *
     * @return int[]|string[]
     */
    public function get_fields_for_application_form(?string $languageIso = null): array
    {
        $flatSettings = array_reduce(Ats_Setting_Config_Provider::get_config()['ats_application_form_fields'], function ($carry, $item) {
            return array_merge(
                $carry,
                $item['required_options'] ?? [],
                $item['display_options'] ?? [],
                $item['label_options'] ?? []
            );
        }, []);

        $byLanguage = array_filter($flatSettings, function (array $setting) use ($languageIso) {
            return $this->matches_language($setting, $languageIso);
        });

        $shouldNotBeDisplayed = array_filter($byLanguage, function (array $setting) {
            return str_contains($setting['name'], 'should_be_displayed') && get_option($setting['name'], '1') !== '1';
        });


        $filteredSettings = array_filter($byLanguage, function (array $setting) use ($shouldNotBeDisplayed) {
            return !in_array($setting['original_name'], array_column($shouldNotBeDisplayed, 'original_name'));
        });

        return $this->reduce_and_set_value($filteredSettings);
    }

    /**
     * @param string|null $languageIso
     *
     * @return string[]
     */
    public function get_required_application_field_names(?string $languageIso = null): array
    {
        $result = array_map(function ($setting) use ($languageIso) {
            $filtered = array_filter($setting, function ($setting) use ($languageIso) {
                return $this->matches_language($setting, $languageIso) &&
                    (get_option($setting['name'], '0') == '1' || $setting['required']);
            });

            if (empty($filtered)) {
                return null;
            }

            return str_replace('ats_application_', '', reset($filtered)['original_name']);
        }, array_column(Ats_Setting_Config_Provider::get_config()['ats_application_form_fields'], 'required_options'));

        return array_filter($result, function (?string $setting) {
            return !empty($setting);
        });
    }

    public function reset_designer_settings(): void
    {
        $settings = $this->recursively_get_flat_settings(Ats_Setting_Config_Provider::get_config()['designer']);
        $unsetSettings = [];

        foreach ($settings as $setting) {
            if (!empty(get_option($setting['name']))) {
                $unsetSettings[] = $setting;
                update_option($setting['name'], null);
            }
        }

        wp_send_json_success($unsetSettings);
    }

    /**
     * @param string|null $languageIso
     * @return array<int, array{value: string, label: string}>
     */
    public function get_all_employment_codes_for_options(?string $languageIso): array
    {
        $languageIso     ??= 'NL';
        $languageService = Ats_Language_Service::get_instance();
        $moTranslator    = $languageService->get_mo_translator_for_language_iso($languageIso);

        $employementCodes = [
            'full_time',
            'part_time',
            'permanent_job',
            'prospect_of_permanent_job',
            'recruitment_and_selection',
            'internal_employee',
            'freelance',
            'temporary_contract',
            'side_job',
            'interim',
            'on_call',
            'hybrid_work'
        ];

        return array_map(function (string $employmentCode) use ($moTranslator) {
            return [
                'label' => empty($moTranslator) ? $employmentCode : $moTranslator->translate($employmentCode),
                'value' => $employmentCode
            ];
        }, $employementCodes);
    }
}