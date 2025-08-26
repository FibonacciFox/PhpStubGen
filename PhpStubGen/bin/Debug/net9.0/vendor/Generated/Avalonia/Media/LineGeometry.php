<?php
declare(strict_types=1);

namespace Avalonia\Media;

/**
 * Stub generated from .NET type Avalonia.Media.LineGeometry
 * NOTE: for IDE autocompletion only. Do NOT include in runtime build.
 * Public members only. Generics and unsupported signatures are excluded.
 * Represents the geometry of a line.
 */
class LineGeometry extends \Avalonia\Media\Geometry
{
    /**
     * @var \Avalonia\Point
     * Gets or sets the start point of the line.
     */
    public $StartPoint;

    /**
     * @var \Avalonia\Point
     * Gets or sets the end point of the line.
     */
    public $EndPoint;

    /**
     * @return \Avalonia\Media\Geometry
     */
    public function Clone() {}

}
