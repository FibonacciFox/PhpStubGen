<?php
declare(strict_types=1);

namespace Newtonsoft\Json\Linq;

/**
 * Stub generated from .NET type Newtonsoft.Json.Linq.JPropertyDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a view of a .
 */
class JPropertyDescriptor extends \System\ComponentModel\PropertyDescriptor
{
    /**
     * @var \System\Type
     * When overridden in a derived class, gets the type of the component this property is bound to.
     */
    public $ComponentType;

    /**
     * @var bool
     * When overridden in a derived class, gets a value indicating whether this property is read-only.
     */
    public $IsReadOnly;

    /**
     * @var \System\Type
     * When overridden in a derived class, gets the type of the property.
     */
    public $PropertyType;

    /**
     * When overridden in a derived class, returns whether resetting an object changes its value.
     * @param \System\Object $component The component to test for reset capability.
     * @return bool true if resetting the component changes its value; otherwise, false.
     */
    public function CanResetValue($component) {}

    /**
     * When overridden in a derived class, gets the current value of the property on a component.
     * @param \System\Object $component The component with the property for which to retrieve the value.
     * @return \System\Object The value of a property for a given component.
     */
    public function GetValue($component) {}

    /**
     * When overridden in a derived class, resets the value for this property of the component to the default value.
     * @param \System\Object $component The component with the property value that is to be reset to the default value.
     * @return void
     */
    public function ResetValue($component) {}

    /**
     * When overridden in a derived class, sets the value of the component to a different value.
     * @param \System\Object $component The component with the property value that is to be set.
     * @param \System\Object $value The new value.
     * @return void
     */
    public function SetValue($component, $value) {}

    /**
     * When overridden in a derived class, determines a value indicating whether the value of this property needs to be persisted.
     * @param \System\Object $component The component with the property to be examined for persistence.
     * @return bool true if the property should be persisted; otherwise, false.
     */
    public function ShouldSerializeValue($component) {}

}
