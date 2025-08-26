<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbParameterCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbParameterCollection extends \System\MarshalByRefObject implements \System\Data\IDataParameterCollection
{
    /**
     * @var int
     */
    public $Count;

    /**
     * @var bool
     */
    public $IsFixedSize;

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
     * @method bool Contains(string $value)
     * @method int IndexOf(string $parameterName)
     * @method void RemoveAt(string $parameterName)
     */
    /**
     * @param \System\Object $value
     * @return int
     */
    public function Add($value) {}

    /**
     * @param \System\Array $values
     * @return void
     */
    public function AddRange($values) {}

    /**
     * @param \System\Object $value
     * @return bool
     */
    public function Contains($value) {}

    /**
     * @param \System\Array $array
     * @param int $index
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * @return void
     */
    public function Clear() {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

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

    /**
     * @param string $parameterName
     * @return \System\Object
     */
    public function get_Item($parameterName) {}

    /**
     * @param string $parameterName
     * @param \System\Object $value
     * @return void
     */
    public function set_Item($parameterName, $value) {}

}
