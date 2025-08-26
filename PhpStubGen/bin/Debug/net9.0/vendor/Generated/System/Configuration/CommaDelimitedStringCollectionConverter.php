<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.CommaDelimitedStringCollectionConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a comma-delimited string value to and from a  object. This class cannot be inherited.
 */
class CommaDelimitedStringCollectionConverter extends \System\Configuration\ConfigurationConverterBase
{
    /**
     * Converts a  object to a  object.
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  used during conversion.
     * @param \System\Object $value The value to convert.
     * @param \System\Type $type The conversion type.
     * @return \System\Object The  representing the converted  parameter, which is a .
     */
    public function ConvertTo($ctx, $ci, $value, $type) {}

    /**
     * Converts a  object to a  object.
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  used during conversion.
     * @param \System\Object $data The comma-separated  to convert.
     * @return \System\Object A  containing the converted value.
     */
    public function ConvertFrom($ctx, $ci, $data) {}

}
