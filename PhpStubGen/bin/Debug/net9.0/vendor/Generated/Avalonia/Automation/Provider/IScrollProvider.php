<?php
declare(strict_types=1);

namespace Avalonia\Automation\Provider;

/**
 * Stub generated from .NET type Avalonia.Automation.Provider.IScrollProvider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Exposes methods and properties to support access by a UI Automation client to a control that acts as a scrollable container for a collection of child objects.
 */
interface IScrollProvider
{
    /**
     * @property bool $HorizontallyScrollable Gets a value that indicates whether the control can scroll horizontally.
     * @property float $HorizontalScrollPercent Gets the current horizontal scroll position.
     * @property float $HorizontalViewSize Gets the current horizontal view size.
     * @property bool $VerticallyScrollable Gets a value that indicates whether the control can scroll vertically.
     * @property float $VerticalScrollPercent Gets the current vertical scroll position.
     * @property float $VerticalViewSize Gets the vertical view size.
     */
    /**
     * Scrolls the visible region of the content area horizontally and vertically.
     * @param \Avalonia\Automation\Provider\ScrollAmount $horizontalAmount The horizontal increment specific to the control.
     * @param \Avalonia\Automation\Provider\ScrollAmount $verticalAmount The vertical increment specific to the control.
     * @return void
     */
    public function Scroll($horizontalAmount, $verticalAmount);

    /**
     * Sets the horizontal and vertical scroll position as a percentage of the total content area within the control.
     * @param float $horizontalPercent The horizontal position as a percentage of the content area's total range. should be passed in if the control cannot be scrolled in this direction.
     * @param float $verticalPercent The vertical position as a percentage of the content area's total range. should be passed in if the control cannot be scrolled in this direction.
     * @return void
     */
    public function SetScrollPercent($horizontalPercent, $verticalPercent);

}
