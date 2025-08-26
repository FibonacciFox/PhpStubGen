<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationSectionGroupCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of  objects.
 */
class ConfigurationSectionGroupCollection extends \System\Collections\Specialized\NameObjectCollectionBase
{
    /**
     * @method \System\Configuration\ConfigurationSectionGroup Get(string $name)
     */
    /**
     * Adds a  object to this  object.
     * @param string $name The name of the  object to be added.
     * @param \System\Configuration\ConfigurationSectionGroup $sectionGroup The  object to be added.
     * @return void
     */
    public function Add($name, $sectionGroup) {}

    /**
     * Clears the collection.
     * @return void
     */
    public function Clear() {}

    /**
     * Copies this  object to an array.
     * @param array $array The array to copy the object to.
     * @param int $index The index location at which to begin copying.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the specified  object contained in the collection.
     * @param int $index The index of the  object to be returned.
     * @return \System\Configuration\ConfigurationSectionGroup The  object at the specified index.
     */
    public function Get($index) {}

    /**
     * Gets an enumerator that can iterate through the  object.
     * @return \System\Collections\IEnumerator An  that can be used to iterate through the  object.
     */
    public function GetEnumerator() {}

    /**
     * Gets the key of the specified  object contained in this  object.
     * @param int $index The index of the section group whose key is to be returned.
     * @return string The key of the  object at the specified index.
     */
    public function GetKey($index) {}

    /**
     * Removes the  object whose name is specified from this  object.
     * @param string $name The name of the section group to be removed.
     * @return void
     */
    public function Remove($name) {}

    /**
     * Removes the  object whose index is specified from this  object.
     * @param int $index The index of the section group to be removed.
     * @return void
     */
    public function RemoveAt($index) {}

}
