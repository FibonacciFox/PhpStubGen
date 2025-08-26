<?php
declare(strict_types=1);

namespace Devsense\PHP\Syntax;

/**
 * Stub generated from .NET type Devsense.PHP.Syntax.IPropertyCollection
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides set of keyed properties.
 */
interface IPropertyCollection
{
    /**
     * Sets property into collection.
     * @param \System\Object $key Key to the property, cannot be null.
     * @param \System\Object $value Value.
     * @return void
     */
    public function SetProperty($key, $value);

    /**
     * Gets property from the collection.
     * @param \System\Object $key Key to the property, cannot be null.
     * @return \System\Object Property value or null if property does not exist.
     */
    public function GetProperty($key);

    /**
     * Removes property from the collection.
     * @param \System\Object $key Key to the property.
     * @return bool True if property was found and removed, otherwise false.
     */
    public function RemoveProperty($key);

    /**
     * Clear the collection of properties.
     * @return void
     */
    public function ClearProperties();

}
