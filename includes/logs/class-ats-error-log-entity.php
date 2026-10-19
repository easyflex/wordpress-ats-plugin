<?php

final class Ats_Error_Log_Entity extends Ats_Base_Entity
{
    private ?int $id = null;
    private string $type;
    private string $action;
    private string $description;
    private ?int $post_id = null;
    private ?int $jobboard_id = null;
    private ?int $statistic_id = null;
    private ?int $sync_log_id = null;

    public function get_sync_log_id(): ?int
    {
        return $this->sync_log_id;
    }

    public function set_sync_log_id(?int $sync_log_id): self
    {
        $this->sync_log_id = $sync_log_id;
        return $this;
    }

    public function get_statistic_id(): ?int
    {
        return $this->statistic_id;
    }

    public function set_statistic_id(?int $statistic_id): self
    {
        $this->statistic_id = $statistic_id;
        return $this;
    }

    public function get_action(): string
    {
        return $this->action;
    }

    public function set_action(string $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function get_type(): string
    {
        return $this->type;
    }

    public function set_type(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function get_description(): string
    {
        return $this->description;
    }

    public function set_description(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function get_id(): ?int
    {
        return $this->id;
    }

    public function set_id(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function get_post_id(): ?int
    {
        return $this->post_id;
    }

    public function set_post_id(?int $post_id): self
    {
        $this->post_id = $post_id;
        return $this;
    }

    public function get_jobboard_id(): ?int
    {
        return $this->jobboard_id;
    }

    public function set_jobboard_id(?int $jobboard_id): self
    {
        $this->jobboard_id = $jobboard_id;
        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function to_array(): array
    {
        return [
            'id'           => $this->get_id(),
            'type'         => $this->get_type(),
            'action'       => $this->get_action(),
            'description'  => $this->get_description(),
            'post_id'      => $this->get_post_id(),
            'jobboard_id'  => $this->get_jobboard_id(),
            'statistic_id' => $this->get_statistic_id(),
            'sync_log_id'  => $this->get_sync_log_id()
        ];
    }

    public static function get_table_name(): string
    {
        return Ats_Database_Config_Provider::get_instance()->get_error_logs_table_name();
    }

    /**
     * @return array{
     *      filter_name: string,
     *      callback: ?callable,
     *      operator: string,
     *      sanitize_callback: ?callable,
     *      database_column: string,
     *  }
     */
    public static function get_filterable_properties(): array
    {
        return Ats_Log_Config_Provider::get_config()['filterable_properties'];
    }
}