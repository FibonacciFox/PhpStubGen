<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.TimeSpanSecondsConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a time span expressed in seconds.
 */
class TimeSpanSecondsConverter extends \System\Configuration\ConfigurationConverterBase
{
    /**
     * Converts a  to a .
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $value The value to convert to.
     * @param \System\Type $type The type to convert to.
     * @return \System\Object The  that represents the  parameter in minutes.
     */
    public function ConvertTo($ctx, $ci, $value, $type) {}

    /**
     * Converts a  to a .
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $data The  object to convert.
     * @return \System\Object The  representing the  parameter in seconds.
     */
    public function ConvertFrom($ctx, $ci, $data) {}

}
