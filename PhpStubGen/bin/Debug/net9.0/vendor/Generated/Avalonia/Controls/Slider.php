<?php
declare(strict_types=1);

namespace Avalonia\Controls;

/**
 * Stub generated from .NET type Avalonia.Controls.Slider
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * A control that lets the user select from a range of values by moving a Thumb control along a Track.
 */
class Slider extends \Avalonia\Controls\Primitives\RangeBase
{
    /**
     * @var \Avalonia\Layout\Orientation
     * Gets or sets the orientation of a .
     */
    public $Orientation;

    /**
     * @var bool
     * Gets or sets the direction of increasing value.
     */
    public $IsDirectionReversed;

    /**
     * @var bool
     * Gets or sets a value that indicates whether the  automatically moves the  to the closest tick mark.
     */
    public $IsSnapToTickEnabled;

    /**
     * @var float
     * Gets or sets the interval between tick marks.
     */
    public $TickFrequency;

    /**
     * @var \Avalonia\Controls\TickPlacement
     * Gets or sets a value that indicates where to draw tick marks in relation to the track.
     */
    public $TickPlacement;

}
