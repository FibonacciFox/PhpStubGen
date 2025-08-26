<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.ImageFormatConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * is a class that can be used to convert  objects from one data type to another. Access this class through the  object.
 */
class ImageFormatConverter extends \System\ComponentModel\TypeConverter
{
    /**
     * Indicates whether this converter can convert an object in the specified source type to the native type of the converter.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get more information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Type $sourceType The type you want to convert from.
     * @return bool This method returns  if this object can perform the conversion.
     */
    public function CanConvertFrom($context, $sourceType) {}

    /**
     * Gets a value indicating whether this converter can convert an object to the specified destination type using the context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that specifies the context for this type conversion.
     * @param \System\Type $destinationType The  that represents the type to which you want to convert this  object.
     * @return bool This method returns  if this object can perform the conversion.
     */
    public function CanConvertTo($context, $destinationType) {}

    /**
     * Converts the specified object to an  object.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get more information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Globalization\CultureInfo $culture A  object that specifies formatting conventions for a particular culture.
     * @param \System\Object $value The object to convert.
     * @return \System\Object The converted object.
     */
    public function ConvertFrom($context, $culture, $value) {}

    /**
     * Converts the specified object to the specified type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get more information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Globalization\CultureInfo $culture A  object that specifies formatting conventions for a particular culture.
     * @param \System\Object $value The object to convert.
     * @param \System\Type $destinationType The type to convert the object to.
     * @return \System\Object The converted object.
     */
    public function ConvertTo($context, $culture, $value, $destinationType) {}

    /**
     * Gets a collection that contains a set of standard values for the data type this validator is designed for. Returns  if the data type does not support a standard set of values.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get more information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @return \System\ComponentModel\TypeConverter\StandardValuesCollection A collection that contains a standard set of valid values, or . The default implementation always returns .
     */
    public function GetStandardValues($context) {}

    /**
     * Indicates whether this object supports a standard set of values that can be picked from a list.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @return bool This method returns  if the  method should be called to find a common set of values the object supports.
     */
    public function GetStandardValuesSupported($context) {}

}
