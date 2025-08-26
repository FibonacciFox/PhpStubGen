<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.KeyValueConfigurationCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of  objects.
 */
class KeyValueConfigurationCollection extends \System\Configuration\ConfigurationElementCollection
{
    /**
     * @var array
     * Gets the keys to all items contained in the  collection.
     */
    public $AllKeys;

    /**
     * @method void Add(string $key, string $value)
     */
    /**
     * Adds a  object to the collection based on the supplied parameters.
     * @param \System\Configuration\KeyValueConfigurationElement $keyValue A .
     * @return void
     */
    public function Add($keyValue) {}

    /**
     * Removes a  object from the collection.
     * @param string $key A string specifying the .
     * @return void
     */
    public function Remove($key) {}

    /**
     * Clears the  collection.
     * @return void
     */
    public function Clear() {}

}
