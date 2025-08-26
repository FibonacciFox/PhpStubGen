<?php
declare(strict_types=1);

namespace Microsoft\SqlServer\Server;

/**
 * Stub generated from .NET type Microsoft.SqlServer.Server.SqlDataRecord
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a single row of data and its metadata. This class cannot be inherited.
 */
class SqlDataRecord implements \System\Data\IDataRecord
{
    /**
     * @var int
     * Gets the number of columns in the data row. This property is read-only.
     */
    public $FieldCount;

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return bool The column value as a .
     */
    public function GetBoolean($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return int The column value as a .
     */
    public function GetByte($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as an array of  objects.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $fieldOffset The offset into the field value to start retrieving bytes.
     * @param array $buffer The target buffer to which to copy bytes.
     * @param int $bufferOffset The offset into the buffer to which to start copying bytes.
     * @param int $length The number of bytes to copy to the buffer.
     * @return int The number of bytes copied.
     */
    public function GetBytes($ordinal, $fieldOffset, $buffer, $bufferOffset, $length) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Char The column value as a .
     */
    public function GetChar($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as an array of  objects.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $fieldOffset The offset into the field value to start retrieving characters.
     * @param array $buffer The target buffer to copy chars to.
     * @param int $bufferOffset The offset into the buffer to start copying chars to.
     * @param int $length The number of chars to copy to the buffer.
     * @return int The number of characters copied.
     */
    public function GetChars($ordinal, $fieldOffset, $buffer, $bufferOffset, $length) {}

    /**
     * Returns the name of the data type for the column specified by the ordinal argument.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return string A  that contains the data type of the column.
     */
    public function GetDataTypeName($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\DateTime The column value as a .
     */
    public function GetDateTime($ordinal) {}

    /**
     * Returns the specified column's data as a .
     * @param int $ordinal The zero-based column ordinal.
     * @return \System\DateTimeOffset The value of the specified column as a .
     */
    public function GetDateTimeOffset($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return float The column value as a .
     */
    public function GetDecimal($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return float The column value as a .
     */
    public function GetDouble($ordinal) {}

    /**
     * Returns a  object representing the common language runtime (CLR) type that maps to the SQL Server type of the column specified by the  argument.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Type The column type as a  object.
     */
    public function GetFieldType($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return float The column value as a .
     */
    public function GetFloat($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Guid The column value as a .
     */
    public function GetGuid($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return int The column value as a .
     */
    public function GetInt16($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return int The column value as a .
     */
    public function GetInt32($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return int The column value as a .
     */
    public function GetInt64($ordinal) {}

    /**
     * Returns the name of the column specified by the ordinal argument.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return string A  containing the column name.
     */
    public function GetName($ordinal) {}

    /**
     * Returns the column ordinal specified by the column name.
     * @param string $name The name of the column to look up.
     * @return int The zero-based ordinal of the column as an integer.
     */
    public function GetOrdinal($name) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlBinary The column value as a .
     */
    public function GetSqlBinary($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlBoolean The column value as a .
     */
    public function GetSqlBoolean($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlByte The column value as a .
     */
    public function GetSqlByte($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlBytes The column value as a .
     */
    public function GetSqlBytes($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlChars The column value as a .
     */
    public function GetSqlChars($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlDateTime The column value as a .
     */
    public function GetSqlDateTime($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlDecimal The column value as a .
     */
    public function GetSqlDecimal($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlDouble The column value as a .
     */
    public function GetSqlDouble($ordinal) {}

    /**
     * Returns a  object that represents the type (as a SQL Server type, defined in ) that maps to the SQL Server type of the column.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Type The column type as a  object.
     */
    public function GetSqlFieldType($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlGuid The column value as a .
     */
    public function GetSqlGuid($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlInt16 The column value as a .
     */
    public function GetSqlInt16($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlInt32 The column value as a .
     */
    public function GetSqlInt32($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlInt64 The column value as a .
     */
    public function GetSqlInt64($ordinal) {}

    /**
     * Returns a  object, describing the metadata of the column specified by the column ordinal.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \Microsoft\SqlServer\Server\SqlMetaData The column metadata as a  object.
     */
    public function GetSqlMetaData($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlMoney The column value as a .
     */
    public function GetSqlMoney($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlSingle The column value as a .
     */
    public function GetSqlSingle($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlString The column value as a .
     */
    public function GetSqlString($ordinal) {}

    /**
     * Returns the data value stored in the column, expressed as a SQL Server type, specified by the column ordinal.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Object The value of the column, expressed as a SQL Server type, as a .
     */
    public function GetSqlValue($ordinal) {}

    /**
     * Returns the values for all the columns in the record, expressed as SQL Server types, in an array.
     * @param array $values The array into which to copy the values column values.
     * @return int An  that indicates the number of columns copied.
     */
    public function GetSqlValues($values) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Data\SqlTypes\SqlXml The column value as a .
     */
    public function GetSqlXml($ordinal) {}

    /**
     * Gets the value for the column specified by the ordinal as a .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return string The column value as a .
     */
    public function GetString($ordinal) {}

    /**
     * Returns the specified column's data as a .
     * @param int $ordinal The zero-based column ordinal.
     * @return \System\TimeSpan The value of the specified column as a .
     */
    public function GetTimeSpan($ordinal) {}

    /**
     * Returns the common language runtime (CLR) type value for the column specified by the ordinal argument.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return \System\Object The CLR type value of the column specified by the ordinal.
     */
    public function GetValue($ordinal) {}

    /**
     * Returns the values for all the columns in the record, expressed as common language runtime (CLR) types, in an array.
     * @param array $values The array into which to copy the values column values.
     * @return int An  that indicates the number of columns copied.
     */
    public function GetValues($values) {}

    /**
     * Returns true if the column specified by the column ordinal parameter is null.
     * @param int $ordinal The zero-based ordinal of the column.
     * @return bool if the column is null;  otherwise.
     */
    public function IsDBNull($ordinal) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param bool $value The new value of the column.
     * @return void
     */
    public function SetBoolean($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $value The new value of the column.
     * @return void
     */
    public function SetByte($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified array of  values.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $fieldOffset The offset into the field value to start copying bytes.
     * @param array $buffer The target buffer from which to copy bytes.
     * @param int $bufferOffset The offset into the buffer from which to start copying bytes.
     * @param int $length The number of bytes to copy from the buffer.
     * @return void
     */
    public function SetBytes($ordinal, $fieldOffset, $buffer, $bufferOffset, $length) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Char $value The new value of the column.
     * @return void
     */
    public function SetChar($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified array of  values.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $fieldOffset The offset into the field value to start copying characters.
     * @param array $buffer The target buffer from which to copy chars.
     * @param int $bufferOffset The offset into the buffer from which to start copying chars.
     * @param int $length The number of chars to copy from the buffer.
     * @return void
     */
    public function SetChars($ordinal, $fieldOffset, $buffer, $bufferOffset, $length) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\DateTime $value The new value of the column.
     * @return void
     */
    public function SetDateTime($ordinal, $value) {}

    /**
     * Sets the value of the column specified to the  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\DateTimeOffset $value The new value of the column.
     * @return void
     */
    public function SetDateTimeOffset($ordinal, $value) {}

    /**
     * Sets the value in the specified column to .
     * @param int $ordinal The zero-based ordinal of the column.
     * @return void
     */
    public function SetDBNull($ordinal) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param float $value The new value of the column.
     * @return void
     */
    public function SetDecimal($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param float $value The new value of the column.
     * @return void
     */
    public function SetDouble($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param float $value The new value of the column.
     * @return void
     */
    public function SetFloat($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Guid $value The new value of the column.
     * @return void
     */
    public function SetGuid($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $value The new value of the column.
     * @return void
     */
    public function SetInt16($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $value The new value of the column.
     * @return void
     */
    public function SetInt32($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param int $value The new value of the column.
     * @return void
     */
    public function SetInt64($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlBinary $value The new value of the column.
     * @return void
     */
    public function SetSqlBinary($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlBoolean $value The new value of the column.
     * @return void
     */
    public function SetSqlBoolean($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlByte $value The new value of the column.
     * @return void
     */
    public function SetSqlByte($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlBytes $value The new value of the column.
     * @return void
     */
    public function SetSqlBytes($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlChars $value The new value of the column.
     * @return void
     */
    public function SetSqlChars($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlDateTime $value The new value of the column.
     * @return void
     */
    public function SetSqlDateTime($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlDecimal $value The new value of the column.
     * @return void
     */
    public function SetSqlDecimal($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlDouble $value The new value of the column.
     * @return void
     */
    public function SetSqlDouble($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlGuid $value The new value of the column.
     * @return void
     */
    public function SetSqlGuid($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlInt16 $value The new value of the column.
     * @return void
     */
    public function SetSqlInt16($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlInt32 $value The new value of the column.
     * @return void
     */
    public function SetSqlInt32($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlInt64 $value The new value of the column.
     * @return void
     */
    public function SetSqlInt64($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlMoney $value The new value of the column.
     * @return void
     */
    public function SetSqlMoney($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlSingle $value The new value of the column.
     * @return void
     */
    public function SetSqlSingle($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlString $value The new value of the column.
     * @return void
     */
    public function SetSqlString($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Data\SqlTypes\SqlXml $value The new value of the column.
     * @return void
     */
    public function SetSqlXml($ordinal, $value) {}

    /**
     * Sets the data stored in the column to the specified  value.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param string $value The new value of the column.
     * @return void
     */
    public function SetString($ordinal, $value) {}

    /**
     * Sets the value of the column specified to the .
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\TimeSpan $value The new value of the column.
     * @return void
     */
    public function SetTimeSpan($ordinal, $value) {}

    /**
     * Sets a new value, expressed as a common language runtime (CLR) type, for the column specified by the column ordinal.
     * @param int $ordinal The zero-based ordinal of the column.
     * @param \System\Object $value The new value for the specified column.
     * @return void
     */
    public function SetValue($ordinal, $value) {}

    /**
     * Sets new values for all of the columns in the . These values are expressed as common language runtime (CLR) types.
     * @param array $values The array of new values, expressed as CLR types boxed as  references, for the  instance.
     * @return int The number of column values set as an integer.
     */
    public function SetValues($values) {}

    /**
     * @return int
     */
    public function get_FieldCount() {}

    /**
     * @param int $i
     * @return \System\Object
     */
    public function get_Item($i) {}

    /**
     * @param int $i
     * @return \System\Data\IDataReader
     */
    public function GetData($i) {}

}
