<?php
declare(strict_types=1);

namespace System\Collections\Specialized;

/**
 * Stub generated from .NET type System.Collections.Specialized.StringCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class StringCollection implements \System\Collections\IList
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var bool
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     */
    public $SyncRoot;

    /**
     * @param string $value
     * @return int
     */
    public function Add($value) {}

    /**
     * @param array $value
     * @return void
     */
    public function AddRange($value) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @param string $value
     * @return bool
     */
    public function Contains($value) {}

    /**
     * @param array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return \System\Collections\Specialized\StringEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param string $value
     * @return int
     */
    public function IndexOf($value) {}

    /**
     * @param int $index
     * @param string $value
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * @param string $value
     * @return void
     */
    public function Remove($value) {}

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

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
     * @return bool
     */
    public function get_IsReadOnly() {}

    /**
     * @return bool
     */
    public function get_IsFixedSize() {}

}
