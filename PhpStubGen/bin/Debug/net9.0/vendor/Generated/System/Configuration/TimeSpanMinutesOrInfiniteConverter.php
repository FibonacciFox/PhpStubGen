<?php
declare(strict_types=1);

namespace System\Configuration;

/**
 * Stub generated from .NET type System.Configuration.TimeSpanMinutesOrInfiniteConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a  expressed in minutes or as a standard infinite time span.
 */
class TimeSpanMinutesOrInfiniteConverter extends \System\Configuration\TimeSpanMinutesConverter
{
    /**
     * Converts a  to a .
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $value The value to convert.
     * @param \System\Type $type The conversion type.
     * @return \System\Object The  "infinite", if the  parameter is TimeSpan.MaxValue; otherwise, the  representing the  parameter in minutes.
     */
    public function ConvertTo($ctx, $ci, $value, $type) {}

    /**
     * Converts a  to a .
     * @param \System\ComponentModel\ITypeDescriptorContext $ctx The  object used for type conversions.
     * @param \System\Globalization\CultureInfo $ci The  object used during conversion.
     * @param \System\Object $data The  object to convert.
     * @return \System\Object The TimeSpan.MaxValue, if the  parameter is the  "infinite"; otherwise, the  representing the  parameter in minutes.
     */
    public function ConvertFrom($ctx, $ci, $data) {}

}
