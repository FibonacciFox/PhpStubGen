<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.FontConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts  objects from one data type to another.
 */
class FontConverter extends \System\ComponentModel\TypeConverter
{
    /**
     * Determines whether this converter can convert an object in the specified source type to the native type of the converter.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get additional information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Type $sourceType The type you want to convert from.
     * @return bool This method returns  if this object can perform the conversion.
     */
    public function CanConvertFrom($context, $sourceType) {}

    /**
     * Gets a value indicating whether this converter can convert an object to the given destination type using the context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  object that provides a format context.
     * @param \System\Type $destinationType A  object that represents the type you want to convert to.
     * @return bool This method returns  if this converter can perform the conversion; otherwise, .
     */
    public function CanConvertTo($context, $destinationType) {}

    /**
     * Converts the specified object to the native type of the converter.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get additional information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Globalization\CultureInfo $culture A  object that specifies the culture used to represent the font.
     * @param \System\Object $value The object to convert.
     * @return \System\Object The converted object.
     */
    public function ConvertFrom($context, $culture, $value) {}

    /**
     * Converts the specified object to another type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get additional information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Globalization\CultureInfo $culture A  object that specifies the culture used to represent the object.
     * @param \System\Object $value The object to convert.
     * @param \System\Type $destinationType The data type to convert the object to.
     * @return \System\Object The converted object.
     */
    public function ConvertTo($context, $culture, $value, $destinationType) {}

    /**
     * Creates an object of this type by using a specified set of property values for the object.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @param \System\Collections\IDictionary $propertyValues A dictionary of new property values. The dictionary contains a series of name-value pairs, one for each property returned from the  method.
     * @return \System\Object The newly created object, or  if the object could not be created. The default implementation returns . useful for creating non-changeable objects that have changeable properties.
     */
    public function CreateInstance($context, $propertyValues) {}

    /**
     * Determines whether changing a value on this object should require a call to the  method to create a new value.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @return bool This method returns  if the  object should be called when a change is made to one or more properties of this object; otherwise, .
     */
    public function GetCreateInstanceSupported($context) {}

    /**
     * Retrieves the set of properties for this type. By default, a type does not have any properties to return.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @param \System\Object $value The value of the object to get the properties for.
     * @param array $attributes An array of  objects that describe the properties.
     * @return \System\ComponentModel\PropertyDescriptorCollection The set of properties that should be exposed for this data type. If no properties should be exposed, this may return . The default implementation always returns . An easy implementation of this method can call the  method for the correct data type.
     */
    public function GetProperties($context, $value, $attributes) {}

    /**
     * Determines whether this object supports properties. The default is .
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @return bool This method returns  if the  method should be called to find the properties of this object; otherwise, .
     */
    public function GetPropertiesSupported($context) {}

}
