<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.CommaDelimitedStringCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of string elements separated by commas. This class cannot be inherited.
 */
class CommaDelimitedStringCollection extends \System\Collections\Specialized\StringCollection
{
    /**
     * @var bool
     * Gets a value that specifies whether the collection has been modified.
     */
    public $IsModified;

    /**
     * @var bool
     * Gets a value indicating whether the collection object is read-only.
     */
    public $IsReadOnly;

    /**
     * Returns a string representation of the object.
     * @return string A string representation of the object.
     */
    public function ToString() {}

    /**
     * Sets the collection object to read-only.
     * @return void
     */
    public function SetReadOnly() {}

    /**
     * Adds a string to the comma-delimited collection.
     * @param string $value A string value.
     * @return void
     */
    public function Add($value) {}

    /**
     * Adds all the strings in a string array to the collection.
     * @param array $range An array of strings to add to the collection.
     * @return void
     */
    public function AddRange($range) {}

    /**
     * Clears the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Adds a string element to the collection at the specified index.
     * @param int $index The index in the collection at which the new element will be added.
     * @param string $value The value of the new element to add to the collection.
     * @return void
     */
    public function Insert($index, $value) {}

    /**
     * Removes a string element from the collection.
     * @param string $value The string to remove.
     * @return void
     */
    public function Remove($value) {}

    /**
     * Creates a copy of the collection.
     * @return \System\Configuration\CommaDelimitedStringCollection A copy of the .
     */
    public function Clone() {}

}
