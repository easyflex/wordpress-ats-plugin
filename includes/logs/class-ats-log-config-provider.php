<?php

class Ats_Log_Config_Provider implements Ats_Config_Interface
{
    public const LOG_TYPE_PUBLICATIONS = 'publication';
    public const LOG_TYPE_JOB_BOARD = 'jobboard';
    public const LOG_TYPE_STATISTIC = 'statistic';
    public const LOG_TYPE_LOG = 'log';
    public const LOG_TYPE_ERROR = 'error';

    public const LOG_ACTION_CREATE = 'create';
    public const LOG_ACTION_UPDATE = 'update';
    public const LOG_ACTION_DELETE = 'delete';
    public const LOG_ACTION_SEND = 'send';
    public const LOG_ACTION_RETRIEVE = 'retrieve';

    /**
     * @return array<string, mixed>
     */
    public static function get_config(): array
    {
        return [
            'is_enabled'     => get_option('ats_api_log_syncs', false) === '1',
            'retention_days' => get_option('ats_api_sync_log_retention_days', 14),
            'types'          => [
                self::LOG_TYPE_PUBLICATIONS,
                self::LOG_TYPE_JOB_BOARD,
                self::LOG_TYPE_STATISTIC,
                self::LOG_TYPE_LOG,
            ],
            'actions'        => [
                self::LOG_ACTION_CREATE,
                self::LOG_ACTION_UPDATE,
                self::LOG_ACTION_DELETE,
                self::LOG_ACTION_SEND,
                self::LOG_ACTION_RETRIEVE,
            ],
            'filterable_properties' => [
                [
                    'database_column' => 'type',
                    'filter_name'     => 'type',
                    'operator'        => '=',
                    'callback'        => function($value) {
                        return is_string($value) && in_array($value, self::get_config()['types']);
                    },
                    'sanitize_callback' => function (string $value) {
                        return $value;
                    },
                ],
                [
                    'database_column' => 'action',
                    'filter_name'     => 'action',
                    'operator'        => '=',
                    'callback'        => function($value) {
                        return is_string($value) && in_array($value, self::get_config()['actions']);
                    },
                    'sanitize_callback' => function (string $value) {
                        return $value;
                    },
                ],
                [
                    'database_column' => 'created_at',
                    'filter_name'     => 'start_date',
                    'operator'        => '>=',
                    'callback'        => function($value) {
                        return strtotime($value) !== false;
                    },
                    'sanitize_callback' => function (string $value) {
                        return $value;
                    },
                ],
                [
                    'database_column' => 'created_at',
                    'filter_name'     => 'end_date',
                    'operator'        => '<=',
                    'callback'        => function($value) {
                        return strtotime($value) !== false;
                    },
                    'sanitize_callback' => function (string $value) {
                        return $value;
                    },
                ],
                [
                    'database_column' => 'post_id',
                    'filter_name'     => 'post_id',
                    'operator'        => '=',
                    'callback'        => function($value) {
                        return is_numeric($value);
                    },
                    'sanitize_callback' => function (string $value) {
                        return $value;
                    },
                ]
            ]
        ];
    }
}