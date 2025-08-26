<?php
declare(strict_types=1);

namespace Avalonia\Controls\Primitives;

/**
 * Stub generated from .NET type Avalonia.Controls.Primitives.Track
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class Track extends \Avalonia\Controls\Control
{
    /**
     * @var float
     */
    public $Minimum;

    /**
     * @var float
     */
    public $Maximum;

    /**
     * @var float
     */
    public $Value;

    /**
     * @var float
     */
    public $ViewportSize;

    /**
     * @var \Avalonia\Layout\Orientation
     */
    public $Orientation;

    /**
     * @var \Avalonia\Controls\Primitives\Thumb
     */
    public $Thumb;

    /**
     * @var \Avalonia\Controls\Button
     */
    public $IncreaseButton;

    /**
     * @var \Avalonia\Controls\Button
     */
    public $DecreaseButton;

    /**
     * @var bool
     */
    public $IsDirectionReversed;

    /**
     * @var bool
     */
    public $IgnoreThumbDrag;

    /**
     * @var bool
     */
    public $DeferThumbDrag;

    /**
     * Calculates the distance along the  of a specified point along the track.
     * @param \Avalonia\Point $point The specified point.
     * @return float The distance between the Thumb and the specified pt value.
     */
    public function ValueFromPoint($point) {}

    /**
     * Calculates the change in the  of the  when the moves.
     * @param float $horizontal The horizontal displacement of the thumb.
     * @param float $vertical The vertical displacement of the thumb.
     * @return float
     */
    public function ValueFromDistance($horizontal, $vertical) {}

}
