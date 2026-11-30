<?php

namespace App\Traits;

trait Singleton
{
    public static array $instances = [];

    private function __construct() {}
    private function __wakeup() {}
    private function __clone() {}

    public static function getInstance()
    {
        $calledClass = static::class;

        if (!isset(static::$instances[$calledClass])) {
            static::$instances[$calledClass] = new $calledClass();
        }

        return static::$instances[$calledClass];
    }
}