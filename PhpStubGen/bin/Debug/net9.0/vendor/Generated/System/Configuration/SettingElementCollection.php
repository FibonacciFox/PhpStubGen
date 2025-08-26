<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.SettingElementCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Contains a collection of  objects. This class cannot be inherited.
 */
class SettingElementCollection extends \System\Configuration\ConfigurationElementCollection
{
    /**
     * @var \System\Configuration\ConfigurationElementCollectionType
     * Gets the type of the configuration collection.
     */
    public $CollectionType;

    /**
     * Gets a  object from the collection.
     * @param string $elementKey A string value representing the  object in the collection.
     * @return \System\Configuration\SettingElement A  object.
     */
    public function Get($elementKey) {}

    /**
     * Adds a  object to the collection.
     * @param \System\Configuration\SettingElement $element The  object to add to the collection.
     * @return void
     */
    public function Add($element) {}

    /**
     * Removes a  object from the collection.
     * @param \System\Configuration\SettingElement $element A  object.
     * @return void
     */
    public function Remove($element) {}

    /**
     * Removes all  objects from the collection.
     * @return void
     */
    public function Clear() {}

}
