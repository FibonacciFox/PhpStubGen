<?php
declare(strict_types=1);

namespace System\Data\Common;

/**
 * Stub generated from .NET type System.Data.Common.DbDataReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class DbDataReader extends \System\MarshalByRefObject implements \System\Data\IDataReader, \System\Collections\IEnumerable, \System\IAsyncDisposable
{
    /**
     * @var int
     */
    public $Depth;

    /**
     * @var int
     */
    public $FieldCount;

    /**
     * @var bool
     */
    public $HasRows;

    /**
     * @var bool
     */
    public $IsClosed;

    /**
     * @var int
     */
    public $RecordsAffected;

    /**
     * @var int
     */
    public $VisibleFieldCount;

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return \System\Threading\Tasks\Task
     */
    public function CloseAsync() {}

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

    /**
     * @param int $ordinal
     * @return string
     */
    public function GetDataTypeName($ordinal) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param int $ordinal
     * @return \System\Type
     */
    public function GetFieldType($ordinal) {}

    /**
     * @param int $ordinal
     * @return string
     */
    public function GetName($ordinal) {}

    /**
     * @param string $name
     * @return int
     */
    public function GetOrdinal($name) {}

    /**
     * @return \System\Data\DataTable
     */
    public function GetSchemaTable() {}

    /**
     * @param int $ordinal
     * @return bool
     */
    public function GetBoolean($ordinal) {}

    /**
     * @param int $ordinal
     * @return int
     */
    public function GetByte($ordinal) {}

    /**
     * @param int $ordinal
     * @param int $dataOffset
     * @param array $buffer
     * @param int $bufferOffset
     * @param int $length
     * @return int
     */
    public function GetBytes($ordinal, $dataOffset, $buffer, $bufferOffset, $length) {}

    /**
     * @param int $ordinal
     * @return \System\Char
     */
    public function GetChar($ordinal) {}

    /**
     * @param int $ordinal
     * @param int $dataOffset
     * @param array $buffer
     * @param int $bufferOffset
     * @param int $length
     * @return int
     */
    public function GetChars($ordinal, $dataOffset, $buffer, $bufferOffset, $length) {}

    /**
     * @param int $ordinal
     * @return \System\Data\Common\DbDataReader
     */
    public function GetData($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\DateTime
     */
    public function GetDateTime($ordinal) {}

    /**
     * @param int $ordinal
     * @return float
     */
    public function GetDecimal($ordinal) {}

    /**
     * @param int $ordinal
     * @return float
     */
    public function GetDouble($ordinal) {}

    /**
     * @param int $ordinal
     * @return float
     */
    public function GetFloat($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\Guid
     */
    public function GetGuid($ordinal) {}

    /**
     * @param int $ordinal
     * @return int
     */
    public function GetInt16($ordinal) {}

    /**
     * @param int $ordinal
     * @return int
     */
    public function GetInt32($ordinal) {}

    /**
     * @param int $ordinal
     * @return int
     */
    public function GetInt64($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\Type
     */
    public function GetProviderSpecificFieldType($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\Object
     */
    public function GetProviderSpecificValue($ordinal) {}

    /**
     * @param array $values
     * @return int
     */
    public function GetProviderSpecificValues($values) {}

    /**
     * @param int $ordinal
     * @return string
     */
    public function GetString($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\IO\Stream
     */
    public function GetStream($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\IO\TextReader
     */
    public function GetTextReader($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\Object
     */
    public function GetValue($ordinal) {}

    /**
     * @param array $values
     * @return int
     */
    public function GetValues($values) {}

    /**
     * @param int $ordinal
     * @return bool
     */
    public function IsDBNull($ordinal) {}

    /**
     * @return bool
     */
    public function NextResult() {}

    /**
     * @return bool
     */
    public function Read() {}

    /**
     * @return int
     */
    public function get_Depth() {}

    /**
     * @return bool
     */
    public function get_IsClosed() {}

    /**
     * @return int
     */
    public function get_RecordsAffected() {}

}
