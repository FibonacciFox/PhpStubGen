<?php
declare(strict_types=1);

namespace Avalonia\Controls\Shapes;

/**
 * Stub generated from .NET type Avalonia.Controls.Shapes.Arc
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a circular or elliptical arc (a segment of a curve).
 */
class Arc extends \Avalonia\Controls\Shapes\Shape
{
    /**
     * @var float
     * Gets or sets the angle at which the arc starts, in degrees.
     */
    public $StartAngle;

    /**
     * @var float
     * Gets or sets the angle, in degrees, added to the  defining where the arc ends. A positive value is clockwise, negative is counter-clockwise.
     */
    public $SweepAngle;

}
