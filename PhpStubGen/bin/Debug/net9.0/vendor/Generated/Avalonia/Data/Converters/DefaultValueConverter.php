<?php
declare(strict_types=1);

namespace Avalonia\Data\Converters;

/**
 * Stub generated from .NET type Avalonia.Data.Converters.DefaultValueConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides a default set of value conversions for bindings that do not specify a value converter.
 */
class DefaultValueConverter implements \Avalonia\Data\Converters\IValueConverter
{
    /**
     * Converts a value.
     * @param \System\Object $value The value to convert.
     * @param \System\Type $targetType The type of the target.
     * @param \System\Object $parameter A user-defined parameter.
     * @param \System\Globalization\CultureInfo $culture The culture to use.
     * @return \System\Object The converted value.
     */
    public function Convert($value, $targetType, $parameter, $culture) {}

    /**
     * Converts a value.
     * @param \System\Object $value The value to convert.
     * @param \System\Type $targetType The type of the target.
     * @param \System\Object $parameter A user-defined parameter.
     * @param \System\Globalization\CultureInfo $culture The culture to use.
     * @return \System\Object The converted value.
     */
    public function ConvertBack($value, $targetType, $parameter, $culture) {}

}
