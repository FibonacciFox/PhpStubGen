<?php
declare(strict_types=1);

namespace System\Diagnostics;

/**
 * Stub generated from .NET type System.Diagnostics.PerformanceCounterPermissionEntryCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a strongly typed collection of  objects.
 */
class PerformanceCounterPermissionEntryCollection extends \System\Collections\CollectionBase
{
    /**
     * @method void AddRange(array $value)
     */
    /**
     * Adds a specified  to this collection.
     * @param \System\Diagnostics\PerformanceCounterPermissionEntry $value The  object to add.
     * @return int The zero-based index of the added  object.
     */
    public function Add($value) {}

    /**
     * Appends a set of specified permission entries to this collection.
     * @param \System\Diagnostics\PerformanceCounterPermissionEntryCollection $value A  that contains the permission entries to add.
     * @return void
     */
    public function AddRange($value) {}

    /**
     * Determines whether this collection contains a specified  object.
     * @param \System\Diagnostics\PerformanceCounterPermissionEntry $value The  object to find.
     * @return bool if the specified  object belongs to this collection; otherwise, .
     */
    public function Contains($value) {}

    /**
     * Copies the permission entries from this collection to an array, starting at a particular index of the array.
     * @param array $array An array of type  that receives this collection's permission entries.
     * @param int $index The zero-based index at which to begin copying the permission entries.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Determines the index of a specified permission entry in this collection.
     * @param \System\Diagnostics\PerformanceCounterPermissionEntry $value The permission entry for which to search.
     * @return int The zero-based index of the specified permission entry, or -1 if the permission entry was not found in the collection.
     */
    public function IndexOf($value) {}

    /**
     * Inserts a permission entry into this collection at a specified index.
     * @param int $index The zero-based index of the collection at which to insert the permission entry.
     * @param \System\Diagnostics\PerformanceCounterPermissionEntry $value The permission entry to insert into this collection.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes a specified permission entry from this collection.
     * @param \System\Diagnostics\PerformanceCounterPermissionEntry $value The permission entry to remove.
     * @return void
     */
    public function Remove($value) {}

}
