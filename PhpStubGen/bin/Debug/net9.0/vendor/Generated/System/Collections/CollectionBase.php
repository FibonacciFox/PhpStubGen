<?php
declare(strict_types=1);

namespace System\Collections;

/**
 * Stub generated from .NET type System.Collections.CollectionBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class CollectionBase implements \System\Collections\IList
{
    /**
     * @var int
     */
    public $Capacity;

    /**
     * @var int
     */
    public $Count;

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param int $index
     * @return \System\Object
     */
    public function get_Item($index) {}

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($index, $value) {}

    /**
     * @param \System\Object $value
     * @return int
     */
    public function Add($value) {}

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function Contains($value) {}

    /**
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

    /**
     * @param \System\Object $value
     * @return int
     */
    public function IndexOf($value) {}

    /**
     * @param int $index
     * @param \System\Object $value
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * @param \System\Object $value
     * @return void
     */
    public function Remove($value) {}

}
