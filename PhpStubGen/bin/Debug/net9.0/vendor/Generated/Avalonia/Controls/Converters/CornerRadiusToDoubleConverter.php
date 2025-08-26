<?php
declare(strict_types=1);

namespace Avalonia\Controls\Converters;

/**
 * Stub generated from .NET type Avalonia.Controls.Converters.CornerRadiusToDoubleConverter
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Converts one corner of a  to its double value.
 */
class CornerRadiusToDoubleConverter implements \Avalonia\Data\Converters\IValueConverter
{
    /**
     * @var \Avalonia\Controls\Converters\Corners
     * Gets or sets the specific corner of the  to convert to double.
     */
    public $Corner;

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
