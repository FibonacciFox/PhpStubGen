<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.TypeNameConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts between type and string values. This class cannot be inherited.
 */
class TypeNameConverter extends \System\Configuration\ConfigurationConverterBase
{
    /**
     * Converts a  object to a  object.
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $value The value to convert to.
     * @param \System\Type $type The type to convert to.
     * @return \System\Object The  that represents the  parameter.
     */
    public function ConvertTo($ctx, $ci, $value, $type) {}

    /**
     * Converts a  object to a  object.
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $data The  object to convert.
     * @return \System\Object The  that represents the  parameter.
     */
    public function ConvertFrom($ctx, $ci, $data) {}

}
