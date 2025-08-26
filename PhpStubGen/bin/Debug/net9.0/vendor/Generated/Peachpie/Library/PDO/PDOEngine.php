<?php
declare(strict_types=1);

namespace Peachpie\Library\PDO;

/**
 * Stub generated from .NET type Peachpie.Library.PDO.PDOEngine
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * PDOEngine methods
 */
abstract class PDOEngine
{
    /**
     * Register a custom .
     * @param \Peachpie\Library\PDO\PDODriver $driver Driver instance to be added. Cannot be null.
     * @return bool If driver was successfuly registered. Otherwise there was a driver with the same name already.
     */
    public static function RegisterDriver($driver) {}

}
