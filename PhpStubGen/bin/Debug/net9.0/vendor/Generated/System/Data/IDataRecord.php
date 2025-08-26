<?php
declare(strict_types=1);

namespace System\Data;

/**
 * Stub generated from .NET type System.Data.IDataRecord
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface IDataRecord
{
    /**
     * @property int $FieldCount
     */
    /**
     * @param int $i
     * @return string
     */
    public function GetName($i);

    /**
     * @param int $i
     * @return string
     */
    public function GetDataTypeName($i);

    /**
     * @param int $i
     * @return \System\Type
     */
    public function GetFieldType($i);

    /**
     * @param int $i
     * @return \System\Object
     */
    public function GetValue($i);

    /**
     * @param array $values
     * @return int
     */
    public function GetValues($values);

    /**
     * @param string $name
     * @return int
     */
    public function GetOrdinal($name);

    /**
     * @param int $i
     * @return bool
     */
    public function GetBoolean($i);

    /**
     * @param int $i
     * @return int
     */
    public function GetByte($i);

    /**
     * @param int $i
     * @param int $fieldOffset
     * @param array $buffer
     * @param int $bufferoffset
     * @param int $length
     * @return int
     */
    public function GetBytes($i, $fieldOffset, $buffer, $bufferoffset, $length);

    /**
     * @param int $i
     * @return \System\Char
     */
    public function GetChar($i);

    /**
     * @param int $i
     * @param int $fieldoffset
     * @param array $buffer
     * @param int $bufferoffset
     * @param int $length
     * @return int
     */
    public function GetChars($i, $fieldoffset, $buffer, $bufferoffset, $length);

    /**
     * @param int $i
     * @return \System\Guid
     */
    public function GetGuid($i);

    /**
     * @param int $i
     * @return int
     */
    public function GetInt16($i);

    /**
     * @param int $i
     * @return int
     */
    public function GetInt32($i);

    /**
     * @param int $i
     * @return int
     */
    public function GetInt64($i);

    /**
     * @param int $i
     * @return float
     */
    public function GetFloat($i);

    /**
     * @param int $i
     * @return float
     */
    public function GetDouble($i);

    /**
     * @param int $i
     * @return string
     */
    public function GetString($i);

    /**
     * @param int $i
     * @return float
     */
    public function GetDecimal($i);

    /**
     * @param int $i
     * @return \System\DateTime
     */
    public function GetDateTime($i);

    /**
     * @param int $i
     * @return \System\Data\IDataReader
     */
    public function GetData($i);

    /**
     * @param int $i
     * @return bool
     */
    public function IsDBNull($i);

}
