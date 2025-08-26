<?php
declare(strict_types=1);

namespace Avalonia\Controls\Shapes;

/**
 * Stub generated from .NET type Avalonia.Controls.Shapes.Sector
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents a circular or elliptical sector (a pie-shaped closed region of a circle or ellipse).
 */
class Sector extends \Avalonia\Controls\Shapes\Shape
{
    /**
     * @var float
     * Gets or sets the angle at which the sector's arc starts, in degrees.
     */
    public $StartAngle;

    /**
     * @var float
     * Gets or sets the angle, in degrees, added to the  defining where the sector's arc ends. A positive value is clockwise, negative is counter-clockwise.
     */
    public $SweepAngle;

}
