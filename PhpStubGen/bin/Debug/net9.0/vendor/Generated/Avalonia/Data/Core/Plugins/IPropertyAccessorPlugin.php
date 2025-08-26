<?php
declare(strict_types=1);

namespace Avalonia\Data\Core\Plugins;

/**
 * Stub generated from .NET type Avalonia.Data.Core.Plugins.IPropertyAccessorPlugin
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines how a member is read, written and observed by a binding.
 */
interface IPropertyAccessorPlugin
{
    /**
     * Checks whether this plugin can handle accessing the properties of the specified object.
     * @param \System\Object $obj The object.
     * @param string $propertyName The property name.
     * @return bool True if the plugin can handle the property on the object; otherwise false.
     */
    public function Match($obj, $propertyName);

}
