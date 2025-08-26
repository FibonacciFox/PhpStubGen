<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.PropertyDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
abstract class PropertyDescriptor extends \System\ComponentModel\MemberDescriptor
{
    /**
     * @var \System\Type
     */
    public $ComponentType;

    /**
     * @var \System\ComponentModel\TypeConverter
     */
    public $Converter;

    /**
     * @var \System\ComponentModel\TypeConverter
     */
    public $ConverterFromRegisteredType;

    /**
     * @var bool
     */
    public $IsLocalizable;

    /**
     * @var bool
     */
    public $IsReadOnly;

    /**
     * @var \System\ComponentModel\DesignerSerializationVisibility
     */
    public $SerializationVisibility;

    /**
     * @var \System\Type
     */
    public $PropertyType;

    /**
     * @var bool
     */
    public $SupportsChangeEvents;

    /**
     * @method \System\ComponentModel\PropertyDescriptorCollection GetChildProperties(array $filter)
     * @method \System\ComponentModel\PropertyDescriptorCollection GetChildProperties(\System\Object $instance)
     * @method \System\ComponentModel\PropertyDescriptorCollection GetChildProperties(\System\Object $instance, array $filter)
     */
    /**
     * @param \System\Object $component
     * @param \System\EventHandler $handler
     * @return void
     */
    public function AddValueChanged($component, $handler) {}

    /**
     * @param \System\Object $component
     * @return bool
     */
    public function CanResetValue($component) {}

    /**
     * @param \System\Object $obj
     * @return bool
     */
    public function Equals($obj) {}

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetChildProperties() {}

    /**
     * @param \System\Type $editorBaseType
     * @return \System\Object
     */
    public function GetEditor($editorBaseType) {}

    /**
     * @return int
     */
    public function GetHashCode() {}

    /**
     * @param \System\Object $component
     * @return \System\Object
     */
    public function GetValue($component) {}

    /**
     * @param \System\Object $component
     * @param \System\EventHandler $handler
     * @return void
     */
    public function RemoveValueChanged($component, $handler) {}

    /**
     * @param \System\Object $component
     * @return void
     */
    public function ResetValue($component) {}

    /**
     * @param \System\Object $component
     * @param \System\Object $value
     * @return void
     */
    public function SetValue($component, $value) {}

    /**
     * @param \System\Object $component
     * @return bool
     */
    public function ShouldSerializeValue($component) {}

}
