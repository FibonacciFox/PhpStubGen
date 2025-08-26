<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.ArcSegment
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class ArcSegment extends \Avalonia\Media\PathSegment
{
    /**
     * @var bool
     * Gets or sets a value indicating whether this instance is large arc.
     */
    public $IsLargeArc;

    /**
     * @var \Avalonia\Point
     * Gets or sets the point.
     */
    public $Point;

    /**
     * @var float
     * Gets or sets the rotation angle.
     */
    public $RotationAngle;

    /**
     * @var \Avalonia\Size
     * Gets or sets the size.
     */
    public $Size;

    /**
     * @var \Avalonia\Media\SweepDirection
     * Gets or sets the sweep direction.
     */
    public $SweepDirection;

    /**
     * @return string
     */
    public function ToString() {}

}
