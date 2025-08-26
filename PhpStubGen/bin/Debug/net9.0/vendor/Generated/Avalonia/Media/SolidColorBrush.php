<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.SolidColorBrush
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Fills an area with a solid color.
 */
class SolidColorBrush extends \Avalonia\Media\Brush implements \Avalonia\Media\ISolidColorBrush, \Avalonia\Media\IMutableBrush
{
    /**
     * @var \Avalonia\Media\Color
     * Gets or sets the color of the brush.
     */
    public $Color;

    /**
     * Parses a brush string.
     * @param string $s The brush string.
     * @return \Avalonia\Media\SolidColorBrush The .
     */
    public static function Parse($s) {}

    /**
     * Returns a string representation of the brush.
     * @return string A string representation of the brush.
     */
    public function ToString() {}

    /**
     * @return \Avalonia\Media\IImmutableBrush
     */
    public function ToImmutable() {}

    /**
     * @return \Avalonia\Media\Color
     */
    public function get_Color() {}

}
