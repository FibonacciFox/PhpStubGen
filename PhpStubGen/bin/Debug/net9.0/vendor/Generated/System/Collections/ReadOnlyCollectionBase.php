<?php
declare(strict_types=1);

namespace System\Collections;

/**
 * Stub generated from .NET type System.Collections.ReadOnlyCollectionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ReadOnlyCollectionBase implements \System\Collections\ICollection
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \System\Array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return int
     */
    public function get_Count() {}

    /**
     * @return \System\Object
     */
    public function get_SyncRoot() {}

    /**
     * @return bool
     */
    public function get_IsSynchronized() {}

}
