<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlParameterCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlParameterCollection extends \System\Data\Common\DbParameterCollection
{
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
     * @var int
     */
    public $Count;

    /**
     * @var \System\Object
     */
    public $SyncRoot;

    /**
     * @method \MySqlConnector\MySqlParameter Add(string $parameterName, \System\Data\DbType $dbType)
     * @method \MySqlConnector\MySqlParameter Add(\MySqlConnector\MySqlParameter $parameter)
     * @method \MySqlConnector\MySqlParameter Add(string $parameterName, \MySqlConnector\MySqlDbType $mySqlDbType)
     * @method \MySqlConnector\MySqlParameter Add(string $parameterName, \MySqlConnector\MySqlDbType $mySqlDbType, int $size)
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
     * @param string $parameterName
     * @param \System\Object $value
     * @return \MySqlConnector\MySqlParameter
     */
    public function AddWithValue($parameterName, $value) {}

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

}
