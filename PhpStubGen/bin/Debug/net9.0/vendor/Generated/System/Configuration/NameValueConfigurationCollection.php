<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.NameValueConfigurationCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of  objects. This class cannot be inherited.
 */
class NameValueConfigurationCollection extends \System\Configuration\ConfigurationElementCollection
{
    /**
     * @var array
     * Gets the keys to all items contained in the .
     */
    public $AllKeys;

    /**
     * @method void Remove(string $name)
     */
    /**
     * Adds a  object to the collection.
     * @param \System\Configuration\NameValueConfigurationElement $nameValue A   object.
     * @return void
     */
    public function Add($nameValue) {}

    /**
     * Removes a  object from the collection based on the provided parameter.
     * @param \System\Configuration\NameValueConfigurationElement $nameValue A  object.
     * @return void
     */
    public function Remove($nameValue) {}

    /**
     * Clears the .
     * @return void
     */
    public function Clear() {}

}
