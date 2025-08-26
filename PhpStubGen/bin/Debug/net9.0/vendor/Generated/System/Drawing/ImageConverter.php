<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.ImageConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * is a class that can be used to convert  objects from one data type to another. Access this class through the  object.
 */
class ImageConverter extends \System\ComponentModel\TypeConverter
{
    /**
     * Determines whether this  can convert an instance of a specified type to an , using the specified context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Type $sourceType A  that specifies the type you want to convert from.
     * @return bool This method returns  if this  can perform the conversion; otherwise, .
     */
    public function CanConvertFrom($context, $sourceType) {}

    /**
     * Determines whether this  can convert an  to an instance of a specified type, using the specified context.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Type $destinationType A  that specifies the type you want to convert to.
     * @return bool This method returns  if this  can perform the conversion; otherwise, .
     */
    public function CanConvertTo($context, $destinationType) {}

    /**
     * Converts a specified object to an .
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Globalization\CultureInfo $culture A  that holds information about a specific culture.
     * @param \System\Object $value The  to be converted.
     * @return \System\Object If this method succeeds, it returns the  that it created by converting the specified object. Otherwise, it throws an exception.
     */
    public function ConvertFrom($context, $culture, $value) {}

    /**
     * Converts an  (or an object that can be cast to an ) to the specified type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A formatter context. This object can be used to get more information about the environment this converter is being called from. This may be , so you should always check. Also, properties on the context object may also return .
     * @param \System\Globalization\CultureInfo $culture A  object that specifies formatting conventions used by a particular culture.
     * @param \System\Object $value The  to convert.
     * @param \System\Type $destinationType The  to convert the  to.
     * @return \System\Object This method returns the converted object.
     */
    public function ConvertTo($context, $culture, $value, $destinationType) {}

    /**
     * Gets the set of properties for this type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @param \System\Object $value The value of the object to get the properties for.
     * @param array $attributes An array of  objects that describe the properties.
     * @return \System\ComponentModel\PropertyDescriptorCollection The set of properties that should be exposed for this data type. If no properties should be exposed, this can return . The default implementation always returns .
     */
    public function GetProperties($context, $value, $attributes) {}

    /**
     * Indicates whether this object supports properties. By default, this is .
     * @param \System\ComponentModel\ITypeDescriptorContext $context A type descriptor through which additional context can be provided.
     * @return bool This method returns  if the  method should be called to find the properties of this object.
     */
    public function GetPropertiesSupported($context) {}

}
