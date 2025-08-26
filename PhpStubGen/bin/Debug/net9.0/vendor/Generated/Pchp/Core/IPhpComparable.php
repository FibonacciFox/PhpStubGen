<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpComparable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines comparison methods which are used to compare PHP.NET types.
 */
interface IPhpComparable
{
    /**
     * Compares the current instance with another object using default comparer.
     * @param \Pchp\Core\PhpValue $obj Object to compare with.
     * @return int Negative, Positive or Zero.
     */
    public function Compare($obj);

}
