<?php
declare(strict_types=1);

namespace Avalonia\Data\Converters;

/**
 * Stub generated from .NET type Avalonia.Data.Converters.StringFormatValueConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A value converter which calls
 */
class StringFormatValueConverter implements \Avalonia\Data\Converters\IValueConverter
{
    /**
     * @var \Avalonia\Data\Converters\IValueConverter
     * Gets an inner value converter which will be called before the string format takes place.
     */
    public $Inner;

    /**
     * @var string
     * Gets the format string.
     */
    public $Format;

    /**
     * @param \System\Object $value
     * @param \System\Type $targetType
     * @param \System\Object $parameter
     * @param \System\Globalization\CultureInfo $culture
     * @return \System\Object
     */
    public function Convert($value, $targetType, $parameter, $culture) {}

    /**
     * @param \System\Object $value
     * @param \System\Type $targetType
     * @param \System\Object $parameter
     * @param \System\Globalization\CultureInfo $culture
     * @return \System\Object
     */
    public function ConvertBack($value, $targetType, $parameter, $culture) {}

}
