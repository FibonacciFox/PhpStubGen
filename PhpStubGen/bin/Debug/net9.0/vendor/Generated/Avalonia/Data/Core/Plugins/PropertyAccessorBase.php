<?php
declare(strict_types=1);

namespace Avalonia\Data\Core\Plugins;

/**
 * Stub generated from .NET type Avalonia.Data.Core.Plugins.PropertyAccessorBase
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Defines a default base implementation for a .
 */
abstract class PropertyAccessorBase implements \Avalonia\Data\Core\Plugins\IPropertyAccessor
{
    /**
     * @var \System\Type
     */
    public $PropertyType;

    /**
     * @var \System\Object
     */
    public $Value;

    /**
     * @return void
     */
    public function Dispose() {}

    /**
     * @param \System\Object $value
     * @param \Avalonia\Data\BindingPriority $priority
     * @return bool
     */
    public function SetValue($value, $priority) {}

    /**
     * @return void
     */
    public function Unsubscribe() {}

    /**
     * @return \System\Type
     */
    public function get_PropertyType() {}

    /**
     * @return \System\Object
     */
    public function get_Value() {}

}
