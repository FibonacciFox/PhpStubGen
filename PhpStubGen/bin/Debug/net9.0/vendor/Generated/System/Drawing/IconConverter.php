<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.IconConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts an  object from one data type to another. Access this class through the  object.
 */
class IconConverter extends \System\ComponentModel\ExpandableObjectConverter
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
     * Converts an  (or an object that can be cast to an ) to a specified type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that provides a format context.
     * @param \System\Globalization\CultureInfo $culture A  object that specifies formatting conventions used by a particular culture.
     * @param \System\Object $value The object to convert. This object should be of type icon or some type that can be cast to .
     * @param \System\Type $destinationType The type to convert the icon to.
     * @return \System\Object This method returns the converted object.
     */
    public function ConvertTo($context, $culture, $value, $destinationType) {}

}
