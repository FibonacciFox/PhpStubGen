<?php
declare(strict_types=1);

namespace Avalonia\Layout;

/**
 * Stub generated from .NET type Avalonia.Layout.Layoutable
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Implements layout-related functionality for a control.
 */
class Layoutable extends \Avalonia\Visual
{
    /**
     * @var float
     * Gets or sets the width of the element.
     */
    public $Width;

    /**
     * @var float
     * Gets or sets the height of the element.
     */
    public $Height;

    /**
     * @var float
     * Gets or sets the minimum width of the element.
     */
    public $MinWidth;

    /**
     * @var float
     * Gets or sets the maximum width of the element.
     */
    public $MaxWidth;

    /**
     * @var float
     * Gets or sets the minimum height of the element.
     */
    public $MinHeight;

    /**
     * @var float
     * Gets or sets the maximum height of the element.
     */
    public $MaxHeight;

    /**
     * @var \Avalonia\Thickness
     * Gets or sets the margin around the element.
     */
    public $Margin;

    /**
     * @var \Avalonia\Layout\HorizontalAlignment
     * Gets or sets the element's preferred horizontal alignment in its parent.
     */
    public $HorizontalAlignment;

    /**
     * @var \Avalonia\Layout\VerticalAlignment
     * Gets or sets the element's preferred vertical alignment in its parent.
     */
    public $VerticalAlignment;

    /**
     * @var \Avalonia\Size
     * Gets the size that this element computed during the measure pass of the layout process.
     */
    public $DesiredSize;

    /**
     * @var bool
     * Gets a value indicating whether the control's layout measure is valid.
     */
    public $IsMeasureValid;

    /**
     * @var bool
     * Gets a value indicating whether the control's layouts arrange is valid.
     */
    public $IsArrangeValid;

    /**
     * @var bool
     * Gets or sets a value that determines whether the element should be snapped to pixel boundaries at layout time.
     */
    public $UseLayoutRounding;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when the element's effective viewport changes.
     * Use: $hook = $this->EffectiveViewportChanged->add(callable $callback);
     */
    public $EffectiveViewportChanged;

    /**
     * @var \Pchp\Core\ClrEvent
     * Occurs when a layout pass completes for the control.
     * Use: $hook = $this->LayoutUpdated->add(callable $callback);
     */
    public $LayoutUpdated;

    /**
     * Executes a layout pass.
     * @return void
     */
    public function UpdateLayout() {}

    /**
     * Creates the visual children of the control, if necessary
     * @return void
     */
    public function ApplyTemplate() {}

    /**
     * Carries out a measure of the control.
     * @param \Avalonia\Size $availableSize The available size for the control.
     * @return void
     */
    public function Measure($availableSize) {}

    /**
     * Arranges the control and its children.
     * @param \Avalonia\Rect $rect The control's new bounds.
     * @return void
     */
    public function Arrange($rect) {}

    /**
     * Invalidates the measurement of the control and queues a new layout pass.
     * @return void
     */
    public function InvalidateMeasure() {}

    /**
     * Invalidates the arrangement of the control and queues a new layout pass.
     * @return void
     */
    public function InvalidateArrange() {}

}
