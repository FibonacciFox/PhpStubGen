<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Canvas
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A panel that displays child controls at arbitrary locations.
 */
class Canvas extends \Avalonia\Controls\Panel implements \Avalonia\Input\INavigableContainer
{
    /**
     * Gets the value of the Left attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @return float The control's left coordinate.
     */
    public static function GetLeft($element) {}

    /**
     * Sets the value of the Left attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @param float $value The left value.
     * @return void
     */
    public static function SetLeft($element, $value) {}

    /**
     * Gets the value of the Top attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @return float The control's top coordinate.
     */
    public static function GetTop($element) {}

    /**
     * Sets the value of the Top attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @param float $value The top value.
     * @return void
     */
    public static function SetTop($element, $value) {}

    /**
     * Gets the value of the Right attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @return float The control's right coordinate.
     */
    public static function GetRight($element) {}

    /**
     * Sets the value of the Right attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @param float $value The right value.
     * @return void
     */
    public static function SetRight($element, $value) {}

    /**
     * Gets the value of the Bottom attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @return float The control's bottom coordinate.
     */
    public static function GetBottom($element) {}

    /**
     * Sets the value of the Bottom attached property for a control.
     * @param \Avalonia\AvaloniaObject $element The control.
     * @param float $value The bottom value.
     * @return void
     */
    public static function SetBottom($element, $value) {}

    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Input\IInputElement $from The control from which movement begins.
     * @param bool $wrap Whether to wrap around when the first or last item is reached.
     * @return \Avalonia\Input\IInputElement The control.
     */
    public function GetControl($direction, $from, $wrap) {}

}
