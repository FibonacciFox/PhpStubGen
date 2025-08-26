<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.PathFigure
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 */
class PathFigure extends \Avalonia\AvaloniaObject
{
    /**
     * @var bool
     * Gets or sets a value indicating whether this instance is closed.
     */
    public $IsClosed;

    /**
     * @var bool
     * Gets or sets a value indicating whether this instance is filled.
     */
    public $IsFilled;

    /**
     * @var \Avalonia\Media\PathSegments
     * Gets or sets the segments.
     */
    public $Segments;

    /**
     * @var \Avalonia\Point
     * Gets or sets the start point.
     */
    public $StartPoint;

    /**
     * @return string
     */
    public function ToString() {}

}
