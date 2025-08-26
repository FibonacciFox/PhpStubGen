<?php
declare(strict_types=1);

namespace Avalonia\Data\Core\Plugins;

/**
 * Stub generated from .NET type Avalonia.Data.Core.Plugins.IPropertyAccessor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines an accessor to a property on an object returned by a
 */
interface IPropertyAccessor extends \System\IDisposable
{
    /**
     * @property \System\Type $PropertyType Gets the type of the property.
     * @property \System\Object $Value Gets the current value of the property.
     */
    /**
     * Sets the property value.
     * @param \System\Object $value The value to set. Guaranteed to be of a valid type for the property.
     * @param \Avalonia\Data\BindingPriority $priority The priority with which to set the value.
     * @return bool True if the property was set; false if the property could not be set.
     */
    public function SetValue($value, $priority);

    /**
     * Unsubscribes to the value of the member.
     * @return void
     */
    public function Unsubscribe();

}
