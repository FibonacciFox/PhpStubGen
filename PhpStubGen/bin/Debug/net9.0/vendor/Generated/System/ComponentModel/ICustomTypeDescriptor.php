<?php
declare(strict_types=1);

namespace System\ComponentModel;

/**
 * Stub generated from .NET type System.ComponentModel.ICustomTypeDescriptor
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
interface ICustomTypeDescriptor
{
    /**
     * @return \System\ComponentModel\AttributeCollection
     */
    public function GetAttributes();

    /**
     * @return string
     */
    public function GetClassName();

    /**
     * @return string
     */
    public function GetComponentName();

    /**
     * @return \System\ComponentModel\TypeConverter
     */
    public function GetConverter();

    /**
     * @return \System\ComponentModel\EventDescriptor
     */
    public function GetDefaultEvent();

    /**
     * @return \System\ComponentModel\PropertyDescriptor
     */
    public function GetDefaultProperty();

    /**
     * @param \System\Type $editorBaseType
     * @return \System\Object
     */
    public function GetEditor($editorBaseType);

    /**
     * @return \System\ComponentModel\EventDescriptorCollection
     */
    public function GetEvents();

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetProperties();

    /**
     * @param \System\ComponentModel\PropertyDescriptor $pd
     * @return \System\Object
     */
    public function GetPropertyOwner($pd);

    /**
     * @return \System\ComponentModel\TypeConverter
     */
    public function GetConverterFromRegisteredType();

    /**
     * @return \System\ComponentModel\EventDescriptorCollection
     */
    public function GetEventsFromRegisteredType();

    /**
     * @return \System\ComponentModel\PropertyDescriptorCollection
     */
    public function GetPropertiesFromRegisteredType();

    /**
     * @method \System\ComponentModel\EventDescriptorCollection GetEvents(array $attributes)
     * @method \System\ComponentModel\PropertyDescriptorCollection GetProperties(array $attributes)
     */
}
