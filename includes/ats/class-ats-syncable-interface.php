<?php

interface Ats_Syncable_Interface
{
    /**
     * return log message
     * @return Ats_Sync_Log_Entity[]
     */
    public function sync(): array;

    /**
     * @return array<int, mixed>
     */
    public function get_all(): array;

    public function find_by_jobboard_id(int $id): ?stdClass;

    /**
     * @param array<int, mixed>|array<string, mixed>|stdClass|object $data
     * @return Ats_Sync_Log_Entity|null
     */
    public function save($data): ?Ats_Sync_Log_Entity;
}