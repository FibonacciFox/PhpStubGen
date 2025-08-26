<?php
declare(strict_types=1);

namespace Avalonia\Controls\Converters;

/**
 * Stub generated from .NET type Avalonia.Controls.Converters.PlatformKeyGestureConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a  to a string, formatting it according to the current platform's style guidelines.
 */
class PlatformKeyGestureConverter implements \Avalonia\Data\Converters\IValueConverter
{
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

    /**
     * Converts a  to a string, formatting it according to the current platform's style guidelines.
     * @param \Avalonia\Input\KeyGesture $gesture The gesture.
     * @return string The gesture formatted according to the current platform.
     */
    public static function ToPlatformString($gesture) {}

}
