<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.StackPanel
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A panel which lays out its children horizontally or vertically.
 */
class StackPanel extends \Avalonia\Controls\Panel implements \Avalonia\Input\INavigableContainer, \Avalonia\Controls\Primitives\IScrollSnapPointsInfo
{
    /**
     * @var float
     * Gets or sets the size of the spacing to place between child controls.
     */
    public $Spacing;

    /**
     * @var \Avalonia\Layout\Orientation
     * Gets or sets the orientation in which child controls will be layed out.
     */
    public $Orientation;

    /**
     * @var bool
     * Gets or sets whether the horizontal snap points for the  are equidistant from each other.
     */
    public $AreHorizontalSnapPointsRegular;

    /**
     * @var bool
     * Gets or sets whether the vertical snap points for the  are equidistant from each other.
     */
    public $AreVerticalSnapPointsRegular;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the measurements for horizontal snap points change.
     * Use: $hook = $this->HorizontalSnapPointsChanged->add(callable $callback);
     */
    public $HorizontalSnapPointsChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the measurements for vertical snap points change.
     * Use: $hook = $this->VerticalSnapPointsChanged->add(callable $callback);
     */
    public $VerticalSnapPointsChanged;

    /**
     * Gets the next control in the specified direction.
     * @param \Avalonia\Input\NavigationDirection $direction The movement direction.
     * @param \Avalonia\Input\IInputElement $from The control from which movement begins.
     * @param bool $wrap Whether to wrap around when the first or last item is reached.
     * @return \Avalonia\Input\IInputElement The control.
     */
    public function GetControl($direction, $from, $wrap) {}

    /**
     * @return bool
     */
    public function get_AreHorizontalSnapPointsRegular() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_AreHorizontalSnapPointsRegular($value) {}

    /**
     * @return bool
     */
    public function get_AreVerticalSnapPointsRegular() {}

    /**
     * @param bool $value
     * @return void
     */
    public function set_AreVerticalSnapPointsRegular($value) {}

}
