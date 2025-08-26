<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.InfiniteIntConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts between a string and the standard infinite or integer value.
 */
class InfiniteIntConverter extends \System\Configuration\ConfigurationConverterBase
{
    /**
     * Converts an .to a .
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $value The value to convert to.
     * @param \System\Type $type The type to convert to.
     * @return \System\Object The  "infinite" if the  is Int32.MaxValue; otherwise, the  representing the  parameter.
     */
    public function ConvertTo($ctx, $ci, $value, $type) {}

    /**
     * Converts a  to an .
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $data The  object to convert.
     * @return \System\Object The Int32.MaxValue, if the  parameter is the  "infinite"; otherwise, the  representing the  parameter integer value.
     */
    public function ConvertFrom($ctx, $ci, $data) {}

}
