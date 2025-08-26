<?php
declare(strict_types=1);

namespace System\Reflection\Metadata;

/**
 * Stub generated from .NET type System.Reflection.Metadata.HandleComparer
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class HandleComparer
{
    /**
     * @var \System\Reflection\Metadata\HandleComparer
     */
    public static $Default;

    /**
     * @method bool Equals(\System\Reflection\Metadata\EntityHandle $x, \System\Reflection\Metadata\EntityHandle $y)
     * @method int GetHashCode(\System\Reflection\Metadata\EntityHandle $obj)
     * @method int Compare(\System\Reflection\Metadata\EntityHandle $x, \System\Reflection\Metadata\EntityHandle $y)
     */
    /**
     * @param \System\Reflection\Metadata\Handle $x
     * @param \System\Reflection\Metadata\Handle $y
     * @return bool
     */
    public function Equals($x, $y) {}

    /**
     * @param \System\Reflection\Metadata\Handle $obj
     * @return int
     */
    public function GetHashCode($obj) {}

    /**
     * @param \System\Reflection\Metadata\Handle $x
     * @param \System\Reflection\Metadata\Handle $y
     * @return int
     */
    public function Compare($x, $y) {}

}
