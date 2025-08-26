<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConfigurationSectionCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a collection of related sections within a configuration file.
 */
class ConfigurationSectionCollection extends \System\Collections\Specialized\NameObjectCollectionBase
{
    /**
     * @method \System\Configuration\ConfigurationSection Get(string $name)
     */
    /**
     * Adds a  object to the  object.
     * @param string $name The name of the section to be added.
     * @param \System\Configuration\ConfigurationSection $section The section to be added.
     * @return void
     */
    public function Add($name, $section) {}

    /**
     * Clears this  object.
     * @return void
     */
    public function Clear() {}

    /**
     * Copies this  object to an array.
     * @param array $array The array to copy the  object to.
     * @param int $index The index location at which to begin copying.
     * @return void
     */
    public function CopyTo($array, $index) {}

    /**
     * Gets the specified  object contained in this  object.
     * @param int $index The index of the  object to be returned.
     * @return \System\Configuration\ConfigurationSection The  object at the specified index.
     */
    public function Get($index) {}

    /**
     * Gets an enumerator that can iterate through this  object.
     * @return \System\Collections\IEnumerator An  that can be used to iterate through this  object.
     */
    public function GetEnumerator() {}

    /**
     * Gets the key of the specified  object contained in this  object.
     * @param int $index The index of the  object whose key is to be returned.
     * @return string The key of the  object at the specified index.
     */
    public function GetKey($index) {}

    /**
     * Removes the specified  object from this  object.
     * @param string $name The name of the section to be removed.
     * @return void
     */
    public function Remove($name) {}

    /**
     * Removes the specified  object from this  object.
     * @param int $index The index of the section to be removed.
     * @return void
     */
    public function RemoveAt($index) {}

}
