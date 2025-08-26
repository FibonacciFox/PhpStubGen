<?php
declare(strict_types=1);

namespace Avalonia\Controls\Converters;

/**
 * Stub generated from .NET type Avalonia.Controls.Converters.CornerRadiusFilterConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts an existing CornerRadius struct to a new CornerRadius struct, with filters applied to extract only the specified corners, leaving the others set to 0.
 */
class CornerRadiusFilterConverter implements \Avalonia\Data\Converters\IValueConverter
{
    /**
     * @var \Avalonia\Controls\Converters\Corners
     * Gets or sets the corners to filter by. Only the specified corners will be included in the converted .
     */
    public $Filter;

    /**
     * @var float
     * Gets or sets the scale multiplier applied uniformly to each corner.
     */
    public $Scale;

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
