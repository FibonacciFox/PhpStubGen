<?php
declare(strict_types=1);

namespace Peachpie\Library\RegularExpressions;

/**
 * Stub generated from .NET type Peachpie.Library.RegularExpressions.CaptureCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a sequence of capture substrings. The object is used to return the set of captures done by a single capturing group.
 */
class CaptureCollection implements \System\Collections\IList
{
    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var int
     * Returns the number of captures.
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsSynchronized;

    /**
     * @var \System\Object
     */
    public $SyncRoot;

    /**
     * @method void CopyTo(array $array, int $arrayIndex)
     */
    /**
     * Provides an enumerator in the same order as Item[].
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param \System\Array $array
     * @param int $arrayIndex
     * @return void
     */
    public function CopyTo($array, $arrayIndex) {}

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
     * @return void
     */
    public function Clear() {}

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

    /**
     * @param int $index
     * @return void
     */
    public function RemoveAt($index) {}

}
