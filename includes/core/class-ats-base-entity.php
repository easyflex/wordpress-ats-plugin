<?php

abstract class Ats_Base_Entity implements Ats_Entity_Interface
{
    /**
     * @param array<string, mixed>|null $filters
     * @param string|null $orderByColumn
     * @param string|null $orderByDirection
     * @return array<int, array<string, mixed>>
     */
    public static function get_all(?array $filters = null, ?string $orderByColumn = 'id', ?string $orderByDirection = 'DESC'): array
    {
        global $wpdb;
        $tableName     = static::get_table_name();
        $query         = "SELECT * FROM {$tableName}";
        $perPage       = 10;
        $whereClauses  = [];
        $queryParams   = [];

        if (empty($filters)) {
            $query .= " LIMIT {$perPage}";
            return $wpdb->get_results($query, ARRAY_A);
        }

        foreach (static::get_filterable_properties() as $filterableProperty) {
            $callback         = $filterableProperty['callback'];
            $operator         = $filterableProperty['operator'];
            $sanitizeCallback = $filterableProperty['sanitize_callback'];
            $databaseColumn   = $filterableProperty['database_column'];
            $filterName       = $filterableProperty['filter_name'];

            if (array_key_exists($filterName, $filters) && $callback($filters[$filterName])) {
                $value          = empty($sanitizeCallback) ? $filters[$filterName] : $sanitizeCallback($filters[$filterName]);
                $whereClauses[] = "{$databaseColumn} {$operator} %s";
                $queryParams[]  = $value;
            }
        }

        if (!empty($whereClauses)) {
            $query .= " WHERE " . implode(' AND ', $whereClauses);
        }

        if (array_key_exists('per_page', $filters) && is_numeric($filters['per_page'])) {
            $perPage = absint($filters['per_page']);
        }

        $query .= " ORDER BY {$orderByColumn} {$orderByDirection} LIMIT {$perPage}";

        if (!empty($queryParams)) {
            $preparedQuery = $wpdb->prepare($query, $queryParams);
            return $wpdb->get_results($preparedQuery, ARRAY_A);
        }

        return $wpdb->get_results($query, ARRAY_A);
    }

    /**
     * This is only for saving, not updating, cause $wpdb->insert is used
     * @return $this
     */
    public function save(): self
    {
        $isErrorLog = $this instanceof Ats_Error_Log_Entity;

        global $wpdb;
        $queryResult = $wpdb->insert(static::get_table_name(), $this->to_array_without_id());
        /** If we are trying to save an error log and it fails, than there is nothing left to do than hope for the best */
        if ($queryResult === false && !$isErrorLog) {
            Ats_log_service::get_instance()->log_wp_error(
                new WP_Error('database_error', 'Het was niet mogelijk om de entiteit ' . static::class . ' op te slaan in de database. Inhoud van de entiteit: <br> ' . json_encode($this->to_array_without_id()) . '<br>Database fout: ' . $wpdb->last_error),
                Ats_Log_Config_Provider::LOG_ACTION_CREATE
            );
        }

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function to_array_without_id(): array
    {
        $array = $this->to_array();
        unset($array['id']);
        return $array;
    }
}
