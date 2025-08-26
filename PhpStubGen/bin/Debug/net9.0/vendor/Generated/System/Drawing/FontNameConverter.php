<?php
declare(strict_types=1);

namespace System\Drawing;

/**
 * Stub generated from .NET type System.Drawing.FontConverter.FontNameConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * is a type converter that is used to convert a font name to and from various other representations.
 */
class FontNameConverter extends \System\ComponentModel\TypeConverter implements \System\IDisposable
{
    /**
     * Determines if this converter can convert an object in the given source type to the native type of the converter.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that can be used to extract additional information about the environment this converter is being invoked from. This may be , so you should always check. Also, properties on the context object may return .
     * @param \System\Type $sourceType The type you wish to convert from.
     * @return bool if the converter can perform the conversion; otherwise, .
     */
    public function CanConvertFrom($context, $sourceType) {}

    /**
     * Converts the given object to the converter's native type.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that can be used to extract additional information about the environment this converter is being invoked from. This may be , so you should always check. Also, properties on the context object may return .
     * @param \System\Globalization\CultureInfo $culture A  to use to perform the conversion
     * @param \System\Object $value The object to convert.
     * @return \System\Object The converted object.
     */
    public function ConvertFrom($context, $culture, $value) {}

    /**
     * Retrieves a collection containing a set of standard values for the data type this converter is designed for.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that can be used to extract additional information about the environment this converter is being invoked from. This may be , so you should always check. Also, properties on the context object may return .
     * @return \System\ComponentModel\TypeConverter\StandardValuesCollection A collection containing a standard set of valid values, or . The default is .
     */
    public function GetStandardValues($context) {}

    /**
     * Determines if the list of standard values returned from the  method is an exclusive list.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that can be used to extract additional information about the environment this converter is being invoked from. This may be , so you should always check. Also, properties on the context object may return .
     * @return bool if the collection returned from  is an exclusive list of possible values; otherwise, . The default is .
     */
    public function GetStandardValuesExclusive($context) {}

    /**
     * Determines if this object supports a standard set of values that can be picked from a list.
     * @param \System\ComponentModel\ITypeDescriptorContext $context An  that can be used to extract additional information about the environment this converter is being invoked from. This may be , so you should always check. Also, properties on the context object may return .
     * @return bool if  should be called to find a common set of values the object supports; otherwise, .
     */
    public function GetStandardValuesSupported($context) {}

    /**
     * @return void
     */
    public function Dispose() {}

}
