<?php

interface Ats_Entity_Interface
{
    public static function get_table_name(): string;

    /**
     * @return array<int, array{
     *     filter_name: string,
     *     callback: ?callable,
     *     operator: string,
     *     sanitize_callback: ?callable,
     *     database_column: string,
     * }>
     */
    public static function get_filterable_properties(): array;

    /**
     * @return array<string, mixed>
     */
    public function to_array(): array;

    /**
     * @return array<string, mixed>
     */
    public function to_array_without_id(): array;
}