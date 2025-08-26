<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlDataReader
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a way of reading a forward-only stream of rows from a SQL Server database. This class cannot be inherited.
 */
class SqlDataReader extends \System\Data\Common\DbDataReader
{
    /**
     * @var int
     * Gets a value that indicates the depth of nesting for the current row.
     */
    public $Depth;

    /**
     * @var int
     * Gets the number of columns in the current row.
     */
    public $FieldCount;

    /**
     * @var bool
     * Gets a value that indicates whether the  contains one or more rows.
     */
    public $HasRows;

    /**
     * @var bool
     * Retrieves a Boolean value that indicates whether the specified  instance has been closed.
     */
    public $IsClosed;

    /**
     * @var int
     * Gets the number of rows changed, inserted, or deleted by execution of the Transact-SQL statement.
     */
    public $RecordsAffected;

    /**
     * @var int
     * Gets the number of fields in the  that are not hidden.
     */
    public $VisibleFieldCount;

    /**
     * Gets the value of the specified column as a Boolean.
     * @param int $i The zero-based column ordinal.
     * @return bool The value of the column.
     */
    public function GetBoolean($i) {}

    /**
     * Gets the value of the specified column as a byte.
     * @param int $i The zero-based column ordinal.
     * @return int The value of the specified column as a byte.
     */
    public function GetByte($i) {}

    /**
     * Reads a stream of bytes from the specified column offset into the buffer an array starting at the given buffer offset.
     * @param int $i The zero-based column ordinal.
     * @param int $dataIndex The index within the field from which to begin the read operation.
     * @param array $buffer The buffer into which to read the stream of bytes.
     * @param int $bufferIndex The index within the  where the write operation is to start.
     * @param int $length The maximum length to copy into the buffer.
     * @return int The actual number of bytes read.
     */
    public function GetBytes($i, $dataIndex, $buffer, $bufferIndex, $length) {}

    /**
     * Gets the value of the specified column as a single character.
     * @param int $i The zero-based column ordinal.
     * @return \System\Char The value of the specified column.
     */
    public function GetChar($i) {}

    /**
     * Reads a stream of characters from the specified column offset into the buffer as an array starting at the given buffer offset.
     * @param int $i The zero-based column ordinal.
     * @param int $dataIndex The index within the field from which to begin the read operation.
     * @param array $buffer The buffer into which to read the stream of bytes.
     * @param int $bufferIndex The index within the  where the write operation is to start.
     * @param int $length The maximum length to copy into the buffer.
     * @return int The actual number of characters read.
     */
    public function GetChars($i, $dataIndex, $buffer, $bufferIndex, $length) {}

    /**
     * Gets a string representing the data type of the specified column.
     * @param int $i The zero-based ordinal position of the column to find.
     * @return string The string representing the data type of the specified column.
     */
    public function GetDataTypeName($i) {}

    /**
     * Gets the value of the specified column as a  object.
     * @param int $i The zero-based column ordinal.
     * @return \System\DateTime The value of the specified column.
     */
    public function GetDateTime($i) {}

    /**
     * Retrieves the value of the specified column as a  object.
     * @param int $i The zero-based column ordinal.
     * @return \System\DateTimeOffset The value of the specified column.
     */
    public function GetDateTimeOffset($i) {}

    /**
     * Gets the value of the specified column as a  object.
     * @param int $i The zero-based column ordinal.
     * @return float The value of the specified column.
     */
    public function GetDecimal($i) {}

    /**
     * Gets the value of the specified column as a double-precision floating point number.
     * @param int $i The zero-based column ordinal.
     * @return float The value of the specified column.
     */
    public function GetDouble($i) {}

    /**
     * Returns an  that iterates through the .
     * @return \System\Collections\IEnumerator An  for the .
     */
    public function GetEnumerator() {}

    /**
     * Gets the  that is the data type of the object.
     * @param int $i The zero-based column ordinal.
     * @return \System\Type The  that is the data type of the object. If the type does not exist on the client, in the case of a User-Defined Type (UDT) returned from the database, GetFieldType returns null.
     */
    public function GetFieldType($i) {}

    /**
     * Gets the value of the specified column as a single-precision floating point number.
     * @param int $i The zero-based column ordinal.
     * @return float The value of the specified column.
     */
    public function GetFloat($i) {}

    /**
     * Gets the value of the specified column as a globally unique identifier (GUID).
     * @param int $i The zero-based column ordinal.
     * @return \System\Guid The value of the specified column.
     */
    public function GetGuid($i) {}

    /**
     * Gets the value of the specified column as a 16-bit signed integer.
     * @param int $i The zero-based column ordinal.
     * @return int The value of the specified column.
     */
    public function GetInt16($i) {}

    /**
     * Gets the value of the specified column as a 32-bit signed integer.
     * @param int $i The zero-based column ordinal.
     * @return int The value of the specified column.
     */
    public function GetInt32($i) {}

    /**
     * Gets the value of the specified column as a 64-bit signed integer.
     * @param int $i The zero-based column ordinal.
     * @return int The value of the specified column.
     */
    public function GetInt64($i) {}

    /**
     * Gets the name of the specified column.
     * @param int $i The zero-based column ordinal.
     * @return string The name of the specified column.
     */
    public function GetName($i) {}

    /**
     * Gets the column ordinal, given the name of the column.
     * @param string $name The name of the column.
     * @return int The zero-based column ordinal.
     */
    public function GetOrdinal($name) {}

    /**
     * Gets an  that is a representation of the underlying provider-specific field type.
     * @param int $i An  representing the column ordinal.
     * @return \System\Type Gets an  that is a representation of the underlying provider-specific field type.
     */
    public function GetProviderSpecificFieldType($i) {}

    /**
     * Gets an  that is a representation of the underlying provider specific value.
     * @param int $i An  representing the column ordinal.
     * @return \System\Object An  that is a representation of the underlying provider specific value.
     */
    public function GetProviderSpecificValue($i) {}

    /**
     * Gets an array of objects that are a representation of the underlying provider specific values.
     * @param array $values An array of  into which to copy the column values.
     * @return int The array of objects that are a representation of the underlying provider specific values.
     */
    public function GetProviderSpecificValues($values) {}

    /**
     * Returns a  that describes the column metadata of the .
     * @return \System\Data\DataTable A  that describes the column metadata.
     */
    public function GetSchemaTable() {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlBinary The value of the column expressed as a .
     */
    public function GetSqlBinary($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlBoolean The value of the column.
     */
    public function GetSqlBoolean($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlByte The value of the column expressed as a  .
     */
    public function GetSqlByte($i) {}

    /**
     * Gets the value of the specified column as .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlBytes The value of the column expressed as a .
     */
    public function GetSqlBytes($i) {}

    /**
     * Gets the value of the specified column as .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlChars The value of the column expressed as a  .
     */
    public function GetSqlChars($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlDateTime The value of the column expressed as a  .
     */
    public function GetSqlDateTime($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlDecimal The value of the column expressed as a .
     */
    public function GetSqlDecimal($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlDouble The value of the column expressed as a  .
     */
    public function GetSqlDouble($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlGuid The value of the column expressed as a  .
     */
    public function GetSqlGuid($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlInt16 The value of the column expressed as a .
     */
    public function GetSqlInt16($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlInt32 The value of the column expressed as a .
     */
    public function GetSqlInt32($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlInt64 The value of the column expressed as a .
     */
    public function GetSqlInt64($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlMoney The value of the column expressed as a .
     */
    public function GetSqlMoney($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlSingle The value of the column expressed as a .
     */
    public function GetSqlSingle($i) {}

    /**
     * Gets the value of the specified column as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlString The value of the column expressed as a .
     */
    public function GetSqlString($i) {}

    /**
     * Returns the data value in the specified column as a SQL Server type.
     * @param int $i The zero-based column ordinal.
     * @return \System\Object The value of the column expressed as a .
     */
    public function GetSqlValue($i) {}

    /**
     * Fills an array of  that contains the values for all the columns in the record, expressed as SQL Server types.
     * @param array $values An array of  into which to copy the values. The column values are expressed as SQL Server types.
     * @return int An integer indicating the number of columns copied.
     */
    public function GetSqlValues($values) {}

    /**
     * Gets the value of the specified column as an XML value.
     * @param int $i The zero-based column ordinal.
     * @return \System\Data\SqlTypes\SqlXml A  value that contains the XML stored within the corresponding field.
     */
    public function GetSqlXml($i) {}

    /**
     * Retrieves binary, image, varbinary, UDT, and variant data types as a .
     * @param int $i The zero-based column ordinal.
     * @return \System\IO\Stream A stream object.
     */
    public function GetStream($i) {}

    /**
     * Gets the value of the specified column as a string.
     * @param int $i The zero-based column ordinal.
     * @return string The value of the specified column.
     */
    public function GetString($i) {}

    /**
     * Retrieves Char, NChar, NText, NVarChar, text, varChar, and Variant data types as a .
     * @param int $i The column to be retrieved.
     * @return \System\IO\TextReader The returned object.
     */
    public function GetTextReader($i) {}

    /**
     * Retrieves the value of the specified column as a  object.
     * @param int $i The zero-based column ordinal.
     * @return \System\TimeSpan The value of the specified column.
     */
    public function GetTimeSpan($i) {}

    /**
     * Gets the value of the specified column in its native format.
     * @param int $i The zero-based column ordinal.
     * @return \System\Object This method returns  for null database columns.
     */
    public function GetValue($i) {}

    /**
     * Populates an array of objects with the column values of the current row.
     * @param array $values An array of  into which to copy the attribute columns.
     * @return int The number of instances of  in the array.
     */
    public function GetValues($values) {}

    /**
     * Retrieves data of type XML as an .
     * @param int $i The value of the specified column.
     * @return \System\Xml\XmlReader The returned object.
     */
    public function GetXmlReader($i) {}

    /**
     * Gets a value that indicates whether the column contains non-existent or missing values.
     * @param int $i The zero-based column ordinal.
     * @return bool if the specified column value is equivalent to ; otherwise .
     */
    public function IsDBNull($i) {}

    /**
     * Advances the data reader to the next result, when reading the results of batch Transact-SQL statements.
     * @return bool if there are more result sets; otherwise .
     */
    public function NextResult() {}

    /**
     * Advances the  to the next record.
     * @return bool if there are more rows; otherwise .
     */
    public function Read() {}

}
