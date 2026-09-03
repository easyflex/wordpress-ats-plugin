<?php

class Ats_Frontend_Config_Provider implements Ats_Config_Interface {
    public const PRIMARY_SEARCH_KEY = 'ats_text';

    public const SORT_KEY = 'sort_by';

	public const DEFAULT_URL_SLUG = 'ats-vacatures';

    /**
     * @return array<mixed>
     */
    public static function get_config(): array
    {
        return [
            'editable_css_identifiers' => [
                /** Vacancy overview */
                [
                    'value' => '.ats_filtering',
                    'label' => 'Filtering',
                ],
                [
                    'value' => '.ats_input__control--small',
                    'label' => 'Invoervelden klein'
                ],
                [
                    'value' => '.ats_button',
                    'label' => 'Knoppen'
                ],
                [
                    'value' => '.ats_vacancy_overview',
                    'label' => 'Vacature wrapper overzicht'
                ],
                [
                    'value' => '.ats_vacancy_overview__single',
                    'label' => 'Enkele vacature (preview)'
                ],
                [
                    'value' => '.ats_label__tag',
                    'label' => 'Tag'
                ],
                [
                    'value' => '.ats_pagination__inner',
                    'label' => 'Paginatie wrapper'
                ],
                [
                    'value' => '.page-numbers',
                    'label' => 'paginatie knoppen'
                ],
                [
                    'value' => '.ats_vacancy_overview__single--tags',
                    'label' => 'Tags wrapper'
                ],
                /** application form */
                [
                    'value' => '.ats_vacancy_form',
                    'label' => 'Sollicitatieformulier outer wrapper'
                ],
                [
                    'value' => '.ats_vacancy_form__inner',
                    'label' => 'Sollicitatieformulier inner wrapper'
                ],
                [
                    'value' => '.ats_input__control',
                    'label' => 'Invoervelden'
                ],
                [
                    'value' => '.ats_input__label',
                    'label' => 'Invoerveld labels'
                ],
                [
                    'value' => '.ats_input__label',
                    'label' => 'Invoervelden labels'
                ],
                [
                    'value' => '.ats_input__file--label-default',
                    'label' => 'Bestandsupload invoerveld'
                ],
                [
                    'value' => '.ats_input__file--button',
                    'label' => 'Bestandsupload button'
                ],
            ],
            /** @note place these in ascending order */
            'css_breakpoints' => [
                [
                    'label' => 'Desktop',
                    'value' => null, //default
                ],
                [
                    'label' => 'Laptop',
                    'value' => '1200', //992px - 1200px
                ],
                [
                    'label' => 'Tablet',
                    'value' => '991', // 768px -  991px
                ],
                [
                    'label' => 'Mobiel',
                    'value' => '767', //   0px -  767px
                ]
            ]
        ];
    }

    /**
     * @return array<array{value: non-empty-string, label: non-empty-string}>
     */
    public static function get_font_options(): array
    {
        return [
            [
                'value' => "'Times New Roman', Times, serif",
                'label' => 'Times New Roman'
            ],
            [
                'value' => "Georgia, serif",
                'label' => 'Georgia'
            ],
            [
                'value' => "'Palatino Linotype', 'Book Antiqua', Palatino, serif",
                'label' => 'Palatino Linotype / Book Antiqua / Palatino'
            ],
            [
                'value' => "Arial, Helvetica, sans-serif",
                'label' => 'Arial'
            ],
            [
                'value' => "Verdana, Geneva, sans-serif",
                'label' => 'Verdana'
            ],
            [
                'value' => "Tahoma, Geneva, sans-serif",
                'label' => 'Tahoma'
            ],
            [
                'value' => "'Trebuchet MS', Helvetica, sans-serif",
                'label' => 'Trebuchet MS'
            ],
            [
                'value' => "'Courier New', Courier, monospace",
                'label' => 'Courier New'
            ],
            [
                'value' => "'Lucida Console', Monaco, monospace",
                'label' => 'Lucida Console'
            ]
        ];
    }

    /**
     * @param int $maxCols
     * @param int $maxFr
     *
     * @return array<array{value: non-empty-string, label: non-empty-string}>
     */
    public static function get_grid_options(int $maxCols = 6, int $maxFr = 2): array
    {
        $options = [];

        for ($cols = 1; $cols <= $maxCols; $cols++) {
            $combinations = self::generate_grid_combinations($cols, $maxFr);
            foreach ($combinations as $combo) {
                $value = implode(' ', array_map(fn($n) => $n . 'fr', $combo));
                $label = implode(' ', array_map(fn($n) => str_repeat('[]', $n), $combo));
                $options[] = [
                    'label' => $label,
                    'value' => $value
                ];
            }
        }

        return $options;
    }

    /**
     * @param int $length
     * @param int $maxValue
     * @param array<int, mixed> $current
     *
     * @return array<int, mixed>
     */
    private static function generate_grid_combinations(int $length, int $maxValue, array $current = []): array
    {
        if (count($current) === $length) {
            return [$current];
        }

        $results = [];
        for ($i = 1; $i <= $maxValue; $i++) {
            $results = array_merge($results, self::generate_grid_combinations($length, $maxValue, [...$current, $i]));
        }
        return $results;
    }
}