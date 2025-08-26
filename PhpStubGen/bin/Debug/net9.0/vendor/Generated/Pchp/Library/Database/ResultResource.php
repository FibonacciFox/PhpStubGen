<?php
declare(strict_types=1);

namespace Pchp\Library\Database;

/**
 * Stub generated from .NET type Pchp.Library.Database.ResultResource
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class ResultResource extends \Pchp\Core\PhpResource
{
    /**
     * @var \System\Data\IDbCommand
     * Command whose result is represented by this instance.
     */
    public $Command;

    /**
     * @var int
     * Gets the index of the current result set. Initialized to 0.
     */
    public $CurrentSetIndex;

    /**
     * @var int
     * Gets the index of the current row or -1 if no row has been fetched yet.
     */
    public $CurrentRowIndex;

    /**
     * @var int
     * Gets the index of the current field. Initialized to 0.
     */
    public $CurrentFieldIndex;

    /**
     * @var int
     * Gets the index of the last fetched field. Initialized to -1.
     */
    public $LastFetchedField;

    /**
     * @var int
     * Gets the number of rows of the result.
     */
    public $RowCount;

    /**
     * @var int
     * Gets the number of fields of the result. Returns 0 if data are not loaded.
     */
    public $FieldCount;

    /**
     * @var int
     * Gets the number of records affected by the query that generates this result. Contains minus one for select queries.
     */
    public $RecordsAffected;

    /**
     * @var int
     * Gets the number of results sets.
     */
    public $ResultSetCount;

    /**
     * @method string GetFieldName(int $fieldIndex)
     * @method string GetFieldType(int $fieldIndex)
     * @method string GetPhpFieldType(int $fieldIndex)
     * @method int GetFieldLength(int $fieldIndex)
     * @method \System\Object GetFieldValue(int $rowIndex, int $fieldIndex)
     */
    /**
     * Advances the current result set index.
     * @return bool Whether the index has been advanced.
     */
    public function NextResultSet() {}

    /**
     * Moves the internal cursor to the specified row.
     * @param int $rowIndex
     * @return bool Whether the cursor moved and there are data available.
     */
    public function SeekRow($rowIndex) {}

    /**
     * Seeks to a specified field.
     * @param int $fieldIndex An index of the field.
     * @return bool Whether the index is in the range.
     */
    public function SeekField($fieldIndex) {}

    /**
     * Advances  counter and gets its value.
     * @return int Index of field to be fetched.
     */
    public function FetchNextField() {}

    /**
     * Returns a PhpArray containing data from collumns in the row and move to the next row. Returns false if there are no more rows.
     * @param bool $intKeys Whether to add integer keys.
     * @param bool $stringKeys Whether to add string keys.
     * @return \Pchp\Core\PhpArray A PHP array containing the data.
     */
    public function FetchArray($intKeys, $stringKeys) {}

    /**
     * An  with properties that correspond to the fetched row, or false if there are no more rows.
     * @return \stdClass
     */
    public function FetchStdClass() {}

    /**
     * Gets fields as PHP array with associative string keys.
     * @return \Pchp\Core\PhpArray
     */
    public function FetchAssocArray() {}

    /**
     * Gets information about schema of the current result set.
     * @return \System\Data\DataTable Schema table.
     */
    public function GetSchemaTable() {}

    /**
     * Gets a name of the current field.
     * @return string The field name.
     */
    public function GetFieldName() {}

    /**
     * Gets a type of the current field.
     * @return string The type name.
     */
    public function GetFieldType() {}

    /**
     * Gets a PHP name of the current field type.
     * @return string PHP type name.
     */
    public function GetPhpFieldType() {}

    /**
     * Gets length of the current field.
     * @return int The field length.
     */
    public function GetFieldLength() {}

    /**
     * Gets a value of a specified field of the result.
     * @param int $rowIndex Row index.
     * @param string $fieldName Name of the field.
     * @return \System\Object The value or a null reference if row or index are out of range.
     */
    public function GetFieldValue($rowIndex, $fieldName) {}

    /**
     * Get custom data associated with current set.
     * @return \System\Object
     */
    public function GetRowCustomData() {}

    /**
     * Checks whether a field index is valid for the current result set.
     * @param int $fieldIndex Field index to check.
     * @return bool Whether the index is in the range [0, ).
     */
    public function CheckFieldIndex($fieldIndex) {}

    /**
     * Checks whether a row index is valid for the current result set.
     * @param int $rowIndex Row index to check.
     * @return bool Whether the index is in the range [0, ).
     */
    public function CheckRowIndex($rowIndex) {}

}
