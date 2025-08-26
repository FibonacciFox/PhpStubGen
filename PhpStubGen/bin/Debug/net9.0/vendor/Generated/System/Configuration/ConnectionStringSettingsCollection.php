<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.ConnectionStringSettingsCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of  objects.
 */
class ConnectionStringSettingsCollection extends \System\Configuration\ConfigurationElementCollection
{
    /**
     * @method void Remove(string $name)
     */
    /**
     * Returns the collection index of the passed  object.
     * @param \System\Configuration\ConnectionStringSettings $settings A  object in the collection.
     * @return int The collection index of the specified  object.
     */
    public function IndexOf($settings) {}

    /**
     * Adds a  object to the collection.
     * @param \System\Configuration\ConnectionStringSettings $settings A  object to add to the collection.
     * @return void
     */
    public function Add($settings) {}

    /**
     * Removes the specified  object from the collection.
     * @param \System\Configuration\ConnectionStringSettings $settings A  object in the collection.
     * @return void
     */
    public function Remove($settings) {}

    /**
     * Removes the  object at the specified index in the collection.
     * @param int $index The index of a  object in the collection.
     * @return void
     */
    public function RemoveAt($index) {}

    /**
     * Removes all the  objects from the collection.
     * @return void
     */
    public function Clear() {}

}
