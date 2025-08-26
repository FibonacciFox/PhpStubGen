<?php
declare(strict_types=1);

namespace Avalonia\Markup\Xaml\Converters;

/**
 * Stub generated from .NET type Avalonia.Markup.Xaml.Converters.ColorToBrushConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts a  to an .
 */
class ColorToBrushConverter implements \Avalonia\Data\Converters\IValueConverter
{
    /**
     * @method \System\Object Convert(\System\Object $value, \System\Type $targetType, \System\Object $parameter, \System\Globalization\CultureInfo $culture)
     * @method \System\Object ConvertBack(\System\Object $value, \System\Type $targetType, \System\Object $parameter, \System\Globalization\CultureInfo $culture)
     */
    /**
     * Converts a  to an  if the arguments are of the correct type.
     * @param \System\Object $value The value.
     * @param \System\Type $targetType The target type.
     * @return \System\Object If  is a  and is  then converts the color to a solid color brush.
     */
    public static function Convert($value, $targetType) {}

    /**
     * Converts an  to a  if the arguments are of the correct type.
     * @param \System\Object $value The value.
     * @param \System\Type $targetType The target type.
     * @return \System\Object If  is an  and is  then converts the solid color brush to a color.
     */
    public static function ConvertBack($value, $targetType) {}

}
