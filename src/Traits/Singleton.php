<?php

namespace App\Traits;

trait Singleton
{
    public static array $instances = [];

    public function __construct() {}
    public function __wakeup() {}
    public function __clone() {}

    public static function getInstance()
    {
        $calledClass = static::class;

        if (!isset(static::$instances[$calledClass])) {
            static::$instances[$calledClass] = new $calledClass();
        }

        return static::$instances[$calledClass];
    }
}