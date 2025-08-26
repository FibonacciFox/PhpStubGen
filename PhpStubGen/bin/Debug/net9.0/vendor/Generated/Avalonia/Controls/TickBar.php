<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.TickBar
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * An element that is used for drawing 's Ticks.
 */
class TickBar extends \Avalonia\Controls\Control
{
    /**
     * @var \Avalonia\Media\IBrush
     * Brush used to fill the TickBar's Ticks.
     */
    public $Fill;

    /**
     * @var float
     * Logical position where the Minimum Tick will be drawn
     */
    public $Minimum;

    /**
     * @var float
     * Logical position where the Maximum Tick will be drawn
     */
    public $Maximum;

    /**
     * @var float
     * TickFrequency property defines how the tick will be drawn.
     */
    public $TickFrequency;

    /**
     * @var \Avalonia\Layout\Orientation
     * TickBar parent's orientation.
     */
    public $Orientation;

    /**
     * @var bool
     * The IsDirectionReversed property defines the direction of value incrementation. By default, if Tick's orientation is Horizontal, ticks will be drawn from left to right. (And, bottom to top for Vertical orientation). If IsDirectionReversed is 'true' the direction of the drawing will be in opposite direction.
     */
    public $IsDirectionReversed;

    /**
     * @var \Avalonia\Controls\TickBarPlacement
     * Placement property specified how the Tick will be placed. This property affects the way ticks are drawn. This property has type of .
     */
    public $Placement;

    /**
     * @var \Avalonia\Rect
     * TickBar will use ReservedSpaceProperty for left and right spacing (for horizontal orientation) or top and bottom spacing (for vertical orientation). The space on both sides of TickBar is half of specified ReservedSpace. This property has type of .
     */
    public $ReservedSpace;

    /**
     * Draw ticks. Ticks can be draw in 8 different ways depends on Placement property and IsDirectionReversed property.  This function also draw selection-tick(s) if IsSelectionRangeEnabled is 'true' and SelectionStart and SelectionEnd are valid.  The primary ticks (for Minimum and Maximum value) height will be 100% of TickBar's render size (use Width or Height depends on Placement property).  The secondary ticks (all other ticks, including selection-tics) height will be 75% of TickBar's render size.  Brush that use to fill ticks is specified by Fill property.
     * @param \Avalonia\Media\DrawingContext $dc
     * @return void
     */
    public function Render($dc) {}

}
