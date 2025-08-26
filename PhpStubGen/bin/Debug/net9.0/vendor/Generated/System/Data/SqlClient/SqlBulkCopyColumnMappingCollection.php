<?php
declare(strict_types=1);

namespace System\Data\SqlClient;

/**
 * Stub generated from .NET type System.Data.SqlClient.SqlBulkCopyColumnMappingCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Collection of  objects that inherits from .
 */
class SqlBulkCopyColumnMappingCollection extends \System\Collections\CollectionBase
{
    /**
     * @method \System\Data\SqlClient\SqlBulkCopyColumnMapping Add(int $sourceColumnIndex, int $destinationColumnIndex)
     * @method \System\Data\SqlClient\SqlBulkCopyColumnMapping Add(int $sourceColumnIndex, string $destinationColumn)
     * @method \System\Data\SqlClient\SqlBulkCopyColumnMapping Add(string $sourceColumn, int $destinationColumnIndex)
     * @method \System\Data\SqlClient\SqlBulkCopyColumnMapping Add(string $sourceColumn, string $destinationColumn)
     */
    /**
     * Adds the specified mapping to the .
     * @param \System\Data\SqlClient\SqlBulkCopyColumnMapping $bulkCopyColumnMapping The  object that describes the mapping to be added to the collection.
     * @return \System\Data\SqlClient\SqlBulkCopyColumnMapping A  object.
     */
    public function Add($bulkCopyColumnMapping) {}

    /**
     * Clears the contents of the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Gets a value indicating whether a specified  object exists in the collection.
     * @param \System\Data\SqlClient\SqlBulkCopyColumnMapping $value A valid  object.
     * @return bool if the specified mapping exists in the collection; otherwise .
     */
    public function Contains($value) {}

    /**
     * Copies the elements of the  to an array of  items, starting at a particular index.
     * @param array $array The one-dimensional  array that is the destination of the elements copied from . The array must have zero-based indexing.
     * @param int $index The zero-based index in  at which copying begins.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the index of the specified  object.
     * @param \System\Data\SqlClient\SqlBulkCopyColumnMapping $value The  object for which to search.
     * @return int The zero-based index of the column mapping, or -1 if the column mapping is not found in the collection.
     */
    public function IndexOf($value) {}

    /**
     * Insert a new  at the index specified.
     * @param int $index Integer value of the location within the  at which to insert the new .
     * @param \System\Data\SqlClient\SqlBulkCopyColumnMapping $value object to be inserted in the collection.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes the specified  element from the .
     * @param \System\Data\SqlClient\SqlBulkCopyColumnMapping $value object to be removed from the collection.
     * @return void
     */
    public function Remove($value) {}

    /**
     * Removes the mapping at the specified index from the collection.
     * @param int $index The zero-based index of the  object to be removed from the collection.
     * @return void
     */
    public function RemoveAt($index) {}

}
