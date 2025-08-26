<?php
declare(strict_types=1);

namespace System\Collections;

/**
 * Stub generated from .NET type System.Collections.ICollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICollection extends \System\Collections\IEnumerable
{
    /**
     * @property int $Count
     * @property \System\Object $SyncRoot
     * @property bool $IsSynchronized
     */
    /**
     * @param \System\Array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index);

}
