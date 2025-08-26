<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpConvertible
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Interface provides methods for conversion between PHP.NET types.
 */
interface IPhpConvertible
{
    /**
     * Converts the object to .
     * @return float
     */
    public function ToDouble();

    /**
     * Converts the object to .
     * @return int
     */
    public function ToLong();

    /**
     * Converts the object to .
     * @return bool
     */
    public function ToBoolean();

    /**
     * Converts instance to its string representation according to PHP conversion algorithm.
     * @return string
     */
    public function ToString();

    /**
     * In case of a non class object, boxes value to an object.
     * @return \System\Object
     */
    public function ToClass();

    /**
     * Converts the object to array.
     * @return \Pchp\Core\PhpArray
     */
    public function ToArray();

}
