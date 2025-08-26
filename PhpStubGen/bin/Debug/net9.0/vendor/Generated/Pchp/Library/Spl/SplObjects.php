<?php
declare(strict_types=1);

namespace Pchp\Library\Spl;

/**
 * Stub generated from .NET type Pchp.Library.Spl.SplObjects
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class SplObjects
{
    /**
     * Return hash id for given object.
     * @param \System\Object $obj Object instance. Cannot be null.
     * @return string Object hash code as 32-digit hexadecimal number.
     */
    public static function spl_object_hash($obj) {}

    /**
     * Return the integer object handle for given object.
     * @param \System\Object $obj
     * @return int
     */
    public static function spl_object_id($obj) {}

    /**
     * This function returns an array with the current available SPL classes.
     * @return \Pchp\Core\PhpArray
     */
    public static function spl_classes() {}

}
