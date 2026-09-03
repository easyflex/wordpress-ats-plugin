<?php

abstract class Ats_Base_Singleton
{
    /**
     * @var array<int, mixed>
     */
    private static array $instances = [];

    /**
     * @return static
     */
    public static function get_instance()
    {
        $calledClass = static::class;

        if (!isset(self::$instances[$calledClass])) {
            self::$instances[$calledClass] = new static(); // @phpstan-ignore-line
        }

        return self::$instances[$calledClass];
    }

    protected function __construct() {}
}