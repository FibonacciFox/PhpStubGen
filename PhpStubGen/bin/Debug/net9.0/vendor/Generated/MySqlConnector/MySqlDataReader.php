<?php
declare(strict_types=1);

namespace MySqlConnector;

/**
 * Stub generated from .NET type MySqlConnector.MySqlDataReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class MySqlDataReader extends \System\Data\Common\DbDataReader implements \System\Data\Common\IDbColumnSchemaGenerator
{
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
    public $Depth;

    /**
     * @var int
     */
    public $VisibleFieldCount;

    /**
     * @method bool GetBoolean(string $name)
     * @method int GetByte(string $name)
     * @method int GetSByte(string $name)
     * @method \System\Char GetChar(string $name)
     * @method \System\Guid GetGuid(string $name)
     * @method int GetInt16(string $name)
     * @method int GetInt32(string $name)
     * @method int GetInt64(string $name)
     * @method \System\Type GetFieldType(int $ordinal)
     * @method \System\DateOnly GetDateOnly(string $name)
     * @method \System\DateTime GetDateTime(string $name)
     * @method \System\DateTimeOffset GetDateTimeOffset(string $name)
     * @method \MySqlConnector\MySqlDateTime GetMySqlDateTime(string $name)
     * @method \MySqlConnector\MySqlGeometry GetMySqlGeometry(string $name)
     * @method \System\TimeOnly GetTimeOnly(string $name)
     * @method \System\TimeSpan GetTimeSpan(string $name)
     * @method \System\IO\Stream GetStream(string $name)
     * @method \System\IO\TextReader GetTextReader(string $name)
     * @method string GetString(string $name)
     * @method float GetDecimal(string $name)
     * @method float GetDouble(string $name)
     * @method float GetFloat(string $name)
     * @method int GetUInt16(string $name)
     * @method int GetUInt32(string $name)
     * @method int GetUInt64(string $name)
     */
    /**
     * @return bool
     */
    public function NextResult() {}

    /**
     * @return bool
     */
    public function Read() {}

    /**
     * @param int $ordinal
     * @return string
     */
    public function GetName($ordinal) {}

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
     * @param string $name
     * @return int
     */
    public function GetOrdinal($name) {}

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
     * @return int
     */
    public function GetSByte($ordinal) {}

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
     * @return string
     */
    public function GetDataTypeName($ordinal) {}

    /**
     * @param string $name
     * @return \System\Type
     */
    public function GetFieldType($name) {}

    /**
     * @param int $ordinal
     * @return \System\Object
     */
    public function GetValue($ordinal) {}

    /**
     * @return \System\Collections\IEnumerator
     */
    public function GetEnumerator() {}

    /**
     * @param int $ordinal
     * @return \System\DateOnly
     */
    public function GetDateOnly($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\DateTime
     */
    public function GetDateTime($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\DateTimeOffset
     */
    public function GetDateTimeOffset($ordinal) {}

    /**
     * @param int $ordinal
     * @return \MySqlConnector\MySqlDateTime
     */
    public function GetMySqlDateTime($ordinal) {}

    /**
     * @param int $ordinal
     * @return \MySqlConnector\MySqlGeometry
     */
    public function GetMySqlGeometry($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\TimeOnly
     */
    public function GetTimeOnly($ordinal) {}

    /**
     * @param int $ordinal
     * @return \System\TimeSpan
     */
    public function GetTimeSpan($ordinal) {}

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
     * @return string
     */
    public function GetString($ordinal) {}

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
     * @return int
     */
    public function GetUInt16($ordinal) {}

    /**
     * @param int $ordinal
     * @return int
     */
    public function GetUInt32($ordinal) {}

    /**
     * @param int $ordinal
     * @return int
     */
    public function GetUInt64($ordinal) {}

    /**
     * Returns a  that contains metadata about the columns in the result set.
     * @return \System\Data\DataTable A  containing metadata about the columns in the result set.
     */
    public function GetSchemaTable() {}

    /**
     * @return void
     */
    public function Close() {}

    /**
     * @return \System\Threading\Tasks\ValueTask
     */
    public function DisposeAsync() {}

}
