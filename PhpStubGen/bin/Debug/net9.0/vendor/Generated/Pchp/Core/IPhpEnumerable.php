<?php
declare(strict_types=1);

namespace Pchp\Core;

/**
 * Stub generated from .NET type Pchp.Core.IPhpEnumerable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides methods which allows implementor to be used in PHP foreach statement as a source of enumeration.
 */
interface IPhpEnumerable
{
    /**
     * Creates an enumerator used in foreach statement.
     * @param bool $aliasedValues Whether the values returned by enumerator are assigned by reference.
     * @param \System\RuntimeTypeHandle $caller Type of the class in whose context the caller operates.
     * @return \Pchp\Core\IPhpEnumerator The dictionary enumerator.
     */
    public function GetForeachEnumerator($aliasedValues, $caller);

}
