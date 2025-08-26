<?php
declare(strict_types=1);

namespace System\Drawing\Printing;

/**
 * Stub generated from .NET type System.Drawing.Printing.MarginsConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a  for .
 */
class MarginsConverter extends \System\ComponentModel\ExpandableObjectConverter
{
    /**
     * Returns whether this converter can convert an object of the specified source type to the native type of the converter using the specified context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Type $sourceType A  that represents the type from which you want to convert.
     * @return bool if an object can perform the conversion; otherwise, .
     */
    public function CanConvertFrom($context, $sourceType) {}

    /**
     * Returns whether this converter can convert an object to the given destination type using the context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Type $destinationType A  that represents the type to which you want to convert.
     * @return bool if this converter can perform the conversion; otherwise, .
     */
    public function CanConvertTo($context, $destinationType) {}

    /**
     * Converts the specified object to the converter's native type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Globalization\CultureInfo $culture A  that provides the language to convert to.
     * @param \System\Object $value The  to convert.
     * @return \System\Object An  that represents the converted value.
     */
    public function ConvertFrom($context, $culture, $value) {}

    /**
     * Converts the given value object to the specified destination type using the specified context and arguments.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Globalization\CultureInfo $culture A  that provides the language to convert to.
     * @param \System\Object $value The  to convert.
     * @param \System\Type $destinationType The  to which to convert the value.
     * @return \System\Object An  that represents the converted value.
     */
    public function ConvertTo($context, $culture, $value, $destinationType) {}

    /**
     * Creates an  given a set of property values for the object.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Collections\IDictionary $propertyValues An  of new property values.
     * @return \System\Object An  representing the specified , or  if the object cannot be created.
     */
    public function CreateInstance($context, $propertyValues) {}

    /**
     * Returns whether changing a value on this object requires a call to the  method to create a new value, using the specified context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @return bool if changing a property on this object requires a call to  to create a new value; otherwise, . This method always returns .
     */
    public function GetCreateInstanceSupported($context) {}

}
