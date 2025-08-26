<?php
declare(strict_types=1);

namespace Avalonia\Layout;

/**
 * Stub generated from .NET type Avalonia.Layout.LayoutHelper
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Provides helper methods needed for layout.
 */
abstract class LayoutHelper
{
    /**
     * @var float
     * Epsilon value used for certain layout calculations. Based on the value in WPF LayoutDoubleUtil.
     */
    public static $LayoutEpsilon;

    /**
     * @method \Avalonia\Size MeasureChild(\Avalonia\Layout\Layoutable $control, \Avalonia\Size $availableSize, \Avalonia\Thickness $padding, \Avalonia\Thickness $borderThickness)
     * @method \Avalonia\Size ArrangeChild(\Avalonia\Layout\Layoutable $child, \Avalonia\Size $availableSize, \Avalonia\Thickness $padding, \Avalonia\Thickness $borderThickness)
     */
    /**
     * Calculates a control's size based on its , , , ,  and .
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @param \Avalonia\Size $constraints The space available for the control.
     * @return \Avalonia\Size The control's size.
     */
    public static function ApplyLayoutConstraints($control, $constraints) {}

    /**
     * @param \Avalonia\Layout\Layoutable $control
     * @param \Avalonia\Size $availableSize
     * @param \Avalonia\Thickness $padding
     * @return \Avalonia\Size
     */
    public static function MeasureChild($control, $availableSize, $padding) {}

    /**
     * @param \Avalonia\Layout\Layoutable $child
     * @param \Avalonia\Size $availableSize
     * @param \Avalonia\Thickness $padding
     * @return \Avalonia\Size
     */
    public static function ArrangeChild($child, $availableSize, $padding) {}

    /**
     * Invalidates measure for given control and all visual children recursively.
     * @param \Avalonia\Layout\Layoutable $control
     * @return void
     */
    public static function InvalidateSelfAndChildrenMeasure($control) {}

    /**
     * Obtains layout scale of the given control.
     * @param \Avalonia\Layout\Layoutable $control The control.
     * @return float
     */
    public static function GetLayoutScale($control) {}

    /**
     * Rounds a size to integer values for layout purposes, compensating for high DPI screen coordinates by rounding the size up to the nearest pixel.
     * @param \Avalonia\Size $size Input size.
     * @param float $dpiScaleX DPI along x-dimension.
     * @param float $dpiScaleY DPI along y-dimension.
     * @return \Avalonia\Size Value of size that will be rounded under screen DPI.
     */
    public static function RoundLayoutSizeUp($size, $dpiScaleX, $dpiScaleY) {}

    /**
     * Rounds a thickness to integer values for layout purposes, compensating for high DPI screen coordinates.
     * @param \Avalonia\Thickness $thickness Input thickness.
     * @param float $dpiScaleX DPI along x-dimension.
     * @param float $dpiScaleY DPI along y-dimension.
     * @return \Avalonia\Thickness Value of thickness that will be rounded under screen DPI.
     */
    public static function RoundLayoutThickness($thickness, $dpiScaleX, $dpiScaleY) {}

    /**
     * Calculates the value to be used for layout rounding at high DPI by rounding the value up or down to the nearest pixel.
     * @param float $value Input value to be rounded.
     * @param float $dpiScale Ratio of screen's DPI to layout DPI
     * @return float Adjusted value that will produce layout rounding on screen at high dpi.
     */
    public static function RoundLayoutValue($value, $dpiScale) {}

    /**
     * Calculates the value to be used for layout rounding at high DPI by rounding the value up to the nearest pixel.
     * @param float $value Input value to be rounded.
     * @param float $dpiScale Ratio of screen's DPI to layout DPI
     * @return float Adjusted value that will produce layout rounding on screen at high dpi.
     */
    public static function RoundLayoutValueUp($value, $dpiScale) {}

}
