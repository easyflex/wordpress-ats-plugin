<?php

interface Ats_Config_Interface
{
    /**
     * @return array<string, mixed>
     */
    public static function get_config(): array;
}